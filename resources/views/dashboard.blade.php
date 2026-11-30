@extends('adminlte::page')

@section('title', 'Panel de Control - MoncobraCRM')

@section('css')
    @vite(['resources/css/dashboard.css'])
@endsection

@section('content')
    <div class="container-fluid pt-3 dash-shell">
        @if (session('success'))
            <div class="alert alert-success" style="border-radius:12px;" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if ($sinProyectoAsignado)
            <div class="alert alert-warning" style="border-radius:12px;" role="alert">
                <strong>Sin sede asignada:</strong> Tu usuario no tiene ningún proyecto/sede asignado actualmente. Contacta con un administrador para habilitar las métricas operativas.
            </div>
        @endif

        <header class="dash-hero">
            <div>
                <h1>Hola, {{ Auth::user()->name }}</h1>
                <p>Centro de mando operativo y financiero de la sede activa.</p>
            </div>
            <div class="dash-hero-actions">
                <span class="dash-project-badge {{ $proyectoActivo ? '' : 'dash-project-badge--warn' }}">
                    <i class="fas fa-building"></i>
                    {{ $proyectoActivo ? ('Sede activa: ' . $proyectoActivo->nombre) : 'Vista Global (todas las sedes)' }}
                </span>
                <button type="button" class="crm-btn crm-btn--soft js-start-erp-tour" data-tour="dashboard" title="Guía interactiva paso a paso">
                    <i class="fas fa-question-circle"></i> ¿Cómo funciona?
                </button>
                <a href="{{ route('profile.show') }}" class="crm-btn crm-btn--soft">
                    <i class="fas fa-user-cog"></i> Perfil
                </a>
                @can('manage-users')
                    <a href="{{ route('users.index') }}" class="crm-btn crm-btn--soft">
                        <i class="fas fa-users-cog"></i> Usuarios
                    </a>
                @endcan
            </div>
        </header>

        {{-- KPIs ejecutivos de la sede activa --}}
        <section class="dash-kpis-grid" aria-label="Indicadores clave de la sede">
            @can('albaranes.view')
                <a href="{{ route('albaranes.index') }}" class="dash-kpi-card">
                    <div class="dash-kpi-label">Albaranado este mes</div>
                    <div class="dash-kpi-value">{{ number_format($metrics['albaranesMesImporte'] ?? 0, 2, ',', '.') }} €</div>
                    <div class="dash-kpi-sub">{{ $metrics['albaranesMes'] ?? 0 }} albaranes ({{ $metrics['albaranesHoy'] ?? 0 }} hoy)</div>
                </a>
            @endcan

            @can('pedidos.view')
                <a href="{{ route('bolsas.index') }}" class="dash-kpi-card dash-kpi-card--teal">
                    <div class="dash-kpi-label">Saldo disponible (Bolsas + Pedidos)</div>
                    <div class="dash-kpi-value">{{ number_format(($metrics['saldoBolsasDisponible'] ?? 0) + ($metrics['pedidosPendienteImporte'] ?? 0), 2, ',', '.') }} €</div>
                    <div class="dash-kpi-sub">{{ $metrics['bolsasAbiertas'] ?? 0 }} bolsas con saldo · {{ number_format($metrics['pedidosPendienteImporte'] ?? 0, 0, ',', '.') }} € en pedidos</div>
                </a>
            @endcan

            @can('inventario.view')
                <a href="{{ route('inventario.index') }}" class="dash-kpi-card {{ ($metrics['stockBajo'] ?? 0) > 0 ? 'dash-kpi-card--warn' : '' }}">
                    <div class="dash-kpi-label">Alertas de stock bajo</div>
                    <div class="dash-kpi-value">{{ $metrics['stockBajo'] ?? 0 }}</div>
                    <div class="dash-kpi-sub">Sobre {{ $metrics['totalInventario'] ?? 0 }} artículos activos</div>
                </a>
            @endcan

            @can('personal.view')
                <a href="{{ route('personal.index') }}" class="dash-kpi-card">
                    <div class="dash-kpi-label">Personal activo en sede</div>
                    <div class="dash-kpi-value">{{ $metrics['personalActivos'] ?? 0 }}</div>
                    <div class="dash-kpi-sub">De {{ $metrics['totalPersonal'] ?? 0 }} trabajadores vinculados</div>
                </a>
            @endcan
        </section>

        {{-- Alertas accionables --}}
        @php
            $hasBolsasCriticas = Auth::user()->can('pedidos.view') && ($metrics['bolsasCriticas'] ?? collect())->isNotEmpty();
            $hasPresupuestosPendientes = Auth::user()->can('presupuestos.view') && ($metrics['presupuestosPendientes'] ?? collect())->isNotEmpty();
        @endphp
        @if ($hasBolsasCriticas || $hasPresupuestosPendientes)
            <section class="dash-alerts-grid" aria-label="Alertas y pendientes">
                @if ($hasBolsasCriticas)
                    <div class="dash-alert-panel">
                        <div class="dash-alert-panel__head">
                            <h2><i class="fas fa-exclamation-triangle text-warning mr-1"></i> Bolsas próximas a agotarse (&le; 15%)</h2>
                            <a href="{{ route('bolsas.index') }}" class="small font-weight-bold">Ver todas</a>
                        </div>
                        <ul class="dash-alert-list">
                            @foreach ($metrics['bolsasCriticas'] as $bolsa)
                                <li class="dash-alert-item">
                                    <div>
                                        <a href="{{ route('bolsas.show', $bolsa->id) }}">{{ $bolsa->numero }}</a>
                                        <span class="text-muted">· {{ $bolsa->cliente }}</span>
                                    </div>
                                    <span class="font-weight-bold text-danger">{{ number_format($bolsa->disponible, 2, ',', '.') }} €</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if ($hasPresupuestosPendientes)
                    <div class="dash-alert-panel">
                        <div class="dash-alert-panel__head">
                            <h2><i class="fas fa-clock text-primary mr-1"></i> Presupuestos pendientes recientes</h2>
                            <a href="{{ route('presupuestos.index') }}" class="small font-weight-bold">Ver todos</a>
                        </div>
                        <ul class="dash-alert-list">
                            @foreach ($metrics['presupuestosPendientes'] as $pres)
                                <li class="dash-alert-item">
                                    <div>
                                        <a href="{{ route('presupuestos.show', $pres->id) }}">{{ $pres->numero ?: ('PRES-' . $pres->id) }}</a>
                                        <span class="text-muted">· {{ $pres->cliente?->empresa_nombre ?? 'Sin cliente' }}</span>
                                    </div>
                                    <span class="font-weight-bold" style="color:#173e67;">{{ number_format((float) ($pres->total ?? 0), 2, ',', '.') }} €</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </section>
        @endif

        @if (!empty($canViewCharts) && (!empty($chartPayload['charts']) || !empty($chartCatalog)))
            @php
                $showChartsSection = (bool) ($chartPreferences['show_section'] ?? true);
                $visibleChartIds = $chartPreferences['visible_charts'] ?? array_keys($chartPayload['charts']);
            @endphp
            <section
                class="dash-charts-section"
                id="dash-charts-section"
                data-show-section="{{ $showChartsSection ? '1' : '0' }}"
                data-pref-endpoint="{{ route('dashboard.chart-preferences.update') }}"
                data-store-endpoint="{{ route('dashboard.custom-charts.store') }}"
                data-delete-base="{{ url('/dashboard/custom-charts') }}"
                aria-label="Gráficas de la sede activa"
            >
                <div class="dash-charts-toolbar">
                    <span class="dash-charts-toolbar__title">
                        <i class="fas fa-chart-pie"></i> Gráficas de la sede
                    </span>
                    <div class="dash-charts-toolbar__actions">
                        @if (!empty($canManageCharts) && !empty($chartCatalog))
                            <button type="button" class="crm-btn crm-btn--primary btn-sm" id="btn-new-custom-chart" data-toggle="modal" data-target="#modalCustomChart">
                                <i class="fas fa-plus"></i> Nueva gráfica
                            </button>
                        @endif

                        <div class="dash-charts-customize">
                            <button type="button" class="crm-btn crm-btn--soft btn-sm" id="btn-customize-charts">
                                <i class="fas fa-sliders-h"></i> Elegir gráficas
                            </button>
                            <div class="dash-charts-menu d-none" id="dash-charts-customize-menu">
                                <div class="dash-charts-menu__head">Mostrar u ocultar gráficas</div>
                                @foreach ($chartPayload['charts'] as $chartId => $chart)
                                    <label class="dash-charts-menu__item" data-chart-menu-id="{{ $chartId }}">
                                        <input
                                            type="checkbox"
                                            class="js-dash-chart-toggle"
                                            value="{{ $chartId }}"
                                            {{ in_array($chartId, $visibleChartIds, true) ? 'checked' : '' }}
                                        >
                                        <span>{{ $chart['title'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <button type="button" class="crm-btn crm-btn--soft btn-sm" id="btn-toggle-all-charts" aria-pressed="{{ $showChartsSection ? 'true' : 'false' }}">
                            <i class="fas fa-eye-slash"></i>
                            <span id="btn-toggle-all-charts-label">{{ $showChartsSection ? 'Ocultar gráficas' : 'Mostrar gráficas' }}</span>
                        </button>
                    </div>
                </div>

                <div class="dash-charts-grid {{ $showChartsSection ? '' : 'd-none' }}" id="dash-charts-grid">
                    @foreach ($chartPayload['charts'] as $chartId => $chart)
                        <article
                            class="dash-chart-card {{ in_array($chartId, $visibleChartIds, true) ? '' : 'd-none' }}"
                            data-chart-id="{{ $chartId }}"
                        >
                            <div class="dash-chart-card__head">
                                <div>
                                    <h3>{{ $chart['title'] }}</h3>
                                    <p>{{ $chart['subtitle'] }}</p>
                                </div>
                                @if (!empty($canManageCharts) && !empty($chart['is_custom']))
                                    <button
                                        type="button"
                                        class="dash-chart-delete-btn js-delete-custom-chart"
                                        data-chart-id="{{ $chartId }}"
                                        title="Eliminar gráfica personalizada"
                                        aria-label="Eliminar gráfica {{ $chart['title'] }}"
                                    >
                                        <i class="fas fa-times"></i>
                                    </button>
                                @endif
                            </div>
                            <div id="dash-chart-{{ $chartId }}" class="dash-chart-canvas"></div>
                        </article>
                    @endforeach
                </div>

                <div class="dash-charts-empty d-none" id="dash-charts-empty">
                    No has marcado ninguna gráfica visible. Pulsa "Elegir gráficas" para activar las que quieras ver.
                </div>

                <script type="application/json" id="dash-charts-payload">@json($chartPayload)</script>
                <script type="application/json" id="dash-charts-catalog">@json($chartCatalog ?? [])</script>
            </section>
        @endif

        <div class="dash-toolbar">
            <span class="dash-toolbar-title">Módulos operativos</span>
            <span class="dash-toolbar-tip" id="dash-order-status">Arrastra o usa las flechas para personalizar el orden</span>
        </div>

        <section class="dash-grid" id="dashboard-grid" aria-label="Paneles del dashboard" data-order-endpoint="{{ route('dashboard.panel-order.update') }}">
            @foreach ($dashboardPanels as $panel)
                <article class="dash-card tone-{{ $panel['tone'] }}" data-panel-id="{{ $panel['id'] }}" draggable="true">
                    <div class="dash-card-top">
                        <span class="dash-card-icon" aria-hidden="true">
                            <i class="{{ $panel['icon'] }}"></i>
                        </span>
                        <span class="dash-card-category">{{ $panel['category'] }}</span>
                        <div class="dash-card-controls" aria-label="Reordenar panel">
                            <button type="button" class="dash-order-btn" data-move="up" aria-label="Mover panel arriba" title="Mover antes">
                                <i class="fas fa-arrow-up"></i>
                            </button>
                            <button type="button" class="dash-order-btn" data-move="down" aria-label="Mover panel abajo" title="Mover después">
                                <i class="fas fa-arrow-down"></i>
                            </button>
                            <button type="button" class="dash-drag-handle" aria-label="Arrastrar panel" title="Arrastrar panel">
                                <i class="fas fa-grip-vertical"></i>
                            </button>
                        </div>
                    </div>

                    <h3>{{ $panel['title'] }}</h3>

                    <div class="dash-metrics">
                        @foreach ($panel['metrics'] as $metric)
                            <div class="dash-metric-item">
                                <span class="dash-metric-label">{{ $metric['label'] }}</span>
                                <strong class="dash-metric-value">{{ $metric['value'] }}</strong>
                            </div>
                        @endforeach
                    </div>

                    <p class="dash-card-description">{{ $panel['description'] }}</p>

                    <div class="dash-card-actions">
                        <a href="{{ $panel['route'] }}" class="crm-btn crm-btn--primary">{{ $panel['cta'] }}</a>

                        @if (!empty($panel['secondary_route']) && !empty($panel['secondary_text']))
                            <a href="{{ $panel['secondary_route'] }}" class="dash-secondary-link">{{ $panel['secondary_text'] }}</a>
                        @endif
                    </div>
                </article>
            @endforeach
        </section>
    </div>

    @if (!empty($canManageCharts) && !empty($chartCatalog))
        <div class="modal fade" id="modalCustomChart" tabindex="-1" role="dialog" aria-labelledby="modalCustomChartLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content" style="border-radius:14px; border:0; overflow:hidden;">
                    <div class="modal-header" style="background:#f8fafc; border-bottom:1px solid #e2e8f0; align-items:center;">
                        <h5 class="modal-title font-weight-bold" id="modalCustomChartLabel" style="color:#173e67;">
                            <i class="fas fa-chart-bar mr-2"></i>Crear nueva gráfica
                        </h5>
                        <div class="d-flex align-items-center" style="gap:8px;">
                            <button type="button" class="btn btn-sm btn-outline-info js-start-erp-tour" data-tour="modal-dashboard-custom-chart">
                                <i class="fas fa-question-circle"></i> ¿Cómo funciona?
                            </button>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                    </div>
                    <form id="form-custom-chart">
                        <div class="modal-body" style="padding:20px 22px;">
                            <p class="text-muted small mb-3">
                                Configura una gráfica a tu medida. Los datos se calcularán siempre respetando tu sede activa y tus permisos.
                            </p>

                            <div class="alert alert-danger d-none py-2 px-3 small" id="custom-chart-error"></div>

                            <div class="form-group">
                                <label for="custom-chart-title" class="font-weight-bold small">Título de la gráfica</label>
                                <input type="text" class="form-control" id="custom-chart-title" name="title" maxlength="80" required placeholder="Ej. Presupuestos por cliente este año">
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="custom-chart-source" class="font-weight-bold small">Módulo o datos a analizar</label>
                                    <select class="form-control" id="custom-chart-source" name="source" required>
                                        @foreach ($chartCatalog as $sourceKey => $sourceCfg)
                                            <option value="{{ $sourceKey }}">{{ $sourceCfg['label'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="custom-chart-metric" class="font-weight-bold small">Qué quieres medir</label>
                                    <select class="form-control" id="custom-chart-metric" name="metric" required></select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group">
                                    <label for="custom-chart-group" class="font-weight-bold small">Cómo agrupar los resultados</label>
                                    <select class="form-control" id="custom-chart-group" name="group" required></select>
                                </div>
                                <div class="col-md-6 form-group">
                                    <label for="custom-chart-type" class="font-weight-bold small">Tipo de visualización</label>
                                    <select class="form-control" id="custom-chart-type" name="type" required>
                                        <option value="bar">Barras</option>
                                        <option value="area">Línea / Área</option>
                                        <option value="donut">Circular (Rosco)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 form-group mb-0" id="custom-chart-range-wrap">
                                    <label for="custom-chart-range" class="font-weight-bold small">Periodo de tiempo</label>
                                    <select class="form-control" id="custom-chart-range" name="range">
                                        <option value="3m">Últimos 3 meses</option>
                                        <option value="6m" selected>Últimos 6 meses</option>
                                        <option value="12m">Últimos 12 meses</option>
                                        <option value="year">Año actual</option>
                                        <option value="all">Todo el histórico</option>
                                    </select>
                                </div>
                                <div class="col-md-6 form-group mb-0" id="custom-chart-limit-wrap">
                                    <label for="custom-chart-limit" class="font-weight-bold small">Resultados a mostrar</label>
                                    <select class="form-control" id="custom-chart-limit" name="limit">
                                        <option value="5">Top 5</option>
                                        <option value="8" selected>Top 8 (recomendado)</option>
                                        <option value="12">Top 12</option>
                                        <option value="20">Top 20</option>
                                        <option value="0">Mostrar todos</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer" style="background:#f8fafc; border-top:1px solid #e2e8f0;">
                            <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary" id="btn-save-custom-chart">
                                <i class="fas fa-check mr-1"></i> Crear gráfica
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endsection

@section('js')
    @vite(['resources/js/ayuda-tours.js', 'resources/js/dashboard-charts.js'])
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const grid = document.getElementById('dashboard-grid');
            if (!grid) return;

            const orderEndpoint = grid.dataset.orderEndpoint;
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const statusTip = document.getElementById('dash-order-status');
            const getOrder = () => Array.from(grid.querySelectorAll('.dash-card[data-panel-id]')).map((card) => card.dataset.panelId);

            let lastSavedOrder = JSON.stringify(getOrder());
            let draggedCard = null;
            let saveTimer = null;

            const setStatus = (text) => {
                if (statusTip) statusTip.textContent = text;
            };

            const saveOrder = async () => {
                const currentOrder = getOrder();
                const serialized = JSON.stringify(currentOrder);
                if (!orderEndpoint || !csrfToken || serialized === lastSavedOrder) return;

                try {
                    const res = await fetch(orderEndpoint, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: JSON.stringify({ panel_order: currentOrder })
                    });
                    if (!res.ok) throw new Error('Error guardando orden');
                    lastSavedOrder = serialized;
                    setStatus('Orden guardado');
                } catch (err) {
                    setStatus('No se pudo guardar el orden');
                }
            };

            const queueOrderSave = () => {
                if (saveTimer) clearTimeout(saveTimer);
                saveTimer = setTimeout(saveOrder, 220);
            };

            grid.addEventListener('click', (event) => {
                const orderButton = event.target.closest('[data-move]');
                if (!orderButton) return;
                const card = orderButton.closest('.dash-card');
                if (!card) return;

                const direction = orderButton.dataset.move;
                const sibling = direction === 'up' ? card.previousElementSibling : card.nextElementSibling;
                if (!sibling) return;

                if (direction === 'up') {
                    grid.insertBefore(card, sibling);
                } else {
                    grid.insertBefore(sibling, card);
                }
                queueOrderSave();
            });

            grid.querySelectorAll('.dash-card').forEach((card) => {
                card.addEventListener('dragstart', (event) => {
                    if (event.target.closest('a, button') && !event.target.closest('.dash-drag-handle')) {
                        event.preventDefault();
                        return;
                    }
                    draggedCard = card;
                    card.classList.add('is-dragging');
                });

                card.addEventListener('dragend', () => {
                    card.classList.remove('is-dragging');
                    draggedCard = null;
                    queueOrderSave();
                });
            });

            grid.addEventListener('dragover', (event) => {
                event.preventDefault();
                if (!draggedCard) return;
                const targetCard = event.target.closest('.dash-card');
                if (!targetCard || targetCard === draggedCard) return;

                const targetRect = targetCard.getBoundingClientRect();
                const placeAfter = event.clientY > targetRect.top + (targetRect.height / 2);
                grid.insertBefore(draggedCard, placeAfter ? targetCard.nextElementSibling : targetCard);
            });
        });
    </script>
@endsection
