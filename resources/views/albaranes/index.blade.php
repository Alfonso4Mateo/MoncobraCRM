@extends('adminlte::page')

@section('title', $titulo ?? 'Albaranes de Clientes - FactuMon')

@section('css')
    @vite(['resources/css/albaranes-clientes-index.css', 'resources/css/document-states.css'])
    <style>
        .albaranes-header-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 12px;
            background: linear-gradient(135deg, #173e67 0%, #2f6b9c 100%);
            color: #ffffff !important;
            font-size: 0.86rem;
            font-weight: 700;
            text-decoration: none !important;
            box-shadow: 0 10px 20px rgba(23, 62, 103, 0.20);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .albaranes-header-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 26px rgba(23, 62, 103, 0.28);
            color: #ffffff !important;
        }
        .crm-kpis-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-bottom: 1.15rem;
        }
        @media (max-width: 768px) {
            .crm-kpis-grid { grid-template-columns: 1fr; }
        }
        .crm-kpi-card {
            position: relative;
            overflow: hidden;
            min-height: 98px;
            padding: 14px 16px 12px;
            border-radius: 16px;
            background: #ffffff;
            border: 1px solid #e3e9f3;
            box-shadow: 0 10px 25px rgba(15, 23, 42, .05);
        }
        .crm-kpi-card::before {
            content: '';
            position: absolute;
            left: 0; top: 0; bottom: 0;
            width: 4px;
            background: var(--kpi-accent, #2563eb);
        }
        .crm-kpi-card__icon {
            position: absolute;
            top: 14px; right: 14px;
            width: 34px; height: 34px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .88rem;
        }
        .crm-kpi-card__label {
            display: block;
            color: #6b7d92;
            font-size: .68rem;
            font-weight: 800;
            letter-spacing: .1em;
            text-transform: uppercase;
        }
        .crm-kpi-card__value {
            margin-top: 10px;
            color: #0f172a;
            font-size: 1.55rem;
            line-height: 1;
            font-weight: 800;
            letter-spacing: -0.03em;
        }
        .crm-kpi-card__note {
            margin-top: 8px;
            color: #7a8ca3;
            font-size: .72rem;
            text-transform: uppercase;
            letter-spacing: .04em;
        }
        .albaranes-filter-bar {
            background: #ffffff;
            border: 1px solid #e3e9f3;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
            padding: 20px 22px;
            margin-bottom: 1.25rem;
        }
        .crm-search-form { display: grid; gap: 16px; }
        .crm-search-copy { display: grid; gap: 4px; }
        .crm-search-label { color: #2563eb; font-size: .72rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .crm-search-copy h2 { margin: 0; color: #0f172a; font-size: 1.05rem; font-weight: 700; }
        .crm-search-copy p { margin: 0; color: #64748b; font-size: .88rem; }
        .crm-search-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.8fr) minmax(180px, 0.9fr) auto;
            gap: 12px;
            align-items: end;
        }
        @media (max-width: 768px) {
            .crm-search-grid { grid-template-columns: 1fr; }
        }
        .crm-input-group {
            display: flex;
            align-items: center;
            gap: 12px;
            min-height: 48px;
            border: 1px solid #e3e9f3;
            border-radius: 14px;
            padding: 0 16px;
            background: #f8fafc;
            transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
        }
        .crm-input-group:focus-within {
            border-color: rgba(37, 99, 235, .45);
            box-shadow: 0 0 0 4px rgba(37, 99, 235, .08);
            background: #fff;
        }
        .crm-input-group i { color: #94a3b8; font-size: .95rem; }
        .crm-input-group input {
            width: 100%; border: 0; outline: none; background: transparent; color: #1f2937; font-size: .92rem;
        }
        .crm-filter-field { display: grid; gap: 6px; }
        .crm-filter-field label {
            color: #64748b; font-size: .72rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; margin: 0;
        }
        .crm-filter-field select {
            min-height: 48px; border: 1px solid #e3e9f3; border-radius: 12px; padding: 0 12px; background: #fff; color: #1f2937; font-size: .9rem; font-weight: 600;
        }
        .crm-search-actions { display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .crm-search-btn, .crm-reset-btn {
            display: inline-flex; align-items: center; justify-content: center; min-height: 48px; padding: 0 18px; border-radius: 14px; font-size: .88rem; font-weight: 700; text-decoration: none !important; transition: transform .18s ease, box-shadow .18s ease;
        }
        .crm-search-btn {
            border: 0; background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); color: #fff; box-shadow: 0 12px 24px rgba(37, 99, 235, .18);
        }
        .crm-search-btn:hover { transform: translateY(-1px); color: #fff; }
        .crm-reset-btn { border: 1px solid #e3e9f3; color: #1f2937; background: #fff; }
        .crm-reset-btn:hover { color: #2563eb; border-color: rgba(37, 99, 235, .25); }
        .albaranes-table-card {
            background: #ffffff;
            border: 1px solid #e3e9f3;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, .06);
            overflow: visible;
        }
        .presupuestos-card__header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 16px;
            padding: 18px 22px 14px;
            border-bottom: 1px solid #e3e9f3;
        }
        .presupuestos-card__header h3 {
            margin: 0;
            color: #0f172a;
            font-size: 1rem;
            font-weight: 700;
        }
        .presupuestos-card__header p {
            margin: 4px 0 0;
            color: #64748b;
            font-size: .86rem;
        }
        .presupuestos-card__meta {
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }
        .meta-pill {
            display: inline-flex;
            align-items: center;
            min-height: 32px;
            padding: 0 12px;
            border-radius: 999px;
            background: #eff6ff;
            color: #2563eb;
            font-size: .76rem;
            font-weight: 700;
        }
        .meta-pill--soft {
            background: #f8fafc;
            color: #475569;
            border: 1px solid #e3e9f3;
        }
        .albaranes-table-card table {
            margin: 0;
        }
        .albaranes-table-card table thead th {
            padding: 14px 18px !important;
            border-top: 0 !important;
            border-bottom: 1px solid #e3e9f3 !important;
            background: #f8fafd !important;
            color: #7c8ca3 !important;
            font-size: .72rem !important;
            font-weight: 700 !important;
            letter-spacing: .08em !important;
            text-transform: uppercase !important;
            white-space: nowrap !important;
        }
        .albaranes-table-card table tbody td {
            padding: 16px 18px !important;
            vertical-align: middle !important;
            border-top: 1px solid #eef2f7 !important;
            color: #0f172a !important;
            background: #fff !important;
            font-size: .88rem;
        }
        .albaranes-table-card table tbody tr:hover td {
            background: #f9fbff !important;
        }
        .albaran-ref-link {
            color: #0f172a !important;
            font-weight: 700;
            font-size: .88rem;
            text-decoration: none !important;
        }
        .albaran-ref-link:hover {
            color: #2563eb !important;
            text-decoration: underline !important;
        }
        .albaran-client-cell {
            display: grid;
            gap: 3px;
        }
        .albaran-client-cell strong {
            color: #0f172a;
            font-size: .9rem;
            font-weight: 700;
        }
        .albaran-client-cell span {
            color: #7c8ca3;
            font-size: .8rem;
        }
        .albaran-ot-pill {
            display: inline-flex;
            align-items: center;
            min-height: 24px;
            padding: 0 10px;
            border-radius: 999px;
            background: #f1f5f9;
            color: #475569;
            font-size: .75rem;
            font-weight: 700;
        }
        .estado-pill {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 26px;
            padding: 0 11px;
            border-radius: 999px;
            font-size: .7rem;
            font-weight: 800;
            letter-spacing: .05em;
            text-transform: uppercase;
            white-space: nowrap;
        }
        .estado-pill--pendiente {
            background: #fef3c7;
            color: #b45309;
            border: 1px solid #fde68a;
        }
        .estado-pill--comprometido {
            background: #fff7ed;
            color: #c2410c;
            border: 1px solid #fed7aa;
        }
        .estado-pill--facturado {
            background: #dcfce7;
            color: #166534;
            border: 1px solid #bbf7d0;
        }
        .bolsa-chip-link {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0.6rem;
            border-radius: 999px;
            background: #eff6ff;
            border: 1px solid #dbeafe;
            color: #1d4ed8;
            font-size: 0.75rem;
            font-weight: 700;
            text-decoration: none;
            margin: 0.1rem 0.2rem 0.1rem 0;
        }
        .bolsa-chip-link:hover {
            background: #dbeafe;
            color: #1e40af;
            text-decoration: none;
        }
        .pedido-chip-link {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
            padding: 0.25rem 0.6rem;
            border-radius: 999px;
            background: #ecfeff;
            border: 1px solid #cffafe;
            color: #0e7490;
            font-size: 0.75rem;
            font-weight: 700;
            text-decoration: none;
            margin: 0.1rem 0.2rem 0.1rem 0;
        }
        .pedido-chip-link:hover {
            background: #cffafe;
            color: #155e75;
            text-decoration: none;
        }
        .presupuesto-action-group {
            display: inline-flex;
            align-items: center;
            justify-content: flex-end;
            gap: 8px;
            flex-wrap: nowrap;
            white-space: nowrap;
            flex-shrink: 0;
        }
        .presupuesto-action-btn {
            width: 34px;
            height: 34px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
            color: #64748b;
            text-decoration: none !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform .18s ease, border-color .18s ease, color .18s ease, background .18s ease;
        }
        .presupuesto-action-btn:hover {
            transform: translateY(-1px);
            border-color: rgba(37, 99, 235, .3);
            color: #2563eb;
            background: #f8fbff;
        }
        .presupuesto-action-btn i { font-size: .82rem; }
        .presupuesto-action-btn--danger {
            border-color: #f3b2b2;
            background: #fff5f5;
            color: #c53030;
        }
        .presupuesto-action-btn--danger:hover {
            border-color: #e58a8a;
            background: #ffe5e5;
            color: #a61b1b;
        }
        .presupuesto-action-btn--state {
            width: 34px;
            height: 34px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
            color: #64748b;
            padding: 0;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: transform .18s ease, border-color .18s ease, color .18s ease, background .18s ease;
        }
        .presupuesto-action-btn--state:hover {
            transform: translateY(-1px);
            border-color: rgba(37, 99, 235, .3);
            background: #f8fbff;
            color: #2563eb;
        }
        .presupuesto-action-btn--state.dropdown-toggle::after { display: none; }
        .presupuesto-dropdown { position: relative; display: inline-flex; }
        .presupuesto-dropdown .dropdown-menu {
            padding: 8px;
            min-width: 185px;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            box-shadow: 0 12px 28px rgba(15, 23, 42, 0.14);
            z-index: 1050;
        }
        .presupuesto-dropdown .dropdown-header {
            padding: 8px 10px;
            margin: 0;
            color: #94a3b8;
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            border-bottom: 1px solid #f1f5f9;
        }
        .presupuesto-dropdown .dropdown-item {
            border-radius: 10px;
            padding: 8px 10px;
            border: 0;
            background: transparent;
            color: #1f2937;
            font-size: 0.85rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.15s ease;
            width: 100%;
            text-align: left;
        }
        .presupuesto-dropdown .dropdown-item:hover,
        .presupuesto-dropdown .dropdown-item:focus {
            background: #f8fafc;
            color: #2563eb;
        }
    </style>
@endsection

@section('content')
<section class="albaranes-clientes-ui">
    <div class="albaranes-page-head d-flex justify-content-between align-items-end flex-wrap gap-2">
        <div>
            <span class="text-muted small text-uppercase font-weight-bold">{{ $breadcrumb ?? 'Área Clientes' }}</span>
            <h1>{{ $titulo ?? 'Albaranes de Clientes' }}</h1>
        </div>

        <div class="albaranes-toolbar-actions" style="display:flex;align-items:center;gap:10px;flex-wrap:wrap;">
            <button type="button" class="crm-btn crm-btn--soft btn-sm js-start-erp-tour" data-tour="albaranes-index" title="Guía interactiva paso a paso">
                <i class="fas fa-question-circle"></i> ¿Cómo funciona?
            </button>
            <a href="{{ route('bolsas.index') }}" class="albaranes-header-btn">
                <i class="fas fa-wallet"></i> Bolsas de Clientes
            </a>
            @can('albaranes.manage')
                <a href="{{ route('albaranes.correlativo.edit') }}" class="albaranes-header-btn" title="Configurar correlativo">
                    <i class="fas fa-hashtag"></i> Correlativo
                </a>
                <a href="{{ route('albaranes.create') }}" class="albaranes-header-btn">
                    <i class="fas fa-plus"></i> Nuevo Albarán
                </a>
            @endcan
        </div>
    </div>

    @if(session('success'))
        <div class="albaranes-alert-success">
            <i class="fas fa-check-circle"></i> {{ session('success') }}
        </div>
    @endif
    @if(session('error'))
        <div class="albaranes-alert-error">
            <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        </div>
    @endif

    {{-- KPIS --}}
    <div class="crm-kpis-grid">
        <div class="crm-kpi-card" style="--kpi-accent: #2563eb;">
            <div class="crm-kpi-card__icon" style="background:#eff6ff;color:#2563eb;">
                <i class="fas fa-file-invoice"></i>
            </div>
            <span class="crm-kpi-card__label">Total Albaranes</span>
            <div class="crm-kpi-card__value">{{ number_format($totalAlbaranes ?? 0, 0, ',', '.') }}</div>
            <div class="crm-kpi-card__note">
                <strong style="color:#2563eb;">{{ number_format($importeTotalGlobal ?? 0, 2, ',', '.') }} €</strong> volumen total
            </div>
        </div>

        <div class="crm-kpi-card" style="--kpi-accent: #f59e0b;">
            <div class="crm-kpi-card__icon" style="background:#fff7ed;color:#d97706;">
                <i class="fas fa-clock"></i>
            </div>
            <span class="crm-kpi-card__label">Pendiente / Comprometido</span>
            <div class="crm-kpi-card__value">{{ number_format($importePendiente ?? 0, 2, ',', '.') }} €</div>
            <div class="crm-kpi-card__note">
                <strong style="color:#d97706;">{{ number_format($countPendiente ?? 0, 0, ',', '.') }}</strong> albaranes sin facturar
            </div>
        </div>

        <div class="crm-kpi-card" style="--kpi-accent: #10b981;">
            <div class="crm-kpi-card__icon" style="background:#ecfdf5;color:#059669;">
                <i class="fas fa-check-circle"></i>
            </div>
            <span class="crm-kpi-card__label">Total Facturado</span>
            <div class="crm-kpi-card__value">{{ number_format($importeFacturado ?? 0, 2, ',', '.') }} €</div>
            <div class="crm-kpi-card__note">
                <strong style="color:#059669;">{{ number_format($countFacturado ?? 0, 0, ',', '.') }}</strong> albaranes facturados
            </div>
        </div>
    </div>

    {{-- FILTROS --}}
    <div class="albaranes-filter-bar">
        <form method="GET" action="{{ route('albaranes.index') }}" class="crm-search-form">
            <div class="crm-search-copy">
                <span class="crm-search-label">Buscador</span>
                <h2>Encuentra albaranes por número, cliente, CC, importe, fecha o estado</h2>
                <p>Usa texto libre, fechas (dd/mm/aaaa) o importes y combínalo con el estado del documento.</p>
            </div>

            <div class="crm-search-grid">
                <div class="crm-input-group">
                    <i class="fas fa-search"></i>
                    <input type="search" name="buscar" value="{{ $buscar }}"
                        placeholder="Buscar por número, cliente, CC, importe o fecha (dd/mm/aaaa)..." autocomplete="off">
                </div>

                <div class="crm-filter-field">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado">
                        <option value="">Todos</option>
                        <option value="pendiente" {{ $estado === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="comprometido" {{ $estado === 'comprometido' ? 'selected' : '' }}>Comprometido</option>
                        <option value="facturado" {{ $estado === 'facturado' ? 'selected' : '' }}>Facturado</option>
                    </select>
                </div>

                <div class="crm-search-actions">
                    <button type="submit" class="crm-search-btn">Buscar</button>
                    @if($buscar !== '' || $estado !== '')
                        <a href="{{ route('albaranes.index') }}" class="crm-reset-btn">Limpiar</a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    {{-- TABLA --}}
    <div class="albaranes-table-card">
        <div class="presupuestos-card__header">
            <div>
                <h3>Listado de albaranes</h3>
                <p>{{ $albaranes->total() }} resultados encontrados</p>
            </div>

            <div class="presupuestos-card__meta">
                <span class="meta-pill">Proyecto activo</span>
                <span class="meta-pill meta-pill--soft">Página {{ $albaranes->currentPage() }} de {{ $albaranes->lastPage() }}</span>
            </div>
        </div>

        @if($albaranes->count() > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nº Albarán</th>
                            <th>Fecha</th>
                            <th>Cliente</th>
                            <th>CC</th>
                            <th>Importe Total</th>
                            <th>Estado</th>
                            <th>Bolsas / Pedidos Imputados</th>
                            <th class="text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($albaranes as $albaran)
                            <tr>
                                <td>
                                    <a href="{{ route('albaranes.show', $albaran) }}" class="albaran-ref-link">
                                        {{ $albaran->numero ?: ('ALB-' . $albaran->id) }}
                                    </a>
                                </td>
                                <td style="color: #334155; font-weight: 500; white-space:nowrap;">
                                    {{ $albaran->fecha ? $albaran->fecha->format('d/m/Y') : '-' }}
                                </td>
                                <td>
                                    <div class="albaran-client-cell">
                                        <strong>{{ $albaran->cliente->empresa_nombre ?? 'Sin cliente' }}</strong>
                                        @if($albaran->cliente?->localidad)
                                            <span>{{ $albaran->cliente->localidad }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($albaran->ot)
                                        <span class="albaran-ot-pill">{{ $albaran->ot }}</span>
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td class="font-weight-bold text-dark" style="white-space:nowrap;">
                                    {{ number_format($albaran->total, 2, ',', '.') }} €
                                </td>
                                <td>
                                    @if($albaran->estado === 'facturado')
                                        <span class="estado-pill estado-pill--facturado">Facturado</span>
                                    @elseif($albaran->estado === 'comprometido')
                                        <span class="estado-pill estado-pill--comprometido">Comprometido</span>
                                    @else
                                        <span class="estado-pill estado-pill--pendiente">Pendiente</span>
                                    @endif
                                </td>
                                <td>
                                    @if($albaran->imputacionesBolsas->count() > 0 || $albaran->pedidosClientes->count() > 0)
                                        <div class="d-flex flex-wrap">
                                            @foreach($albaran->imputacionesBolsas as $imp)
                                                <a href="{{ route('bolsas.show', $imp->bolsa_id) }}" class="bolsa-chip-link" title="Ver bolsa {{ $imp->bolsa?->numero }}">
                                                    <i class="fas fa-wallet"></i>
                                                    {{ $imp->bolsa?->numero ?: ('Bolsa #' . $imp->bolsa_id) }}:
                                                    <span>{{ number_format($imp->importe_imputado, 2, ',', '.') }} €</span>
                                                </a>
                                            @endforeach
                                            @foreach($albaran->pedidosClientes as $ped)
                                                @php
                                                    $impPed = (float) ($ped->pivot->importe_imputado ?? 0);
                                                    $montoPed = $impPed > 0.001 ? $impPed : (float) $albaran->total;
                                                @endphp
                                                <a href="{{ route('pedidos-clientes.albaranes', $ped) }}" class="pedido-chip-link" title="Ver pedido {{ $ped->numero_pedido }}">
                                                    <i class="fas fa-shopping-cart"></i>
                                                    {{ $ped->numero_pedido ?: ('Pedido #' . $ped->id) }}:
                                                    <span>{{ number_format($montoPed, 2, ',', '.') }} €</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="badge badge-light border text-muted p-1">
                                            <i class="fas fa-history mr-1"></i> Histórico
                                        </span>
                                    @endif
                                </td>
                                <td class="text-right" style="white-space:nowrap;">
                                    <div class="presupuesto-action-group">
                                        <a href="{{ route('albaranes.show', $albaran) }}" class="presupuesto-action-btn presupuesto-action-btn--view" title="Ver albarán">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('albaranes.preview', $albaran) }}" class="presupuesto-action-btn presupuesto-action-btn--view" title="Previsualizar PDF del albarán">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                        @can('albaranes.manage')
                                            <a href="{{ route('albaranes.edit', $albaran) }}" class="presupuesto-action-btn presupuesto-action-btn--edit" title="Editar albarán">
                                                <i class="fas fa-pen"></i>
                                            </a>

                                            @php
                                                $dropdownId = 'albaran-estado-dropdown-' . $albaran->id;
                                            @endphp
                                            <div class="dropdown presupuesto-dropdown">
                                                <button
                                                    type="button"
                                                    class="presupuesto-action-btn--state dropdown-toggle"
                                                    id="{{ $dropdownId }}"
                                                    data-toggle="dropdown"
                                                    data-boundary="window"
                                                    aria-haspopup="true"
                                                    aria-expanded="false"
                                                    aria-label="Cambiar estado"
                                                    title="Cambiar estado"
                                                >
                                                    <i class="fas fa-ellipsis-v" aria-hidden="true"></i>
                                                </button>
                                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="{{ $dropdownId }}">
                                                    <h6 class="dropdown-header">Cambiar estado</h6>
                                                    <form method="POST" action="{{ route('albaranes.estado.update', $albaran) }}" class="m-0">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button class="dropdown-item" type="submit" name="estado" value="pendiente">Pendiente</button>
                                                        <button class="dropdown-item" type="submit" name="estado" value="comprometido">Comprometido</button>
                                                        <button class="dropdown-item" type="submit" name="estado" value="facturado">Facturado</button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endcan
                                        @can('albaranes.delete')
                                            <form action="{{ route('albaranes.destroy', $albaran) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('¿Seguro que deseas eliminar este albarán? Las imputaciones a bolsas serán liberadas.');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="presupuesto-action-btn presupuesto-action-btn--danger" title="Eliminar albarán">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-3 border-top d-flex justify-content-center bg-light">
                {{ $albaranes->links() }}
            </div>
        @else
            <div class="p-5 text-center text-muted">
                <i class="fas fa-file-invoice fa-3x mb-3 text-secondary"></i>
                <h5 class="font-weight-bold text-dark">No se encontraron albaranes</h5>
                <p class="text-muted mb-3">No hay albaranes registrados con los filtros actuales.</p>
                @can('albaranes.manage')
                    <a href="{{ route('albaranes.create') }}" class="toolbar-main-btn">
                        <i class="fas fa-plus"></i> Crear primer albarán
                    </a>
                @endcan
            </div>
        @endif
    </div>
</section>
@endsection

@section('js')
    @vite(['resources/js/ayuda-tours.js'])
@endsection
