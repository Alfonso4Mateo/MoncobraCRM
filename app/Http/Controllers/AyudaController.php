<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

class AyudaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Muestra el centro de ayuda interactivo filtrado por permisos del usuario.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $config = config('ayuda_guias', []);
        $rawGuides = $config['guides'] ?? [];

        $guides = collect($rawGuides)
            ->filter(function (array $guide) use ($user): bool {
                $id = $guide['id'] ?? '';
                if ($id === 'dashboard-graficas') {
                    return $user && (
                        in_array($user->role, ['admin', 'superadmin'], true) ||
                        $user->permissions()->whereIn('name', ['graficas.view', 'graficas.manage'])->exists()
                    );
                }

                $permission = $guide['permission'] ?? null;
                if ($permission === null || $permission === '' || $permission === []) {
                    return true;
                }

                if (!$user) {
                    return false;
                }

                foreach ((array) $permission as $perm) {
                    if ($perm !== '' && $user->can($perm)) {
                        return true;
                    }
                }

                return false;
            })
            ->map(function (array $guide): array {
                $routeName = $guide['route_name'] ?? null;
                $guide['route_url'] = ($routeName && Route::has($routeName))
                    ? route($routeName)
                    : null;

                $tourId = $guide['tour_id'] ?? null;
                $tourRouteName = $guide['tour_route_name'] ?? null;
                $guide['tour_url'] = ($tourId && $tourRouteName && Route::has($tourRouteName))
                    ? route($tourRouteName, ['tour' => $tourId])
                    : null;

                return $guide;
            })
            ->values();

        $areas = $guides->pluck('area')->unique()->values();
        $requestedGuideId = (string) ($request->query('guia') ?? $request->query('modulo', ''));
        $activeGuideId = $guides->contains('id', $requestedGuideId)
            ? $requestedGuideId
            : ($guides->first()['id'] ?? '');

        return view('ayuda.index', [
            'guides' => $guides,
            'areas' => $areas,
            'activeGuideId' => $activeGuideId,
            'glossary' => $config['glossary'] ?? [],
            'globalFaqs' => $config['global_faqs'] ?? [],
            'manualPdfExists' => file_exists(public_path('manual_usuario/Manual de uso FactuMon.pdf')),
        ]);
    }
}
