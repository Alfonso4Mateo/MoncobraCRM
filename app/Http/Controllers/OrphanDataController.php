<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class OrphanDataController extends Controller
{
    private const CATALOGO_MODELOS = [
        'Personal' => ['label' => 'Personal (RRHH)', 'class' => \App\Models\Personal::class, 'area' => 'Personal (RRHH)', 'type' => 'pivot', 'pivot_table' => 'personal_proyecto'],
        'Curso' => ['label' => 'Cursos', 'class' => \App\Models\Curso::class, 'area' => 'Cursos / PRL', 'type' => 'pivot', 'pivot_table' => 'curso_proyecto'],
        'User' => ['label' => 'Usuarios', 'class' => \App\Models\User::class, 'area' => 'Usuarios', 'type' => 'pivot', 'pivot_table' => 'proyecto_user'],

        'Puesto' => ['label' => 'Puestos', 'class' => \App\Models\Puesto::class, 'area' => 'PRL / Formación', 'type' => 'column'],
        'PuestoTrabajo' => ['label' => 'Puestos de trabajo', 'class' => \App\Models\PuestoTrabajo::class, 'area' => 'PRL / Formación', 'type' => 'column'],
        'Epi' => ['label' => 'EPIs', 'class' => \App\Models\Epi::class, 'area' => 'PRL / Formación', 'type' => 'column'],
        'EntregaEpi' => ['label' => 'Entregas de EPI', 'class' => \App\Models\EntregaEpi::class, 'area' => 'PRL / Formación', 'type' => 'column'],

        'Cliente' => ['label' => 'Clientes', 'class' => \App\Models\Cliente::class, 'area' => 'Comercial / Facturación', 'type' => 'column'],
        'Presupuesto' => ['label' => 'Presupuestos', 'class' => \App\Models\Presupuesto::class, 'area' => 'Comercial / Facturación', 'type' => 'column'],
        'PedidoCliente' => ['label' => 'Pedidos de cliente', 'class' => \App\Models\PedidoCliente::class, 'area' => 'Comercial / Facturación', 'type' => 'column'],
        'AlbaranCliente' => ['label' => 'Albaranes de cliente', 'class' => \App\Models\AlbaranCliente::class, 'area' => 'Comercial / Facturación', 'type' => 'column'],
        'Bolsa' => ['label' => 'Bolsas / Contratos', 'class' => \App\Models\Bolsa::class, 'area' => 'Comercial / Facturación', 'type' => 'column'],
        'FacturacionManual' => ['label' => 'Facturación manual', 'class' => \App\Models\FacturacionManual::class, 'area' => 'Comercial / Facturación', 'type' => 'column'],

        'Almacen' => ['label' => 'Almacenes', 'class' => \App\Models\Almacen::class, 'area' => 'Inventario / Almacén', 'type' => 'column'],
        'Inventario' => ['label' => 'Registros de inventario', 'class' => \App\Models\Inventario::class, 'area' => 'Inventario / Almacén', 'type' => 'column'],
        'InventarioVariante' => ['label' => 'Variantes de inventario', 'class' => \App\Models\InventarioVariante::class, 'area' => 'Inventario / Almacén', 'type' => 'column'],
        'InventarioArticulo' => ['label' => 'Artículos de inventario', 'class' => \App\Models\InventarioArticulo::class, 'area' => 'Inventario / Almacén', 'type' => 'column'],
        'InventarioMovimiento' => ['label' => 'Movimientos de inventario', 'class' => \App\Models\InventarioMovimiento::class, 'area' => 'Inventario / Almacén', 'type' => 'column'],
        'Articulo' => ['label' => 'Artículos', 'class' => \App\Models\Articulo::class, 'area' => 'Inventario / Almacén', 'type' => 'column'],
        'EntradaStock' => ['label' => 'Entradas de stock', 'class' => \App\Models\EntradaStock::class, 'area' => 'Inventario / Almacén', 'type' => 'column'],
        'SalidaStock' => ['label' => 'Salidas de stock', 'class' => \App\Models\SalidaStock::class, 'area' => 'Inventario / Almacén', 'type' => 'column'],
        'TrasladoStock' => ['label' => 'Traslados de stock', 'class' => \App\Models\TrasladoStock::class, 'area' => 'Inventario / Almacén', 'type' => 'column'],

        'EquipoInformatico' => ['label' => 'Equipos informáticos', 'class' => \App\Models\EquipoInformatico::class, 'area' => 'Activos y Mantenimiento', 'type' => 'column'],
        'HerramientaPlanta' => ['label' => 'Herramientas de planta', 'class' => \App\Models\HerramientaPlanta::class, 'area' => 'Activos y Mantenimiento', 'type' => 'column'],
        'AparatoCalibrable' => ['label' => 'Aparatos calibrables', 'class' => \App\Models\AparatoCalibrable::class, 'area' => 'Activos y Mantenimiento', 'type' => 'column'],
        'FamiliaHerramienta' => ['label' => 'Familias de herramienta', 'class' => \App\Models\FamiliaHerramienta::class, 'area' => 'Activos y Mantenimiento', 'type' => 'column'],
        'ClaseHerramienta' => ['label' => 'Clases de herramienta', 'class' => \App\Models\ClaseHerramienta::class, 'area' => 'Activos y Mantenimiento', 'type' => 'column'],
        'Ubicacion' => ['label' => 'Ubicaciones', 'class' => \App\Models\Ubicacion::class, 'area' => 'Activos y Mantenimiento', 'type' => 'column'],

        'Documento' => ['label' => 'Documentos', 'class' => \App\Models\Documento::class, 'area' => 'Otros / Documentación', 'type' => 'column'],
        'EtiquetaQr' => ['label' => 'Etiquetas QR', 'class' => \App\Models\EtiquetaQr::class, 'area' => 'Otros / Documentación', 'type' => 'column'],
        'QrCarpeta' => ['label' => 'Carpetas QR', 'class' => \App\Models\QrCarpeta::class, 'area' => 'Otros / Documentación', 'type' => 'column'],
        'CentroCoste' => ['label' => 'Centros de coste', 'class' => \App\Models\CentroCoste::class, 'area' => 'Otros / Documentación', 'type' => 'column'],
    ];

    /**
     * Relaciones obligatorias adicionales a verificar (solo si la columna y tabla existen).
     */
    private const RELACIONES_CRITICAS = [
        'Presupuesto' => [['column' => 'cliente_id', 'table' => 'clientes', 'label' => 'Cliente inexistente o vacío']],
        'PedidoCliente' => [['column' => 'cliente_id', 'table' => 'clientes', 'label' => 'Cliente inexistente o vacío']],
        'AlbaranCliente' => [['column' => 'cliente_id', 'table' => 'clientes', 'label' => 'Cliente inexistente o vacío']],
        'EntregaEpi' => [
            ['column' => 'personal_id', 'table' => 'personals', 'label' => 'Trabajador inexistente o vacío'],
            ['column' => 'epi_id', 'table' => 'epis', 'label' => 'EPI inexistente o vacío'],
        ],
        'InventarioMovimiento' => [['column' => 'almacen_id', 'table' => 'almacenes', 'label' => 'Almacén inexistente o vacío']],
    ];

    private const HIDDEN_DETAIL_FIELDS = [
        'password',
        'remember_token',
        'two_factor_secret',
        'two_factor_recovery_codes',
    ];

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request): View
    {
        $this->authorizeSuperAdmin();
        $proyectos = Proyecto::query()->orderBy('nombre')->get();
        $allRecords = $this->scanCatalog($proyectos);

        $areaFilter = (string) $request->query('area', 'all');
        $moduleFilter = (string) $request->query('modulo', 'all');
        $reasonFilter = (string) $request->query('motivo', 'all');
        $query = trim((string) $request->query('q', ''));

        $records = $allRecords
            ->when($areaFilter !== 'all', fn (Collection $items) => $items->where('area', $areaFilter))
            ->when($moduleFilter !== 'all', fn (Collection $items) => $items->where('model_key', $moduleFilter))
            ->when($reasonFilter !== 'all', fn (Collection $items) => $items->where('reason_code', $reasonFilter))
            ->when($query !== '', fn (Collection $items) => $items->filter(function (object $item) use ($query): bool {
                $needle = mb_strtolower($query);

                return str_contains(mb_strtolower($item->reference), $needle)
                    || str_contains(mb_strtolower($item->context ?? ''), $needle)
                    || str_contains(mb_strtolower($item->model_key), $needle)
                    || str_contains(mb_strtolower($item->label), $needle)
                    || str_contains(mb_strtolower($item->area), $needle)
                    || str_contains(mb_strtolower($item->suggested_proyecto_nombre ?? ''), $needle)
                    || str_contains((string) $item->id, $query);
            }))
            ->values();

        $perPage = 50;
        $page = max(1, (int) $request->query('page', 1));
        $registros = new LengthAwarePaginator(
            $records->forPage($page, $perPage)->values(),
            $records->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $resumenModulos = $allRecords->countBy('model_key');
        $resumenAreas = $allRecords->countBy('area');
        $resumenMotivos = $allRecords->countBy('reason_code');
        $areas = collect(self::CATALOGO_MODELOS)->pluck('area')->unique()->values();

        return view('admin.orphans.index', [
            'resumenModulos' => $resumenModulos,
            'resumenAreas' => $resumenAreas,
            'resumenMotivos' => $resumenMotivos,
            'areas' => $areas,
            'registros' => $registros,
            'proyectos' => $proyectos,
            'proyectoActivoId' => $this->resolveProyectoForCorrelativo($request),
            'areaFiltro' => $areaFilter,
            'moduloFiltro' => $moduleFilter,
            'motivoFiltro' => $reasonFilter,
            'query' => $query,
            'catalogoModelos' => self::CATALOGO_MODELOS,
            'totalHuerfanos' => $allRecords->count(),
            'totalSugeridos' => $allRecords->whereNotNull('suggested_proyecto_id')->count(),
        ]);
    }

    public function detail(Request $request): JsonResponse
    {
        $this->authorizeSuperAdmin();
        $validated = $request->validate([
            'item' => ['required', 'string', 'regex:/^[A-Za-z0-9_]+:\d+$/'],
        ]);

        [$key, $record, $definition] = collect($this->resolveItems([$validated['item']]))->first();
        $proyectos = Proyecto::query()->orderBy('nombre')->get();
        $lookups = $this->buildLookups(collect([['key' => $key, 'record' => $record]]));
        $suggestion = $this->suggestProyectoFor($record, $lookups, $proyectos);
        $dependencies = $this->detectDependencies($record);

        $attributes = collect($record->getAttributes())
            ->reject(fn ($value, string $field) => in_array($field, self::HIDDEN_DETAIL_FIELDS, true))
            ->map(function ($value, string $field): array {
                $display = $value;
                if (is_bool($value)) {
                    $display = $value ? 'Sí' : 'No';
                } elseif (is_array($value)) {
                    $display = json_encode($value, JSON_UNESCAPED_UNICODE);
                } elseif ($value === null || $value === '') {
                    $display = '—';
                }

                return [
                    'field' => $field,
                    'value' => (string) $display,
                ];
            })
            ->values();

        return response()->json([
            'key' => $key,
            'label' => $definition['label'] ?? $key,
            'area' => $definition['area'] ?? 'Sistema',
            'id' => $record->getKey(),
            'reference' => $this->referenceFor($record),
            'context' => $this->contextFor($record, $lookups),
            'created_at' => $record->created_at?->format('d/m/Y H:i') ?? '—',
            'updated_at' => $record->updated_at?->format('d/m/Y H:i') ?? '—',
            'suggested_proyecto_id' => $suggestion['proyecto_id'],
            'suggested_proyecto_nombre' => $suggestion['proyecto_nombre'],
            'suggestion_source' => $suggestion['source'],
            'dependencies' => $dependencies,
            'has_dependencies' => collect($dependencies)->sum('count') > 0,
            'attributes' => $attributes,
        ]);
    }

    public function assign(Request $request): RedirectResponse
    {
        $this->authorizeSuperAdmin();
        $validated = $request->validate([
            'proyecto_id' => ['required', 'exists:proyectos,id'],
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['required', 'string', 'regex:/^[A-Za-z0-9_]+:\d+$/'],
        ]);

        $assigned = DB::transaction(function () use ($validated, $request): int {
            $count = 0;
            foreach ($this->resolveItems($validated['items']) as [$key, $record, $definition]) {
                if ($definition['type'] === 'pivot') {
                    $alreadyAssigned = $record->proyectos()->whereKey($validated['proyecto_id'])->exists();
                    $record->proyectos()->syncWithoutDetaching([$validated['proyecto_id']]);
                    if (!$alreadyAssigned) {
                        $this->logPivotChange($record, 'rescatado', $validated['proyecto_id'], $request);
                    }
                } else {
                    $record->forceFill(['proyecto_id' => $validated['proyecto_id']])->save();
                    if (!class_uses_recursive($record, \App\Models\Concerns\Auditable::class)) {
                        $this->logManualChange($record, 'rescatado', $validated['proyecto_id'], $request);
                    }
                }
                $count++;
            }

            return $count;
        });

        return back()->with('success', "{$assigned} registro(s) rescatado(s) y asignado(s) al proyecto destino.");
    }

    public function destroy(Request $request): RedirectResponse
    {
        $this->authorizeSuperAdmin();
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*' => ['required', 'string', 'regex:/^[A-Za-z0-9_]+:\d+$/'],
        ]);

        [$deleted, $failed] = DB::transaction(function () use ($validated, $request): array {
            $deleted = 0;
            $failed = [];

            foreach ($this->resolveItems($validated['items']) as [$key, $record]) {
                try {
                    $reference = $this->referenceFor($record);
                    $record->delete();
                    if (!class_uses_recursive($record, \App\Models\Concerns\Auditable::class)) {
                        $this->logManualChange($record, 'eliminado', null, $request, $reference);
                    }
                    $deleted++;
                } catch (QueryException $exception) {
                    $failed[] = "{$key}:{$record->getKey()} ({$this->referenceFor($record)})";
                }
            }

            return [$deleted, $failed];
        });

        $message = "{$deleted} registro(s) eliminado(s).";
        if ($failed !== []) {
            $message .= ' No se pudieron eliminar por dependencias o historial: ' . implode(', ', $failed) . '.';
        }

        return back()->with($failed === [] ? 'success' : 'warning', $message);
    }

    private function authorizeSuperAdmin(): void
    {
        abort_unless(auth()->user()?->role === 'superadmin', 403);
    }

    private function scanCatalog(Collection $proyectos): Collection
    {
        $rawItems = collect();
        $seenKeys = [];

        foreach (self::CATALOGO_MODELOS as $key => $definition) {
            $class = $definition['class'];
            if (!class_exists($class)) {
                continue;
            }

            $model = new $class();
            $table = $model->getTable();
            if (!Schema::hasTable($table)) {
                continue;
            }

            if ($definition['type'] === 'pivot') {
                if (!method_exists($model, 'proyectos') || !Schema::hasTable($definition['pivot_table'])) {
                    continue;
                }
                $query = $class::query()->doesntHave('proyectos');
                if ($key === 'User') {
                    $query->where('role', '!=', 'superadmin');
                }
                foreach ($query->get() as $record) {
                    $uid = "{$key}:{$record->getKey()}";
                    $seenKeys[$uid] = true;
                    $rawItems->push([
                        'key' => $key,
                        'definition' => $definition,
                        'record' => $record,
                        'reason_code' => 'sin_sede',
                        'reason' => 'Sin sede asignada',
                        'can_assign_project' => true,
                    ]);
                }
            } elseif (Schema::hasColumn($table, 'proyecto_id')) {
                $query = $class::query()->where(function ($builder) use ($table) {
                    $builder->whereNull('proyecto_id')
                        ->orWhereNotExists(function ($subquery) use ($table) {
                            $subquery->select(DB::raw(1))
                                ->from('proyectos')
                                ->whereColumn('proyectos.id', $table . '.proyecto_id');
                        });
                });

                foreach ($query->get() as $record) {
                    $uid = "{$key}:{$record->getKey()}";
                    $seenKeys[$uid] = true;
                    $isNullProject = $record->proyecto_id === null;
                    $rawItems->push([
                        'key' => $key,
                        'definition' => $definition,
                        'record' => $record,
                        'reason_code' => $isNullProject ? 'sin_sede' : 'proyecto_inexistente',
                        'reason' => $isNullProject ? 'Sin sede asignada' : 'Proyecto inexistente',
                        'can_assign_project' => true,
                    ]);
                }
            }

            // Detección adicional de relaciones principales rotas (sin duplicar los ya detectados)
            foreach (self::RELACIONES_CRITICAS[$key] ?? [] as $rel) {
                $column = $rel['column'];
                $targetTable = $rel['table'];
                if (!Schema::hasColumn($table, $column) || !Schema::hasTable($targetTable)) {
                    continue;
                }

                $brokenQuery = $class::query()->where(function ($builder) use ($table, $column, $targetTable) {
                    $builder->whereNull($column)
                        ->orWhereNotExists(function ($subquery) use ($table, $column, $targetTable) {
                            $subquery->select(DB::raw(1))
                                ->from($targetTable)
                                ->whereColumn($targetTable . '.id', $table . '.' . $column);
                        });
                });

                foreach ($brokenQuery->get() as $record) {
                    $uid = "{$key}:{$record->getKey()}";
                    if (isset($seenKeys[$uid])) {
                        continue;
                    }
                    $seenKeys[$uid] = true;
                    $rawItems->push([
                        'key' => $key,
                        'definition' => $definition,
                        'record' => $record,
                        'reason_code' => 'relacion_rota',
                        'reason' => $rel['label'],
                        'can_assign_project' => false,
                    ]);
                }
            }
        }

        $lookups = $this->buildLookups($rawItems);

        return $rawItems->map(function (array $entry) use ($lookups, $proyectos): object {
            /** @var Model $record */
            $record = $entry['record'];
            $definition = $entry['definition'];
            $suggestion = $this->suggestProyectoFor($record, $lookups, $proyectos);

            return (object) [
                'model_key' => $entry['key'],
                'label' => $definition['label'] ?? $entry['key'],
                'area' => $definition['area'],
                'id' => $record->getKey(),
                'reference' => $this->referenceFor($record),
                'context' => $this->contextFor($record, $lookups),
                'reason_code' => $entry['reason_code'],
                'reason' => $entry['reason'],
                'can_assign_project' => $entry['can_assign_project'],
                'suggested_proyecto_id' => $suggestion['proyecto_id'],
                'suggested_proyecto_nombre' => $suggestion['proyecto_nombre'],
                'suggestion_source' => $suggestion['source'],
                'created_at' => $record->created_at ?? null,
            ];
        })->sortBy([
            ['area', 'asc'],
            ['model_key', 'asc'],
            ['id', 'asc'],
        ])->values();
    }

    private function resolveItems(array $items): iterable
    {
        foreach ($items as $item) {
            [$key, $id] = explode(':', $item, 2);
            $definition = self::CATALOGO_MODELOS[$key] ?? null;
            if (!$definition || !class_exists($definition['class'])) {
                throw ValidationException::withMessages(['items' => "El modelo {$key} no está disponible."]);
            }

            $model = new $definition['class']();
            if (!Schema::hasTable($model->getTable())) {
                throw ValidationException::withMessages(['items' => "La tabla de {$key} no está disponible."]);
            }
            if ($definition['type'] === 'column' && !Schema::hasColumn($model->getTable(), 'proyecto_id')) {
                throw ValidationException::withMessages(['items' => "{$key} no admite asignación por proyecto."]);
            }
            if ($definition['type'] === 'pivot' && !method_exists($model, 'proyectos')) {
                throw ValidationException::withMessages(['items' => "{$key} no tiene relación de proyectos."]);
            }
            if ($definition['type'] === 'pivot' && !Schema::hasTable($definition['pivot_table'])) {
                throw ValidationException::withMessages(['items' => "La tabla de relación de {$key} no está disponible."]);
            }

            $record = $definition['class']::query()->find((int) $id);
            if (!$record) {
                throw ValidationException::withMessages(['items' => "No existe {$key}:{$id}."]);
            }

            yield [$key, $record, $definition];
        }
    }

    private function referenceFor(Model $model): string
    {
        $class = class_basename($model);
        if ($class === 'Personal') {
            $reference = trim(implode(' ', array_filter([
                $model->getAttribute('name'),
                $model->getAttribute('apellido'),
            ])));
            if ($model->getAttribute('id_rrhh')) {
                $reference .= ' (RRHH: ' . $model->getAttribute('id_rrhh') . ')';
            }
            return $reference !== '' ? $reference : 'Registro #' . $model->getKey();
        }

        if ($class === 'User') {
            $name = trim((string) $model->getAttribute('name'));
            $email = trim((string) $model->getAttribute('email'));
            return $name !== '' ? "{$name} ({$email})" : ($email !== '' ? $email : 'Registro #' . $model->getKey());
        }

        foreach ([
            'numero_pedido', 'numero_salida', 'numero_entrada', 'numero_traslado', 'numero',
            'empresa_nombre', 'nombre', 'name', 'titulo', 'referencia_manual', 'numero_referencia',
            'codigo', 'descripcion',
        ] as $field) {
            $value = $model->getAttribute($field);
            if (is_scalar($value) && trim((string) $value) !== '') {
                return trim((string) $value);
            }
        }

        return 'Registro #' . $model->getKey();
    }

    private function buildLookups(Collection $entries): array
    {
        $ids = [
            'clientes' => [],
            'almacenes' => [],
            'puestos' => [],
            'ubicaciones' => [],
            'personals' => [],
            'users' => [],
        ];

        foreach ($entries as $entry) {
            $record = $entry['record'];
            if ($v = $record->getAttribute('cliente_id')) {
                $ids['clientes'][] = (int) $v;
            }
            if ($v = $record->getAttribute('almacen_id')) {
                $ids['almacenes'][] = (int) $v;
            }
            if ($v = $record->getAttribute('puesto_id')) {
                $ids['puestos'][] = (int) $v;
            }
            if ($v = $record->getAttribute('ubicacion_id')) {
                $ids['ubicaciones'][] = (int) $v;
            }
            if ($v = $record->getAttribute('personal_id')) {
                $ids['personals'][] = (int) $v;
            }
            foreach (['user_id', 'created_by', 'responsable_id'] as $userField) {
                if ($v = $record->getAttribute($userField)) {
                    $ids['users'][] = (int) $v;
                }
            }
        }

        $lookups = [
            'clientes' => [],
            'almacenes' => [],
            'puestos' => [],
            'ubicaciones' => [],
            'personals' => [],
            'users' => [],
        ];

        if ($ids['clientes'] !== [] && Schema::hasTable('clientes')) {
            $nameCol = Schema::hasColumn('clientes', 'nombre') ? 'nombre' : (Schema::hasColumn('clientes', 'empresa_nombre') ? 'empresa_nombre' : null);
            $cols = array_values(array_filter(['id', $nameCol, Schema::hasColumn('clientes', 'proyecto_id') ? 'proyecto_id' : null]));
            $lookups['clientes'] = DB::table('clientes')->whereIn('id', array_unique($ids['clientes']))->get($cols)->keyBy('id')->all();
        }

        if ($ids['almacenes'] !== [] && Schema::hasTable('almacenes')) {
            $cols = array_values(array_filter(['id', Schema::hasColumn('almacenes', 'nombre') ? 'nombre' : null, Schema::hasColumn('almacenes', 'proyecto_id') ? 'proyecto_id' : null]));
            $lookups['almacenes'] = DB::table('almacenes')->whereIn('id', array_unique($ids['almacenes']))->get($cols)->keyBy('id')->all();
        }

        if ($ids['puestos'] !== [] && Schema::hasTable('puestos')) {
            $cols = array_values(array_filter(['id', Schema::hasColumn('puestos', 'nombre') ? 'nombre' : null, Schema::hasColumn('puestos', 'proyecto_id') ? 'proyecto_id' : null]));
            $lookups['puestos'] = DB::table('puestos')->whereIn('id', array_unique($ids['puestos']))->get($cols)->keyBy('id')->all();
        }

        if ($ids['ubicaciones'] !== [] && Schema::hasTable('ubicaciones')) {
            $cols = array_values(array_filter(['id', Schema::hasColumn('ubicaciones', 'nombre') ? 'nombre' : null, Schema::hasColumn('ubicaciones', 'proyecto_id') ? 'proyecto_id' : null]));
            $lookups['ubicaciones'] = DB::table('ubicaciones')->whereIn('id', array_unique($ids['ubicaciones']))->get($cols)->keyBy('id')->all();
        }

        if ($ids['personals'] !== [] && Schema::hasTable('personals')) {
            $cols = array_values(array_filter(['id', Schema::hasColumn('personals', 'name') ? 'name' : null, Schema::hasColumn('personals', 'apellido') ? 'apellido' : null]));
            $personals = DB::table('personals')->whereIn('id', array_unique($ids['personals']))->get($cols)->keyBy('id')->all();
            $pivotProjects = Schema::hasTable('personal_proyecto')
                ? DB::table('personal_proyecto')->whereIn('personal_id', array_unique($ids['personals']))->get()->groupBy('personal_id')
                : collect();
            foreach ($personals as $id => $row) {
                $row->proyecto_ids = $pivotProjects->get($id, collect())->pluck('proyecto_id')->unique()->values()->all();
            }
            $lookups['personals'] = $personals;
        }

        if ($ids['users'] !== [] && Schema::hasTable('users')) {
            $users = DB::table('users')->whereIn('id', array_unique($ids['users']))->get(['id', 'name', 'email'])->keyBy('id')->all();
            $pivotProjects = Schema::hasTable('proyecto_user')
                ? DB::table('proyecto_user')->whereIn('user_id', array_unique($ids['users']))->get()->groupBy('user_id')
                : collect();
            foreach ($users as $id => $row) {
                $row->proyecto_ids = $pivotProjects->get($id, collect())->pluck('proyecto_id')->unique()->values()->all();
            }
            $lookups['users'] = $users;
        }

        return $lookups;
    }

    private function contextFor(Model $model, array $lookups): string
    {
        $parts = [];

        if ($cid = $model->getAttribute('cliente_id')) {
            $cliente = $lookups['clientes'][(int) $cid] ?? null;
            $cname = $cliente->nombre ?? $cliente->empresa_nombre ?? ('ID ' . $cid);
            $parts[] = 'Cliente: ' . $cname;
        }

        if ($pid = $model->getAttribute('personal_id')) {
            $personal = $lookups['personals'][(int) $pid] ?? null;
            $pname = $personal ? trim(($personal->name ?? '') . ' ' . ($personal->apellido ?? '')) : ('ID ' . $pid);
            $parts[] = 'Trabajador: ' . ($pname !== '' ? $pname : ('ID ' . $pid));
        }

        if ($aid = $model->getAttribute('almacen_id')) {
            $almacen = $lookups['almacenes'][(int) $aid] ?? null;
            $parts[] = 'Almacén: ' . ($almacen->nombre ?? ('ID ' . $aid));
        }

        if ($dni = $model->getAttribute('dni')) {
            $parts[] = 'DNI: ' . $dni;
        }

        if ($estado = $model->getAttribute('estado')) {
            $parts[] = 'Estado: ' . $estado;
        }

        foreach (['total', 'importe_total', 'importe', 'cantidad', 'stock'] as $numField) {
            $val = $model->getAttribute($numField);
            if ($val !== null && $val !== '' && is_numeric($val)) {
                $label = in_array($numField, ['cantidad', 'stock'], true) ? ucfirst($numField) : 'Importe';
                $suffix = in_array($numField, ['cantidad', 'stock'], true) ? '' : ' €';
                $parts[] = $label . ': ' . number_format((float) $val, in_array($numField, ['cantidad', 'stock'], true) ? 0 : 2, ',', '.') . $suffix;
                break;
            }
        }

        foreach (['user_id', 'created_by'] as $userField) {
            if ($uid = $model->getAttribute($userField)) {
                $user = $lookups['users'][(int) $uid] ?? null;
                if ($user) {
                    $parts[] = 'Usuario: ' . $user->name;
                }
                break;
            }
        }

        if ($parts === [] && ($desc = $model->getAttribute('descripcion'))) {
            $parts[] = mb_strimwidth(trim((string) $desc), 0, 80, '...');
        }

        return implode(' · ', array_slice($parts, 0, 4));
    }

    private function suggestProyectoFor(Model $model, array $lookups, Collection $proyectos): array
    {
        $proyectosById = $proyectos->keyBy('id');

        $candidates = [
            ['field' => 'cliente_id', 'bucket' => 'clientes', 'source' => 'Según cliente'],
            ['field' => 'almacen_id', 'bucket' => 'almacenes', 'source' => 'Según almacén'],
            ['field' => 'puesto_id', 'bucket' => 'puestos', 'source' => 'Según puesto'],
            ['field' => 'ubicacion_id', 'bucket' => 'ubicaciones', 'source' => 'Según ubicación'],
        ];

        foreach ($candidates as $cand) {
            $fk = $model->getAttribute($cand['field']);
            if (!$fk) {
                continue;
            }
            $row = $lookups[$cand['bucket']][(int) $fk] ?? null;
            $pid = $row->proyecto_id ?? null;
            if ($pid && $proyectosById->has((int) $pid)) {
                return [
                    'proyecto_id' => (int) $pid,
                    'proyecto_nombre' => $proyectosById->get((int) $pid)->nombre,
                    'source' => $cand['source'],
                ];
            }
        }

        if ($pid = $model->getAttribute('personal_id')) {
            $row = $lookups['personals'][(int) $pid] ?? null;
            $pIds = array_values(array_filter($row->proyecto_ids ?? [], fn ($id) => $proyectosById->has((int) $id)));
            if (count($pIds) === 1) {
                return [
                    'proyecto_id' => (int) $pIds[0],
                    'proyecto_nombre' => $proyectosById->get((int) $pIds[0])->nombre,
                    'source' => 'Según trabajador (sede única)',
                ];
            }
        }

        foreach (['user_id', 'created_by'] as $userField) {
            if ($uid = $model->getAttribute($userField)) {
                $row = $lookups['users'][(int) $uid] ?? null;
                $pIds = array_values(array_filter($row->proyecto_ids ?? [], fn ($id) => $proyectosById->has((int) $id)));
                if (count($pIds) === 1) {
                    return [
                        'proyecto_id' => (int) $pIds[0],
                        'proyecto_nombre' => $proyectosById->get((int) $pIds[0])->nombre,
                        'source' => 'Según usuario creador (sede única)',
                    ];
                }
            }
        }

        return [
            'proyecto_id' => null,
            'proyecto_nombre' => null,
            'source' => null,
        ];
    }

    private function detectDependencies(Model $record): array
    {
        $table = $record->getTable();
        $keyName = $record->getKeyName();
        $id = $record->getKey();
        $driver = DB::getDriverName();
        $dependencies = [];

        if (in_array($driver, ['mysql', 'mariadb'], true)) {
            $dbName = DB::getDatabaseName();
            $refs = DB::table('information_schema.KEY_COLUMN_USAGE')
                ->where('REFERENCED_TABLE_SCHEMA', $dbName)
                ->where('REFERENCED_TABLE_NAME', $table)
                ->where('REFERENCED_COLUMN_NAME', $keyName)
                ->get(['TABLE_NAME', 'COLUMN_NAME']);

            foreach ($refs as $ref) {
                $refTable = $ref->TABLE_NAME;
                $refCol = $ref->COLUMN_NAME;
                if (!Schema::hasTable($refTable) || !Schema::hasColumn($refTable, $refCol)) {
                    continue;
                }
                $count = DB::table($refTable)->where($refCol, $id)->count();
                if ($count > 0) {
                    $dependencies[] = [
                        'table' => $refTable,
                        'column' => $refCol,
                        'count' => $count,
                    ];
                }
            }
        }

        return $dependencies;
    }

    private function logPivotChange(Model $record, string $action, ?int $projectId, Request $request): void
    {
        $this->logManualChange($record, $action, $projectId, $request);
    }

    private function logManualChange(
        Model $record,
        string $action,
        ?int $projectId,
        Request $request,
        ?string $reference = null
    ): void {
        activity()
            ->causedBy($request->user())
            ->performedOn($record)
            ->withProperties([
                'reference_name' => $reference ?? $this->referenceFor($record),
                'proyecto_id' => $projectId,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ])
            ->log("Registro {$action} desde el centro de saneamiento");
    }
}
