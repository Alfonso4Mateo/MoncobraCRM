<?php

namespace App\Models;

use App\Models\Concerns\Auditable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bolsa extends Model
{
    use HasFactory, SoftDeletes, Auditable;

    protected $table = 'bolsas';

    protected $fillable = [
        'id_cliente',
        'proyecto_id',
        'presupuesto_id',
        'numero',
        'tipo_bolsa',
        'total',
        'fecha',
    ];

    protected $casts = [
        'fecha' => 'date',
        'total' => 'decimal:2',
    ];

    protected ?float $totalAcumuladoCache = null;

    public function clearAcumuladoCache(): void
    {
        $this->totalAcumuladoCache = null;
    }

    public function refresh(array $with = []): static
    {
        $this->clearAcumuladoCache();

        return parent::refresh($with);
    }

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class, 'id_cliente');
    }

    public function presupuesto(): BelongsTo
    {
        return $this->belongsTo(Presupuesto::class, 'presupuesto_id')->withDefault();
    }

    public function imputaciones(): HasMany
    {
        return $this->hasMany(AlbaranBolsaImputacion::class, 'bolsa_id');
    }

    /**
     * Imputaciones activas (sin soft-delete en albarán y en estados computables).
     */
    public function imputacionesActivas()
    {
        return $this->imputaciones()
            ->join('albaranes_clientes', 'albaranes_clientes.id', '=', 'albaran_bolsa_imputaciones.albaran_id')
            ->whereNull('albaranes_clientes.deleted_at')
            ->whereIn('albaranes_clientes.estado', ['pendiente', 'comprometido', 'facturado']);
    }

    public function isAbierta(): bool
    {
        return false;
    }

    public function totalPendiente(): float
    {
        if ($this->imputaciones()->exists()) {
            return round((float) $this->imputacionesActivas()
                ->where('albaranes_clientes.estado', 'pendiente')
                ->sum('albaran_bolsa_imputaciones.importe_imputado'), 2);
        }

        return 0.0;
    }

    public function totalComprometido(): float
    {
        if ($this->imputaciones()->exists()) {
            return round((float) $this->imputacionesActivas()
                ->where('albaranes_clientes.estado', 'comprometido')
                ->sum('albaran_bolsa_imputaciones.importe_imputado'), 2);
        }

        return round(
            $this->partidas->sum(fn ($partida) => $partida->importeSoloComprometido()),
            2
        );
    }

    public function totalFacturado(): float
    {
        if ($this->imputaciones()->exists()) {
            return round((float) $this->imputacionesActivas()
                ->where('albaranes_clientes.estado', 'facturado')
                ->sum('albaran_bolsa_imputaciones.importe_imputado'), 2);
        }

        return round(
            $this->partidas->sum(fn ($partida) => $partida->importeFacturado()),
            2
        );
    }

    public function totalConsumido(): float
    {
        return round($this->totalPendiente() + $this->totalComprometido() + $this->totalFacturado(), 2);
    }

    public function proyecto(): BelongsTo
    {
        return $this->belongsTo(Proyecto::class, 'proyecto_id');
    }

    /**
     * Partidas (pedidos bolsa) liberadas dentro de esta bolsa global.
     */
    public function partidas(): HasMany
    {
        return $this->hasMany(PedidoCliente::class, 'bolsa_id');
    }

    /**
     * Líneas que nacieron originalmente en esta bolsa (solo informativo:
     * una línea puede seguir consumiéndose aunque esta bolsa esté agotada).
     */
    public function lineasOrigen(): HasMany
    {
        return $this->hasMany(LineaBolsa::class, 'bolsa_origen_id');
    }

    /**
     * Otras bolsas con las que esta puede compartir sobrante: mismo
     * cliente y mismo tipo_bolsa (grupo de fungibilidad).
     */
    public function bolsasFungibles()
    {
        return static::query()
            ->where('id_cliente', $this->id_cliente)
            ->where('proyecto_id', $this->proyecto_id)
            ->whereRaw('UPPER(TRIM(tipo_bolsa)) = ?', [mb_strtoupper(trim((string) $this->tipo_bolsa), 'UTF-8')])
            ->where('id', '!=', $this->id);
    }

    /**
     * Calcula cuánto se ha descontado REALMENTE de esta bolsa: solo lo que ya
     * se ha facturado de verdad (vía albaranes) contra las líneas de sus
     * partidas, no la mera suma de los "total" declarados al crearlas.
     *
     * Antes esto sumaba $this->partidas()->sum('total'), así que una partida
     * descontaba saldo de la bolsa en el momento de crearse, aunque no
     * tuviera ningún albarán todavía. Ahora una partida sin albaranes no
     * descuenta nada: el saldo solo baja cuando hay facturación real.
     */
    public function totalAcumulado(): float
    {
        if ($this->totalAcumuladoCache !== null) {
            return $this->totalAcumuladoCache;
        }

        $partidas = $this->partidas;

        return $this->totalAcumuladoCache = round(
            $partidas->sum(fn ($partida) => $partida->importeConsumido()),
            2
        );
    }

    /**
     * Calcula el dinero libre de la bolsa considerando imputaciones activas.
     */
    public function saldoDisponible(): float
    {
        $tope = (float) $this->total;

        if ($this->isAbierta()) {
            return 999999999.0;
        }

        if ($this->imputaciones()->exists()) {
            return max(0.0, round($tope - $this->totalConsumido(), 2));
        }

        return max(0.0, round($tope - $this->totalAcumulado(), 2));
    }

    /**
     * Saldo disponible formateado para la interfaz de usuario.
     */
    public function saldoDisponibleUi(): float
    {
        return $this->saldoDisponible();
    }

    /**
     * Total comprometido por partidas (el mayor entre su techo y lo consumido).
     */
    public function totalComprometidoPartidas(?int $excluirPedidoId = null): float
    {
        $partidas = $this->relationLoaded('partidas')
            ? $this->partidas
            : $this->partidas()->with('albaranesPivot')->get();

        return round((float) $partidas
            ->when($excluirPedidoId, fn ($c) => $c->reject(fn (PedidoCliente $p) => (int) $p->id === $excluirPedidoId))
            ->sum(fn (PedidoCliente $p) => max((float) $p->total, $p->importeConsumido())), 2);
    }

    /**
     * Capacidad restante en la bolsa para crear o aumentar partidas.
     */
    public function saldoDisponibleParaPartidas(?int $excluirPedidoId = null): float
    {
        $tope = (float) $this->total;
        if ($tope <= 0) {
            return 0.0;
        }

        return max(0.0, round($tope - $this->totalComprometidoPartidas($excluirPedidoId), 2));
    }

}