<?php

namespace App\Services;

use App\Models\AlbaranCliente;
use App\Models\AlbaranLineaPartida;
use App\Models\AlbaranPedidoLinea;
use App\Models\LineaBolsa;
use App\Models\PedidoCliente;
use App\Services\DocumentLineNormalizer;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LineaBolsaService
{
    /**
     * Crea o actualiza, para una partida (pedido bolsa) concreta, las
     * líneas que trae su formulario. Cada línea vive en `lineas_bolsa`
     * (identificada por su `uid`, el mismo que ya se generaba en el JSON)
     * y su aportación a ESTA partida se guarda en el pivote `linea_partida`.
     *
     * No toca aportaciones que la línea ya tuviera de OTRAS partidas.
     */
    public function sincronizarLineasDePartida(PedidoCliente $partida, array $lineasPayload): void
    {
        $normalizer = new DocumentLineNormalizer();
        // uids que YA tenía esta partida antes de este guardado, para poder detectar
        // cuáles ha quitado el usuario del formulario (editar un pedido y borrar una
        // línea) y limpiar su aportación, en vez de dejarla huérfana consumiendo saldo
        // de la bolsa sin que se vea en ningún sitio.
        $uidsPrevios = $partida->lineasBolsa()->pluck('lineas_bolsa.uid', 'lineas_bolsa.id');

        $uidsEnviados = collect($lineasPayload)
            ->filter(fn ($l) => is_array($l) && trim((string) ($l['descripcion'] ?? '')) !== '')
            ->map(fn ($l) => trim((string) ($l['uid'] ?? '')))
            ->filter()
            ->values();

        foreach ($lineasPayload as $lineaPayload) {
            if (!is_array($lineaPayload)) {
                continue;
            }

            $descripcion = trim((string) ($lineaPayload['descripcion'] ?? ''));
            if ($descripcion === '') {
                continue;
            }

            $uid = trim((string) ($lineaPayload['uid'] ?? '')) ?: (string) Str::uuid();

            $modoConsumo = ($lineaPayload['modo_consumo'] ?? LineaBolsa::MODO_CANTIDAD) === LineaBolsa::MODO_IMPORTE
                ? LineaBolsa::MODO_IMPORTE
                : LineaBolsa::MODO_CANTIDAD;

            $cantidad = $modoConsumo === LineaBolsa::MODO_IMPORTE
                ? 1.0
                : (float) $normalizer->roundQuantity($lineaPayload['cantidad'] ?? 0);
            $precioUnitario = $normalizer->roundMoney($lineaPayload['precio_unitario'] ?? ($lineaPayload['precio'] ?? 0));
            $margen = $normalizer->roundMoney($lineaPayload['margen'] ?? 0);
            $total = $normalizer->calculateLineTotal(
                $cantidad,
                $precioUnitario,
                $margen,
                $modoConsumo,
                isset($lineaPayload['total']) && is_numeric($lineaPayload['total']) ? (float) $lineaPayload['total'] : null
            );

            $lineaExistente = LineaBolsa::withTrashed()->where('uid', $uid)->first();
            if ($lineaExistente && $lineaExistente->trashed()) {
                $lineaExistente->restore();
            }

            // ESCUDO DE SEGURIDAD: si se está reduciendo lo que ESTA partida le aporta a
            // una línea ya existente, no se puede bajar de lo que esta misma partida ya
            // tiene imputado en albaranes reales — igual que el escudo de bolsa, pero a
            // nivel de línea dentro de la edición del pedido.
            if ($lineaExistente) {
                $yaConsumidoDeEstaPartida = (float) AlbaranLineaPartida::where('linea_id', $lineaExistente->id)
                    ->where('pedido_id', $partida->id)
                    ->whereHas('albaran', fn ($query) => $query->whereNotIn('estado', ['cancelado', 'rechazado']))
                    ->sum('importe');

                if ($total < $yaConsumidoDeEstaPartida - 0.001) {
                    throw ValidationException::withMessages([
                        'lista_articulos' => sprintf(
                            'La línea "%s" ya tiene %s € facturados desde este pedido y no se puede reducir por debajo de esa cifra.',
                            \Illuminate\Support\Str::limit($descripcion, 60),
                            number_format($yaConsumidoDeEstaPartida, 2, ',', '.')
                        ),
                    ]);
                }
            }

            $datosLinea = [
                'proyecto_id' => $partida->proyecto_id,
                'id_cliente' => $partida->id_cliente,
                'articulo' => trim((string) ($lineaPayload['articulo'] ?? '')) ?: null,
                'descripcion' => $descripcion,
                'medida' => trim((string) ($lineaPayload['medida'] ?? ($lineaPayload['unidad'] ?? ''))) ?: null,
                'modo_consumo' => $modoConsumo,
                'cantidad' => $cantidad,
                'precio_unitario' => $precioUnitario,
                'margen' => $margen,
                'importe_objetivo' => $total,
            ];

            if ($lineaExistente) {
                $lineaExistente->update($datosLinea);
                $linea = $lineaExistente->fresh();
            } else {
                $linea = LineaBolsa::create($datosLinea + [
                    'bolsa_origen_id' => $partida->bolsa_id,
                    'uid' => $uid,
                ]);
            }

            // La aportación de ESTA partida concreta se fija al valor del formulario
            // (si el usuario edita la línea desde esta misma partida, es la fuente de verdad).
            $pivote = DB::table('linea_partida')
                ->where('linea_id', $linea->id)
                ->where('pedido_id', $partida->id);

            if ($pivote->exists()) {
                $pivote->update([
                    'importe_asignado' => $total,
                    'updated_at' => now(),
                ]);
            } else {
                DB::table('linea_partida')->insert([
                    'linea_id' => $linea->id,
                    'pedido_id' => $partida->id,
                    'importe_asignado' => $total,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            $this->recalcularLinea($linea);
        }

        // Limpieza de huérfanas: líneas que esta partida alimentaba antes y que ya no
        // vienen en el envío (el usuario las ha borrado del formulario de edición).
        $idsAEliminar = $uidsPrevios->filter(fn ($uid) => !$uidsEnviados->contains($uid))->keys();

        foreach ($idsAEliminar as $lineaId) {
            $yaConsumidoDeEstaPartida = (float) AlbaranLineaPartida::where('linea_id', $lineaId)
                ->where('pedido_id', $partida->id)
                ->whereHas('albaran', fn ($query) => $query->whereNotIn('estado', ['cancelado', 'rechazado']))
                ->sum('importe');

            if ($yaConsumidoDeEstaPartida > 0.001) {
                // Ya se ha facturado algo de esta partida contra esta línea: no se puede
                // desvincular en silencio porque se perdería a qué pedido correspondía ese
                // consumo. Se deja tal cual y se avisa, en vez de borrar historial real.
                throw ValidationException::withMessages([
                    'lista_articulos' => 'Hay una línea eliminada del formulario que ya tiene facturación real desde este pedido. No se puede quitar sin antes revisar sus albaranes.',
                ]);
            }

            DB::table('linea_partida')
                ->where('linea_id', $lineaId)
                ->where('pedido_id', $partida->id)
                ->delete();

            $linea = LineaBolsa::find($lineaId);
            if ($linea && $linea->partidas()->count() === 0 && $linea->consumos()->count() === 0) {
                // Sin ninguna otra partida que la nutra y sin consumo histórico: no sirve
                // para nada dejarla viva. Soft delete, no hard delete (conserva auditoría).
                $linea->delete();
            } elseif ($linea) {
                $this->recalcularLinea($linea);
            }
        }
    }

    /**
     * Líneas disponibles para una partida: las que ya le pertenecen, con
     * su saldo REAL (sumando todas las partidas que la nutren, no solo
     * esta), listas para que el formulario de albarán las consuma.
     */
    public function lineasDisponiblesPorPartida(PedidoCliente $partida, ?int $excludeAlbaranId = null): array
    {
        return $partida->lineasBolsa()
            ->withCount('partidas')
            ->withSum('partidas as total_asignado', 'linea_partida.importe_asignado')
            ->withSum([
                'repartos as total_consumido' => fn ($query) => $query
                    ->whereHas(
                        'albaran',
                        fn ($albaranQuery) => $albaranQuery->whereNotIn('estado', ['cancelado', 'rechazado'])
                    )
                    ->when($excludeAlbaranId, fn ($q) => $q->where('albaran_id', '!=', $excludeAlbaranId)),
            ], 'importe')
            ->get()
            ->map(function (LineaBolsa $linea) {
                $asignadoTotal = round((float) ($linea->total_asignado ?? 0), 2);
                $consumidoTotal = round((float) ($linea->total_consumido ?? 0), 2);

                return [
                    'uid' => $linea->uid,
                    'linea_id' => $linea->id,
                    'articulo' => $linea->articulo,
                    'descripcion' => $linea->descripcion,
                    'medida' => $linea->medida,
                    'modo_consumo' => $linea->modo_consumo,
                    'cantidad' => (float) $linea->cantidad,
                    'precio_unitario' => (float) $linea->precio_unitario,
                    'margen' => (float) $linea->margen,
                    'importe_asignado_partida' => round((float) ($linea->pivot->importe_asignado ?? 0), 2),
                    'importe_asignado_total' => $asignadoTotal,
                    'importe_consumido_total' => $consumidoTotal,
                    'num_partidas' => (int) ($linea->partidas_count ?? 0),
                    'importe_disponible' => max(0, round($asignadoTotal - $consumidoTotal, 2)),
                    'estado' => $linea->estado,
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Desglose de una línea por cada partida que la nutre, con su saldo
     * individual. Es lo que alimenta la pantalla de "reparto manual" al
     * facturar: qué partidas hay y cuánto le queda a cada una.
     */
    public function desglosePorPartida(LineaBolsa $linea, ?int $excludeAlbaranId = null): array
    {
        return $linea->partidas()
            ->orderBy('linea_partida.created_at')
            ->get()
            ->map(function (PedidoCliente $partida) use ($linea, $excludeAlbaranId) {
                $asignado = (float) $partida->pivot->importe_asignado;
                $consumido = (float) AlbaranLineaPartida::where('linea_id', $linea->id)
                    ->where('pedido_id', $partida->id)
                    ->whereHas('albaran', fn ($query) => $query->whereNotIn('estado', ['cancelado', 'rechazado']))
                    ->when($excludeAlbaranId, fn ($q) => $q->where('albaran_id', '!=', $excludeAlbaranId))
                    ->sum('importe');

                return [
                    'pedido_id' => $partida->id,
                    'numero_pedido' => $partida->numero_pedido,
                    'importe_asignado' => round($asignado, 2),
                    'importe_disponible' => round(max(0, $asignado - $consumido), 2),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Registra el consumo de una línea en un albarán. Si no se pasa
     * reparto manual, reparte automáticamente entre las partidas con
     * saldo (la más antigua primero). Devuelve el importe que no cupo en
     * ninguna partida con saldo real (excedente), para que el llamador
     * lo pueda avisar igual que ya se hace con el excedente de bolsa.
     */
    public function registrarConsumo(AlbaranCliente $albaran, LineaBolsa $linea, float $importeTotal, array $repartoManual = [], ?float $cantidadConsumida = null): float
    {
        // Traza técnica de "cuánto ha consumido este albarán de esta línea".
        $partidaPrincipal = $linea->partidas()->orderBy('linea_partida.created_at')->first();

        if (!$partidaPrincipal && !empty($repartoManual)) {
            $firstPedidoId = (int) ($repartoManual[0]['pedido_id'] ?? 0);
            if ($firstPedidoId > 0) {
                $partidaPrincipal = PedidoCliente::find($firstPedidoId);
            }
        }

        if (!$partidaPrincipal) {
            $partidaPrincipal = $albaran->pedidosClientes()->first()
                ?: PedidoCliente::where('numero_pedido', trim((string) $albaran->pedido_cliente))->first();
        }

        $unitWithMargin = (new DocumentLineNormalizer())->calculateUnitWithMargin(
            (float) $linea->precio_unitario,
            (float) $linea->margen
        );

        $cantidadCalculada = $linea->esPorImporte()
            ? 1.0
            : ($cantidadConsumida !== null && $cantidadConsumida > 0
                ? round($cantidadConsumida, 2)
                : ($unitWithMargin > 0.0001 ? round($importeTotal / $unitWithMargin, 2) : 1.0));

        if ($partidaPrincipal && $partidaPrincipal->id > 0) {
            AlbaranPedidoLinea::updateOrCreate(
                ['albaran_id' => $albaran->id, 'linea_id' => $linea->id],
                [
                    'pedido_id' => $partidaPrincipal->id,
                    'linea_uid' => $linea->uid,
                    'cantidad' => $cantidadCalculada,
                    'precio_unitario' => (float) $linea->precio_unitario,
                    'total' => round($importeTotal, 2),
                ]
            );
        }

        // Se recalcula desde cero cada vez, para que editar un albarán no acumule repartos viejos.
        AlbaranLineaPartida::where('albaran_id', $albaran->id)->where('linea_id', $linea->id)->delete();

        $tramos = $repartoManual !== []
            ? $this->normalizarRepartoManual($repartoManual)
            : $this->repartoAutomatico($linea);

        $restante = round($importeTotal, 2);
        $saldosPorPartida = $linea->partidas()
            ->orderBy('linea_partida.created_at')
            ->get()
            ->mapWithKeys(function (PedidoCliente $partida) use ($linea) {
                $consumido = (float) AlbaranLineaPartida::where('linea_id', $linea->id)
                    ->where('pedido_id', $partida->id)
                    ->whereHas('albaran', fn ($query) => $query->whereNotIn('estado', ['cancelado', 'rechazado']))
                    ->sum('importe');

                return [$partida->id => round(max(0, (float) $partida->pivot->importe_asignado - $consumido), 2)];
            });

        foreach ($tramos as $tramo) {
            if ($restante <= 0.001) {
                break;
            }

            if (!$saldosPorPartida->has($tramo['pedido_id'])) {
                continue;
            }

            $saldoPartida = (float) $saldosPorPartida->get($tramo['pedido_id']);
            $importeTramo = min($restante, $tramo['importe'], $saldoPartida);
            if ($importeTramo <= 0) {
                continue;
            }

            AlbaranLineaPartida::create([
                'albaran_id' => $albaran->id,
                'linea_id' => $linea->id,
                'pedido_id' => $tramo['pedido_id'],
                'importe' => round($importeTramo, 2),
            ]);

            $restante = round($restante - $importeTramo, 2);
            $saldosPorPartida->put($tramo['pedido_id'], round($saldoPartida - $importeTramo, 2));
        }

        $excedente = 0.0;

        if ($restante > 0.001) {
            $excedente = $restante;
        }

        if ($linea->fresh()->importeDisponible() <= 0.001) {
            $linea->update(['estado' => LineaBolsa::ESTADO_AGOTADA]);
        }

        return $excedente;
    }

    private function repartoAutomatico(LineaBolsa $linea): array
    {
        $tramos = [];

        $partidas = $linea->partidas()->orderBy('linea_partida.created_at')->get();

        foreach ($partidas as $partida) {
            $asignado = (float) $partida->pivot->importe_asignado;
            $consumidoPartida = (float) AlbaranLineaPartida::where('linea_id', $linea->id)
                ->where('pedido_id', $partida->id)
                ->whereHas('albaran', fn ($query) => $query->whereNotIn('estado', ['cancelado', 'rechazado']))
                ->sum('importe');

            $disponible = round(max(0, $asignado - $consumidoPartida), 2);

            if ($disponible > 0) {
                $tramos[] = ['pedido_id' => $partida->id, 'importe' => $disponible];
            }
        }

        return $tramos;
    }

    private function normalizarRepartoManual(array $reparto): array
    {
        return collect($reparto)
            ->map(fn ($item) => [
                'pedido_id' => (int) ($item['pedido_id'] ?? 0),
                'importe' => round(max(0, (float) ($item['importe'] ?? 0)), 2),
            ])
            ->filter(fn ($item) => $item['pedido_id'] > 0 && $item['importe'] > 0)
            ->values()
            ->all();
    }

    private function recalcularLinea(LineaBolsa $linea): void
    {
        $linea->refresh();
        $objetivo = round((float) $linea->partidas()->sum('linea_partida.importe_asignado'), 2);
        $disponible = round(max(0, $objetivo - $linea->importeConsumidoTotal()), 2);
        $linea->update([
            'importe_objetivo' => $objetivo,
            'estado' => $disponible > 0.001
                ? LineaBolsa::ESTADO_ACTIVA
                : LineaBolsa::ESTADO_AGOTADA,
        ]);
    }
}