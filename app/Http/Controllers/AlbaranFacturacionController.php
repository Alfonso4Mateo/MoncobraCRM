<?php

namespace App\Http\Controllers;

use App\Http\Requests\Albaran\StoreAlbaranRequest;
use App\Http\Requests\Albaran\UpdateAlbaranRequest;
use App\Models\AlbaranCliente;
use App\Models\Bolsa;
use App\Models\CentroCoste;
use App\Models\Cliente;
use App\Models\PedidoCliente;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AlbaranFacturacionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $this->authorize('albaranes.view');

        $proyectoId = $this->resolveActiveProyectoId($request);
        $buscar = trim((string) $request->query('buscar', ''));
        $estado = trim((string) $request->query('estado', ''));

        $query = AlbaranCliente::query()
            ->with(['cliente', 'imputacionesBolsas.bolsa', 'pedidosClientes'])
            ->where('proyecto_id', $proyectoId);

        if ($estado !== '') {
            $query->where('estado', $estado);
        }

        if ($buscar !== '') {
            $like = '%' . $buscar . '%';
            $buscarLimpio = trim(str_replace(['€', ' '], '', $buscar));
            $buscarNormalizado = str_replace(['.', ','], ['', '.'], $buscarLimpio);
            $buscarSimple = str_replace(',', '.', $buscarLimpio);

            $query->where(function ($q) use ($like, $buscar, $buscarSimple, $buscarNormalizado) {
                $q->where('numero', 'like', $like)
                    ->orWhere('documento', 'like', $like)
                    ->orWhere('ot', 'like', $like)
                    ->orWhere('titulo', 'like', $like)
                    ->orWhere('descripcion', 'like', $like)
                    ->orWhere('pedido_cliente', 'like', $like)
                    ->orWhere('fecha', 'like', $like)
                    ->orWhereHas('cliente', function ($qC) use ($like) {
                        $qC->where('empresa_nombre', 'like', $like);
                    })
                    ->orWhereHas('pedidosClientes', function ($qP) use ($like) {
                        $qP->where('numero_pedido', 'like', $like);
                    });

                // Búsqueda por importe (exacta y parcial)
                if (is_numeric($buscarSimple)) {
                    $q->orWhere('total', '=', (float) $buscarSimple)
                      ->orWhere('total', 'like', '%' . $buscarSimple . '%');
                } elseif (is_numeric($buscarNormalizado)) {
                    $q->orWhere('total', '=', (float) $buscarNormalizado)
                      ->orWhere('total', 'like', '%' . $buscarNormalizado . '%');
                }

                // Búsqueda por fecha (dd/mm/yyyy, dd-mm-yyyy, mm/yyyy, yyyy-mm-dd, etc.)
                if (preg_match('#^(\d{1,2})[/-](\d{1,2})[/-](\d{4})$#', trim($buscar), $matches)) {
                    $fechaSql = sprintf('%04d-%02d-%02d', (int) $matches[3], (int) $matches[2], (int) $matches[1]);
                    $q->orWhereDate('fecha', $fechaSql);
                } elseif (preg_match('#^(\d{1,2})[/-](\d{4})$#', trim($buscar), $matches)) {
                    $q->orWhere(function ($qFecha) use ($matches) {
                        $qFecha->whereMonth('fecha', (int) $matches[1])
                               ->whereYear('fecha', (int) $matches[2]);
                    });
                } elseif (preg_match('#^\d{4}-\d{2}-\d{2}$#', trim($buscar))) {
                    $q->orWhereDate('fecha', trim($buscar));
                }
            });
        }

        $albaranes = $query->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        $kpisBase = AlbaranCliente::where('proyecto_id', $proyectoId);
        $totalAlbaranes = (clone $kpisBase)->count();
        $importeTotalGlobal = (float) (clone $kpisBase)->sum('total');
        $pendientesQuery = (clone $kpisBase)->whereIn('estado', ['pendiente', 'comprometido']);
        $countPendiente = (clone $pendientesQuery)->count();
        $importePendiente = (float) $pendientesQuery->sum('total');
        $facturadosQuery = (clone $kpisBase)->where('estado', 'facturado');
        $countFacturado = (clone $facturadosQuery)->count();
        $importeFacturado = (float) $facturadosQuery->sum('total');

        return view('albaranes.index', [
            'albaranes' => $albaranes,
            'buscar' => $buscar,
            'estado' => $estado,
            'totalAlbaranes' => $totalAlbaranes,
            'importeTotalGlobal' => $importeTotalGlobal,
            'countPendiente' => $countPendiente,
            'importePendiente' => $importePendiente,
            'countFacturado' => $countFacturado,
            'importeFacturado' => $importeFacturado,
            'titulo' => 'Albaranes de Clientes',
            'breadcrumb' => 'Gestión de Albaranes',
        ]);
    }

    public function create(Request $request)
    {
        $this->authorize('albaranes.manage');

        $proyectoId = $this->resolveActiveProyectoId($request);

        $clientes = Cliente::query()
            ->where('proyecto_id', $proyectoId)
            ->orderBy('empresa_nombre')
            ->get(['id', 'empresa_nombre']);

        $correlativoInfo = $this->resolveNextAlbaranNumber($proyectoId);
        $centrosCoste = CentroCoste::orderBy('codigo')->get();

        $clientePreseleccionadoId = (int) $request->query('cliente_id', 0);
        $bolsaPreseleccionadaId = (int) $request->query('bolsa_id', 0);
        $pedidoPreseleccionadoId = (int) $request->query('pedido_id', 0);
        $otPreseleccionada = trim((string) $request->query('ot', ''));
        $pedidoClienteTextoPreseleccionado = trim((string) $request->query('pedido_cliente', ''));

        if ($pedidoPreseleccionadoId > 0) {
            $pedidoPre = PedidoCliente::where('id', $pedidoPreseleccionadoId)
                ->where('proyecto_id', $proyectoId)
                ->first();
            if ($pedidoPre) {
                if ($clientePreseleccionadoId <= 0) {
                    $clientePreseleccionadoId = (int) $pedidoPre->id_cliente;
                }
                if ($otPreseleccionada === '') {
                    $otPreseleccionada = (string) ($pedidoPre->ot ?? '');
                }
                if ($pedidoClienteTextoPreseleccionado === '') {
                    $pedidoClienteTextoPreseleccionado = (string) ($pedidoPre->numero_pedido ?? '');
                }
            } else {
                $pedidoPreseleccionadoId = 0;
            }
        }

        return view('albaranes.create', [
            'clientes' => $clientes,
            'centrosCoste' => $centrosCoste,
            'siguienteNumero' => $correlativoInfo['numero'],
            'clientePreseleccionadoId' => $clientePreseleccionadoId,
            'bolsaPreseleccionadaId' => $bolsaPreseleccionadaId,
            'pedidoPreseleccionadoId' => $pedidoPreseleccionadoId,
            'otPreseleccionada' => $otPreseleccionada,
            'pedidoClienteTextoPreseleccionado' => $pedidoClienteTextoPreseleccionado,
            'titulo' => 'Nuevo Albarán',
            'breadcrumb' => 'Crear Albarán',
        ]);
    }

    public function store(StoreAlbaranRequest $request)
    {
        $proyectoId = $this->resolveActiveProyectoId($request);
        $validated = $request->validated();

        $albaran = DB::transaction(function () use ($request, $validated, $proyectoId) {
            $correlativoActual = $this->resolveNextAlbaranNumber($proyectoId);
            $numeroManual = trim((string) ($validated['numero'] ?? ''));
            $numeroFinal = $numeroManual !== '' ? $numeroManual : $correlativoActual['numero'];
            $manualCorrelativo = $this->extractCorrelativoFromNumero($correlativoActual['formato'], $numeroFinal);

            if ($numeroManual === '') {
                $nextValue = $correlativoActual['correlativo'];
                while (AlbaranCliente::where('proyecto_id', $proyectoId)->where('numero', $numeroFinal)->exists()) {
                    $nextValue++;
                    $numeroFinal = $this->formatCorrelativoNumero($correlativoActual['formato'], $nextValue);
                }
            } else {
                $nextValue = $manualCorrelativo !== null
                    ? max($correlativoActual['correlativo'], $manualCorrelativo + 1)
                    : $correlativoActual['correlativo'];
            }

            // Bloqueo concurrente de las bolsas implicadas
            $imputaciones = $validated['imputaciones'] ?? [];
            $bolsaIds = array_column($imputaciones, 'bolsa_id');
            $bolsas = $bolsaIds !== []
                ? Bolsa::whereIn('id', $bolsaIds)
                    ->where('proyecto_id', $proyectoId)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id')
                : collect();

            foreach ($imputaciones as $imp) {
                $bolsa = $bolsas->get($imp['bolsa_id']);
                if (!$bolsa) {
                    throw ValidationException::withMessages([
                        'imputaciones' => 'Una de las bolsas seleccionadas no es válida.',
                    ]);
                }

                $monto = round((float) $imp['importe_imputado'], 2);
                $disponible = $bolsa->saldoDisponible();
                if ($monto > $disponible + 0.001) {
                    throw ValidationException::withMessages([
                        'imputaciones' => "La bolsa {$bolsa->numero} no dispone de saldo suficiente. Saldo disponible real: " . number_format($disponible, 2, ',', '.') . " €.",
                    ]);
                }
            }

            // Bloqueo concurrente de los pedidos implicados
            $imputacionesPedidos = $validated['imputaciones_pedidos'] ?? [];
            $pedidoIds = array_column($imputacionesPedidos, 'pedido_id');
            $pedidos = $pedidoIds !== []
                ? PedidoCliente::whereIn('id', $pedidoIds)
                    ->where('proyecto_id', $proyectoId)
                    ->whereNull('deleted_at')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id')
                : collect();

            foreach ($imputacionesPedidos as $imp) {
                $pedido = $pedidos->get($imp['pedido_id']);
                if (!$pedido) {
                    throw ValidationException::withMessages([
                        'imputaciones_pedidos' => 'Uno de los pedidos seleccionados no es válido.',
                    ]);
                }

                $monto = round((float) $imp['importe_imputado'], 2);
                if (!$pedido->esPartidaAbierta()) {
                    $disponible = $pedido->pendienteFacturar();
                    if ($monto > $disponible + 0.001) {
                        throw ValidationException::withMessages([
                            'imputaciones_pedidos' => "El pedido {$pedido->numero_pedido} no dispone de saldo suficiente. Pendiente disponible: " . number_format($disponible, 2, ',', '.') . " €.",
                        ]);
                    }
                }
            }

            // Almacenamiento privado del archivo PDF (opcional: si no se sube, se genera automáticamente)
            $pdfPath = $request->hasFile('archivo_pdf')
                ? $request->file('archivo_pdf')->store('albaranes', 'local')
                : null;

            $fechaHora = Carbon::parse($validated['fecha'])
                ->setTimeFrom(Carbon::now('Europe/Madrid'))
                ->toDateTimeString();

            $pedidoClienteTexto = trim((string) ($validated['pedido_cliente'] ?? ''));
            if ($pedidoClienteTexto === '' && $pedidos->isNotEmpty()) {
                $pedidoClienteTexto = $pedidos->pluck('numero_pedido')->filter()->implode(', ');
            }

            $listaArticulos = $this->parseListaArticulos($validated['lista_articulos'] ?? null);

            $albaran = AlbaranCliente::create([
                'documento' => 'Albarán',
                'numero' => $numeroFinal,
                'fecha' => $fechaHora,
                'cliente_id' => $validated['cliente_id'],
                'proyecto_id' => $proyectoId,
                'pedido_cliente' => $pedidoClienteTexto !== '' ? $pedidoClienteTexto : null,
                'ot' => $validated['ot'] ?? null,
                'titulo' => $validated['titulo'] ?? null,
                'descripcion' => $validated['descripcion'] ?? null,
                'lista_articulos' => $listaArticulos,
                'total' => round((float) $validated['importe_total'], 2),
                'estado' => $validated['estado'] ?? 'pendiente',
                'archivo_pdf' => $pdfPath,
            ]);

            // Persistir imputaciones a bolsas
            foreach ($imputaciones as $index => $imp) {
                $albaran->imputacionesBolsas()->create([
                    'bolsa_id' => $imp['bolsa_id'],
                    'importe_imputado' => round((float) $imp['importe_imputado'], 2),
                    'orden' => (int) ($imp['orden'] ?? $index),
                ]);
            }

            // Persistir imputaciones a pedidos de cliente
            $pivotPedidos = [];
            foreach ($imputacionesPedidos as $imp) {
                $pivotPedidos[(int) $imp['pedido_id']] = [
                    'importe_imputado' => round((float) $imp['importe_imputado'], 2),
                ];
            }
            if ($pivotPedidos !== []) {
                $albaran->pedidosClientes()->sync($pivotPedidos);
                $this->syncEstadoPedidos($pedidos->all());
            }

            // Auditoría: registrar reparto inicial en albarán, bolsas y pedidos afectados
            $imputacionesSnapshot = collect($imputaciones)->map(function ($imp) use ($bolsas) {
                $b = $bolsas->get($imp['bolsa_id']);
                return [
                    'bolsa_id' => (int) $imp['bolsa_id'],
                    'bolsa_nombre' => $b?->numero ?: ('Bolsa #' . $imp['bolsa_id']),
                    'tipo_bolsa' => $b?->tipo_bolsa ?: 'GENERAL',
                    'importe_imputado' => round((float) $imp['importe_imputado'], 2),
                ];
            })->values()->all();

            $imputacionesPedidosSnapshot = collect($imputacionesPedidos)->map(function ($imp) use ($pedidos) {
                $p = $pedidos->get($imp['pedido_id']);
                return [
                    'pedido_id' => (int) $imp['pedido_id'],
                    'pedido_nombre' => $p?->numero_pedido ?: ('Pedido #' . $imp['pedido_id']),
                    'importe_imputado' => round((float) $imp['importe_imputado'], 2),
                ];
            })->values()->all();

            $auditProps = [];
            if ($imputacionesSnapshot !== []) {
                $auditProps['imputaciones_bolsas'] = $imputacionesSnapshot;
            }
            if ($imputacionesPedidosSnapshot !== []) {
                $auditProps['imputaciones_pedidos'] = $imputacionesPedidosSnapshot;
            }

            if ($auditProps !== []) {
                activity()
                    ->performedOn($albaran)
                    ->causedBy(auth()->user())
                    ->event('albaran_vinculado')
                    ->withProperties([
                        'attributes' => $auditProps,
                        'ip' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                    ])
                    ->log('Imputación inicial registrada');
            }

            foreach ($imputaciones as $imp) {
                $bolsa = $bolsas->get($imp['bolsa_id']);
                if ($bolsa) {
                    activity()
                        ->performedOn($bolsa)
                        ->causedBy(auth()->user())
                        ->event('albaran_vinculado')
                        ->withProperties([
                            'custom_message' => "Albarán {$albaran->numero} imputado por " . number_format((float) $imp['importe_imputado'], 2, ',', '.') . " € ({$albaran->estado})",
                            'ip' => request()->ip(),
                            'user_agent' => request()->userAgent(),
                        ])
                        ->log('Albarán imputado en bolsa');
                }
            }

            foreach ($imputacionesPedidos as $imp) {
                $pedido = $pedidos->get($imp['pedido_id']);
                if ($pedido) {
                    activity()
                        ->performedOn($pedido)
                        ->causedBy(auth()->user())
                        ->event('albaran_vinculado')
                        ->withProperties([
                            'custom_message' => "Albarán {$albaran->numero} imputado por " . number_format((float) $imp['importe_imputado'], 2, ',', '.') . " € ({$albaran->estado})",
                            'ip' => request()->ip(),
                            'user_agent' => request()->userAgent(),
                        ])
                        ->log('Albarán imputado en pedido');
                }
            }

            if (!$pdfPath) {
                $generatedPath = $this->generateAndSavePdf($albaran);
                $albaran->forceFill(['archivo_pdf' => $generatedPath])->save();
            }

            $this->setContadorValue($proyectoId, 'albaranes_next_correlativo', $nextValue);
            $this->setCorrelativoFormato($proyectoId, $correlativoActual['formato'], 'albaranes_formato_correlativo');

            return $albaran;
        });

        return redirect()->route('albaranes.show', $albaran)->with('success', 'Albarán registrado e imputado correctamente.');
    }

    public function show(AlbaranCliente $albaran)
    {
        $this->authorize('albaranes.view');

        $proyectoId = $this->resolveActiveProyectoId(request());
        if ((int) $albaran->proyecto_id !== $proyectoId) {
            abort(404);
        }

        $albaran->loadMissing(['cliente', 'imputacionesBolsas.bolsa.presupuesto', 'pedidosClientes.presupuesto']);

        $activities = \Spatie\Activitylog\Models\Activity::with('causer')
            ->forSubject($albaran)
            ->latest()
            ->limit(20)
            ->get();

        return view('albaranes.show', [
            'albaran' => $albaran,
            'activities' => $activities,
            'titulo' => 'Albarán ' . $albaran->numero,
            'breadcrumb' => 'Detalle de Albarán',
        ]);
    }

    public function edit(AlbaranCliente $albaran)
    {
        $this->authorize('albaranes.manage');

        $proyectoId = $this->resolveActiveProyectoId(request());
        if ((int) $albaran->proyecto_id !== $proyectoId) {
            abort(404);
        }

        $albaran->loadMissing(['cliente', 'imputacionesBolsas.bolsa.presupuesto', 'pedidosClientes.presupuesto']);

        $clientes = Cliente::query()
            ->where('proyecto_id', $proyectoId)
            ->orderBy('empresa_nombre')
            ->get(['id', 'empresa_nombre']);

        $bolsasCliente = Bolsa::where('id_cliente', $albaran->cliente_id)
            ->where('proyecto_id', $proyectoId)
            ->with(['presupuesto:id,numero,titulo,lista_articulos'])
            ->orderByDesc('fecha')
            ->get();

        $pedidosCliente = PedidoCliente::where('id_cliente', $albaran->cliente_id)
            ->where('proyecto_id', $proyectoId)
            ->whereNotIn('estado', ['cancelado', 'rechazado'])
            ->with(['presupuesto:id,numero,titulo,lista_articulos', 'albaranesPivot', 'albaran'])
            ->orderByDesc('fecha_pedido')
            ->orderByDesc('id')
            ->get();

        $centrosCoste = CentroCoste::orderBy('codigo')->get();

        return view('albaranes.edit', [
            'albaran' => $albaran,
            'clientes' => $clientes,
            'bolsasCliente' => $bolsasCliente,
            'pedidosCliente' => $pedidosCliente,
            'centrosCoste' => $centrosCoste,
            'titulo' => 'Editar Albarán',
            'breadcrumb' => 'Editar Albarán',
        ]);
    }

    public function update(UpdateAlbaranRequest $request, AlbaranCliente $albaran)
    {
        $proyectoId = $this->resolveActiveProyectoId($request);
        if ((int) $albaran->proyecto_id !== $proyectoId) {
            abort(404);
        }

        $validated = $request->validated();

        DB::transaction(function () use ($request, $validated, $albaran, $proyectoId) {
            $imputaciones = $validated['imputaciones'] ?? [];
            $nuevosBolsaIds = array_column($imputaciones, 'bolsa_id');
            $antiguosBolsaIds = $albaran->imputacionesBolsas()->pluck('bolsa_id')->all();
            $todosBolsaIds = array_unique(array_merge($nuevosBolsaIds, $antiguosBolsaIds));

            $bolsas = $todosBolsaIds !== []
                ? Bolsa::whereIn('id', $todosBolsaIds)
                    ->where('proyecto_id', $proyectoId)
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id')
                : collect();

            // Regla crítica de edición: verificar disponibilidad considerando el saldo previo
            foreach ($imputaciones as $imp) {
                $bolsa = $bolsas->get($imp['bolsa_id']);
                if (!$bolsa) {
                    throw ValidationException::withMessages([
                        'imputaciones' => 'Una de las bolsas seleccionadas no es válida.',
                    ]);
                }

                $monto = round((float) $imp['importe_imputado'], 2);
                $disponibleMaximo = $albaran->disponibleParaBolsa($bolsa);
                if ($monto > $disponibleMaximo + 0.001) {
                    throw ValidationException::withMessages([
                        'imputaciones' => "El importe imputado en {$bolsa->numero} excede su disponible (máximo permitido para este albarán: " . number_format($disponibleMaximo, 2, ',', '.') . " €).",
                    ]);
                }
            }

            // Bloqueo y validación de pedidos implicados
            $imputacionesPedidos = $validated['imputaciones_pedidos'] ?? [];
            $nuevosPedidoIds = array_column($imputacionesPedidos, 'pedido_id');
            $antiguosPedidoIds = $albaran->pedidosClientes()->pluck('pedidos_clientes.id')->all();
            $todosPedidoIds = array_unique(array_merge($nuevosPedidoIds, $antiguosPedidoIds));

            $pedidos = $todosPedidoIds !== []
                ? PedidoCliente::whereIn('id', $todosPedidoIds)
                    ->where('proyecto_id', $proyectoId)
                    ->whereNull('deleted_at')
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id')
                : collect();

            foreach ($imputacionesPedidos as $imp) {
                $pedido = $pedidos->get($imp['pedido_id']);
                if (!$pedido) {
                    throw ValidationException::withMessages([
                        'imputaciones_pedidos' => 'Uno de los pedidos seleccionados no es válido.',
                    ]);
                }

                $monto = round((float) $imp['importe_imputado'], 2);
                if (!$pedido->esPartidaAbierta()) {
                    $disponibleMaximo = $pedido->pendienteFacturar($albaran->id);
                    if ($monto > $disponibleMaximo + 0.001) {
                        throw ValidationException::withMessages([
                            'imputaciones_pedidos' => "El importe imputado en el pedido {$pedido->numero_pedido} excede su disponible (máximo permitido para este albarán: " . number_format($disponibleMaximo, 2, ',', '.') . " €).",
                        ]);
                    }
                }
            }

            // Gestión del PDF en disco privado
            if ($request->hasFile('archivo_pdf')) {
                if ($albaran->archivo_pdf && Storage::disk('local')->exists($albaran->archivo_pdf)) {
                    Storage::disk('local')->delete($albaran->archivo_pdf);
                }
                $albaran->archivo_pdf = $request->file('archivo_pdf')->store('albaranes', 'local');
            }

            $fechaHora = Carbon::parse($validated['fecha'])
                ->setTimeFrom(Carbon::parse($albaran->fecha ?? now()))
                ->toDateTimeString();

            $pedidoClienteTexto = trim((string) ($validated['pedido_cliente'] ?? ''));
            if ($pedidoClienteTexto === '' && $nuevosPedidoIds !== []) {
                $pedidoClienteTexto = collect($nuevosPedidoIds)
                    ->map(fn ($id) => $pedidos->get($id)?->numero_pedido)
                    ->filter()
                    ->implode(', ');
            }

            $listaArticulos = $this->parseListaArticulos($validated['lista_articulos'] ?? null);

            $albaran->update([
                'cliente_id' => $validated['cliente_id'],
                'fecha' => $fechaHora,
                'pedido_cliente' => $pedidoClienteTexto !== '' ? $pedidoClienteTexto : null,
                'ot' => $validated['ot'] ?? null,
                'titulo' => $validated['titulo'] ?? null,
                'descripcion' => $validated['descripcion'] ?? null,
                'lista_articulos' => $listaArticulos,
                'total' => round((float) $validated['importe_total'], 2),
                'estado' => $validated['estado'] ?? $albaran->estado,
            ]);

            $oldImputaciones = $albaran->imputacionesBolsas()->with('bolsa')->get();
            $oldMap = $oldImputaciones->mapWithKeys(fn ($i) => [(int) $i->bolsa_id => round((float) $i->importe_imputado, 2)])->all();

            $oldPedidos = $albaran->pedidosClientes()->get();
            $oldPedidosMap = $oldPedidos->mapWithKeys(fn ($p) => [(int) $p->id => round((float) ($p->pivot->importe_imputado ?? 0), 2)])->all();

            // Reemplazo limpio de imputaciones a bolsas
            $albaran->imputacionesBolsas()->delete();
            foreach ($imputaciones as $index => $imp) {
                $albaran->imputacionesBolsas()->create([
                    'bolsa_id' => $imp['bolsa_id'],
                    'importe_imputado' => round((float) $imp['importe_imputado'], 2),
                    'orden' => (int) ($imp['orden'] ?? $index),
                ]);
            }

            // Reemplazo limpio de imputaciones a pedidos
            $pivotPedidos = [];
            foreach ($imputacionesPedidos as $imp) {
                $pivotPedidos[(int) $imp['pedido_id']] = [
                    'importe_imputado' => round((float) $imp['importe_imputado'], 2),
                ];
            }
            $albaran->pedidosClientes()->sync($pivotPedidos);
            if ($pedidos->isNotEmpty()) {
                $this->syncEstadoPedidos($pedidos->all());
            }

            $newMap = collect($imputaciones)->mapWithKeys(fn ($i) => [(int) $i['bolsa_id'] => round((float) $i['importe_imputado'], 2)])->all();
            $newPedidosMap = collect($imputacionesPedidos)->mapWithKeys(fn ($i) => [(int) $i['pedido_id'] => round((float) $i['importe_imputado'], 2)])->all();

            if ($oldMap !== $newMap || $oldPedidosMap !== $newPedidosMap) {
                $oldProps = [];
                $newProps = [];

                if ($oldMap !== $newMap) {
                    $oldProps['imputaciones_bolsas'] = $oldImputaciones->map(fn ($i) => [
                        'bolsa_id' => (int) $i->bolsa_id,
                        'bolsa_nombre' => $i->bolsa?->numero ?: ('Bolsa #' . $i->bolsa_id),
                        'tipo_bolsa' => $i->bolsa?->tipo_bolsa ?: 'GENERAL',
                        'importe_imputado' => round((float) $i->importe_imputado, 2),
                    ])->values()->all();

                    $newProps['imputaciones_bolsas'] = collect($imputaciones)->map(function ($imp) use ($bolsas) {
                        $b = $bolsas->get($imp['bolsa_id']);
                        return [
                            'bolsa_id' => (int) $imp['bolsa_id'],
                            'bolsa_nombre' => $b?->numero ?: ('Bolsa #' . $imp['bolsa_id']),
                            'tipo_bolsa' => $b?->tipo_bolsa ?: 'GENERAL',
                            'importe_imputado' => round((float) $imp['importe_imputado'], 2),
                        ];
                    })->values()->all();
                }

                if ($oldPedidosMap !== $newPedidosMap) {
                    $oldProps['imputaciones_pedidos'] = $oldPedidos->map(fn ($p) => [
                        'pedido_id' => (int) $p->id,
                        'pedido_nombre' => $p->numero_pedido ?: ('Pedido #' . $p->id),
                        'importe_imputado' => round((float) ($p->pivot->importe_imputado ?? 0), 2),
                    ])->values()->all();

                    $newProps['imputaciones_pedidos'] = collect($imputacionesPedidos)->map(function ($imp) use ($pedidos) {
                        $p = $pedidos->get($imp['pedido_id']);
                        return [
                            'pedido_id' => (int) $imp['pedido_id'],
                            'pedido_nombre' => $p?->numero_pedido ?: ('Pedido #' . $imp['pedido_id']),
                            'importe_imputado' => round((float) $imp['importe_imputado'], 2),
                        ];
                    })->values()->all();
                }

                activity()
                    ->performedOn($albaran)
                    ->causedBy(auth()->user())
                    ->event('albaran_actualizado')
                    ->withProperties([
                        'attributes' => $newProps,
                        'old' => $oldProps,
                        'ip' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                    ])
                    ->log('Reparto de imputaciones modificado');
            }

            if (!$request->hasFile('archivo_pdf')) {
                $sinValorarPath = 'albaranes/albaran-' . $albaran->id . '-sin-valorar.pdf';
                if (Storage::disk('local')->exists($sinValorarPath)) {
                    Storage::disk('local')->delete($sinValorarPath);
                }
                if (!$albaran->archivo_pdf || str_ends_with((string) $albaran->archivo_pdf, 'albaran-' . $albaran->id . '.pdf')) {
                    $generatedPath = $this->generateAndSavePdf($albaran, true);
                    $albaran->forceFill(['archivo_pdf' => $generatedPath])->save();
                }
            }
        });

        return redirect()->route('albaranes.show', $albaran)->with('success', 'Albarán actualizado correctamente.');
    }

    public function updateEstado(Request $request, AlbaranCliente $albaran)
    {
        $this->authorize('albaranes.manage');

        $proyectoId = $this->resolveActiveProyectoId($request);
        if ((int) $albaran->proyecto_id !== $proyectoId) {
            abort(404);
        }

        $nuevoEstado = (string) $request->input('estado');
        if (!in_array($nuevoEstado, ['pendiente', 'comprometido', 'facturado'], true)) {
            return redirect()->back()->with('error', 'Estado no válido.');
        }

        $albaran->update(['estado' => $nuevoEstado]);

        $pedidosAfectados = $albaran->pedidosClientes()->get();
        if ($pedidosAfectados->isNotEmpty()) {
            $this->syncEstadoPedidos($pedidosAfectados->all());
        }

        return redirect()->back()->with('success', 'Estado del albarán actualizado a ' . mb_strtoupper($nuevoEstado) . '.');
    }

    public function desvincular(Request $request, AlbaranCliente $albaran)
    {
        $this->authorize('albaranes.manage');

        $proyectoId = $this->resolveActiveProyectoId($request);
        if ((int) $albaran->proyecto_id !== $proyectoId) {
            abort(404);
        }

        $pedidoIdEspecifico = (int) $request->input('pedido_id', 0);

        DB::transaction(function () use ($albaran, $proyectoId, $pedidoIdEspecifico) {
            if ($pedidoIdEspecifico > 0) {
                $pedido = PedidoCliente::where('proyecto_id', $proyectoId)->findOrFail($pedidoIdEspecifico);

                $pivotRow = $albaran->pedidosClientes()->where('pedido_cliente_id', $pedido->id)->first();
                $monto = $pivotRow
                    ? (float) ($pivotRow->pivot->importe_imputado ?? $albaran->total)
                    : (float) $albaran->total;

                $albaran->pedidosClientes()->detach($pedido->id);

                if (trim((string) $albaran->pedido_cliente) === trim((string) $pedido->numero_pedido)) {
                    $albaran->forceFill(['pedido_cliente' => null])->save();
                }

                if ((int) $pedido->albaran_id === (int) $albaran->id) {
                    $pedido->forceFill(['albaran_id' => null])->save();
                }

                activity()
                    ->performedOn($pedido)
                    ->causedBy(auth()->user())
                    ->event('albaran_desvinculado')
                    ->withProperties([
                        'custom_message' => "Albarán {$albaran->numero} desvinculado: liberados " . number_format($monto, 2, ',', '.') . " €",
                        'ip' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                    ])
                    ->log('Albarán desvinculado del pedido');

                activity()
                    ->performedOn($albaran)
                    ->causedBy(auth()->user())
                    ->event('albaran_desvinculado')
                    ->withProperties([
                        'custom_message' => "Desvinculado del pedido {$pedido->numero_pedido}",
                        'ip' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                    ])
                    ->log('Albarán desvinculado de pedido');

                $this->syncEstadoPedidos([$pedido]);
                return;
            }

            $pedidosPrevios = $albaran->pedidosClientes()->get();
            $albaran->pedidosClientes()->detach();
            $albaran->forceFill(['pedido_cliente' => null])->save();

            if ($pedidosPrevios->isNotEmpty()) {
                $this->syncEstadoPedidos($pedidosPrevios->all());
            }
        });

        return redirect()->back()->with('success', 'Albarán desvinculado del pedido correctamente y saldo liberado.');
    }

    public function destroy(AlbaranCliente $albaran)
    {
        $this->authorize('albaranes.delete');

        $proyectoId = $this->resolveActiveProyectoId(request());
        if ((int) $albaran->proyecto_id !== $proyectoId) {
            abort(404);
        }

        // Regla obligatoria: limpiar imputaciones en BD dentro de DB::transaction al hacer soft-delete
        DB::transaction(function () use ($albaran) {
            $imputacionesPrevias = $albaran->imputacionesBolsas()->with('bolsa')->get();
            foreach ($imputacionesPrevias as $imp) {
                if ($imp->bolsa) {
                    activity()
                        ->performedOn($imp->bolsa)
                        ->causedBy(auth()->user())
                        ->event('albaran_desvinculado')
                        ->withProperties([
                            'custom_message' => "Albarán {$albaran->numero} eliminado: liberados " . number_format((float) $imp->importe_imputado, 2, ',', '.') . " €",
                            'ip' => request()->ip(),
                            'user_agent' => request()->userAgent(),
                        ])
                        ->log('Imputación liberada por eliminación de albarán');
                }
            }

            $pedidosPrevios = $albaran->pedidosClientes()->get();
            foreach ($pedidosPrevios as $pedido) {
                $impMonto = (float) ($pedido->pivot->importe_imputado ?? $albaran->total);
                activity()
                    ->performedOn($pedido)
                    ->causedBy(auth()->user())
                    ->event('albaran_desvinculado')
                    ->withProperties([
                        'custom_message' => "Albarán {$albaran->numero} eliminado: liberados " . number_format($impMonto, 2, ',', '.') . " €",
                        'ip' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                    ])
                    ->log('Imputación liberada por eliminación de albarán');
            }

            $albaran->imputacionesBolsas()->delete();
            $albaran->pedidosClientes()->detach();
            $albaran->delete();

            if ($pedidosPrevios->isNotEmpty()) {
                $this->syncEstadoPedidos($pedidosPrevios->all());
            }
        });

        return redirect()->route('albaranes.index')->with('success', 'Albarán eliminado correctamente y saldo liberado en bolsas y pedidos.');
    }

    /**
     * Recalcula el estado de los pedidos vinculados según su importe facturado/consumido.
     *
     * @param iterable<PedidoCliente> $pedidos
     */
    private function syncEstadoPedidos(iterable $pedidos): void
    {
        foreach ($pedidos as $pedido) {
            if (!$pedido instanceof PedidoCliente) {
                continue;
            }
            $pedido->refresh();
            $total = round((float) ($pedido->total ?? 0), 2);
            $consumido = $pedido->importeConsumido();
            $facturado = $pedido->importeFacturado();

            if ($consumido <= 0.001) {
                $estado = 'pendiente';
            } elseif ($total > 0 && $facturado >= $total - 0.01) {
                $estado = 'facturado';
            } elseif ($facturado > 0.001) {
                $estado = 'facturado_parcial';
            } elseif ($pedido->albaranesEfectivos()->contains(fn ($a) => $a->estado === 'comprometido')) {
                $estado = 'comprometido';
            } else {
                $estado = 'pendiente';
            }

            if ($pedido->estado !== $estado) {
                $pedido->forceFill(['estado' => $estado])->save();
            }
        }
    }

    public function preview(Request $request, AlbaranCliente $albaran)
    {
        $this->authorize('albaranes.view');

        $proyectoId = $this->resolveActiveProyectoId($request);
        if ((int) $albaran->proyecto_id !== $proyectoId) {
            abort(404);
        }

        $valorado = $request->boolean('valorado', true);

        return view('albaranes.preview', [
            'albaran' => $albaran,
            'valorado' => $valorado,
            'pdfUrl' => route('albaranes.pdf.file', ['albaran' => $albaran->id, 'valorado' => $valorado ? 1 : 0]),
            'downloadUrl' => route('albaranes.pdf.download', ['albaran' => $albaran->id, 'valorado' => $valorado ? 1 : 0]),
        ]);
    }

    public function streamPdf(Request $request, AlbaranCliente $albaran)
    {
        $this->authorize('albaranes.view');

        $proyectoId = $this->resolveActiveProyectoId($request);
        if ((int) $albaran->proyecto_id !== $proyectoId) {
            abort(404);
        }

        $valorado = $request->boolean('valorado', true);
        [$disk, $path] = $this->resolveOrGeneratePdf($albaran, $valorado);
        $suffix = $valorado ? '' : '_sin_valorar';
        $filename = 'Albaran_' . ($albaran->numero ?: $albaran->id) . $suffix . '.pdf';

        return response()->file($disk->path($path), [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
        ]);
    }

    public function downloadPdf(Request $request, AlbaranCliente $albaran)
    {
        $this->authorize('albaranes.download');

        $proyectoId = $this->resolveActiveProyectoId($request);
        if ((int) $albaran->proyecto_id !== $proyectoId) {
            abort(404);
        }

        $valorado = $request->boolean('valorado', true);
        [$disk, $path] = $this->resolveOrGeneratePdf($albaran, $valorado);
        $suffix = $valorado ? '' : '_sin_valorar';
        $filename = 'Albaran_' . ($albaran->numero ?: $albaran->id) . $suffix . '.pdf';

        return response()->download($disk->path($path), $filename, [
            'Content-Type' => 'application/pdf',
        ]);
    }

    private function resolveOrGeneratePdf(AlbaranCliente $albaran, bool $valorado = true): array
    {
        if (!$valorado) {
            $generatedPath = $this->generateAndSavePdf($albaran, false);
            return [Storage::disk('local'), $generatedPath];
        }

        $path = $albaran->archivo_pdf;

        if ($path) {
            if (Storage::disk('local')->exists($path)) {
                return [Storage::disk('local'), $path];
            }
            if (Storage::disk('public')->exists($path)) {
                return [Storage::disk('public'), $path];
            }
        }

        $generatedPath = $this->generateAndSavePdf($albaran, true);
        $albaran->forceFill(['archivo_pdf' => $generatedPath])->save();

        return [Storage::disk('local'), $generatedPath];
    }

    private function generateAndSavePdf(AlbaranCliente $albaran, bool $valorado = true): string
    {
        $albaran->load(['cliente', 'imputacionesBolsas.bolsa.presupuesto', 'pedidosClientes']);
        $pdfPath = $valorado
            ? 'albaranes/albaran-' . $albaran->id . '.pdf'
            : 'albaranes/albaran-' . $albaran->id . '-sin-valorar.pdf';

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('albaranes.pdf', [
                'albaran' => $albaran,
                'valorado' => $valorado,
            ]);
            Storage::disk('local')->put($pdfPath, $pdf->output());
        } elseif (class_exists(\Dompdf\Dompdf::class)) {
            $html = view('albaranes.pdf', ['albaran' => $albaran, 'valorado' => $valorado])->render();
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->loadHtml($html);
            $dompdf->render();
            Storage::disk('local')->put($pdfPath, $dompdf->output());
        }

        return $pdfPath;
    }

    // --- CORRELATIVO HELPERS ---

    public function editCorrelativo(Request $request)
    {
        $this->authorize('albaranes.manage');
        $proyectoId = $this->resolveActiveProyectoId($request);

        $formatoActual = $this->getCorrelativoFormato($proyectoId, 'albaranes_formato_correlativo', fn () => 'A0000-' . now()->format('y'));
        $statsFormato = $this->correlativoStatsForPrefix($proyectoId, $formatoActual);
        $overrideRaw = DB::table('contadores')
            ->where('proyecto_id', $proyectoId)
            ->where('clave', 'albaranes_next_correlativo')
            ->value('valor');
        $override = $overrideRaw !== null ? (int) $overrideRaw : null;
        $suggested = $override !== null && $override > 0 ? $override : ($statsFormato['max'] + 1);
        $ejemplo = $this->formatCorrelativoNumero($formatoActual, $suggested);

        return view('albaranes.correlativo', [
            'formatoActual' => $formatoActual,
            'max' => $statsFormato['max'],
            'generadosConFormatoActual' => $statsFormato['count'],
            'ultimosConFormato' => $statsFormato['ultimos'],
            'override' => $override,
            'suggested' => $suggested,
            'ejemplo' => $ejemplo,
        ]);
    }

    public function updateCorrelativo(Request $request)
    {
        $this->authorize('albaranes.manage');
        $proyectoId = $this->resolveActiveProyectoId($request);

        $validated = $request->validate([
            'formato' => 'required|string|max:60',
            'next' => 'required|integer|min:1',
        ]);

        $formato = trim((string) $validated['formato']);
        $next = (int) $validated['next'];
        $max = $this->maxCorrelativoForPrefix($proyectoId, $formato);

        if ($next <= $max) {
            return back()->withInput()->withErrors([
                'next' => 'El número debe ser mayor que el máximo correlativo existente (' . $max . ').',
            ]);
        }

        $this->setCorrelativoFormato($proyectoId, $formato, 'albaranes_formato_correlativo');
        $this->setContadorValue($proyectoId, 'albaranes_next_correlativo', $next);

        return redirect()->route('albaranes.index')->with('success', 'Correlativo de albaranes actualizado. Siguiente número: ' . $this->formatCorrelativoNumero($formato, $next));
    }

    private function resolveNextAlbaranNumber(int $proyectoId): array
    {
        $formato = $this->getCorrelativoFormato($proyectoId, 'albaranes_formato_correlativo', fn () => 'A0000-' . now()->format('y'));
        $nextIndex = $this->getContadorValue($proyectoId, 'albaranes_next_correlativo');

        if ($nextIndex <= 0) {
            $nextIndex = $this->maxCorrelativoForPrefix($proyectoId, $formato) + 1;
            $this->setContadorValue($proyectoId, 'albaranes_next_correlativo', $nextIndex);
            $this->setCorrelativoFormato($proyectoId, $formato, 'albaranes_formato_correlativo');
        }

        return [
            'formato' => $formato,
            'correlativo' => $nextIndex,
            'numero' => $this->formatCorrelativoNumero($formato, $nextIndex),
        ];
    }

    private function getCorrelativoFormato(int $proyectoId, string $claveBase, callable $fallback): string
    {
        $storedKey = DB::table('contadores')
            ->where('proyecto_id', $proyectoId)
            ->where('clave', 'like', $claveBase . ':%')
            ->orderByDesc('id')
            ->value('clave');

        $formato = '';
        if (is_string($storedKey) && str_starts_with($storedKey, $claveBase . ':')) {
            $formato = substr($storedKey, strlen($claveBase) + 1);
        }

        if ($formato === '') {
            $formato = (string) $fallback();
            $this->setCorrelativoFormato($proyectoId, $formato, $claveBase);
        }

        return $formato;
    }

    private function setCorrelativoFormato(int $proyectoId, string $formato, string $claveBase): void
    {
        $clave = $claveBase . ':' . $formato;

        DB::table('contadores')
            ->where('proyecto_id', $proyectoId)
            ->where('clave', 'like', $claveBase . ':%')
            ->where('clave', '!=', $clave)
            ->delete();

        if (!DB::table('contadores')->where('proyecto_id', $proyectoId)->where('clave', $clave)->exists()) {
            DB::table('contadores')->insert(['proyecto_id' => $proyectoId, 'clave' => $clave, 'valor' => 1]);
        }
    }

    private function getContadorValue(int $proyectoId, string $clave): int
    {
        return (int) DB::table('contadores')
            ->where('proyecto_id', $proyectoId)
            ->where('clave', $clave)
            ->value('valor');
    }

    private function setContadorValue(int $proyectoId, string $clave, int $valor): void
    {
        $exists = DB::table('contadores')->where('proyecto_id', $proyectoId)->where('clave', $clave)->exists();

        if ($exists) {
            DB::table('contadores')->where('proyecto_id', $proyectoId)->where('clave', $clave)->update(['valor' => $valor]);
            return;
        }

        DB::table('contadores')->insert(['proyecto_id' => $proyectoId, 'clave' => $clave, 'valor' => $valor]);
    }

    private function maxCorrelativoForPrefix(int $proyectoId, string $formato): int
    {
        return $this->correlativoStatsForPrefix($proyectoId, $formato)['max'];
    }

    private function correlativoStatsForPrefix(int $proyectoId, string $formato): array
    {
        $regex = $this->correlativoPattern($formato);
        $likePattern = str_contains($formato, '0000')
            ? str_replace('0000', '%', $formato)
            : $formato . '%';

        $max = 0;
        $count = 0;

        $numeros = AlbaranCliente::query()->where('proyecto_id', $proyectoId)->where('numero', 'like', $likePattern)->pluck('numero');

        foreach ($numeros as $numero) {
            if (is_string($numero) && preg_match($regex, $numero, $match) === 1) {
                $count++;
                $max = max($max, (int) $match[1]);
            }
        }

        $ultimos = AlbaranCliente::query()
            ->where('proyecto_id', $proyectoId)
            ->where('numero', 'like', $likePattern)
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->get(['id', 'numero', 'fecha'])
            ->filter(fn (AlbaranCliente $albaran) => is_string($albaran->numero) && preg_match($regex, $albaran->numero) === 1)
            ->take(5);

        return ['max' => $max, 'count' => $count, 'ultimos' => $ultimos];
    }

    private function formatCorrelativoNumero(string $formato, int $correlativo): string
    {
        $padded = str_pad((string) max(0, $correlativo), 4, '0', STR_PAD_LEFT);
        return str_contains($formato, '0000')
            ? str_replace('0000', $padded, $formato)
            : $formato . $padded;
    }

    private function extractCorrelativoFromNumero(string $formato, string $numero): ?int
    {
        $pattern = $this->correlativoPattern($formato);
        if (preg_match($pattern, $numero, $match) !== 1) return null;
        return (int) $match[1];
    }

    private function correlativoPattern(string $formato): string
    {
        if (str_contains($formato, '0000')) {
            [$prefijo, $sufijo] = explode('0000', $formato, 2);
            return '/^' . preg_quote($prefijo, '/') . '(\d{4,})' . preg_quote($sufijo, '/') . '$/';
        }

        return '/^' . preg_quote($formato, '/') . '(\d+)$/';
    }

    private function parseListaArticulos(?string $raw): array
    {
        if (!is_string($raw) || trim($raw) === '') {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (!is_array($decoded)) {
            return [];
        }

        return collect($decoded)
            ->filter(fn ($line) => is_array($line))
            ->map(function (array $line) {
                $desc = trim((string) ($line['descripcion'] ?? ($line['articulo'] ?? '')));
                $medida = trim((string) ($line['medida'] ?? ($line['unidad'] ?? 'ud')));
                $cantidad = max(0.0, round((float) ($line['cantidad'] ?? 0), 2));
                $precioUnitario = max(0.0, round((float) ($line['precio_unitario'] ?? ($line['precio'] ?? 0)), 2));
                $margen = max(0.0, min(1000.0, round((float) ($line['margen'] ?? 0), 2)));
                $precioConMargen = round($precioUnitario * (1 + ($margen / 100)), 2);
                $total = isset($line['total'])
                    ? max(0.0, round((float) $line['total'], 2))
                    : round($cantidad * $precioConMargen, 2);

                if ($desc === '' && $total <= 0 && $cantidad <= 0) {
                    return null;
                }

                return [
                    'articulo' => $desc,
                    'descripcion' => $desc,
                    'medida' => $medida !== '' ? $medida : 'ud',
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                    'margen' => $margen,
                    'precio_con_margen' => $precioConMargen,
                    'total' => $total,
                    'origen_type' => isset($line['origen_type']) ? (string) $line['origen_type'] : null,
                    'origen_id' => isset($line['origen_id']) ? (int) $line['origen_id'] : null,
                    'origen_label' => isset($line['origen_label']) ? (string) $line['origen_label'] : null,
                ];
            })
            ->filter()
            ->values()
            ->all();
    }
}
