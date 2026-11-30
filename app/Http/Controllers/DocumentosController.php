<?php

namespace App\Http\Controllers;

use App\Models\AlbaranCliente;
use App\Models\Documento;
use App\Models\HistorialPrl;
use App\Models\InventarioMovimiento;
use App\Models\PedidoCliente;
use App\Models\Presupuesto;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Throwable;

class DocumentosController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $this->authorize('documentos.view');

        $tipos = $this->documentTypes();
        $tipoActual = (string) $request->query('tipo');

        if (! array_key_exists($tipoActual, $tipos)) {
            $tipoActual = array_key_first($tipos) ?? 'cargados';
        }

        $counts = $this->documentCounts();
        $search = trim((string) $request->query('q', ''));
        $documentosAll = $this->buildDocumentos($tipoActual, $search !== '');

        if ($search !== '') {
            $documentosAll = $this->filterDocuments($documentosAll, $search);
        }

        $perPage = 10;
        $page = max(1, (int) $request->query('page', 1));

        $documentos = new LengthAwarePaginator(
            $documentosAll->forPage($page, $perPage)->values(),
            $documentosAll->count(),
            $perPage,
            $page,
            [
                'path' => $request->url(),
                'query' => $request->except('page', 'doc'),
            ]
        );

        $docId = (string) $request->query('doc', '');
        $documentoActivo = $docId !== ''
            ? $documentosAll->firstWhere('id', $docId)
            : null;

        if (! $documentoActivo) {
            $documentoActivo = $documentos->first();
        }

        return view('documentos.index', [
            'tipos' => $tipos,
            'tipoActual' => $tipoActual,
            'counts' => $counts,
            'documentos' => $documentos,
            'documentoActivo' => $documentoActivo,
        ]);
    }

    public function create()
    {
        $this->authorize('documentos.create');

        return view('documentos.create', [
            'tiposCarga' => $this->uploadTypes(),
        ]);
    }

    public function store(Request $request)
    {
        $this->authorize('documentos.create');

        $proyectoId = $this->resolveActiveProyectoId($request);

        $allowedUploadTypes = array_keys($this->uploadTypes());

        $this->validate($request, [
            'documentos' => 'required|array|min:1',
            'documentos.*' => 'required|file|max:10240|mimes:pdf,jpg,jpeg,png,xml',
            'fecha_documento' => 'nullable|date',
            'numero_documento' => 'nullable|string|max:120',
            'ot_documento' => 'nullable|string|max:120',
            'cliente_documento' => 'nullable|string|max:191',
            'tipo' => ['nullable', 'string', Rule::in($allowedUploadTypes)],
            'nombre_trabajador' => 'nullable|string|max:150',
            'id_rrhh' => 'nullable|string|max:80',
        ]);

        $tipo = $request->input('tipo') ?: 'otros';
        $created = 0;
        $createdPaths = [];

        try {
            DB::transaction(function () use ($request, $tipo, &$created, &$createdPaths, $proyectoId) {
                $baseMeta = [
                    'uploaded_at' => now()->toDateTimeString(),
                    'uploaded_by' => auth()->id(),
                ];

                $clienteStr = trim((string) $request->input('cliente_documento', '')) ?: null;

                if (in_array($tipo, ['certificados', 'riesgos', 'plantillas_epi'], true)) {
                    $nombreTrab = trim((string) $request->input('nombre_trabajador', ''));
                    $idRrhh = trim((string) $request->input('id_rrhh', ''));

                    if ($nombreTrab !== '') {
                        $baseMeta['nombre_trabajador'] = $nombreTrab;
                    }
                    if ($idRrhh !== '') {
                        $baseMeta['id_rrhh'] = $idRrhh;
                    }
                    if ($nombreTrab !== '' || $idRrhh !== '') {
                        $clienteStr = trim($nombreTrab . ($idRrhh !== '' ? " (ID: {$idRrhh})" : ''));
                    }
                }

                foreach ($request->file('documentos', []) as $file) {
                    $storedName = now()->format('YmdHis') . '_' . Str::random(8) . '_' . preg_replace('/[^A-Za-z0-9_.-]/', '_', $file->getClientOriginalName());
                    $path = Storage::disk('public')->putFileAs('documentos/' . $tipo, $file, $storedName);
                    $createdPaths[] = $path;

                    Documento::create([
                        'proyecto_id' => $proyectoId,
                        'tipo' => $tipo,
                        'numero_documento' => $request->input('numero_documento'),
                        'fecha_documento' => $request->input('fecha_documento'),
                        'ot' => $request->input('ot_documento'),
                        'cliente' => $clienteStr,
                        'original_name' => $file->getClientOriginalName(),
                        'stored_name' => $storedName,
                        'path' => $path,
                        'mime_type' => $file->getClientMimeType(),
                        'size' => $file->getSize(),
                        'meta' => $baseMeta,
                        'user_id' => auth()->id(),
                    ]);

                    $created++;
                }
            });
        } catch (Throwable $exception) {
            foreach ($createdPaths as $createdPath) {
                if ($createdPath && Storage::disk('public')->exists($createdPath)) {
                    Storage::disk('public')->delete($createdPath);
                }
            }

            report($exception);

            return back()
                ->withInput()
                ->withErrors(['documentos' => 'No se pudo guardar el documento. Intenta de nuevo.']);
        }

        $message = $created === 1
            ? 'Documento cargado correctamente.'
            : $created . ' documentos cargados correctamente.';

        $redirectTipo = in_array($tipo, ['certificados', 'riesgos', 'plantillas_epi'], true) ? $tipo : 'cargados';

        return redirect()->route('documentos.index', ['tipo' => $redirectTipo])->with('status', $message);
    }

    public function download(Documento $documento)
    {
        $this->authorize('documentos.download');
        $this->authorizeDocumentoTipo((string) $documento->tipo);
        $proyectoId = $this->resolveProyectoForCorrelativo(request());
        if ((int) $documento->proyecto_id !== $proyectoId) {
            abort(404);
        }

        abort_unless(Storage::disk('public')->exists($documento->path), 404);

        return Storage::disk('public')->download($documento->path, $documento->original_name);
    }

    public function preview(Documento $documento)
    {
        $this->authorize('documentos.download');
        $this->authorizeDocumentoTipo((string) $documento->tipo);
        $proyectoId = $this->resolveProyectoForCorrelativo(request());
        if ((int) $documento->proyecto_id !== $proyectoId) {
            abort(404);
        }

        abort_unless(Storage::disk('public')->exists($documento->path), 404);

        $absPath = Storage::disk('public')->path($documento->path);
        $mime = $documento->mime_type ?: mime_content_type($absPath);
        $safeFilename = str_replace(['"', "\r", "\n"], '', $documento->original_name ?: basename($documento->path));

        return response()->file($absPath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $safeFilename . '"',
        ]);
    }

    public function downloadPrl(HistorialPrl $historial)
    {
        $this->authorize('documentos.download');
        $this->authorize('personal.view');
        $this->authorizeHistorialPrlProyecto($historial);

        abort_unless($historial->archivo_path && Storage::disk('public')->exists($historial->archivo_path), 404);

        $trabajador = Str::slug(trim(($historial->personal?->name ?? '') . ' ' . ($historial->personal?->apellido ?? ''))) ?: 'trabajador';
        $prefijo = $historial->tipo === 'riesgos' ? 'informe-riesgos' : 'plantilla-epi';
        $ext = pathinfo($historial->archivo_path, PATHINFO_EXTENSION) ?: 'pdf';

        return Storage::disk('public')->download($historial->archivo_path, "{$prefijo}-{$trabajador}.{$ext}");
    }

    public function previewPrl(HistorialPrl $historial)
    {
        $this->authorize('documentos.download');
        $this->authorize('personal.view');
        $this->authorizeHistorialPrlProyecto($historial);

        abort_unless($historial->archivo_path && Storage::disk('public')->exists($historial->archivo_path), 404);

        $absPath = Storage::disk('public')->path($historial->archivo_path);
        $mime = mime_content_type($absPath) ?: 'application/pdf';
        $safeFilename = str_replace(['"', "\r", "\n"], '', basename($historial->archivo_path));

        return response()->file($absPath, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . $safeFilename . '"',
        ]);
    }

    private function authorizeHistorialPrlProyecto(HistorialPrl $historial): void
    {
        $proyectoId = $this->resolveProyectoForCorrelativo(request());
        $pertenece = $historial->personal()
            ->whereHas('proyectos', fn ($q) => $q->where('proyectos.id', $proyectoId))
            ->exists();

        abort_unless($pertenece, 404);
    }

    private function authorizeDocumentoTipo(string $tipo): void
    {
        $permiso = match ($tipo) {
            'albaranes' => 'albaranes.view',
            'presupuestos' => 'presupuestos.view',
            'pedidos' => 'pedidos.view',
            'entradas', 'salidas', 'traslados' => 'inventario.view',
            'certificados' => 'cursos.view',
            'riesgos', 'plantillas_epi' => 'personal.view',
            'epi' => 'personal.tallas',
            default => null,
        };

        if ($permiso !== null) {
            $this->authorize($permiso);
        }
    }

    public function destroy(Documento $documento)
    {
        $this->authorize('documentos.delete');
        $proyectoId = $this->resolveActiveProyectoId(request());
        if ((int) $documento->proyecto_id !== $proyectoId) {
            abort(404);
        }

        $pathEnUso = $documento->path && (
            Documento::where('id', '!=', $documento->id)->where('path', $documento->path)->exists()
            || DB::table('curso_personal')->where('archivo_diploma', $documento->path)->exists()
            || DB::table('historial_cursos')->where('archivo_diploma', $documento->path)->exists()
        );

        if ($documento->path && !$pathEnUso && Storage::disk('public')->exists($documento->path)) {
            Storage::disk('public')->delete($documento->path);
        }

        $redirectTipo = in_array($documento->tipo, ['certificados', 'riesgos', 'plantillas_epi'], true)
            ? $documento->tipo
            : 'cargados';

        $documento->delete();

        return redirect()->route('documentos.index', ['tipo' => $redirectTipo])
            ->with('status', 'Documento eliminado correctamente.');
    }

    // ====================================================================
    // CONSTRUCCIÓN DINÁMICA BASADA EN PERMISOS
    // ====================================================================

    private function documentTypes(): array
    {
        $user = auth()->user();
        $tipos = [];

        if ($user->can('albaranes.view')) {
            $tipos['albaranes'] = ['label' => 'Albaranes', 'icon' => 'fa-file-lines'];
        }
        if ($user->can('presupuestos.view')) {
            $tipos['presupuestos'] = ['label' => 'Presupuestos', 'icon' => 'fa-file-invoice'];
        }
        if ($user->can('pedidos.view')) {
            $tipos['pedidos'] = ['label' => 'Pedidos', 'icon' => 'fa-cart-shopping'];
        }
        if ($user->can('inventario.view')) {
            $tipos['entradas'] = ['label' => 'Registro entrada', 'icon' => 'fa-truck'];
            $tipos['salidas'] = ['label' => 'Registro salida', 'icon' => 'fa-box-open'];
            $tipos['traslados'] = ['label' => 'Traslados', 'icon' => 'fa-shuffle'];
        }
        if ($user->can('cursos.view')) {
            $tipos['certificados'] = ['label' => 'Certificados', 'icon' => 'fa-certificate'];
        }
        if ($user->can('personal.view')) {
            $tipos['riesgos'] = ['label' => 'Informes de Riesgo', 'icon' => 'fa-triangle-exclamation'];
            $tipos['plantillas_epi'] = ['label' => 'Plantillas EPI', 'icon' => 'fa-hard-hat'];
        }

        $tipos['cargados'] = ['label' => 'Cargados', 'icon' => 'fa-cloud-arrow-up'];

        return $tipos;
    }

    private function uploadTypes(): array
    {
        $user = auth()->user();
        $tipos = [];

        if ($user->can('albaranes.view')) {
            $tipos['albaranes'] = ['label' => 'Albaranes'];
        }
        if ($user->can('presupuestos.view')) {
            $tipos['presupuestos'] = ['label' => 'Presupuestos'];
        }
        if ($user->can('pedidos.view')) {
            $tipos['pedidos'] = ['label' => 'Pedidos'];
        }
        if ($user->can('personal.tallas')) {
            $tipos['epi'] = ['label' => 'EPI'];
        }
        if ($user->can('inventario.view')) {
            $tipos['salidas'] = ['label' => 'Salida de material'];
        }
        if ($user->can('cursos.view')) {
            $tipos['certificados'] = ['label' => 'Certificados'];
        }
        if ($user->can('personal.edit')) {
            $tipos['riesgos'] = ['label' => 'Informe de Riesgos'];
            $tipos['plantillas_epi'] = ['label' => 'Plantilla de EPI'];
        }

        $tipos['factura'] = ['label' => 'Factura'];
        $tipos['otros'] = ['label' => 'Otros'];

        return $tipos;
    }

    private function documentCounts(): array
    {
        $user = auth()->user();
        $counts = [];
        $proyectoId = $this->resolveProyectoForCorrelativo(request());

        if ($user->can('albaranes.view')) {
            $counts['albaranes'] = AlbaranCliente::where('proyecto_id', $proyectoId)->count();
        }
        if ($user->can('presupuestos.view')) {
            $counts['presupuestos'] = Presupuesto::where('proyecto_id', $proyectoId)->count();
        }
        if ($user->can('pedidos.view')) {
            $counts['pedidos'] = PedidoCliente::where('proyecto_id', $proyectoId)->count();
        }
        if ($user->can('inventario.view')) {
            $counts['entradas'] = InventarioMovimiento::where('proyecto_id', $proyectoId)
                ->where('tipo', 'ENTRADA')
                ->where('estado', 'REGISTRADO')
                ->count();
            $counts['salidas'] = InventarioMovimiento::where('proyecto_id', $proyectoId)
                ->where('tipo', 'SALIDA')
                ->where('estado', 'REGISTRADO')
                ->count();
            $counts['traslados'] = InventarioMovimiento::where('proyecto_id', $proyectoId)
                ->where('tipo', 'TRASLADO')
                ->where('estado', 'REGISTRADO')
                ->count();
        }
        if ($user->can('cursos.view')) {
            $counts['certificados'] = Documento::where('proyecto_id', $proyectoId)->where('tipo', 'certificados')->count();
        }
        if ($user->can('personal.view')) {
            $prlRiesgos = HistorialPrl::where('tipo', 'riesgos')
                ->whereHas('personal.proyectos', fn ($q) => $q->where('proyectos.id', $proyectoId))
                ->count();
            $docsRiesgos = Documento::where('proyecto_id', $proyectoId)->where('tipo', 'riesgos')->count();
            $counts['riesgos'] = $prlRiesgos + $docsRiesgos;

            $prlEpis = HistorialPrl::where('tipo', 'epi')
                ->whereHas('personal.proyectos', fn ($q) => $q->where('proyectos.id', $proyectoId))
                ->count();
            $docsEpis = Documento::where('proyecto_id', $proyectoId)->where('tipo', 'plantillas_epi')->count();
            $counts['plantillas_epi'] = $prlEpis + $docsEpis;
        }

        $counts['cargados'] = Documento::where('proyecto_id', $proyectoId)
            ->whereNotIn('tipo', ['certificados', 'riesgos', 'plantillas_epi'])
            ->count();

        return $counts;
    }

    private function buildDocumentos(string $tipo, bool $hasSearch = false): Collection
    {
        $limit = $hasSearch ? 2000 : 250;

        return match ($tipo) {
            'albaranes' => $this->fromAlbaranes($limit),
            'presupuestos' => $this->fromPresupuestos($limit),
            'pedidos' => $this->fromPedidos($limit),
            'entradas' => $this->fromKardex('ENTRADA', 'entradas', 'Entrada de stock', $limit),
            'salidas' => $this->fromKardex('SALIDA', 'salidas', 'Salida de stock', $limit),
            'traslados' => $this->fromKardex('TRASLADO', 'traslados', 'Traslado de stock', $limit),
            'cargados' => $this->fromCargados($limit),
            'certificados' => $this->fromCertificados($limit),
            'riesgos' => $this->fromDocumentosPrl('riesgos', $limit),
            'plantillas_epi' => $this->fromDocumentosPrl('plantillas_epi', $limit),
            default => collect(),
        };
    }

    private function fromCargados(int $limit = 250): Collection
    {
        $proyectoId = $this->resolveProyectoForCorrelativo(request());

        return Documento::query()
            ->where('proyecto_id', $proyectoId)
            ->whereNotIn('tipo', ['certificados', 'riesgos', 'plantillas_epi'])
            ->orderByDesc('fecha_documento')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->map(function (Documento $documento) {
                $acciones = [];

                if (auth()->user()->can('documentos.download')) {
                    $acciones[] = [
                        'label' => 'Previsualizar',
                        'icon' => 'fa-eye',
                        'url' => route('documentos.preview', $documento),
                        'preview' => true,
                    ];
                    $acciones[] = [
                        'label' => 'Descargar',
                        'icon' => 'fa-cloud-arrow-down',
                        'url' => route('documentos.download', $documento),
                    ];
                }

                if (auth()->user()->can('documentos.delete')) {
                    $acciones[] = [
                        'label' => 'Borrar',
                        'icon' => 'fa-trash',
                        'url' => route('documentos.destroy', $documento),
                        'method' => 'DELETE',
                        'confirm' => '¿Seguro que quieres borrar este documento?',
                    ];
                }

                return [
                    'id' => (string) $documento->id,
                    'codigo' => $documento->numero_documento ?: ('DOC-' . str_pad((string) $documento->id, 4, '0', STR_PAD_LEFT)),
                    'fecha' => optional($documento->fecha_documento)->format('d/m/Y') ?: optional($documento->created_at)->format('d/m/Y') ?: '—',
                    'persona' => $documento->cliente ?: 'Sin cliente',
                    'estado' => 'ARCHIVADO',
                    'estado_clase' => 'status-success',
                    'total' => $documento->size ? number_format($documento->size / 1024, 2, ',', '.') . ' KB' : '—',
                    'totales' => ['base' => '—', 'iva' => '—', 'total' => '—'],
                    'tipo' => 'cargados',
                    'titulo' => $documento->original_name,
                    'meta' => [
                        ['label' => 'Tipo', 'value' => ucfirst($documento->tipo ?: 'otros')],
                        ['label' => 'OT', 'value' => $documento->ot ?: '—'],
                        ['label' => 'Cliente', 'value' => $documento->cliente ?: '—'],
                        ['label' => 'Mime', 'value' => $documento->mime_type ?: '—'],
                    ],
                    'lineas' => [],
                    'acciones' => $acciones,
                ];
            });
    }

    private function fromAlbaranes(int $limit = 250): Collection
    {
        $proyectoId = $this->resolveProyectoForCorrelativo(request());

        return AlbaranCliente::with('cliente')
            ->where('proyecto_id', $proyectoId)
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->map(function (AlbaranCliente $albaran) {
                $estado = $this->estadoMap($albaran->estado);
                $codigo = $albaran->numero ?: ($albaran->documento ?: 'ALB-' . str_pad((string) $albaran->id, 4, '0', STR_PAD_LEFT));

                $acciones = [];

                if (auth()->user()->can('albaranes.download')) {
                    $acciones[] = [
                        'label' => 'Ver PDF',
                        'icon' => 'fa-file-pdf',
                        'url' => route('albaranes.pdf', $albaran),
                    ];
                    $acciones[] = [
                        'label' => 'Descargar',
                        'icon' => 'fa-cloud-arrow-down',
                        'url' => route('albaranes.pdf.file', $albaran),
                    ];
                }

                if (auth()->user()->can('albaranes.manage')) {
                    $acciones[] = [
                        'label' => 'Editar',
                        'icon' => 'fa-pen',
                        'url' => route('albaranes.edit', $albaran),
                    ];
                }

                return [
                    'id' => (string) $albaran->id,
                    'codigo' => $codigo,
                    'fecha' => optional($albaran->fecha)->format('d/m/Y') ?: '—',
                    'persona' => $albaran->cliente?->empresa_nombre ?: 'Sin cliente',
                    'estado' => $estado['label'],
                    'estado_clase' => $estado['class'],
                    'total' => $this->formatTotal($albaran->total),
                    'totales' => $this->totales($albaran->total),
                    'tipo' => 'albaranes',
                    'titulo' => $albaran->titulo ?: 'Documento sin titulo',
                    'meta' => [
                        ['label' => 'Cliente', 'value' => $albaran->cliente?->empresa_nombre ?: 'Sin cliente'],
                        ['label' => 'OT', 'value' => $albaran->ot ?: '—'],
                        ['label' => 'Pedido', 'value' => $albaran->pedido_cliente ?: '—'],
                        ['label' => 'Documento', 'value' => $albaran->documento ?: '—'],
                    ],
                    'lineas' => $this->lineasFromArray($albaran->lista_articulos),
                    'acciones' => $acciones,
                ];
            });
    }

    private function fromPresupuestos(int $limit = 250): Collection
    {
        $proyectoId = $this->resolveProyectoForCorrelativo(request());

        return Presupuesto::with(['cliente', 'pedidosClientes'])
            ->where('proyecto_id', $proyectoId)
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->map(function (Presupuesto $presupuesto) {
                $estado = $this->estadoMap($presupuesto->estado);
                $codigo = $presupuesto->numero ?: ($presupuesto->documento ?: 'PRE-' . str_pad((string) $presupuesto->id, 4, '0', STR_PAD_LEFT));

                $acciones = [];

                if (auth()->user()->can('presupuestos.view')) {
                    $acciones[] = [
                        'label' => 'Ver detalle',
                        'icon' => 'fa-eye',
                        'url' => route('presupuestos.show', $presupuesto),
                    ];
                }

                if (auth()->user()->can('presupuestos.download')) {
                    $acciones[] = [
                        'label' => 'Ver documento',
                        'icon' => 'fa-file-pdf',
                        'url' => route('presupuestos.pdf', $presupuesto),
                    ];
                }

                if (auth()->user()->can('presupuestos.manage')) {
                    $acciones[] = [
                        'label' => 'Editar',
                        'icon' => 'fa-pen',
                        'url' => route('presupuestos.edit', $presupuesto),
                    ];
                }

                return [
                    'id' => (string) $presupuesto->id,
                    'codigo' => $codigo,
                    'fecha' => optional($presupuesto->fecha)->format('d/m/Y') ?: '—',
                    'persona' => $presupuesto->cliente?->empresa_nombre ?: 'Sin cliente',
                    'estado' => $estado['label'],
                    'estado_clase' => $estado['class'],
                    'total' => $this->formatTotal($presupuesto->total),
                    'totales' => $this->totales($presupuesto->total),
                    'tipo' => 'presupuestos',
                    'titulo' => $presupuesto->titulo ?: 'Presupuesto sin titulo',
                    'meta' => [
                        ['label' => 'Cliente', 'value' => $presupuesto->cliente?->empresa_nombre ?: 'Sin cliente'],
                        ['label' => 'OT', 'value' => $presupuesto->ot ?: '—'],
                        ['label' => 'Documento', 'value' => $presupuesto->documento ?: '—'],
                        ['label' => 'Numero', 'value' => $presupuesto->numero ?: '—'],
                        ['label' => 'Pedido', 'value' => $presupuesto->pedidosClientes?->numero_pedido ?: '—'],
                    ],
                    'lineas' => $this->lineasFromArray($presupuesto->lista_articulos),
                    'acciones' => $acciones,
                ];
            });
    }

    private function fromPedidos(int $limit = 250): Collection
    {
        $proyectoId = $this->resolveProyectoForCorrelativo(request());

        return PedidoCliente::with(['cliente', 'presupuesto'])
            ->where('proyecto_id', $proyectoId)
            ->orderByDesc('fecha_pedido')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->map(function (PedidoCliente $pedido) {
                $estado = $this->estadoMap($pedido->estado);
                $codigo = $pedido->numero_pedido ?: 'PED-' . str_pad((string) $pedido->id, 4, '0', STR_PAD_LEFT);

                $acciones = [];

                if (auth()->user()->can('pedidos.view')) {
                    $acciones[] = [
                        'label' => 'Ver detalle',
                        'icon' => 'fa-eye',
                        'url' => route('pedidos-clientes.albaranes', $pedido),
                    ];
                }

                return [
                    'id' => (string) $pedido->id,
                    'codigo' => $codigo,
                    'fecha' => optional($pedido->fecha_pedido)->format('d/m/Y') ?: '—',
                    'persona' => $pedido->cliente?->empresa_nombre ?: 'Sin cliente',
                    'estado' => $estado['label'],
                    'estado_clase' => $estado['class'],
                    'total' => $this->formatTotal($pedido->total),
                    'totales' => $this->totales($pedido->total),
                    'tipo' => 'pedidos',
                    'titulo' => $pedido->descripcion_general ?: 'Pedido cliente',
                    'meta' => [
                        ['label' => 'Cliente', 'value' => $pedido->cliente?->empresa_nombre ?: 'Sin cliente'],
                        ['label' => 'OT', 'value' => $pedido->ot ?: '—'],
                        ['label' => 'Numero pedido', 'value' => $pedido->numero_pedido ?: '—'],
                        ['label' => 'Presupuesto', 'value' => $pedido->presupuesto?->numero ?: '—'],
                    ],
                    'lineas' => $this->lineasFromArray($pedido->lista_articulos),
                    'acciones' => $acciones,
                ];
            });
    }

    private function fromKardex(string $tipoKardex, string $tipoVista, string $tituloBase, int $limit = 250): Collection
    {
        $proyectoId = $this->resolveProyectoForCorrelativo(request());
        $tipoRuta = mb_strtolower($tipoKardex);

        return InventarioMovimiento::with(['personal', 'usuario', 'almacenOrigen', 'almacenDestino', 'lineas.variante.articulo'])
            ->where('proyecto_id', $proyectoId)
            ->where('tipo', $tipoKardex)
            ->where('estado', 'REGISTRADO')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->map(function (InventarioMovimiento $mov) use ($tipoKardex, $tipoVista, $tipoRuta, $tituloBase) {
                $solicitante = $mov->personal
                    ? trim($mov->personal->name . ' ' . $mov->personal->apellido)
                    : ($mov->usuario?->name ?: 'Sistema');

                $totalUds = (int) $mov->lineas->sum('cantidad');
                $acciones = [];

                if ($tipoKardex === 'SALIDA' && $mov->personal_id && auth()->user()->can('inventario.manage')) {
                    $acciones[] = [
                        'label' => 'Ver documento EPI',
                        'icon' => 'fa-file-pdf',
                        'url' => route('inventario.salida.documento', $mov->id),
                    ];
                }

                if (auth()->user()->can('inventario.view')) {
                    $acciones[] = [
                        'label' => 'Ver detalle',
                        'icon' => 'fa-eye',
                        'url' => route('inventario.acciones.show', ['tipo' => $tipoRuta, 'id' => $mov->id]),
                    ];
                }

                $meta = [
                    ['label' => 'Responsable / Receptor', 'value' => $solicitante],
                    ['label' => 'OT / Ref.', 'value' => $mov->ot ?: ($mov->documento_referencia ?: '—')],
                    ['label' => 'Almacén origen', 'value' => $mov->almacenOrigen?->nombre ?: '—'],
                ];

                if ($tipoKardex !== 'SALIDA') {
                    $meta[] = ['label' => 'Almacén destino', 'value' => $mov->almacenDestino?->nombre ?: '—'];
                } else {
                    $meta[] = ['label' => 'Unidades totales', 'value' => $totalUds . ' uds.'];
                }

                $lineas = $mov->lineas->take(8)->map(function ($linea) {
                    $v = $linea->variante;
                    $art = $v?->articulo;
                    $sku = $v?->codigo ?: '';
                    $nombre = $v?->nombre ?: ($art?->nombre ?: 'Artículo');

                    return [
                        'nombre' => $sku !== '' ? "[{$sku}] {$nombre}" : $nombre,
                        'cantidad' => (int) $linea->cantidad,
                        'importe' => null,
                    ];
                })->values()->all();

                return [
                    'id' => (string) $mov->id,
                    'codigo' => $mov->numero_documento ?: ('MOV-' . str_pad((string) $mov->id, 4, '0', STR_PAD_LEFT)),
                    'fecha' => optional($mov->created_at)->format('d/m/Y') ?: '—',
                    'persona' => $solicitante,
                    'estado' => 'REGISTRADO',
                    'estado_clase' => 'status-success',
                    'total' => $totalUds . ' uds.',
                    'totales' => ['base' => '—', 'iva' => '—', 'total' => $totalUds . ' uds.'],
                    'tipo' => $tipoVista,
                    'titulo' => $mov->documento_referencia ?: $tituloBase,
                    'meta' => $meta,
                    'lineas' => $lineas,
                    'acciones' => $acciones,
                ];
            });
    }

    private function fromCertificados(int $limit = 250): Collection
    {
        $proyectoId = $this->resolveProyectoForCorrelativo(request());

        return Documento::query()
            ->where('proyecto_id', $proyectoId)
            ->where('tipo', 'certificados')
            ->orderByDesc('fecha_documento')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->map(function (Documento $documento) {
                $acciones = [];
                if (auth()->user()->can('documentos.download')) {
                    $acciones[] = ['label' => 'Previsualizar', 'icon' => 'fa-eye', 'url' => route('documentos.preview', $documento), 'preview' => true];
                    $acciones[] = ['label' => 'Descargar', 'icon' => 'fa-cloud-arrow-down', 'url' => route('documentos.download', $documento)];
                }
                if (auth()->user()->can('documentos.delete')) {
                    $acciones[] = ['label' => 'Borrar', 'icon' => 'fa-trash', 'url' => route('documentos.destroy', $documento), 'method' => 'DELETE', 'confirm' => '¿Seguro que quieres borrar este certificado?'];
                }

                $metaDatos = is_array($documento->meta) ? $documento->meta : json_decode((string) $documento->meta, true) ?? [];

                return [
                    'id' => (string) $documento->id,
                    'codigo' => 'CERT-' . str_pad((string) $documento->id, 4, '0', STR_PAD_LEFT),
                    'fecha' => optional($documento->fecha_documento)->format('d/m/Y') ?: optional($documento->created_at)->format('d/m/Y') ?: '—',
                    'persona' => $documento->cliente ?: 'Trabajador sin asignar',
                    'estado' => 'VIGENTE',
                    'estado_clase' => 'status-success',
                    'total' => $documento->size ? number_format($documento->size / 1024, 2, ',', '.') . ' KB' : '—',
                    'totales' => ['base' => '—', 'iva' => '—', 'total' => '—'],
                    'tipo' => 'certificados',
                    'titulo' => $documento->original_name,
                    'meta' => [
                        ['label' => 'Trabajador', 'value' => $metaDatos['nombre_trabajador'] ?? '—'],
                        ['label' => 'ID RRHH', 'value' => $metaDatos['id_rrhh'] ?? '—'],
                        ['label' => 'Subido el', 'value' => $metaDatos['uploaded_at'] ?? '—'],
                    ],
                    'lineas' => [],
                    'acciones' => $acciones,
                ];
            });
    }

    private function fromDocumentosPrl(string $tipo, int $limit = 250): Collection
    {
        $proyectoId = $this->resolveProyectoForCorrelativo(request());
        $tipoHistorial = $tipo === 'riesgos' ? 'riesgos' : 'epi';
        $tituloEstandar = $tipo === 'riesgos' ? 'Informe de Riesgos' : 'Plantilla EPI';
        $prefijo = $tipo === 'riesgos' ? 'RSG-' : 'EPI-';

        // 1. Registros reales subidos desde la ficha del trabajador (HistorialPrl)
        $desdePersonal = HistorialPrl::with('personal')
            ->where('tipo', $tipoHistorial)
            ->whereHas('personal.proyectos', fn ($q) => $q->where('proyectos.id', $proyectoId))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->map(function (HistorialPrl $hist) use ($tipo, $tituloEstandar, $prefijo) {
                $trabajador = $hist->personal;
                $nombreCompleto = $trabajador
                    ? trim($trabajador->name . ' ' . $trabajador->apellido)
                    : 'Trabajador eliminado';

                $esVigente = $trabajador && (
                    ($hist->tipo === 'riesgos' && $trabajador->documento_riesgos === $hist->archivo_path)
                    || ($hist->tipo === 'epi' && $trabajador->documento_epi === $hist->archivo_path)
                );

                $acciones = [];
                if (auth()->user()->can('documentos.download')) {
                    $acciones[] = [
                        'label' => 'Previsualizar',
                        'icon' => 'fa-eye',
                        'url' => route('documentos.prl.preview', $hist),
                        'preview' => true,
                    ];
                    $acciones[] = [
                        'label' => 'Descargar',
                        'icon' => 'fa-cloud-arrow-down',
                        'url' => route('documentos.prl.download', $hist),
                    ];
                }
                if ($trabajador && auth()->user()->can('personal.view')) {
                    $acciones[] = [
                        'label' => 'Ficha trabajador',
                        'icon' => 'fa-user',
                        'url' => route('personal.show', $trabajador),
                    ];
                }

                $sizeKb = ($hist->archivo_path && Storage::disk('public')->exists($hist->archivo_path))
                    ? number_format(Storage::disk('public')->size($hist->archivo_path) / 1024, 2, ',', '.') . ' KB'
                    : '—';

                return [
                    'id' => 'prl-' . $hist->id,
                    'codigo' => $prefijo . str_pad((string) $hist->id, 4, '0', STR_PAD_LEFT),
                    'fecha' => optional($hist->created_at)->format('d/m/Y') ?: '—',
                    'persona' => $nombreCompleto . ($trabajador?->id_rrhh ? ' · ' . $trabajador->id_rrhh : ''),
                    'estado' => $esVigente ? 'VIGENTE' : 'HISTÓRICO',
                    'estado_clase' => $esVigente ? 'status-success' : 'status-muted',
                    'total' => $sizeKb,
                    'totales' => ['base' => '—', 'iva' => '—', 'total' => '—'],
                    'tipo' => $tipo,
                    'titulo' => basename((string) $hist->archivo_path) ?: $tituloEstandar,
                    'meta' => [
                        ['label' => 'Tipo Documento', 'value' => $tituloEstandar],
                        ['label' => 'Trabajador', 'value' => $nombreCompleto],
                        ['label' => 'ID RRHH', 'value' => $trabajador?->id_rrhh ?: '—'],
                        ['label' => 'Subido el', 'value' => optional($hist->created_at)->format('d/m/Y H:i') ?: '—'],
                    ],
                    'lineas' => [],
                    'acciones' => $acciones,
                    '_sort' => optional($hist->created_at)->timestamp ?? 0,
                ];
            });

        // 2. Documentos sueltos cargados manualmente desde el Gestor Documental
        $desdeDocumentos = Documento::query()
            ->where('proyecto_id', $proyectoId)
            ->where('tipo', $tipo)
            ->orderByDesc('fecha_documento')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->map(function (Documento $documento) use ($tipo, $tituloEstandar, $prefijo) {
                $acciones = [];
                if (auth()->user()->can('documentos.download')) {
                    $acciones[] = ['label' => 'Previsualizar', 'icon' => 'fa-eye', 'url' => route('documentos.preview', $documento), 'preview' => true];
                    $acciones[] = ['label' => 'Descargar', 'icon' => 'fa-cloud-arrow-down', 'url' => route('documentos.download', $documento)];
                }
                if (auth()->user()->can('documentos.delete')) {
                    $acciones[] = ['label' => 'Borrar', 'icon' => 'fa-trash', 'url' => route('documentos.destroy', $documento), 'method' => 'DELETE', 'confirm' => '¿Seguro que quieres borrar este documento?'];
                }

                $metaDatos = is_array($documento->meta) ? $documento->meta : json_decode((string) $documento->meta, true) ?? [];

                return [
                    'id' => 'doc-' . $documento->id,
                    'codigo' => $documento->numero_documento ?: ($prefijo . 'D' . str_pad((string) $documento->id, 3, '0', STR_PAD_LEFT)),
                    'fecha' => optional($documento->fecha_documento)->format('d/m/Y') ?: optional($documento->created_at)->format('d/m/Y') ?: '—',
                    'persona' => $documento->cliente ?: 'Trabajador sin asignar',
                    'estado' => 'ACTIVO',
                    'estado_clase' => 'status-success',
                    'total' => $documento->size ? number_format($documento->size / 1024, 2, ',', '.') . ' KB' : '—',
                    'totales' => ['base' => '—', 'iva' => '—', 'total' => '—'],
                    'tipo' => $tipo,
                    'titulo' => $documento->original_name,
                    'meta' => [
                        ['label' => 'Tipo Documento', 'value' => $tituloEstandar],
                        ['label' => 'Trabajador', 'value' => $metaDatos['nombre_trabajador'] ?? '—'],
                        ['label' => 'ID RRHH', 'value' => $metaDatos['id_rrhh'] ?? '—'],
                        ['label' => 'Subido el', 'value' => $metaDatos['uploaded_at'] ?? '—'],
                    ],
                    'lineas' => [],
                    'acciones' => $acciones,
                    '_sort' => optional($documento->created_at)->timestamp ?? 0,
                ];
            });

        return $desdePersonal
            ->concat($desdeDocumentos)
            ->sortByDesc('_sort')
            ->values();
    }

    private function estadoMap(?string $estado): array
    {
        $estado = strtolower(trim((string) $estado));

        return match ($estado) {
            'entregado', 'completado', 'aceptado', 'facturado', 'recibido' => ['label' => 'COMPLETADO', 'class' => 'status-success'],
            'pendiente', 'comprometido', 'facturado_parcial' => ['label' => strtoupper(str_replace('_', ' ', $estado)), 'class' => 'status-warning'],
            'rechazado', 'cancelado', 'anulado' => ['label' => 'RECHAZADO', 'class' => 'status-danger'],
            'borrador' => ['label' => 'BORRADOR', 'class' => 'status-muted'],
            default => ['label' => $estado !== '' ? strtoupper($estado) : 'SIN ESTADO', 'class' => 'status-muted'],
        };
    }

    private function formatTotal($value): string
    {
        if (! is_numeric($value)) {
            return '—';
        }

        return number_format((float) $value, 2, ',', '.') . ' €';
    }

    private function lineasFromArray($lineas): array
    {
        if (! is_array($lineas)) {
            return [];
        }

        return collect($lineas)
            ->filter(fn ($item) => is_array($item))
            ->take(8)
            ->map(function (array $item, int $index) {
                $nombre = $item['descripcion']
                    ?? $item['nombre']
                    ?? $item['producto']
                    ?? $item['item']
                    ?? ('Item ' . ($index + 1));

                $cantidad = $item['cantidad'] ?? null;
                $importe = $item['total'] ?? $item['importe'] ?? null;

                return [
                    'nombre' => $nombre,
                    'cantidad' => $cantidad,
                    'importe' => $importe,
                ];
            })
            ->values()
            ->all();
    }

    private function filterDocuments(Collection $documentos, string $search): Collection
    {
        $needle = Str::lower($search);

        return $documentos->filter(function (array $doc) use ($needle) {
            $metaValues = collect($doc['meta'] ?? [])->pluck('value')->implode(' ');
            $haystack = Str::lower(implode(' ', [
                $doc['codigo'] ?? '',
                $doc['fecha'] ?? '',
                $doc['persona'] ?? '',
                $doc['estado'] ?? '',
                $doc['titulo'] ?? '',
                $metaValues,
            ]));

            return Str::contains($haystack, $needle);
        })->values();
    }

    private function totales($total): array
    {
        if (! is_numeric($total)) {
            return ['base' => '—', 'iva' => '—', 'total' => '—'];
        }

        $total = (float) $total;
        $base = $total / 1.21;
        $iva = $total - $base;

        return [
            'base' => number_format($base, 2, ',', '.') . ' €',
            'iva' => number_format($iva, 2, ',', '.') . ' €',
            'total' => number_format($total, 2, ',', '.') . ' €',
        ];
    }
}