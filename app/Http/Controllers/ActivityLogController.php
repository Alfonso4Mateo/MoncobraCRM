<?php

namespace App\Http\Controllers;

use App\Support\ActivityHumanizer;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $misProyectosIds = ($user && $user->role !== 'superadmin')
            ? $user->proyectos()->pluck('proyectos.id')->all()
            : null;

        $baseQuery = Activity::query()
            ->whereNotNull('subject_type');

        if ($misProyectosIds !== null) {
            if (empty($misProyectosIds)) {
                $baseQuery->whereRaw('1 = 0');
            } else {
                $baseQuery->where(function ($q) use ($misProyectosIds) {
                    // 1. Logs cuya propiedad attributes/old/root tenga proyecto_id del usuario
                    foreach ($misProyectosIds as $pid) {
                        $pidInt = (int) $pid;
                        $q->orWhere('properties->proyecto_id', $pidInt)
                          ->orWhere('properties->attributes->proyecto_id', $pidInt)
                          ->orWhere('properties->old->proyecto_id', $pidInt)
                          ->orWhereJsonContains('properties->proyecto_ids', $pidInt);
                    }

                    // 2. Logs de modelos que tienen columna proyecto_id o relación proyectos
                    $modelsWithProyectoId = array_values(array_filter([
                        \App\Models\Puesto::class,
                        \App\Models\PuestoTrabajo::class,
                        \App\Models\Epi::class,
                        \App\Models\PuestoEpiDocumento::class,
                        \App\Models\Documento::class,
                        \App\Models\Presupuesto::class,
                        \App\Models\PedidoCliente::class,
                        \App\Models\AlbaranCliente::class,
                        \App\Models\AlbaranProveedor::class,
                        \App\Models\Proveedor::class,
                        \App\Models\Bolsa::class,
                        \App\Models\LineaBolsa::class,
                        \App\Models\Cliente::class,
                        \App\Models\Almacen::class,
                        \App\Models\Inventario::class,
                        \App\Models\InventarioArticulo::class,
                        \App\Models\InventarioVariante::class,
                        \App\Models\InventarioMovimiento::class,
                        \App\Models\HerramientaPlanta::class,
                        \App\Models\EquipoInformatico::class,
                        \App\Models\AparatoCalibrable::class,
                        \App\Models\FamiliaHerramienta::class,
                        \App\Models\ClaseHerramienta::class,
                        \App\Models\Ubicacion::class,
                        \App\Models\CentroCoste::class,
                        \App\Models\EtiquetaQr::class,
                        \App\Models\QrCarpeta::class,
                    ], 'class_exists'));

                    $q->orWhereHasMorph('subject', $modelsWithProyectoId, function ($sub) use ($misProyectosIds) {
                        $sub->whereIn('proyecto_id', $misProyectosIds);
                    });

                    $q->orWhereHasMorph('subject', [
                        \App\Models\Personal::class,
                        \App\Models\Curso::class,
                    ], function ($sub) use ($misProyectosIds) {
                        $sub->whereHas('proyectos', fn ($pq) => $pq->whereIn('proyectos.id', $misProyectosIds));
                    });
                });
            }
        }

        $activities = (clone $baseQuery)
            ->with(['causer', 'subject'])
            ->when($request->filled('q'), function ($query) use ($request) {
                $term = '%' . $request->string('q')->trim() . '%';
                $query->where(function ($query) use ($term) {
                    $query->where('description', 'like', $term)
                        ->orWhere('subject_id', 'like', $term)
                        ->orWhere('properties', 'like', $term)
                        ->orWhereHas('causer', fn ($causer) => $causer->where('name', 'like', $term));
                });
            })
            ->when($request->filled('model'), fn ($query) => $query->where('subject_type', $request->string('model')))
            ->when($request->filled('event'), fn ($query) => $query->where('event', $request->string('event')))
            ->when($request->filled('from'), function ($query) use ($request) {
                $fromStr = trim((string) $request->input('from'));
                $fromDate = \Illuminate\Support\Carbon::parse($fromStr, 'Europe/Madrid')
                    ->setTimezone(config('app.timezone'));
                $query->where('created_at', '>=', $fromDate);
            })
            ->when($request->filled('to'), function ($query) use ($request) {
                $toStr = trim((string) $request->input('to'));
                $toDate = \Illuminate\Support\Carbon::parse($toStr, 'Europe/Madrid');
                if (!str_contains($toStr, ':')) {
                    $toDate = $toDate->endOfDay();
                }
                $query->where('created_at', '<=', $toDate->setTimezone(config('app.timezone')));
            })
            ->latest()
            ->paginate(25)
            ->withQueryString();

        $models = (clone $baseQuery)
            ->distinct()
            ->orderBy('subject_type')
            ->pluck('subject_type');

        $relaciones = ActivityHumanizer::resolveRelationsForActivities($activities);

        return view('activity-log.index', compact('activities', 'models', 'relaciones'));
    }
}