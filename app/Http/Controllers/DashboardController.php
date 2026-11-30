<?php

namespace App\Http\Controllers;

use App\Models\AlbaranCliente;
use App\Models\Bolsa;
use App\Models\Cliente;
use App\Models\InventarioArticulo;
use App\Models\InventarioVariante;
use App\Models\PedidoCliente;
use App\Models\Personal;
use App\Models\Presupuesto;
use App\Models\Proyecto;
use App\Services\DashboardChartBuilder;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request): View
    {
        $today = now();
        $user = $request->user();
        $proyectoId = $this->resolveOrInitActiveProyectoId($request);

        // Si un usuario normal no tiene ningún proyecto asignado (proyectoId === 0),
        // evitamos mostrar métricas globales de otras sedes.
        $allowGlobal = $user->role === 'superadmin';
        $metrics = $this->collectDashboardMetrics($today, $proyectoId, $allowGlobal);
        $dashboardPanels = $this->buildDashboardPanels($metrics, $user);

        $dashboardPanels = $this->applyPanelOrder(
            $dashboardPanels,
            $user->dashboard_panel_order
        );

        $proyectoActivo = $proyectoId > 0 ? Proyecto::query()->find($proyectoId) : null;
        $canViewCharts = $this->canViewCharts($user);
        $canManageCharts = $this->canManageCharts($user);
        $chartBuilder = new DashboardChartBuilder();
        $chartCatalog = $canManageCharts ? $chartBuilder->catalogForUser($user) : [];
        $chartPayload = $canViewCharts
            ? $this->collectChartData($today, $proyectoId, $allowGlobal, $metrics, $user, $chartBuilder)
            : ['charts' => []];
        $chartPreferences = $canViewCharts
            ? $this->resolveChartPreferences($user, array_keys($chartPayload['charts']))
            : ['show_section' => false, 'visible_charts' => []];

        return view('dashboard', [
            'dashboardPanels' => $dashboardPanels,
            'metrics' => $metrics,
            'proyectoActivo' => $proyectoActivo,
            'sinProyectoAsignado' => $proyectoId <= 0 && !$allowGlobal,
            'canViewCharts' => $canViewCharts,
            'canManageCharts' => $canManageCharts,
            'chartPayload' => $chartPayload,
            'chartPreferences' => $chartPreferences,
            'chartCatalog' => $chartCatalog,
            'dashboardVersion' => '3.2.0',
        ]);
    }

    private function canViewCharts($user): bool
    {
        if (!$user) {
            return false;
        }
        if (in_array($user->role, ['admin', 'superadmin'], true)) {
            return true;
        }
        return $user->permissions()->whereIn('name', ['graficas.view', 'graficas.manage'])->exists();
    }

    private function canManageCharts($user): bool
    {
        if (!$user) {
            return false;
        }
        if (in_array($user->role, ['admin', 'superadmin'], true)) {
            return true;
        }
        return $user->permissions()->where('name', 'graficas.manage')->exists();
    }

    private function defaultChartDefs(): array
    {
        return [
            [
                'id' => 'albaranes_estado_6m',
                'title' => 'Albaranes · Evolución mensual por estado (€)',
                'source' => 'albaranes',
                'metric' => 'sum_total',
                'group' => 'estado_month',
                'type' => 'bar',
                'range' => '6m',
                'is_custom' => false,
            ],
            [
                'id' => 'presupuestos_estado_6m',
                'title' => 'Presupuestos · Evolución mensual por estado (€)',
                'source' => 'presupuestos',
                'metric' => 'sum_total',
                'group' => 'estado_month',
                'type' => 'bar',
                'range' => '6m',
                'is_custom' => false,
            ],
            [
                'id' => 'inventario_salud_6m',
                'title' => 'Inventario · Óptimo vs Reposición vs Crítico',
                'source' => 'inventario',
                'metric' => 'count',
                'group' => 'salud_month',
                'type' => 'bar',
                'range' => '6m',
                'is_custom' => false,
            ],
            [
                'id' => 'cursos_vigencia',
                'title' => 'Formación · Vigencia y caducidad de cursos',
                'source' => 'cursos',
                'metric' => 'count',
                'group' => 'vigencia',
                'type' => 'donut',
                'range' => 'all',
                'is_custom' => false,
            ],
        ];
    }

    public function updateChartPreferences(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$this->canViewCharts($user)) {
            return response()->json(['message' => 'No tienes permiso para ver o configurar las gráficas.'], 403);
        }

        $validated = $request->validate([
            'show_section' => ['required', 'boolean'],
            'visible_charts' => ['present', 'array'],
            'visible_charts.*' => ['string', 'max:80'],
        ]);

        $customIds = collect($this->getCustomChartDefs($user->id))->pluck('id')->all();
        $defaultIds = collect($this->defaultChartDefs())->pluck('id')->all();
        $allowed = array_merge($defaultIds, $customIds);
        $visibleCharts = collect($validated['visible_charts'])
            ->filter(fn (string $id): bool => in_array($id, $allowed, true))
            ->values()
            ->all();

        $prefs = [
            'show_section' => (bool) $validated['show_section'],
            'visible_charts' => $visibleCharts,
        ];

        Cache::forever($this->chartPreferencesCacheKey($user->id), $prefs);

        return response()->json([
            'status' => 'ok',
            'preferences' => $prefs,
        ]);
    }

    public function storeCustomChart(Request $request): JsonResponse
    {
        $user = $request->user();
        if (!$this->canManageCharts($user)) {
            return response()->json(['message' => 'Solo los administradores pueden crear gráficas.'], 403);
        }

        $builder = new DashboardChartBuilder();
        $catalog = $builder->catalogForUser($user);

        $validated = $request->validate([
            'title' => ['required', 'string', 'min:2', 'max:80'],
            'source' => ['required', 'string', 'max:40'],
            'metric' => ['required', 'string', 'max:40'],
            'group' => ['required', 'string', 'max:40'],
            'type' => ['required', 'in:bar,area,donut'],
            'range' => ['nullable', 'in:3m,6m,12m,year,all'],
            'limit' => ['nullable', 'integer', 'in:0,5,8,12,20'],
        ]);

        $source = $validated['source'];
        if (
            !isset($catalog[$source]) ||
            !isset($catalog[$source]['metrics'][$validated['metric']]) ||
            !isset($catalog[$source]['groups'][$validated['group']])
        ) {
            return response()->json(['message' => 'Combinación de módulo, métrica o agrupación no permitida.'], 422);
        }

        $def = [
            'id' => 'custom_' . substr(md5($user->id . microtime(true) . random_int(1, 9999)), 0, 10),
            'title' => trim($validated['title']),
            'source' => $source,
            'metric' => $validated['metric'],
            'group' => $validated['group'],
            'type' => $validated['type'],
            'range' => $validated['range'] ?? '6m',
            'limit' => array_key_exists('limit', $validated) && $validated['limit'] !== null ? (int) $validated['limit'] : 8,
            'is_custom' => true,
        ];

        $customDefs = $this->getCustomChartDefs($user->id);
        $customDefs[] = $def;
        Cache::forever($this->customChartsCacheKey($user->id), $customDefs);

        $today = now();
        $proyectoId = $this->resolveOrInitActiveProyectoId($request);
        $allowGlobal = $user->role === 'superadmin';
        $metrics = $this->collectDashboardMetrics($today, $proyectoId, $allowGlobal);
        $builtChart = $builder->buildChart($def, $today, $proyectoId, $allowGlobal, $metrics, $user);

        $prefs = $this->resolveChartPreferences($user, array_merge(
            collect($this->defaultChartDefs())->pluck('id')->all(),
            collect($customDefs)->pluck('id')->all()
        ));
        $prefs['show_section'] = true;
        if (!in_array($def['id'], $prefs['visible_charts'], true)) {
            $prefs['visible_charts'][] = $def['id'];
        }
        Cache::forever($this->chartPreferencesCacheKey($user->id), $prefs);

        return response()->json([
            'status' => 'ok',
            'chart' => $builtChart,
        ]);
    }

    public function destroyCustomChart(Request $request, string $chartId): JsonResponse
    {
        $user = $request->user();
        if (!$this->canManageCharts($user)) {
            return response()->json(['message' => 'Solo los administradores pueden eliminar gráficas.'], 403);
        }
        $customDefs = collect($this->getCustomChartDefs($user->id))
            ->reject(fn (array $item): bool => ($item['id'] ?? '') === $chartId)
            ->values()
            ->all();

        Cache::forever($this->customChartsCacheKey($user->id), $customDefs);

        $storedPrefs = Cache::get($this->chartPreferencesCacheKey($user->id));
        if (is_array($storedPrefs) && isset($storedPrefs['visible_charts'])) {
            $storedPrefs['visible_charts'] = array_values(array_filter(
                $storedPrefs['visible_charts'],
                fn (string $id): bool => $id !== $chartId
            ));
            Cache::forever($this->chartPreferencesCacheKey($user->id), $storedPrefs);
        }

        return response()->json([
            'status' => 'ok',
            'deleted_id' => $chartId,
        ]);
    }

    private function customChartsCacheKey(int $userId): string
    {
        return "dashboard_custom_charts_user_{$userId}";
    }

    private function getCustomChartDefs(int $userId): array
    {
        $defs = Cache::get($this->customChartsCacheKey($userId));
        return is_array($defs) ? $defs : [];
    }

    private function chartPreferencesCacheKey(int $userId): string
    {
        return "dashboard_chart_prefs_user_{$userId}";
    }

    private function resolveChartPreferences($user, array $availableChartIds): array
    {
        $stored = Cache::get($this->chartPreferencesCacheKey($user->id));
        if (!is_array($stored)) {
            return [
                'show_section' => true,
                'visible_charts' => $availableChartIds,
            ];
        }

        $visible = collect($stored['visible_charts'] ?? $availableChartIds)
            ->filter(fn (string $id): bool => in_array($id, $availableChartIds, true))
            ->values()
            ->all();

        return [
            'show_section' => (bool) ($stored['show_section'] ?? true),
            'visible_charts' => $visible,
        ];
    }

    private function collectChartData(Carbon $today, int $proyectoId, bool $allowGlobal, array $metrics, $user, DashboardChartBuilder $chartBuilder): array
    {
        $charts = [];

        foreach (array_merge($this->defaultChartDefs(), $this->getCustomChartDefs($user->id)) as $def) {
            $built = $chartBuilder->buildChart($def, $today, $proyectoId, $allowGlobal, $metrics, $user);
            if ($built !== null) {
                $charts[$built['id']] = $built;
            }
        }

        return [
            'charts' => $charts,
        ];
    }

    public function updatePanelOrder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'panel_order' => ['required', 'array', 'min:1'],
            'panel_order.*' => ['required', 'string', 'max:120'],
        ]);

        $availableIds = $this->availablePanelIds();

        $ordered = collect($validated['panel_order'])
            ->filter(fn (string $panelId): bool => in_array($panelId, $availableIds, true))
            ->values()
            ->all();

        $missing = array_values(array_diff($availableIds, $ordered));
        $finalOrder = array_values(array_unique(array_merge($ordered, $missing)));

        $request->user()->forceFill([
            'dashboard_panel_order' => $finalOrder,
        ])->save();

        return response()->json([
            'status' => 'ok',
            'panel_order' => $finalOrder,
        ]);
    }

    private function applyPanelOrder(array $panels, ?array $storedOrder): array
    {
        if (empty($storedOrder) || !is_array($storedOrder)) {
            return $panels;
        }

        $panelMap = collect($panels)->keyBy('id');
        $sortedPanels = [];

        foreach ($storedOrder as $panelId) {
            if ($panelMap->has($panelId)) {
                $sortedPanels[] = $panelMap->get($panelId);
                $panelMap->forget($panelId);
            }
        }

        return array_merge($sortedPanels, $panelMap->values()->all());
    }

    private function availablePanelIds(): array
    {
        return [
            'clientes',
            'presupuestos',
            'pedidos',
            'bolsa',
            'albaranes',
            'inventario',
            'personal',
            'documentos',
        ];
    }

    private function collectDashboardMetrics(Carbon $today, int $proyectoId, bool $allowGlobal): array
    {
        if ($proyectoId <= 0 && !$allowGlobal) {
            return [
                'totalClientes' => 0,
                'clientesUltimos30Dias' => 0,
                'totalPresupuestos' => 0,
                'presupuestosUltimos30Dias' => 0,
                'albaranesHoy' => 0,
                'albaranesMes' => 0,
                'albaranesMesImporte' => 0.0,
                'totalInventario' => 0,
                'stockBajo' => 0,
                'totalPersonal' => 0,
                'personalActivos' => 0,
                'totalPedidos' => 0,
                'pedidosHoy' => 0,
                'pedidosPendienteImporte' => 0.0,
                'totalDocumentos' => 0,
                'documentosHoy' => 0,
                'totalBolsas' => 0,
                'bolsasAbiertas' => 0,
                'saldoBolsasDisponible' => 0.0,
                'bolsasCriticas' => collect(),
                'presupuestosPendientes' => collect(),
            ];
        }

        $countFromFirstAvailableTable = function (array $tables, ?callable $constraint = null) use ($proyectoId): int {
            foreach ($tables as $table) {
                if (!Schema::hasTable($table)) {
                    continue;
                }

                $query = DB::table($table);
                if (Schema::hasColumn($table, 'deleted_at')) {
                    $query->whereNull('deleted_at');
                }
                if ($proyectoId > 0 && Schema::hasColumn($table, 'proyecto_id')) {
                    $query->where('proyecto_id', $proyectoId);
                }
                if ($constraint) {
                    $query = $constraint($query, $table);
                }

                return (int) $query->count();
            }

            return 0;
        };

        $todayConstraint = function ($query, string $table) use ($today) {
            if (Schema::hasColumn($table, 'created_at')) {
                return $query->whereDate('created_at', $today);
            }

            if (Schema::hasColumn($table, 'fecha')) {
                return $query->whereDate('fecha', $today);
            }

            return $query->whereRaw('1 = 0');
        };

        $projectFilter = fn ($query) => $proyectoId > 0 ? $query->where('proyecto_id', $proyectoId) : $query;

        // Inventario real (solo columnas mínimas para evitar carga innecesaria en memoria)
        $totalInventario = $projectFilter(InventarioArticulo::where('activo', true))->count();
        $stockBajo = InventarioVariante::query()
            ->select(['inventario_variantes.id', 'inventario_variantes.stock_minimo'])
            ->whereHas('articulo', function ($q) use ($proyectoId) {
                $q->where('activo', true);
                if ($proyectoId > 0) {
                    $q->where('proyecto_id', $proyectoId);
                }
            })
            ->where('activo', true)
            ->withSum('stockAlmacenes as stock_calculado', 'cantidad')
            ->get()
            ->filter(fn ($v) => (int) ($v->stock_calculado ?? 0) <= (int) ($v->stock_minimo ?? 0))
            ->count();

        // Personal filtrado por la sede activa
        $personalBase = Personal::query();
        if ($proyectoId > 0) {
            $personalBase->whereHas('proyectos', fn ($q) => $q->where('proyectos.id', $proyectoId));
        }
        $totalPersonal = (clone $personalBase)->count();
        $personalActivos = (clone $personalBase)->where('activo', true)->count();

        // Bolsas globales del proyecto activo (cálculo real de saldo disponible)
        $bolsas = $projectFilter(Bolsa::query()->with('cliente:id,empresa_nombre'))->get();
        $totalBolsas = $bolsas->count();
        $bolsasAbiertas = 0;
        $saldoBolsasDisponible = 0.0;
        $bolsasCriticas = collect();

        foreach ($bolsas as $bolsa) {
            $disponible = $bolsa->saldoDisponible();
            if ($disponible > 0.009) {
                $bolsasAbiertas++;
                $saldoBolsasDisponible += $disponible;
                $totalBolsa = (float) ($bolsa->total ?? 0);
                if ($totalBolsa > 0 && ($disponible / $totalBolsa) <= 0.15) {
                    $bolsasCriticas->push((object) [
                        'id' => $bolsa->id,
                        'numero' => $bolsa->numero ?: ('Bolsa #' . $bolsa->id),
                        'cliente' => $bolsa->cliente?->empresa_nombre ?? 'Sin cliente',
                        'disponible' => $disponible,
                        'total' => $totalBolsa,
                    ]);
                }
            }
        }

        // Pedidos pendientes de facturar (€)
        $pedidosPendienteImporte = 0.0;
        if (Schema::hasTable('pedidos_clientes')) {
            $pedidosAbiertos = $projectFilter(
                PedidoCliente::query()
                    ->whereNull('deleted_at')
                    ->whereNotIn('estado', ['facturado', 'cancelado', 'rechazado'])
            )->get();

            foreach ($pedidosAbiertos as $pedido) {
                if (!$pedido->esPartidaAbierta()) {
                    $pedidosPendienteImporte += max(0.0, $pedido->pendienteFacturar());
                }
            }
        }

        // Albaranes del mes (cantidad e importe)
        $albaranesMesQuery = $projectFilter(
            AlbaranCliente::whereMonth('created_at', $today->month)->whereYear('created_at', $today->year)
        );
        $albaranesMes = (clone $albaranesMesQuery)->count();
        $albaranesMesImporte = (float) (clone $albaranesMesQuery)->sum('total');

        // Presupuestos pendientes recientes
        $presupuestosPendientes = $projectFilter(
            Presupuesto::query()
                ->with('cliente:id,empresa_nombre')
                ->where('estado', 'pendiente')
                ->latest('fecha')
                ->limit(4)
        )->get();

        return [
            'totalClientes' => $projectFilter(Cliente::query())->count(),
            'clientesUltimos30Dias' => $projectFilter(Cliente::where('created_at', '>=', now()->subDays(30)))->count(),
            'totalPresupuestos' => $projectFilter(Presupuesto::query())->count(),
            'presupuestosUltimos30Dias' => $projectFilter(Presupuesto::where('created_at', '>=', now()->subDays(30)))->count(),
            'albaranesHoy' => $projectFilter(AlbaranCliente::whereDate('created_at', $today))->count(),
            'albaranesMes' => $albaranesMes,
            'albaranesMesImporte' => round($albaranesMesImporte, 2),
            'totalInventario' => $totalInventario,
            'stockBajo' => $stockBajo,
            'totalPersonal' => $totalPersonal,
            'personalActivos' => $personalActivos,
            'totalPedidos' => $countFromFirstAvailableTable(['pedidos_clientes', 'pedidos']),
            'pedidosHoy' => $countFromFirstAvailableTable(['pedidos_clientes', 'pedidos'], $todayConstraint),
            'pedidosPendienteImporte' => round($pedidosPendienteImporte, 2),
            'totalDocumentos' => $countFromFirstAvailableTable(['documentos']),
            'documentosHoy' => $countFromFirstAvailableTable(['documentos'], $todayConstraint),
            'totalBolsas' => $totalBolsas,
            'bolsasAbiertas' => $bolsasAbiertas,
            'saldoBolsasDisponible' => round($saldoBolsasDisponible, 2),
            'bolsasCriticas' => $bolsasCriticas->take(4)->values(),
            'presupuestosPendientes' => $presupuestosPendientes,
        ];
    }

    private function buildDashboardPanels(array $metrics, $user): array
    {
        $dashboardPanels = [];

        if ($user->can('clientes.view')) {
            $dashboardPanels[] = [
                'id' => 'clientes',
                'category' => 'CLIENTES',
                'title' => 'Area Clientes',
                'icon' => 'fas fa-users',
                'tone' => 'clientes',
                'description' => 'Gestion de empresas y contactos con acceso rapido al listado.',
                'route' => route('clientes.index'),
                'cta' => 'Gestionar clientes',
                'secondary_route' => $user->can('clientes.manage') ? route('clientes.create') : null,
                'secondary_text' => $user->can('clientes.manage') ? 'Nuevo cliente' : null,
                'metrics' => [
                    ['label' => 'Total', 'value' => $metrics['totalClientes']],
                    ['label' => 'Nuevos 30d', 'value' => $metrics['clientesUltimos30Dias']],
                ],
            ];
        }

        if ($user->can('presupuestos.view')) {
            $dashboardPanels[] = [
                'id' => 'presupuestos',
                'category' => 'VENTAS',
                'title' => 'Presupuestos',
                'icon' => 'fas fa-file-invoice-dollar',
                'tone' => 'presupuestos',
                'description' => 'Seguimiento de propuestas economicas emitidas y recientes.',
                'route' => route('presupuestos.index'),
                'cta' => 'Ver presupuestos',
                'secondary_route' => $user->can('presupuestos.manage') ? route('presupuestos.create') : null,
                'secondary_text' => $user->can('presupuestos.manage') ? 'Nuevo presupuesto' : null,
                'metrics' => [
                    ['label' => 'Total', 'value' => $metrics['totalPresupuestos']],
                    ['label' => 'Ultimos 30d', 'value' => $metrics['presupuestosUltimos30Dias']],
                ],
            ];
        }

        if ($user->can('albaranes.view')) {
            $dashboardPanels[] = [
                'id' => 'albaranes',
                'category' => 'LOGISTICA',
                'title' => 'Albaranes',
                'icon' => 'fas fa-file-alt',
                'tone' => 'albaranes',
                'description' => 'Control de albaranes emitidos hoy y del mes actual.',
                'route' => route('albaranes.index'),
                'cta' => 'Ver albaranes',
                'secondary_route' => $user->can('albaranes.manage') ? route('albaranes.create') : null,
                'secondary_text' => $user->can('albaranes.manage') ? 'Nuevo albaran' : null,
                'metrics' => [
                    ['label' => 'Emitidos hoy', 'value' => $metrics['albaranesHoy']],
                    ['label' => 'Este mes', 'value' => $metrics['albaranesMes']],
                ],
            ];
        }

        if ($user->can('inventario.view')) {
            $dashboardPanels[] = [
                'id' => 'inventario',
                'category' => 'ALMACÉN',
                'title' => 'Inventario',
                'icon' => 'fas fa-warehouse',
                'tone' => 'inventario',
                'description' => 'Vigilancia de stock crítico, variantes dinámicas y acceso a almacenes.',
                'route' => route('inventario.index'),
                'cta' => 'Gestionar inventario',
                'secondary_route' => $user->can('inventario.manage') ? route('inventario.item.create') : route('almacenes.index'),
                'secondary_text' => $user->can('inventario.manage') ? 'Nuevo item' : 'Ver almacenes',
                'metrics' => [
                    ['label' => 'Stock bajo/crítico', 'value' => $metrics['stockBajo']],
                    ['label' => 'Productos', 'value' => $metrics['totalInventario']],
                ],
            ];
        }

        if ($user->can('pedidos.view')) {
            $dashboardPanels[] = [
                'id' => 'pedidos',
                'category' => 'ÁREA CLIENTE',
                'title' => 'Pedidos Cliente',
                'icon' => 'fas fa-dolly',
                'tone' => 'pedidos',
                'description' => 'Control de pedidos del cliente y saldo pendiente de certificar.',
                'route' => route('pedidos-clientes.index'),
                'cta' => 'Ver pedidos',
                'secondary_route' => $user->can('pedidos.manage') ? route('pedidos-clientes.create') : null,
                'secondary_text' => $user->can('pedidos.manage') ? 'Nuevo pedido' : null,
                'metrics' => [
                    ['label' => 'Total', 'value' => $metrics['totalPedidos']],
                    ['label' => 'Emitidos hoy', 'value' => $metrics['pedidosHoy']],
                ],
            ];

            $dashboardPanels[] = [
                'id' => 'bolsa',
                'category' => 'ÁREA CLIENTE',
                'title' => 'Bolsas Globales',
                'icon' => 'fas fa-layer-group',
                'tone' => 'bolsa',
                'description' => 'Seguimiento de bolsas con saldo disponible y control de consumo.',
                'route' => route('bolsas.index'),
                'cta' => 'Ver bolsas',
                'secondary_route' => $user->can('pedidos.manage') ? route('bolsas.create') : null,
                'secondary_text' => $user->can('pedidos.manage') ? 'Nueva bolsa' : null,
                'metrics' => [
                    ['label' => 'Con saldo', 'value' => $metrics['bolsasAbiertas'] . ' / ' . $metrics['totalBolsas']],
                    ['label' => 'Saldo disponible', 'value' => number_format($metrics['saldoBolsasDisponible'], 0, ',', '.') . ' €'],
                ],
            ];
        }

        if ($user->can('documentos.view')) {
            $dashboardPanels[] = [
                'id' => 'documentos',
                'category' => 'DOCUMENTOS',
                'title' => 'Documentos',
                'icon' => 'fas fa-folder-open',
                'tone' => 'documentos',
                'description' => 'Acceso al historico documental del sistema.',
                'route' => route('documentos.index'),
                'cta' => 'Ver documentos',
                'secondary_route' => $user->can('documentos.create') ? route('documentos.create') : null,
                'secondary_text' => $user->can('documentos.create') ? 'Cargar documento' : null,
                'metrics' => [
                    ['label' => 'Registros', 'value' => $metrics['totalDocumentos']],
                    ['label' => 'Subidos hoy', 'value' => $metrics['documentosHoy']],
                ],
            ];
        }

        if ($user->can('personal.view')) {
            $dashboardPanels[] = [
                'id' => 'personal',
                'category' => 'RRHH',
                'title' => 'Personal',
                'icon' => 'fas fa-users-cog',
                'tone' => 'presupuestos',
                'description' => 'Acceso al registro de trabajadores y su información asociada.',
                'route' => route('personal.index'),
                'cta' => 'Ver personal',
                'secondary_route' => $user->can('personal.create') ? route('personal.create') : null,
                'secondary_text' => $user->can('personal.create') ? 'Nuevo trabajador' : null,
                'metrics' => [
                    ['label' => 'Total sede', 'value' => $metrics['totalPersonal']],
                    ['label' => 'Activos', 'value' => $metrics['personalActivos']],
                ],
            ];
        }

        return $dashboardPanels;
    }
}