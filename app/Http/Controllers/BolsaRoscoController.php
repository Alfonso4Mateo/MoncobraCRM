<?php

namespace App\Http\Controllers;

use App\Http\Requests\Bolsa\StoreBolsaRequest;
use App\Http\Requests\Bolsa\UpdateBolsaRequest;
use App\Models\Bolsa;
use App\Models\Cliente;
use App\Models\Presupuesto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BolsaRoscoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $this->authorize('pedidos.view');

        $proyectoId = $this->resolveActiveProyectoId($request);
        $buscar = trim((string) $request->query('buscar', ''));

        $bolsasQuery = Bolsa::query()
            ->with(['cliente', 'presupuesto', 'imputaciones.albaran'])
            ->where('proyecto_id', $proyectoId);

        if ($buscar !== '') {
            $like = '%' . $buscar . '%';
            $buscarNormalizado = str_replace(['.', ','], ['', '.'], $buscar);
            $buscarSimple = str_replace(',', '.', $buscar);

            $bolsasQuery->where(function ($query) use ($like, $buscar, $buscarNormalizado, $buscarSimple) {
                $query->where('numero', 'like', $like)
                    ->orWhere('tipo_bolsa', 'like', $like)
                    ->orWhere('fecha', 'like', $like)
                    ->orWhereHas('cliente', function ($qCliente) use ($like) {
                        $qCliente->where('empresa_nombre', 'like', $like);
                    })
                    ->orWhereHas('presupuesto', function ($qPres) use ($like) {
                        $qPres->where('numero', 'like', $like)
                            ->orWhere('titulo', 'like', $like);
                    });

                if (is_numeric($buscarSimple)) {
                    $query->orWhere('total', '=', (float) $buscarSimple);
                } elseif (is_numeric($buscarNormalizado)) {
                    $query->orWhere('total', '=', (float) $buscarNormalizado);
                }
            });
        }

        $bolsas = $bolsasQuery
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('bolsas.index', [
            'bolsas' => $bolsas,
            'buscar' => $buscar,
            'titulo' => 'Bolsas de Clientes',
            'breadcrumb' => 'Gestión de Bolsas',
        ]);
    }

    public function create(Request $request)
    {
        $this->authorize('pedidos.manage');

        $proyectoId = $this->resolveActiveProyectoId($request);

        $clientes = Cliente::query()
            ->where('proyecto_id', $proyectoId)
            ->orderBy('empresa_nombre')
            ->get(['id', 'empresa_nombre']);

        $presupuestoPreseleccionado = null;
        $clientePreseleccionadoId = (int) $request->query('cliente_id', 0);
        $presupuestoIdParam = (int) $request->query('presupuesto_id', 0);

        if ($presupuestoIdParam > 0) {
            $presupuestoPreseleccionado = Presupuesto::where('id', $presupuestoIdParam)
                ->where('proyecto_id', $proyectoId)
                ->first();

            if ($presupuestoPreseleccionado) {
                $clientePreseleccionadoId = (int) $presupuestoPreseleccionado->cliente_id;
            }
        }

        $presupuestos = [];
        if ($clientePreseleccionadoId > 0) {
            $presupuestos = Presupuesto::where('cliente_id', $clientePreseleccionadoId)
                ->where('proyecto_id', $proyectoId)
                ->whereNotIn('estado', ['rechazado', 'anulado'])
                ->orderByDesc('fecha')
                ->get(['id', 'numero', 'titulo', 'total', 'estado']);
        }

        return view('bolsas.create', [
            'clientes' => $clientes,
            'presupuestos' => $presupuestos,
            'clientePreseleccionadoId' => $clientePreseleccionadoId,
            'presupuestoPreseleccionado' => $presupuestoPreseleccionado,
            'tipoBolsaDefault' => (string) date('Y'),
            'titulo' => 'Nueva Bolsa',
            'breadcrumb' => 'Crear Bolsa',
        ]);
    }

    public function store(StoreBolsaRequest $request)
    {
        $proyectoId = $this->resolveActiveProyectoId($request);
        $validated = $request->validated();

        $bolsa = Bolsa::create([
            'id_cliente' => $validated['id_cliente'],
            'proyecto_id' => $proyectoId,
            'presupuesto_id' => $validated['presupuesto_id'],
            'numero' => $validated['numero'] ?? null,
            'tipo_bolsa' => mb_strtoupper(trim((string) ($validated['tipo_bolsa'] ?? '')), 'UTF-8') ?: (string) date('Y'),
            'total' => round((float) $validated['total'], 2),
            'fecha' => $validated['fecha'] ?? now()->toDateString(),
        ]);

        return redirect()->route('bolsas.show', $bolsa)->with('success', 'Bolsa creada correctamente.');
    }

    public function show(Bolsa $bolsa)
    {
        $this->authorize('pedidos.view');

        $proyectoId = $this->resolveActiveProyectoId(request());
        if ((int) $bolsa->proyecto_id !== $proyectoId) {
            abort(404);
        }

        $bolsa->loadMissing([
            'cliente',
            'presupuesto',
            'imputaciones.albaran' => function ($query) {
                $query->whereNull('deleted_at')->orderByDesc('fecha');
            },
        ]);

        $activities = \Spatie\Activitylog\Models\Activity::with('causer')
            ->forSubject($bolsa)
            ->latest()
            ->limit(20)
            ->get();

        return view('bolsas.show', [
            'bolsa' => $bolsa,
            'activities' => $activities,
            'titulo' => 'Bolsa ' . ($bolsa->numero ?: '#' . $bolsa->id),
            'breadcrumb' => 'Detalle de Bolsa',
        ]);
    }

    public function edit(Bolsa $bolsa)
    {
        $this->authorize('pedidos.manage');

        $proyectoId = $this->resolveActiveProyectoId(request());
        if ((int) $bolsa->proyecto_id !== $proyectoId) {
            abort(404);
        }

        $clientes = Cliente::query()
            ->where('proyecto_id', $proyectoId)
            ->orderBy('empresa_nombre')
            ->get(['id', 'empresa_nombre']);

        $presupuestos = Presupuesto::where('cliente_id', $bolsa->id_cliente)
            ->where('proyecto_id', $proyectoId)
            ->whereNotIn('estado', ['rechazado', 'anulado'])
            ->orderByDesc('fecha')
            ->get(['id', 'numero', 'titulo', 'total', 'estado']);

        return view('bolsas.edit', [
            'bolsa' => $bolsa,
            'clientes' => $clientes,
            'presupuestos' => $presupuestos,
            'titulo' => 'Editar Bolsa',
            'breadcrumb' => 'Editar Bolsa',
        ]);
    }

    public function update(UpdateBolsaRequest $request, Bolsa $bolsa)
    {
        $proyectoId = $this->resolveActiveProyectoId($request);
        if ((int) $bolsa->proyecto_id !== $proyectoId) {
            abort(404);
        }

        $validated = $request->validated();

        $bolsa->update([
            'id_cliente' => $validated['id_cliente'],
            'presupuesto_id' => $validated['presupuesto_id'] ?? $bolsa->presupuesto_id,
            'numero' => $validated['numero'] ?? null,
            'tipo_bolsa' => mb_strtoupper(trim((string) ($validated['tipo_bolsa'] ?? '')), 'UTF-8') ?: (string) date('Y'),
            'total' => round((float) $validated['total'], 2),
            'fecha' => $validated['fecha'] ?? now()->toDateString(),
        ]);

        return redirect()->route('bolsas.show', $bolsa)->with('success', 'Bolsa actualizada correctamente.');
    }

    public function destroy(Bolsa $bolsa)
    {
        $this->authorize('pedidos.delete');

        $proyectoId = $this->resolveActiveProyectoId(request());
        if ((int) $bolsa->proyecto_id !== $proyectoId) {
            abort(404);
        }

        if ($bolsa->imputaciones()->exists()) {
            return redirect()->back()->with('error', 'No se puede eliminar la bolsa porque tiene albaranes imputados. Elimina o reasigna los albaranes primero.');
        }

        DB::transaction(function () use ($bolsa) {
            $bolsa->delete();
        });

        return redirect()->route('bolsas.index')->with('success', 'Bolsa eliminada correctamente.');
    }

    /**
     * Endpoint JSON para obtener los presupuestos válidos del cliente (no rechazados/anulados).
     */
    public function presupuestosCliente(Request $request, Cliente $cliente): JsonResponse
    {
        $this->authorize('pedidos.view');
        $proyectoId = $this->resolveActiveProyectoId($request);

        if ((int) $cliente->proyecto_id !== $proyectoId) {
            return response()->json(['presupuestos' => []]);
        }

        $presupuestos = Presupuesto::where('cliente_id', $cliente->id)
            ->where('proyecto_id', $proyectoId)
            ->whereNotIn('estado', ['rechazado', 'anulado'])
            ->orderByDesc('fecha')
            ->get(['id', 'numero', 'titulo', 'total', 'estado']);

        return response()->json(['presupuestos' => $presupuestos]);
    }

    /**
     * Endpoint JSON para obtener las bolsas de un cliente con saldo disponible para imputación.
     */
    public function bolsasClienteJson(Request $request, Cliente $cliente): JsonResponse
    {
        $this->authorize('albaranes.view');
        $proyectoId = $this->resolveActiveProyectoId($request);

        if ((int) $cliente->proyecto_id !== $proyectoId) {
            return response()->json(['bolsas' => []]);
        }

        $albaranId = (int) $request->query('albaran_id', 0);

        $bolsas = Bolsa::where('id_cliente', $cliente->id)
            ->where('proyecto_id', $proyectoId)
            ->with(['presupuesto:id,numero,titulo,lista_articulos'])
            ->orderByDesc('fecha')
            ->get(['id', 'numero', 'tipo_bolsa', 'total', 'fecha', 'presupuesto_id']);

        $resultado = $bolsas->map(function (Bolsa $bolsa) use ($albaranId) {
            $importePrevio = 0.0;
            if ($albaranId > 0) {
                $importePrevio = (float) ($bolsa->imputaciones()
                    ->where('albaran_id', $albaranId)
                    ->value('importe_imputado') ?? 0.0);
            }

            $disponibleActual = $bolsa->saldoDisponible();
            $disponibleEditable = round($disponibleActual + $importePrevio, 2);

            $rawLineas = is_array($bolsa->presupuesto?->lista_articulos) ? $bolsa->presupuesto->lista_articulos : [];
            $lineas = collect($rawLineas)
                ->filter(fn ($l) => is_array($l))
                ->map(function (array $l) {
                    $cant = round((float) ($l['cantidad'] ?? 1), 2);
                    $pu = round((float) ($l['precio_unitario'] ?? ($l['precio'] ?? 0)), 2);
                    $margen = round((float) ($l['margen'] ?? 0), 2);
                    $pConMargen = round($pu * (1 + ($margen / 100)), 2);
                    $total = isset($l['total']) ? round((float) $l['total'], 2) : round($cant * $pConMargen, 2);

                    return [
                        'descripcion' => trim((string) ($l['descripcion'] ?? ($l['articulo'] ?? ''))),
                        'medida' => trim((string) ($l['medida'] ?? ($l['unidad'] ?? 'ud'))),
                        'cantidad' => $cant,
                        'precio_unitario' => $pu,
                        'margen' => $margen,
                        'precio_con_margen' => $pConMargen,
                        'total' => $total,
                    ];
                })
                ->values()
                ->all();

            return [
                'id' => $bolsa->id,
                'numero' => $bolsa->numero ?: ('Bolsa #' . $bolsa->id),
                'tipo_bolsa' => $bolsa->tipo_bolsa,
                'total' => (float) $bolsa->total,
                'es_abierta' => false,
                'disponible' => $disponibleActual,
                'disponible_num' => $disponibleActual,
                'importe_previo' => $importePrevio,
                'disponible_editable' => $disponibleEditable,
                'disponible_editable_num' => $disponibleEditable,
                'presupuesto_numero' => $bolsa->presupuesto?->numero,
                'lista_articulos' => $lineas,
            ];
        });

        return response()->json(['bolsas' => $resultado]);
    }
}
