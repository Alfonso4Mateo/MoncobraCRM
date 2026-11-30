<?php

namespace App\Services;

use App\Models\AlbaranCliente;
use App\Models\AparatoCalibrable;
use App\Models\Bolsa;
use App\Models\Cliente;
use App\Models\Documento;
use App\Models\EntregaEpi;
use App\Models\EquipoInformatico;
use App\Models\Evento;
use App\Models\HerramientaPlanta;
use App\Models\InventarioArticulo;
use App\Models\PedidoCliente;
use App\Models\Personal;
use App\Models\PersonalCurso;
use App\Models\Presupuesto;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class DashboardChartBuilder
{
    /**
     * Catálogo cerrado y seguro de fuentes, métricas y agrupaciones disponibles según permisos.
     */
    public function catalogForUser($user): array
    {
        $catalog = [];

        if ($user->can('clientes.view')) {
            $catalog['clientes'] = [
                'label' => 'Clientes',
                'metrics' => [
                    'count' => 'Cantidad de clientes',
                ],
                'groups' => [
                    'month' => 'Altas de clientes por mes',
                ],
                'supports_range' => true,
            ];
        }

        if ($user->can('albaranes.view')) {
            $catalog['albaranes'] = [
                'label' => 'Albaranes',
                'metrics' => [
                    'sum_total' => 'Suma de importe (€)',
                    'avg_total' => 'Importe medio (€)',
                    'max_total' => 'Importe máximo (€)',
                    'count' => 'Cantidad de albaranes',
                ],
                'groups' => [
                    'month' => 'Por mes',
                    'estado_month' => 'Evolución mensual por estado (Pendiente vs Comprometido vs Facturado)',
                    'estado' => 'Por estado',
                    'cliente' => 'Por cliente',
                    'ot' => 'Por Centro de Coste',
                ],
                'supports_range' => true,
            ];
        }

        if ($user->can('presupuestos.view')) {
            $catalog['presupuestos'] = [
                'label' => 'Presupuestos',
                'metrics' => [
                    'sum_total' => 'Suma de importe (€)',
                    'avg_total' => 'Importe medio (€)',
                    'max_total' => 'Importe máximo (€)',
                    'count' => 'Cantidad de presupuestos',
                ],
                'groups' => [
                    'month' => 'Por mes',
                    'estado_month' => 'Evolución mensual por estado (Aceptado vs Pendiente vs Rechazado)',
                    'estado' => 'Por estado',
                    'cliente' => 'Por cliente',
                    'ot' => 'Por Centro de Coste',
                ],
                'supports_range' => true,
            ];
        }

        if ($user->can('pedidos.view')) {
            $catalog['pedidos'] = [
                'label' => 'Pedidos de Cliente',
                'metrics' => [
                    'sum_total' => 'Suma de importe (€)',
                    'sum_pendiente' => 'Saldo pendiente de certificar (€)',
                    'avg_total' => 'Importe medio (€)',
                    'max_total' => 'Importe máximo (€)',
                    'count' => 'Cantidad de pedidos',
                ],
                'groups' => [
                    'month' => 'Por mes',
                    'estado' => 'Por estado',
                    'cliente' => 'Por cliente',
                    'ot' => 'Por Centro de Coste',
                ],
                'supports_range' => true,
            ];
        }

        if ($user->can('pedidos.view') || $user->permissions()->where('name', 'bolsas.view')->exists()) {
            $catalog['bolsas'] = [
                'label' => 'Bolsas Globales',
                'metrics' => [
                    'sum_disponible' => '€ pendientes por adjudicar (saldo libre)',
                    'count_sin_completar' => 'Cantidad de bolsas sin completar (con saldo)',
                    'count_completadas' => 'Cantidad de bolsas completadas / agotadas',
                    'sum_total' => 'Importe total asignado (€)',
                    'avg_total' => 'Importe medio por bolsa (€)',
                    'count' => 'Cantidad total de bolsas',
                ],
                'groups' => [
                    'tipo_bolsa' => 'Por tipo de bolsa',
                    'cliente' => 'Por cliente',
                    'month' => 'Creadas por mes',
                ],
                'supports_range' => true,
            ];
        }

        if ($user->can('inventario.view')) {
            $catalog['inventario'] = [
                'label' => 'Inventario',
                'metrics' => [
                    'count' => 'Cantidad de artículos',
                    'count_variantes' => 'Número de variantes',
                    'sum_stock' => 'Unidades totales en stock',
                ],
                'groups' => [
                    'salud_month' => 'Evolución mensual: Óptimo vs Reposición vs Crítico',
                    'movimientos_month' => 'Movimientos por mes (Entradas vs Salidas)',
                    'clase' => 'Por clase de artículo',
                    'almacen' => 'Por almacén',
                    'salud' => 'Foto actual: Stock óptimo vs bajo/crítico',
                ],
                'supports_range' => false,
            ];
        }

        if ($user->can('personal.view')) {
            $catalog['personal'] = [
                'label' => 'Personal',
                'metrics' => [
                    'count' => 'Trabajadores activos',
                    'count_all' => 'Total plantilla (activos + inactivos)',
                    'count_inactivos' => 'Trabajadores inactivos',
                ],
                'groups' => [
                    'revision_medica_month' => 'Reconocimientos médicos por mes',
                    'revision_medica_estado' => 'Estado de reconocimientos médicos',
                    'prl_estado' => 'Estado de revisión PRL',
                    'estado' => 'Activos vs inactivos',
                    'departamento' => 'Por departamento',
                    'puesto' => 'Por puesto',
                    'tipo_personal' => 'Por tipo de personal',
                ],
                'supports_range' => false,
            ];

            $catalog['epis'] = [
                'label' => 'Entregas de EPIs',
                'metrics' => [
                    'count' => 'Entregas registradas',
                ],
                'groups' => [
                    'month' => 'Entregas por mes',
                    'tipo_documento' => 'Por tipo de documento',
                    'trabajador' => 'Por trabajador',
                ],
                'supports_range' => true,
            ];
        }

        if ($user->can('cursos.view')) {
            $catalog['cursos'] = [
                'label' => 'Cursos y Formación',
                'metrics' => [
                    'count' => 'Total formaciones realizadas',
                    'count_aptos' => 'Formaciones aptas',
                    'count_no_aptos' => 'Formaciones no aptas',
                ],
                'groups' => [
                    'vigencia' => 'Vigencia y caducidad (Vigentes vs En aviso vs Caducados)',
                    'month' => 'Realizadas por mes',
                    'apto' => 'Aptos vs no aptos',
                    'categoria' => 'Por categoría de curso',
                    'curso' => 'Por curso',
                ],
                'supports_range' => true,
            ];
        }

        $canHerramientas = $user->can('herramientas.view');
        $canEquipos = $user->can('equipos.view');
        $canCalibrables = $user->can('calibrables.view');

        if ($canHerramientas) {
            $catalog['herramientas'] = [
                'label' => 'Herramientas y Maquinaria',
                'metrics' => [
                    'count' => 'Cantidad de herramientas/máquinas',
                    'sum_horas' => 'Horas de uso acumuladas',
                    'avg_horas' => 'Media de horas de uso',
                    'sum_stock' => 'Unidades totales en stock',
                    'count_bloqueadas' => 'Equipos bloqueados',
                ],
                'groups' => [
                    'estado' => 'Por estado operativo',
                    'familia' => 'Por familia',
                    'criticidad' => 'Por criticidad',
                    'ubicacion' => 'Por ubicación',
                ],
                'supports_range' => false,
            ];
        }

        if ($canHerramientas || $canEquipos || $canCalibrables) {
            $catalog['eventos_maquinaria'] = [
                'label' => 'Partes y Eventos de Maquinaria / Activos',
                'metrics' => [
                    'count' => 'Cantidad de partes / eventos',
                ],
                'groups' => [
                    'tipo_month' => 'Evolución mensual por tipo (Avería vs Reparación vs Calibración)',
                    'month' => 'Partes totales por mes',
                    'tipo' => 'Por tipo de parte',
                ],
                'supports_range' => true,
            ];
        }

        if ($canEquipos) {
            $catalog['equipos'] = [
                'label' => 'Equipos Informáticos',
                'metrics' => [
                    'count' => 'Cantidad total de equipos',
                    'count_activos' => 'Equipos activos',
                    'count_inactivos' => 'Equipos inactivos / baja',
                ],
                'groups' => [
                    'estado' => 'Por estado',
                    'tipo_equipo' => 'Por tipo de equipo',
                    'ubicacion' => 'Por ubicación',
                ],
                'supports_range' => false,
            ];
        }

        if ($canCalibrables) {
            $catalog['calibrables'] = [
                'label' => 'Aparatos Calibrables',
                'metrics' => [
                    'count' => 'Cantidad total de aparatos',
                    'count_calibracion_vencida' => 'Con calibración vencida',
                ],
                'groups' => [
                    'estado' => 'Por estado',
                    'categoria' => 'Por categoría',
                    'ubicacion' => 'Por ubicación',
                ],
                'supports_range' => false,
            ];
        }

        if ($user->can('documentos.view')) {
            $catalog['documentos'] = [
                'label' => 'Documentos',
                'metrics' => [
                    'count' => 'Cantidad de documentos',
                    'sum_size_mb' => 'Espacio ocupado (MB)',
                ],
                'groups' => [
                    'month' => 'Subidos por mes',
                    'tipo' => 'Por tipo de documento',
                    'ot' => 'Por Centro de Coste',
                ],
                'supports_range' => true,
            ];
        }

        return $catalog;
    }

    /**
     * Construye una gráfica lista para ApexCharts a partir de una definición modular validada.
     */
    public function buildChart(array $def, Carbon $today, int $proyectoId, bool $allowGlobal, array $metrics, $user): ?array
    {
        $catalog = $this->catalogForUser($user);
        $source = $def['source'] ?? '';
        if (!isset($catalog[$source])) {
            return null;
        }

        $metric = $def['metric'] ?? 'count';
        $group = $def['group'] ?? 'estado';
        $type = in_array($def['type'] ?? 'bar', ['bar', 'area', 'donut'], true) ? $def['type'] : 'bar';
        $range = $def['range'] ?? '6m';
        $limit = array_key_exists('limit', $def) ? (int) $def['limit'] : 8;
        $hasScope = $proyectoId > 0 || $allowGlobal;

        if (!isset($catalog[$source]['metrics'][$metric]) || !isset($catalog[$source]['groups'][$group])) {
            return null;
        }

        $valueUnit = match (true) {
            in_array($metric, ['sum_total', 'avg_total', 'max_total', 'sum_disponible', 'sum_pendiente'], true) => 'eur',
            $metric === 'sum_size_mb' => 'mb',
            $metric === 'avg_horas' => 'decimal',
            default => 'count',
        };
        $subtitle = $catalog[$source]['label'] . ' · ' . $catalog[$source]['groups'][$group];
        if (in_array($group, ['cliente', 'ot', 'clase', 'almacen', 'departamento', 'puesto', 'curso', 'familia', 'ubicacion', 'categoria', 'trabajador'], true)) {
            $subtitle .= $limit > 0 ? " (Top {$limit})" : ' (Todos)';
        }
        if ($catalog[$source]['supports_range'] || in_array($group, ['estado_month', 'tipo_month', 'salud_month', 'movimientos_month', 'revision_medica_month'], true)) {
            $subtitle .= ' (' . $this->rangeLabel($range) . ')';
        }

        $result = match ($source) {
            'clientes' => $this->queryClientes($range, $today, $proyectoId, $hasScope),
            'albaranes' => $this->queryCommercialSource(AlbaranCliente::class, 'fecha', $metric, $group, $range, $limit, $today, $proyectoId, $hasScope),
            'presupuestos' => $this->queryCommercialSource(Presupuesto::class, 'fecha', $metric, $group, $range, $limit, $today, $proyectoId, $hasScope),
            'pedidos' => $this->queryCommercialSource(PedidoCliente::class, 'fecha_pedido', $metric, $group, $range, $limit, $today, $proyectoId, $hasScope),
            'bolsas' => $this->queryBolsas($metric, $group, $range, $limit, $today, $proyectoId, $hasScope),
            'inventario' => $this->queryInventario($metric, $group, $range, $limit, $today, $proyectoId, $hasScope, $metrics),
            'personal' => $this->queryPersonal($metric, $group, $range, $limit, $today, $proyectoId, $hasScope),
            'epis' => $this->queryEpis($group, $range, $limit, $today, $proyectoId, $hasScope),
            'cursos' => $this->queryCursos($metric, $group, $range, $limit, $today, $proyectoId, $hasScope),
            'herramientas' => $this->queryHerramientas($metric, $group, $limit, $proyectoId, $hasScope),
            'eventos_maquinaria' => $this->queryEventosMaquinaria($group, $range, $today, $proyectoId, $hasScope, $user),
            'equipos' => $this->queryEquipos($metric, $group, $limit, $proyectoId, $hasScope),
            'calibrables' => $this->queryCalibrables($metric, $group, $limit, $today, $proyectoId, $hasScope),
            'documentos' => $this->queryDocumentos($metric, $group, $range, $limit, $today, $proyectoId, $hasScope),
            default => ['labels' => [], 'series' => []],
        };

        return [
            'id' => $def['id'],
            'title' => $def['title'],
            'subtitle' => $subtitle,
            'type' => $type,
            'stacked' => (bool) ($result['stacked'] ?? false),
            'value_unit' => $valueUnit,
            'series_name' => $catalog[$source]['metrics'][$metric],
            'is_custom' => (bool) ($def['is_custom'] ?? true),
            'labels' => $result['labels'],
            'series' => $result['series'],
            'colors' => $result['colors'] ?? null,
        ];
    }

    private function rangeLabel(string $range): string
    {
        return match ($range) {
            '3m' => 'últimos 3 meses',
            '6m' => 'últimos 6 meses',
            '12m' => 'últimos 12 meses',
            'year' => 'año actual',
            default => 'todo el histórico',
        };
    }

    private function resolveStartDate(string $range, Carbon $today): ?Carbon
    {
        return match ($range) {
            '3m' => $today->copy()->startOfMonth()->subMonths(2),
            '6m' => $today->copy()->startOfMonth()->subMonths(5),
            '12m' => $today->copy()->startOfMonth()->subMonths(11),
            'year' => $today->copy()->startOfYear(),
            default => null,
        };
    }

    private function initMonthBuckets(string $range, Carbon $today): array
    {
        $monthsCount = match ($range) {
            '3m' => 3,
            '12m' => 12,
            'year' => max(1, (int) $today->month),
            default => 6,
        };

        $buckets = [];
        $labels = [];
        for ($i = $monthsCount - 1; $i >= 0; $i--) {
            $dt = $today->copy()->startOfMonth()->subMonths($i);
            $k = $dt->format('Y-m');
            $buckets[$k] = 0.0;
            $labels[] = ucfirst($dt->locale('es')->translatedFormat('M y'));
        }

        return [$buckets, $labels];
    }

    private function applyDateRange($query, string $table, ?string $dateColumn, ?Carbon $startDate): void
    {
        if (!$startDate) {
            return;
        }

        if ($dateColumn && Schema::hasColumn($table, $dateColumn)) {
            $query->where(function ($q) use ($table, $dateColumn, $startDate) {
                $q->whereDate("{$table}.{$dateColumn}", '>=', $startDate)
                    ->orWhere(function ($q2) use ($table, $dateColumn, $startDate) {
                        $q2->whereNull("{$table}.{$dateColumn}")
                            ->where("{$table}.created_at", '>=', $startDate);
                    });
            });
        } else {
            $query->where("{$table}.created_at", '>=', $startDate);
        }
    }

    private function resolveTotalAgg(string $metric, string $table, bool $hasTotalCol): string
    {
        if (!$hasTotalCol) {
            return 'COUNT(*)';
        }

        return match ($metric) {
            'sum_total' => "SUM(COALESCE({$table}.total, 0))",
            'avg_total' => "AVG(COALESCE({$table}.total, 0))",
            'max_total' => "MAX(COALESCE({$table}.total, 0))",
            default => 'COUNT(*)',
        };
    }

    private function formatAggValue(string $metric, mixed $value): int|float
    {
        return in_array($metric, ['sum_total', 'avg_total', 'max_total', 'avg_horas', 'sum_size_mb'], true)
            ? round((float) $value, 2)
            : (int) $value;
    }

    private function computeMonthlyAggregate(iterable $rows, array $buckets, string $dateCol, string $metric, bool $hasTotalCol): array
    {
        $counts = array_map(fn () => 0, $buckets);

        foreach ($rows as $row) {
            $rawDate = ($dateCol !== '' && !empty($row->{$dateCol})) ? $row->{$dateCol} : $row->created_at;
            if (!$rawDate) {
                continue;
            }
            $k = Carbon::parse($rawDate)->format('Y-m');
            if (!array_key_exists($k, $buckets)) {
                continue;
            }
            $val = $hasTotalCol ? (float) ($row->total ?? 0) : 0.0;
            $counts[$k] += 1;
            if ($metric === 'max_total') {
                $buckets[$k] = max((float) $buckets[$k], $val);
            } elseif (in_array($metric, ['sum_total', 'avg_total'], true) && $hasTotalCol) {
                $buckets[$k] += $val;
            } else {
                $buckets[$k] += 1;
            }
        }

        if ($metric === 'avg_total' && $hasTotalCol) {
            foreach ($buckets as $k => $sum) {
                $buckets[$k] = $counts[$k] > 0 ? round($sum / $counts[$k], 2) : 0.0;
            }
        }

        return array_map(fn ($v) => $this->formatAggValue($metric, $v), array_values($buckets));
    }

    private function queryCommercialSource(
        string $modelClass,
        string $dateColumn,
        string $metric,
        string $group,
        string $range,
        int $limit,
        Carbon $today,
        int $proyectoId,
        bool $hasScope
    ): array {
        if (!$hasScope) {
            return ['labels' => [], 'series' => []];
        }

        $table = (new $modelClass())->getTable();
        $hasDateCol = Schema::hasColumn($table, $dateColumn);
        $hasTotalCol = Schema::hasColumn($table, 'total');
        $hasOtCol = Schema::hasColumn($table, 'ot');
        $clienteFk = Schema::hasColumn($table, 'id_cliente') ? 'id_cliente' : 'cliente_id';

        $base = $modelClass::query();
        if ($proyectoId > 0 && Schema::hasColumn($table, 'proyecto_id')) {
            $base->where("{$table}.proyecto_id", $proyectoId);
        }

        if ($modelClass === PedidoCliente::class && $metric === 'sum_pendiente') {
            return $this->queryPedidosPendiente($base, $group, $range, $limit, $today);
        }

        $this->applyDateRange($base, $table, $dateColumn, $this->resolveStartDate($range, $today));

        if ($group === 'month') {
            [$buckets, $labels] = $this->initMonthBuckets($range, $today);

            $cols = ["{$table}.created_at"];
            if ($hasDateCol) $cols[] = "{$table}.{$dateColumn}";
            if ($hasTotalCol) $cols[] = "{$table}.total";

            return [
                'labels' => $labels,
                'series' => $this->computeMonthlyAggregate($base->select($cols)->get(), $buckets, $hasDateCol ? $dateColumn : '', $metric, $hasTotalCol),
            ];
        }

        if ($group === 'estado_month') {
            [$emptyBuckets, $labels] = $this->initMonthBuckets($range, $today);
            $cols = ["{$table}.created_at", "{$table}.estado"];
            if ($hasDateCol) $cols[] = "{$table}.{$dateColumn}";
            if ($hasTotalCol) $cols[] = "{$table}.total";

            $rows = $base->select($cols)->get();
            $states = $modelClass === AlbaranCliente::class
                ? [
                    'pendiente' => ['label' => 'Pendiente', 'color' => '#f59e0b'],
                    'comprometido' => ['label' => 'Comprometido', 'color' => '#2563eb'],
                    'facturado' => ['label' => 'Facturado', 'color' => '#10b981'],
                ]
                : [
                    'aceptado' => ['label' => 'Aceptado', 'color' => '#10b981'],
                    'pendiente' => ['label' => 'Pendiente', 'color' => '#f59e0b'],
                    'pedido_pendiente' => ['label' => 'Pedido pendiente', 'color' => '#2563eb'],
                    'rechazado' => ['label' => 'Rechazado', 'color' => '#ef4444'],
                ];

            $byState = [];
            foreach ($states as $k => $meta) {
                $byState[$k] = $rows->filter(fn ($r) => strtolower(trim((string) ($r->estado ?? ''))) === $k);
            }

            $series = [];
            $colors = [];
            foreach ($states as $k => $meta) {
                $series[] = [
                    'name' => $meta['label'],
                    'data' => $this->computeMonthlyAggregate($byState[$k], $emptyBuckets, $hasDateCol ? $dateColumn : '', $metric, $hasTotalCol),
                ];
                $colors[] = $meta['color'];
            }

            return [
                'labels' => $labels,
                'stacked' => true,
                'colors' => $colors,
                'series' => $series,
            ];
        }

        $agg = $this->resolveTotalAgg($metric, $table, $hasTotalCol);

        if ($group === 'estado') {
            $rows = $base->select("{$table}.estado", DB::raw("{$agg} as agg_val"))
                ->groupBy("{$table}.estado")
                ->orderByDesc('agg_val')
                ->get();

            $labels = [];
            $series = [];
            foreach ($rows as $row) {
                $est = trim((string) ($row->estado ?: 'Sin estado'));
                $labels[] = ucfirst(str_replace('_', ' ', $est));
                $series[] = $this->formatAggValue($metric, $row->agg_val);
            }
            return ['labels' => $labels, 'series' => $series];
        }

        if ($group === 'cliente') {
            $rows = $base->leftJoin('clientes', "{$table}.{$clienteFk}", '=', 'clientes.id')
                ->select(DB::raw("COALESCE(clientes.empresa_nombre, 'Sin cliente') as label"), DB::raw("{$agg} as agg_val"))
                ->groupBy('label')
                ->orderByDesc('agg_val')
                ->when($limit > 0, fn ($q) => $q->limit($limit))
                ->get();

            return [
                'labels' => $rows->pluck('label')->all(),
                'series' => $rows->map(fn ($r) => $this->formatAggValue($metric, $r->agg_val))->all(),
            ];
        }

        if ($group === 'ot' && $hasOtCol) {
            $rows = $base->select(DB::raw("COALESCE(NULLIF(TRIM({$table}.ot), ''), 'Sin CC') as label"), DB::raw("{$agg} as agg_val"))
                ->groupBy('label')
                ->orderByDesc('agg_val')
                ->when($limit > 0, fn ($q) => $q->limit($limit))
                ->get();

            return [
                'labels' => $rows->pluck('label')->all(),
                'series' => $rows->map(fn ($r) => $this->formatAggValue($metric, $r->agg_val))->all(),
            ];
        }

        return ['labels' => [], 'series' => []];
    }

    private function queryPedidosPendiente($base, string $group, string $range, int $limit, Carbon $today): array
    {
        $pedidos = $base->with(['cliente:id,empresa_nombre', 'albaranesPivot'])
            ->get();

        $startDate = $this->resolveStartDate($range, $today);
        if ($startDate) {
            $pedidos = $pedidos->filter(function (PedidoCliente $p) use ($startDate) {
                $dt = $p->fecha_pedido ?: $p->created_at;
                return $dt && Carbon::parse($dt)->gte($startDate);
            });
        }

        $pendienteOf = fn (PedidoCliente $p): float => max(0.0, round((float) ($p->total ?? 0) - $p->importeConsumido(), 2));

        if ($group === 'month') {
            [$buckets, $labels] = $this->initMonthBuckets($range, $today);
            foreach ($pedidos as $p) {
                $dt = $p->fecha_pedido ?: $p->created_at;
                if (!$dt) continue;
                $k = Carbon::parse($dt)->format('Y-m');
                if (array_key_exists($k, $buckets)) {
                    $buckets[$k] += $pendienteOf($p);
                }
            }
            return [
                'labels' => $labels,
                'series' => array_map(fn ($v) => round($v, 2), array_values($buckets)),
            ];
        }

        $grouped = [];
        foreach ($pedidos as $p) {
            $key = match ($group) {
                'estado' => ucfirst(str_replace('_', ' ', trim((string) ($p->estado ?: 'Sin estado')))),
                'cliente' => trim((string) ($p->cliente?->empresa_nombre ?: 'Sin cliente')),
                'ot' => trim((string) ($p->ot ?: 'Sin CC')),
                default => 'Total',
            };
            $grouped[$key] = ($grouped[$key] ?? 0.0) + $pendienteOf($p);
        }

        arsort($grouped);
        if ($limit > 0 && in_array($group, ['cliente', 'ot'], true)) {
            $grouped = array_slice($grouped, 0, $limit, true);
        }

        return [
            'labels' => array_keys($grouped),
            'series' => array_map(fn ($v) => round($v, 2), array_values($grouped)),
        ];
    }

    private function queryBolsas(
        string $metric,
        string $group,
        string $range,
        int $limit,
        Carbon $today,
        int $proyectoId,
        bool $hasScope
    ): array {
        if (!$hasScope) {
            return ['labels' => [], 'series' => []];
        }

        $base = Bolsa::query();
        if ($proyectoId > 0) {
            $base->where('bolsas.proyecto_id', $proyectoId);
        }
        $this->applyDateRange($base, 'bolsas', 'fecha', $this->resolveStartDate($range, $today));

        if (in_array($metric, ['sum_disponible', 'count_sin_completar', 'count_completadas'], true)) {
            $bolsas = $base->with(['cliente:id,empresa_nombre', 'partidas.albaranesPivot'])->get();

            $valueOf = function (Bolsa $b) use ($metric): float|int {
                $disp = $b->saldoDisponible();
                return match ($metric) {
                    'sum_disponible' => $disp,
                    'count_sin_completar' => $disp > 0.009 ? 1 : 0,
                    'count_completadas' => $disp <= 0.009 ? 1 : 0,
                    default => 0,
                };
            };

            if ($group === 'month') {
                [$buckets, $labels] = $this->initMonthBuckets($range, $today);
                foreach ($bolsas as $b) {
                    $dt = $b->fecha ?: $b->created_at;
                    if (!$dt) continue;
                    $k = Carbon::parse($dt)->format('Y-m');
                    if (array_key_exists($k, $buckets)) {
                        $buckets[$k] += $valueOf($b);
                    }
                }
                return [
                    'labels' => $labels,
                    'series' => array_map(fn ($v) => $metric === 'sum_disponible' ? round($v, 2) : (int) $v, array_values($buckets)),
                ];
            }

            $grouped = [];
            foreach ($bolsas as $b) {
                $key = match ($group) {
                    'tipo_bolsa' => ucfirst(trim((string) ($b->tipo_bolsa ?: 'Estándar'))),
                    'cliente' => trim((string) ($b->cliente?->empresa_nombre ?: 'Sin cliente')),
                    default => 'Total',
                };
                $grouped[$key] = ($grouped[$key] ?? 0) + $valueOf($b);
            }

            arsort($grouped);
            if ($limit > 0 && $group === 'cliente') {
                $grouped = array_slice($grouped, 0, $limit, true);
            }

            return [
                'labels' => array_keys($grouped),
                'series' => array_map(fn ($v) => $metric === 'sum_disponible' ? round($v, 2) : (int) $v, array_values($grouped)),
            ];
        }

        if ($group === 'month') {
            [$buckets, $labels] = $this->initMonthBuckets($range, $today);
            return [
                'labels' => $labels,
                'series' => $this->computeMonthlyAggregate(
                    $base->select(['bolsas.fecha', 'bolsas.created_at', 'bolsas.total'])->get(),
                    $buckets,
                    'fecha',
                    $metric,
                    true
                ),
            ];
        }

        $agg = $this->resolveTotalAgg($metric, 'bolsas', true);

        if ($group === 'tipo_bolsa') {
            $rows = $base->select(DB::raw("COALESCE(NULLIF(TRIM(bolsas.tipo_bolsa), ''), 'Estándar') as label"), DB::raw("{$agg} as agg_val"))
                ->groupBy('label')
                ->orderByDesc('agg_val')
                ->get();

            return [
                'labels' => $rows->map(fn ($r) => ucfirst((string) $r->label))->all(),
                'series' => $rows->map(fn ($r) => $this->formatAggValue($metric, $r->agg_val))->all(),
            ];
        }

        if ($group === 'cliente') {
            $rows = $base->leftJoin('clientes', 'bolsas.id_cliente', '=', 'clientes.id')
                ->select(DB::raw("COALESCE(clientes.empresa_nombre, 'Sin cliente') as label"), DB::raw("{$agg} as agg_val"))
                ->groupBy('label')
                ->orderByDesc('agg_val')
                ->when($limit > 0, fn ($q) => $q->limit($limit))
                ->get();

            return [
                'labels' => $rows->pluck('label')->all(),
                'series' => $rows->map(fn ($r) => $this->formatAggValue($metric, $r->agg_val))->all(),
            ];
        }

        return ['labels' => [], 'series' => []];
    }

    private function queryInventario(string $metric, string $group, string $range, int $limit, Carbon $today, int $proyectoId, bool $hasScope, array $metrics): array
    {
        if (!$hasScope) {
            return ['labels' => [], 'series' => []];
        }

        if ($group === 'salud_month') {
            [$buckets, $labels] = $this->initMonthBuckets($range, $today);
            $monthKeys = array_keys($buckets);

            $articulos = DB::table('inventario_articulos as ia')
                ->leftJoin('inventario_variantes as iv', function ($j) {
                    $j->on('iv.articulo_id', '=', 'ia.id')->where('iv.activo', true);
                })
                ->leftJoin('inventario_stock_almacen as isa', 'isa.variante_id', '=', 'iv.id')
                ->where('ia.activo', true)
                ->when($proyectoId > 0, fn ($q) => $q->where('ia.proyecto_id', $proyectoId))
                ->groupBy('ia.id', 'ia.stock_minimo_global', 'ia.nivel_critico_global')
                ->select(
                    'ia.id',
                    'ia.stock_minimo_global',
                    'ia.nivel_critico_global',
                    DB::raw('COALESCE(SUM(isa.cantidad), 0) as stock_actual')
                )
                ->get();

            $firstStart = Carbon::createFromFormat('Y-m', $monthKeys[0])->startOfMonth();
            $movs = DB::table('inventario_movimiento_lineas as iml')
                ->join('inventario_movimientos as im', 'iml.movimiento_id', '=', 'im.id')
                ->join('inventario_variantes as iv', 'iml.variante_id', '=', 'iv.id')
                ->join('inventario_articulos as ia', 'iv.articulo_id', '=', 'ia.id')
                ->where('ia.activo', true)
                ->where('im.created_at', '>=', $firstStart)
                ->where('im.estado', 'REGISTRADO')
                ->whereIn('im.tipo', ['ENTRADA', 'SALIDA'])
                ->when($proyectoId > 0, fn ($q) => $q->where('ia.proyecto_id', $proyectoId))
                ->select('ia.id as articulo_id', 'im.tipo', 'im.created_at', 'iml.cantidad')
                ->get();

            $deltaByArtMonth = [];
            foreach ($movs as $m) {
                $mk = Carbon::parse($m->created_at)->format('Y-m');
                $sign = strtoupper((string) $m->tipo) === 'ENTRADA' ? 1 : -1;
                $deltaByArtMonth[(int) $m->articulo_id][$mk] = ($deltaByArtMonth[(int) $m->articulo_id][$mk] ?? 0) + ($sign * (int) $m->cantidad);
            }

            $optimoSeries = [];
            $reposicionSeries = [];
            $criticoSeries = [];

            foreach ($monthKeys as $mk) {
                $opt = 0;
                $rep = 0;
                $crit = 0;
                foreach ($articulos as $art) {
                    $stock = (int) $art->stock_actual;
                    foreach ($deltaByArtMonth[(int) $art->id] ?? [] as $movMk => $net) {
                        if ($movMk > $mk) {
                            $stock -= $net;
                        }
                    }
                    $stock = max(0, $stock);
                    $critLim = (int) ($art->nivel_critico_global ?? 0);
                    $minLim = (int) ($art->stock_minimo_global ?? 0);

                    if ($critLim > 0 && $stock <= $critLim) {
                        $crit++;
                    } elseif ($minLim > 0 && $stock <= $minLim) {
                        $rep++;
                    } else {
                        $opt++;
                    }
                }
                $optimoSeries[] = $opt;
                $reposicionSeries[] = $rep;
                $criticoSeries[] = $crit;
            }

            return [
                'labels' => $labels,
                'stacked' => true,
                'colors' => ['#10b981', '#f59e0b', '#ef4444'],
                'series' => [
                    ['name' => 'Óptimo', 'data' => $optimoSeries],
                    ['name' => 'En reposición', 'data' => $reposicionSeries],
                    ['name' => 'Crítico', 'data' => $criticoSeries],
                ],
            ];
        }

        if ($group === 'movimientos_month') {
            [$bucketsEnt, $labels] = $this->initMonthBuckets($range, $today);
            $bucketsSal = $bucketsEnt;
            $firstStart = Carbon::createFromFormat('Y-m', array_key_first($bucketsEnt))->startOfMonth();

            $rows = DB::table('inventario_movimiento_lineas as iml')
                ->join('inventario_movimientos as im', 'iml.movimiento_id', '=', 'im.id')
                ->where('im.created_at', '>=', $firstStart)
                ->where('im.estado', 'REGISTRADO')
                ->whereIn('im.tipo', ['ENTRADA', 'SALIDA'])
                ->when($proyectoId > 0, fn ($q) => $q->where('im.proyecto_id', $proyectoId))
                ->select('im.tipo', 'im.created_at', 'iml.cantidad')
                ->get();

            foreach ($rows as $r) {
                $mk = Carbon::parse($r->created_at)->format('Y-m');
                if (!array_key_exists($mk, $bucketsEnt)) continue;
                $val = $metric === 'sum_stock' ? (int) $r->cantidad : 1;
                if (strtoupper((string) $r->tipo) === 'ENTRADA') {
                    $bucketsEnt[$mk] += $val;
                } else {
                    $bucketsSal[$mk] += $val;
                }
            }

            return [
                'labels' => $labels,
                'colors' => ['#10b981', '#ef4444'],
                'series' => [
                    ['name' => 'Entradas', 'data' => array_map('intval', array_values($bucketsEnt))],
                    ['name' => 'Salidas', 'data' => array_map('intval', array_values($bucketsSal))],
                ],
            ];
        }

        if ($group === 'salud') {
            $totalInv = (int) ($metrics['totalInventario'] ?? 0);
            $bajoInv = (int) ($metrics['stockBajo'] ?? 0);
            $optimoInv = max(0, $totalInv - $bajoInv);

            return [
                'labels' => ['Stock óptimo', 'Stock bajo / crítico'],
                'series' => [$optimoInv, $bajoInv],
                'colors' => ['#10b981', '#ef4444'],
            ];
        }

        if ($group === 'almacen') {
            $q = DB::table('inventario_stock_almacen as isa')
                ->join('inventario_variantes as iv', 'isa.variante_id', '=', 'iv.id')
                ->join('inventario_articulos as ia', 'iv.articulo_id', '=', 'ia.id')
                ->leftJoin('almacenes as alm', 'isa.almacen_id', '=', 'alm.id')
                ->where('ia.activo', true)
                ->where('iv.activo', true);
            if ($proyectoId > 0) {
                $q->where('ia.proyecto_id', $proyectoId);
            }

            $agg = match ($metric) {
                'sum_stock' => 'SUM(COALESCE(isa.cantidad, 0))',
                'count_variantes' => 'COUNT(DISTINCT iv.id)',
                default => 'COUNT(DISTINCT ia.id)',
            };

            $rows = $q->select(DB::raw("COALESCE(alm.nombre, 'Sin almacén') as label"), DB::raw("{$agg} as agg_val"))
                ->groupBy('label')
                ->orderByDesc('agg_val')
                ->when($limit > 0, fn ($q2) => $q2->limit($limit))
                ->get();

            return [
                'labels' => $rows->pluck('label')->all(),
                'series' => $rows->map(fn ($r) => (int) $r->agg_val)->all(),
            ];
        }

        if ($group === 'clase') {
            if ($metric === 'sum_stock') {
                $q = DB::table('inventario_stock_almacen as isa')
                    ->join('inventario_variantes as iv', 'isa.variante_id', '=', 'iv.id')
                    ->join('inventario_articulos as ia', 'iv.articulo_id', '=', 'ia.id')
                    ->leftJoin('clases', 'ia.clase_id', '=', 'clases.id')
                    ->where('ia.activo', true)
                    ->where('iv.activo', true);
                if ($proyectoId > 0) {
                    $q->where('ia.proyecto_id', $proyectoId);
                }
                $rows = $q->select(DB::raw("COALESCE(clases.nombre, 'Sin clase') as label"), DB::raw('SUM(COALESCE(isa.cantidad, 0)) as total'))
                    ->groupBy('label')
                    ->orderByDesc('total')
                    ->when($limit > 0, fn ($q2) => $q2->limit($limit))
                    ->get();
            } elseif ($metric === 'count_variantes') {
                $q = DB::table('inventario_variantes as iv')
                    ->join('inventario_articulos as ia', 'iv.articulo_id', '=', 'ia.id')
                    ->leftJoin('clases', 'ia.clase_id', '=', 'clases.id')
                    ->where('ia.activo', true)
                    ->where('iv.activo', true);
                if ($proyectoId > 0) {
                    $q->where('ia.proyecto_id', $proyectoId);
                }
                $rows = $q->select(DB::raw("COALESCE(clases.nombre, 'Sin clase') as label"), DB::raw('COUNT(*) as total'))
                    ->groupBy('label')
                    ->orderByDesc('total')
                    ->when($limit > 0, fn ($q2) => $q2->limit($limit))
                    ->get();
            } else {
                $q = InventarioArticulo::query()
                    ->leftJoin('clases', 'inventario_articulos.clase_id', '=', 'clases.id')
                    ->where('inventario_articulos.activo', true);
                if ($proyectoId > 0) {
                    $q->where('inventario_articulos.proyecto_id', $proyectoId);
                }
                $rows = $q->select(DB::raw("COALESCE(clases.nombre, 'Sin clase') as label"), DB::raw('COUNT(*) as total'))
                    ->groupBy('label')
                    ->orderByDesc('total')
                    ->when($limit > 0, fn ($q2) => $q2->limit($limit))
                    ->get();
            }

            return [
                'labels' => $rows->pluck('label')->all(),
                'series' => $rows->map(fn ($r) => (int) $r->total)->all(),
            ];
        }

        return ['labels' => [], 'series' => []];
    }

    private function queryPersonal(string $metric, string $group, string $range, int $limit, Carbon $today, int $proyectoId, bool $hasScope): array
    {
        if (!$hasScope) {
            return ['labels' => [], 'series' => []];
        }

        $base = Personal::query();
        if ($proyectoId > 0) {
            $base->whereHas('proyectos', fn ($q) => $q->where('proyectos.id', $proyectoId));
        }

        $applyActiveMetric = function ($q) use ($metric) {
            if ($metric === 'count_inactivos') {
                $q->where('activo', false);
            } elseif ($metric !== 'count_all') {
                $q->where('activo', true);
            }
            return $q;
        };

        if ($group === 'revision_medica_month') {
            [$buckets, $labels] = $this->initMonthBuckets($range, $today);
            $startDate = $this->resolveStartDate($range, $today);

            $rows = $applyActiveMetric(clone $base)
                ->whereNotNull('ultima_revision_medica')
                ->when($startDate, fn ($q) => $q->whereDate('ultima_revision_medica', '>=', $startDate))
                ->select('ultima_revision_medica')
                ->get();

            foreach ($rows as $r) {
                if (!$r->ultima_revision_medica) continue;
                $k = Carbon::parse($r->ultima_revision_medica)->format('Y-m');
                if (array_key_exists($k, $buckets)) {
                    $buckets[$k] += 1;
                }
            }

            return [
                'labels' => $labels,
                'series' => array_map('intval', array_values($buckets)),
            ];
        }

        if ($group === 'revision_medica_estado') {
            $alDia = 0;
            $proximo = 0;
            $caducado = 0;
            $sinFecha = 0;
            $limitSoon = $today->copy()->addDays(30);

            foreach ($applyActiveMetric(clone $base)->select('proxima_revision_medica')->get() as $r) {
                if (!$r->proxima_revision_medica) {
                    $sinFecha++;
                    continue;
                }
                $dt = Carbon::parse($r->proxima_revision_medica);
                if ($dt->lt($today->copy()->startOfDay())) {
                    $caducado++;
                } elseif ($dt->lte($limitSoon)) {
                    $proximo++;
                } else {
                    $alDia++;
                }
            }

            return [
                'labels' => ['Al día', 'Próximo (<30 días)', 'Caducado', 'Sin fecha'],
                'series' => [$alDia, $proximo, $caducado, $sinFecha],
                'colors' => ['#10b981', '#f59e0b', '#ef4444', '#94a3b8'],
            ];
        }

        if ($group === 'prl_estado') {
            $rev = $applyActiveMetric(clone $base)->where('prl_revisado', true)->count();
            $pend = $applyActiveMetric(clone $base)->where(fn ($q) => $q->where('prl_revisado', false)->orWhereNull('prl_revisado'))->count();

            return [
                'labels' => ['PRL revisado', 'Pendiente de revisión'],
                'series' => [$rev, $pend],
                'colors' => ['#10b981', '#f59e0b'],
            ];
        }

        if ($group === 'estado') {
            $activos = (clone $base)->where('activo', true)->count();
            $inactivos = (clone $base)->where('activo', false)->count();
            return [
                'labels' => ['Activos', 'Inactivos'],
                'series' => [$activos, $inactivos],
                'colors' => ['#10b981', '#94a3b8'],
            ];
        }

        if ($group === 'departamento') {
            $counts = [];
            foreach ($applyActiveMetric(clone $base)->select('departamento')->get() as $row) {
                $deps = $row->departamento;
                if (is_string($deps)) {
                    $decoded = json_decode($deps, true);
                    $deps = is_array($decoded) ? $decoded : [$deps];
                }
                if (!is_array($deps) || empty($deps)) {
                    $counts['Sin departamento'] = ($counts['Sin departamento'] ?? 0) + 1;
                    continue;
                }
                $added = false;
                foreach ($deps as $d) {
                    $name = trim((string) $d);
                    if ($name === '') continue;
                    $counts[$name] = ($counts[$name] ?? 0) + 1;
                    $added = true;
                }
                if (!$added) {
                    $counts['Sin departamento'] = ($counts['Sin departamento'] ?? 0) + 1;
                }
            }
            arsort($counts);
            if ($limit > 0) {
                $counts = array_slice($counts, 0, $limit, true);
            }
            return [
                'labels' => array_keys($counts),
                'series' => array_values($counts),
            ];
        }

        $column = match ($group) {
            'puesto' => 'puesto',
            'tipo_personal' => 'tipo_personal',
            default => null,
        };

        if ($column === null) {
            return ['labels' => [], 'series' => []];
        }

        $emptyLabel = $group === 'puesto' ? 'Sin puesto' : 'Sin especificar';

        $rows = $applyActiveMetric(clone $base)
            ->select(DB::raw("COALESCE(NULLIF(TRIM({$column}), ''), '{$emptyLabel}') as label"), DB::raw('COUNT(*) as total'))
            ->groupBy('label')
            ->orderByDesc('total')
            ->when($limit > 0, fn ($q2) => $q2->limit($limit))
            ->get();

        return [
            'labels' => $rows->pluck('label')->all(),
            'series' => $rows->map(fn ($r) => (int) $r->total)->all(),
        ];
    }

    private function queryCursos(string $metric, string $group, string $range, int $limit, Carbon $today, int $proyectoId, bool $hasScope): array
    {
        if (!$hasScope) {
            return ['labels' => [], 'series' => []];
        }

        $base = PersonalCurso::query();
        if ($proyectoId > 0) {
            $base->whereHas('personal.proyectos', fn ($q) => $q->where('proyectos.id', $proyectoId));
        }
        if ($metric === 'count_aptos') {
            $base->where('curso_personal.apto', true);
        } elseif ($metric === 'count_no_aptos') {
            $base->where('curso_personal.apto', false);
        }
        if ($group === 'vigencia') {
            $vigente = 0;
            $aviso = 0;
            $caducado = 0;
            $sinCad = 0;
            $todayStart = $today->copy()->startOfDay();

            $records = (clone $base)->with('curso:id,meses_validez,dias_aviso_previo')->get();
            foreach ($records as $pc) {
                if (!$pc->fecha_realizacion || !$pc->curso || $pc->curso->meses_validez === null) {
                    $sinCad++;
                    continue;
                }
                $cad = Carbon::parse($pc->fecha_realizacion)->addMonths((int) $pc->curso->meses_validez);
                $avisoDias = (int) ($pc->curso->dias_aviso_previo ?? 30);
                if ($cad->lt($todayStart)) {
                    $caducado++;
                } elseif ($cad->lte($todayStart->copy()->addDays($avisoDias))) {
                    $aviso++;
                } else {
                    $vigente++;
                }
            }

            return [
                'labels' => ['Vigentes', 'En aviso de renovación', 'Caducados', 'Sin caducidad'],
                'series' => [$vigente, $aviso, $caducado, $sinCad],
                'colors' => ['#10b981', '#f59e0b', '#ef4444', '#94a3b8'],
            ];
        }

        $this->applyDateRange($base, 'curso_personal', 'fecha_realizacion', $this->resolveStartDate($range, $today));

        if ($group === 'month') {
            [$buckets, $labels] = $this->initMonthBuckets($range, $today);
            foreach ($base->select(['curso_personal.fecha_realizacion', 'curso_personal.created_at'])->get() as $row) {
                $rawDate = !empty($row->fecha_realizacion) ? $row->fecha_realizacion : $row->created_at;
                if (!$rawDate) continue;
                $k = Carbon::parse($rawDate)->format('Y-m');
                if (array_key_exists($k, $buckets)) {
                    $buckets[$k] += 1;
                }
            }

            return [
                'labels' => $labels,
                'series' => array_map(fn ($v) => (int) $v, array_values($buckets)),
            ];
        }

        if ($group === 'apto') {
            $aptos = (clone $base)->where('curso_personal.apto', true)->count();
            $noAptos = (clone $base)->where('curso_personal.apto', false)->count();
            $pend = (clone $base)->whereNull('curso_personal.apto')->count();

            $labels = ['Aptos', 'No aptos'];
            $series = [$aptos, $noAptos];
            $colors = ['#10b981', '#ef4444'];
            if ($pend > 0) {
                $labels[] = 'Sin calificar';
                $series[] = $pend;
                $colors[] = '#f59e0b';
            }

            return [
                'labels' => $labels,
                'series' => $series,
                'colors' => $colors,
            ];
        }

        if ($group === 'categoria') {
            $rows = $base->leftJoin('cursos', 'curso_personal.curso_id', '=', 'cursos.id')
                ->select(DB::raw("COALESCE(NULLIF(TRIM(cursos.categoria), ''), 'Sin categoría') as label"), DB::raw('COUNT(*) as total'))
                ->groupBy('label')
                ->orderByDesc('total')
                ->when($limit > 0, fn ($q) => $q->limit($limit))
                ->get();

            return [
                'labels' => $rows->pluck('label')->all(),
                'series' => $rows->map(fn ($r) => (int) $r->total)->all(),
            ];
        }

        if ($group === 'curso') {
            $rows = $base->leftJoin('cursos', 'curso_personal.curso_id', '=', 'cursos.id')
                ->select(DB::raw("COALESCE(NULLIF(TRIM(cursos.nombre), ''), 'Curso sin nombre') as label"), DB::raw('COUNT(*) as total'))
                ->groupBy('label')
                ->orderByDesc('total')
                ->when($limit > 0, fn ($q) => $q->limit($limit))
                ->get();

            return [
                'labels' => $rows->pluck('label')->all(),
                'series' => $rows->map(fn ($r) => (int) $r->total)->all(),
            ];
        }

        return ['labels' => [], 'series' => []];
    }

    private function queryHerramientas(string $metric, string $group, int $limit, int $proyectoId, bool $hasScope): array
    {
        if (!$hasScope) {
            return ['labels' => [], 'series' => []];
        }

        $base = HerramientaPlanta::query();
        if ($proyectoId > 0) {
            $base->where('herramientas_planta.proyecto_id', $proyectoId);
        }
        if ($metric === 'count_bloqueadas') {
            $base->where('herramientas_planta.bloqueado', true);
        }

        $agg = match ($metric) {
            'sum_horas' => 'SUM(COALESCE(herramientas_planta.horas_uso, 0))',
            'avg_horas' => 'AVG(COALESCE(herramientas_planta.horas_uso, 0))',
            'sum_stock' => 'SUM(COALESCE(herramientas_planta.stock, 0))',
            default => 'COUNT(*)',
        };

        if ($group === 'estado') {
            $rows = $base->select(DB::raw("COALESCE(NULLIF(TRIM(herramientas_planta.estado), ''), 'operativo') as label"), DB::raw("{$agg} as agg_val"))
                ->groupBy('label')
                ->orderByDesc('agg_val')
                ->get();

            $map = [
                'operativo' => 'Operativo / Disponible',
                'asignado' => 'Asignado',
                'mantenimiento' => 'En mantenimiento',
                'reparacion' => 'En reparación',
            ];

            return [
                'labels' => $rows->map(fn ($r) => $map[strtolower((string) $r->label)] ?? ucfirst((string) $r->label))->all(),
                'series' => $rows->map(fn ($r) => $this->formatAggValue($metric, $r->agg_val))->all(),
            ];
        }

        if ($group === 'familia') {
            $rows = $base->leftJoin('familias_herramientas', 'herramientas_planta.familia_id', '=', 'familias_herramientas.id')
                ->select(DB::raw("COALESCE(familias_herramientas.nombre, 'Sin familia') as label"), DB::raw("{$agg} as agg_val"))
                ->groupBy('label')
                ->orderByDesc('agg_val')
                ->when($limit > 0, fn ($q) => $q->limit($limit))
                ->get();

            return [
                'labels' => $rows->pluck('label')->all(),
                'series' => $rows->map(fn ($r) => $this->formatAggValue($metric, $r->agg_val))->all(),
            ];
        }

        if ($group === 'criticidad') {
            $rows = $base->select(DB::raw("COALESCE(NULLIF(TRIM(herramientas_planta.criticidad), ''), 'Sin criticidad') as label"), DB::raw("{$agg} as agg_val"))
                ->groupBy('label')
                ->orderByDesc('agg_val')
                ->get();

            return [
                'labels' => $rows->map(fn ($r) => ucfirst((string) $r->label))->all(),
                'series' => $rows->map(fn ($r) => $this->formatAggValue($metric, $r->agg_val))->all(),
            ];
        }

        if ($group === 'ubicacion') {
            $rows = $base->leftJoin('ubicaciones', 'herramientas_planta.ubicacion_id', '=', 'ubicaciones.id')
                ->select(DB::raw("COALESCE(ubicaciones.nombre, 'Sin ubicación') as label"), DB::raw("{$agg} as agg_val"))
                ->groupBy('label')
                ->orderByDesc('agg_val')
                ->when($limit > 0, fn ($q) => $q->limit($limit))
                ->get();

            return [
                'labels' => $rows->pluck('label')->all(),
                'series' => $rows->map(fn ($r) => $this->formatAggValue($metric, $r->agg_val))->all(),
            ];
        }

        return ['labels' => [], 'series' => []];
    }

    private function queryEquipos(string $metric, string $group, int $limit, int $proyectoId, bool $hasScope): array
    {
        if (!$hasScope) {
            return ['labels' => [], 'series' => []];
        }

        $base = EquipoInformatico::query();
        if ($proyectoId > 0) {
            $base->where('equipos_informaticos.proyecto_id', $proyectoId);
        }
        if ($metric === 'count_activos') {
            $base->where('equipos_informaticos.activo', true);
        } elseif ($metric === 'count_inactivos') {
            $base->where('equipos_informaticos.activo', false);
        }

        if ($group === 'ubicacion') {
            $rows = $base->leftJoin('ubicaciones', 'equipos_informaticos.ubicacion_id', '=', 'ubicaciones.id')
                ->select(DB::raw("COALESCE(ubicaciones.nombre, 'Sin ubicación') as label"), DB::raw('COUNT(*) as total'))
                ->groupBy('label')
                ->orderByDesc('total')
                ->when($limit > 0, fn ($q) => $q->limit($limit))
                ->get();

            return [
                'labels' => $rows->pluck('label')->all(),
                'series' => $rows->map(fn ($r) => (int) $r->total)->all(),
            ];
        }

        $col = $group === 'tipo_equipo' ? 'tipo_equipo' : 'estado';
        $empty = $group === 'tipo_equipo' ? 'Sin tipo' : 'Sin estado';

        $rows = $base->select(DB::raw("COALESCE(NULLIF(TRIM(equipos_informaticos.{$col}), ''), '{$empty}') as label"), DB::raw('COUNT(*) as total'))
            ->groupBy('label')
            ->orderByDesc('total')
            ->when($limit > 0, fn ($q) => $q->limit($limit))
            ->get();

        return [
            'labels' => $rows->map(fn ($r) => ucfirst((string) $r->label))->all(),
            'series' => $rows->map(fn ($r) => (int) $r->total)->all(),
        ];
    }

    private function queryCalibrables(string $metric, string $group, int $limit, Carbon $today, int $proyectoId, bool $hasScope): array
    {
        if (!$hasScope) {
            return ['labels' => [], 'series' => []];
        }

        $base = AparatoCalibrable::query();
        if ($proyectoId > 0) {
            $base->where('aparatos_calibrables.proyecto_id', $proyectoId);
        }
        if ($metric === 'count_calibracion_vencida' && Schema::hasColumn('aparatos_calibrables', 'proxima_calibracion')) {
            $base->whereDate('aparatos_calibrables.proxima_calibracion', '<', $today);
        }

        if ($group === 'ubicacion') {
            $rows = $base->leftJoin('ubicaciones', 'aparatos_calibrables.ubicacion_id', '=', 'ubicaciones.id')
                ->select(DB::raw("COALESCE(ubicaciones.nombre, 'Sin ubicación') as label"), DB::raw('COUNT(*) as total'))
                ->groupBy('label')
                ->orderByDesc('total')
                ->when($limit > 0, fn ($q) => $q->limit($limit))
                ->get();

            return [
                'labels' => $rows->pluck('label')->all(),
                'series' => $rows->map(fn ($r) => (int) $r->total)->all(),
            ];
        }

        $col = $group === 'categoria' ? 'categoria' : 'estado';
        $empty = $group === 'categoria' ? 'Sin categoría' : 'Sin estado';

        $rows = $base->select(DB::raw("COALESCE(NULLIF(TRIM(aparatos_calibrables.{$col}), ''), '{$empty}') as label"), DB::raw('COUNT(*) as total'))
            ->groupBy('label')
            ->orderByDesc('total')
            ->when($limit > 0, fn ($q) => $q->limit($limit))
            ->get();

        return [
            'labels' => $rows->map(fn ($r) => ucfirst((string) $r->label))->all(),
            'series' => $rows->map(fn ($r) => (int) $r->total)->all(),
        ];
    }

    private function queryDocumentos(string $metric, string $group, string $range, int $limit, Carbon $today, int $proyectoId, bool $hasScope): array
    {
        if (!$hasScope) {
            return ['labels' => [], 'series' => []];
        }

        $base = Documento::query();
        if ($proyectoId > 0) {
            $base->where('documentos.proyecto_id', $proyectoId);
        }
        $this->applyDateRange($base, 'documentos', 'fecha_documento', $this->resolveStartDate($range, $today));

        if ($group === 'month') {
            [$buckets, $labels] = $this->initMonthBuckets($range, $today);
            foreach ($base->select(['documentos.fecha_documento', 'documentos.created_at', 'documentos.size'])->get() as $row) {
                $rawDate = !empty($row->fecha_documento) ? $row->fecha_documento : $row->created_at;
                if (!$rawDate) continue;
                $k = Carbon::parse($rawDate)->format('Y-m');
                if (array_key_exists($k, $buckets)) {
                    $buckets[$k] += $metric === 'sum_size_mb' ? ((float) ($row->size ?? 0) / 1048576) : 1;
                }
            }

            return [
                'labels' => $labels,
                'series' => array_map(fn ($v) => $metric === 'sum_size_mb' ? round($v, 2) : (int) $v, array_values($buckets)),
            ];
        }

        $col = $group === 'ot' ? 'ot' : 'tipo';
        $empty = $group === 'ot' ? 'Sin CC' : 'Sin tipo';
        $agg = $metric === 'sum_size_mb' ? 'SUM(COALESCE(documentos.size, 0)) / 1048576' : 'COUNT(*)';

        $rows = $base->select(DB::raw("COALESCE(NULLIF(TRIM(documentos.{$col}), ''), '{$empty}') as label"), DB::raw("{$agg} as agg_val"))
            ->groupBy('label')
            ->orderByDesc('agg_val')
            ->when($limit > 0, fn ($q) => $q->limit($limit))
            ->get();

        return [
            'labels' => $rows->map(fn ($r) => ucfirst((string) $r->label))->all(),
            'series' => $rows->map(fn ($r) => $this->formatAggValue($metric, $r->agg_val))->all(),
        ];
    }

    private function queryClientes(string $range, Carbon $today, int $proyectoId, bool $hasScope): array
    {
        if (!$hasScope) {
            return ['labels' => [], 'series' => []];
        }

        [$buckets, $labels] = $this->initMonthBuckets($range, $today);
        $startDate = $this->resolveStartDate($range, $today);

        $rows = Cliente::query()
            ->when($proyectoId > 0, fn ($q) => $q->where('proyecto_id', $proyectoId))
            ->when($startDate, fn ($q) => $q->where('created_at', '>=', $startDate))
            ->select('created_at')
            ->get();

        foreach ($rows as $r) {
            if (!$r->created_at) continue;
            $k = Carbon::parse($r->created_at)->format('Y-m');
            if (array_key_exists($k, $buckets)) {
                $buckets[$k] += 1;
            }
        }

        return [
            'labels' => $labels,
            'series' => array_map('intval', array_values($buckets)),
        ];
    }

    private function queryEpis(string $group, string $range, int $limit, Carbon $today, int $proyectoId, bool $hasScope): array
    {
        if (!$hasScope) {
            return ['labels' => [], 'series' => []];
        }

        $base = EntregaEpi::query();
        if ($proyectoId > 0) {
            $base->whereHas('personal.proyectos', fn ($q) => $q->where('proyectos.id', $proyectoId));
        }
        $this->applyDateRange($base, 'entregas_epis', 'fecha_entrega', $this->resolveStartDate($range, $today));

        if ($group === 'month') {
            [$buckets, $labels] = $this->initMonthBuckets($range, $today);
            foreach ($base->select(['entregas_epis.fecha_entrega', 'entregas_epis.created_at'])->get() as $row) {
                $rawDate = !empty($row->fecha_entrega) ? $row->fecha_entrega : $row->created_at;
                if (!$rawDate) continue;
                $k = Carbon::parse($rawDate)->format('Y-m');
                if (array_key_exists($k, $buckets)) {
                    $buckets[$k] += 1;
                }
            }
            return [
                'labels' => $labels,
                'series' => array_map('intval', array_values($buckets)),
            ];
        }

        if ($group === 'trabajador') {
            $rows = $base->leftJoin('personal', 'entregas_epis.personal_id', '=', 'personal.id')
                ->select(
                    DB::raw("COALESCE(NULLIF(TRIM(CONCAT(COALESCE(personal.name, ''), ' ', COALESCE(personal.apellido, ''))), ''), 'Sin trabajador') as label"),
                    DB::raw('COUNT(*) as total')
                )
                ->groupBy('label')
                ->orderByDesc('total')
                ->when($limit > 0, fn ($q) => $q->limit($limit))
                ->get();

            return [
                'labels' => $rows->pluck('label')->all(),
                'series' => $rows->map(fn ($r) => (int) $r->total)->all(),
            ];
        }

        $rows = $base->select(DB::raw("COALESCE(NULLIF(TRIM(entregas_epis.tipo_documento), ''), 'Entrega EPI') as label"), DB::raw('COUNT(*) as total'))
            ->groupBy('label')
            ->orderByDesc('total')
            ->get();

        return [
            'labels' => $rows->map(fn ($r) => ucfirst((string) $r->label))->all(),
            'series' => $rows->map(fn ($r) => (int) $r->total)->all(),
        ];
    }

    private function queryEventosMaquinaria(string $group, string $range, Carbon $today, int $proyectoId, bool $hasScope, $user): array
    {
        if (!$hasScope) {
            return ['labels' => [], 'series' => []];
        }

        $allowedTypes = [];
        if ($user->can('herramientas.view')) {
            $allowedTypes[] = HerramientaPlanta::class;
        }
        if ($user->can('equipos.view')) {
            $allowedTypes[] = EquipoInformatico::class;
        }
        if ($user->can('calibrables.view')) {
            $allowedTypes[] = AparatoCalibrable::class;
        }
        if (empty($allowedTypes)) {
            return ['labels' => [], 'series' => []];
        }

        $base = Evento::query()->whereIn('eventable_type', $allowedTypes);

        if ($proyectoId > 0) {
            $herrIds = in_array(HerramientaPlanta::class, $allowedTypes, true) ? HerramientaPlanta::where('proyecto_id', $proyectoId)->pluck('id')->all() : [];
            $eqIds = in_array(EquipoInformatico::class, $allowedTypes, true) ? EquipoInformatico::where('proyecto_id', $proyectoId)->pluck('id')->all() : [];
            $calIds = in_array(AparatoCalibrable::class, $allowedTypes, true) ? AparatoCalibrable::where('proyecto_id', $proyectoId)->pluck('id')->all() : [];

            $base->where(function ($q) use ($allowedTypes, $herrIds, $eqIds, $calIds) {
                if (in_array(HerramientaPlanta::class, $allowedTypes, true)) {
                    $q->orWhere(function ($q2) use ($herrIds) {
                        $q2->where('eventable_type', HerramientaPlanta::class)->whereIn('eventable_id', $herrIds ?: [-1]);
                    });
                }
                if (in_array(EquipoInformatico::class, $allowedTypes, true)) {
                    $q->orWhere(function ($q2) use ($eqIds) {
                        $q2->where('eventable_type', EquipoInformatico::class)->whereIn('eventable_id', $eqIds ?: [-1]);
                    });
                }
                if (in_array(AparatoCalibrable::class, $allowedTypes, true)) {
                    $q->orWhere(function ($q2) use ($calIds) {
                        $q2->where('eventable_type', AparatoCalibrable::class)->whereIn('eventable_id', $calIds ?: [-1]);
                    });
                }
            });
        }

        $this->applyDateRange($base, 'eventos', 'fecha', $this->resolveStartDate($range, $today));

        if ($group === 'month') {
            [$buckets, $labels] = $this->initMonthBuckets($range, $today);
            foreach ($base->select(['fecha', 'created_at'])->get() as $row) {
                $rawDate = !empty($row->fecha) ? $row->fecha : $row->created_at;
                if (!$rawDate) continue;
                $k = Carbon::parse($rawDate)->format('Y-m');
                if (array_key_exists($k, $buckets)) {
                    $buckets[$k] += 1;
                }
            }
            return [
                'labels' => $labels,
                'series' => array_map('intval', array_values($buckets)),
            ];
        }

        if ($group === 'tipo_month') {
            [$emptyBuckets, $labels] = $this->initMonthBuckets($range, $today);
            $types = [
                'averia' => ['label' => 'Avería', 'color' => '#ef4444'],
                'reparacion' => ['label' => 'Reparación', 'color' => '#f59e0b'],
                'calibracion' => ['label' => 'Calibración', 'color' => '#2563eb'],
            ];

            $rows = $base->select(['tipo', 'fecha', 'created_at'])->get();
            $series = [];
            $colors = [];

            foreach ($types as $tKey => $meta) {
                $buckets = $emptyBuckets;
                foreach ($rows as $row) {
                    if (strtolower(trim((string) $row->tipo)) !== $tKey) continue;
                    $rawDate = !empty($row->fecha) ? $row->fecha : $row->created_at;
                    if (!$rawDate) continue;
                    $k = Carbon::parse($rawDate)->format('Y-m');
                    if (array_key_exists($k, $buckets)) {
                        $buckets[$k] += 1;
                    }
                }
                $series[] = [
                    'name' => $meta['label'],
                    'data' => array_map('intval', array_values($buckets)),
                ];
                $colors[] = $meta['color'];
            }

            return [
                'labels' => $labels,
                'stacked' => true,
                'colors' => $colors,
                'series' => $series,
            ];
        }

        $rows = $base->select(DB::raw("COALESCE(NULLIF(TRIM(tipo), ''), 'otro') as label"), DB::raw('COUNT(*) as total'))
            ->groupBy('label')
            ->orderByDesc('total')
            ->get();

        $map = [
            'averia' => 'Avería reportada',
            'reparacion' => 'Reparación',
            'calibracion' => 'Calibración',
            'responsable' => 'Cambio de responsable',
            'entrada' => 'Entrada en almacén',
        ];

        return [
            'labels' => $rows->map(fn ($r) => $map[strtolower((string) $r->label)] ?? ucfirst((string) $r->label))->all(),
            'series' => $rows->map(fn ($r) => (int) $r->total)->all(),
        ];
    }
}
