@extends('adminlte::page')

@section('title', $titulo ?? 'Bolsas de Clientes - FactuMon')

@section('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/bolsas.css'])
    <style>
        .bolsas-header-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 16px;
            border-radius: 12px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff !important;
            font-size: 0.86rem;
            font-weight: 700;
            text-decoration: none !important;
            box-shadow: 0 10px 20px rgba(37, 99, 235, 0.22);
            transition: transform 0.18s ease, box-shadow 0.18s ease;
        }
        .bolsas-header-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 14px 26px rgba(37, 99, 235, 0.28);
            color: #ffffff !important;
        }
        .bolsa-toolbar {
            background: #ffffff;
            border: 1px solid #e3e9f3;
            border-radius: 18px;
            padding: 20px 22px;
            margin-bottom: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, .06);
        }
        .crm-search-form { display: grid; gap: 16px; }
        .crm-search-copy { display: grid; gap: 4px; }
        .crm-search-label { color: #2563eb; font-size: .72rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .crm-search-copy h2 { margin: 0; color: #0f172a; font-size: 1.05rem; font-weight: 700; }
        .crm-search-copy p { margin: 0; color: #64748b; font-size: .88rem; }
        .crm-search-controls {
            display: grid;
            grid-template-columns: minmax(0, 1fr) auto;
            gap: 12px;
            align-items: center;
        }
        @media (max-width: 768px) {
            .crm-search-controls { grid-template-columns: 1fr; }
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
        .bolsa-legend-bar {
            background: #ffffff;
            border: 1px solid #e7ecf3;
            border-radius: 14px;
            padding: 12px 18px;
            margin-bottom: 18px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }
        .bolsa-legend-items {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        .bolsa-legend-pill {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 5px 11px;
            border-radius: 999px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            font-size: .78rem;
            font-weight: 700;
            color: #334155;
        }
    </style>
@endsection

@section('content')
    @php
        $buscar = $buscar ?? '';
    @endphp

    <section class="bolsa-ui">
        <header class="bolsa-hero">
            <div>
                <div class="bolsa-eyebrow">{{ $breadcrumb ?? 'Área Clientes' }}</div>
                <h1>{{ $titulo ?? 'Bolsas de Clientes' }}</h1>
                <p>Control visual de bolsas mediante roscos de 4 segmentos e imputaciones de albaranes.</p>
            </div>
            <div class="bolsa-hero-actions">
                <button type="button" class="bolsa-btn bolsa-btn--soft js-start-erp-tour" data-tour="bolsas-index" title="Guía interactiva paso a paso">
                    <i class="fas fa-question-circle" aria-hidden="true"></i> ¿Cómo funciona?
                </button>
                <a href="{{ route('albaranes.index') }}" class="bolsas-header-btn">
                    <i class="fas fa-file-invoice" aria-hidden="true"></i> Albaranes
                </a>
                @can('pedidos.manage')
                    <a href="{{ route('bolsas.create') }}" class="bolsas-header-btn">
                        <i class="fas fa-plus" aria-hidden="true"></i> Nueva Bolsa
                    </a>
                @endcan
            </div>
        </header>

        @if(session('success'))
            <div class="bolsa-alert bolsa-alert--success">
                <i class="fas fa-check-circle mt-1"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif
        @if(session('error'))
            <div class="bolsa-alert bolsa-alert--error">
                <i class="fas fa-exclamation-circle mt-1"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        {{-- BUSCADOR --}}
        <div class="bolsa-toolbar">
            <form method="GET" action="{{ route('bolsas.index') }}" class="crm-search-form">
                <div class="crm-search-copy">
                    <span class="crm-search-label">Buscador</span>
                    <h2>Encuentra bolsas por cliente, referencia, presupuesto, tipo o importe</h2>
                    <p>Filtra rápidamente las bolsas de clientes y su saldo disponible en el proyecto activo.</p>
                </div>

                <div class="crm-search-controls">
                    <div class="crm-input-group">
                        <i class="fas fa-search"></i>
                        <input
                            type="search"
                            name="buscar"
                            value="{{ $buscar }}"
                            placeholder="Buscar por cliente, nº referencia, presupuesto, tipo o importe..."
                            aria-label="Buscar bolsas"
                            autocomplete="off"
                        >
                    </div>

                    <div class="crm-search-actions">
                        <button type="submit" class="crm-search-btn">Buscar</button>
                        @if($buscar !== '')
                            <a href="{{ route('bolsas.index') }}" class="crm-reset-btn">Limpiar</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        {{-- LEYENDA DE LOS 4 SEGMENTOS --}}
        <div class="bolsa-legend-bar">
            <span class="bolsa-eyebrow"><i class="fas fa-chart-pie mr-1"></i> Segmentos del Rosco</span>
            <div class="bolsa-legend-items">
                <span class="bolsa-legend-pill">
                    <span style="width: 9px; height: 9px; border-radius: 50%; background: #f59e0b;"></span>
                    Pendiente
                </span>
                <span class="bolsa-legend-pill">
                    <span style="width: 9px; height: 9px; border-radius: 50%; background: #ea580c;"></span>
                    Comprometido
                </span>
                <span class="bolsa-legend-pill">
                    <span style="width: 9px; height: 9px; border-radius: 50%; background: #2563eb;"></span>
                    Facturado
                </span>
                <span class="bolsa-legend-pill">
                    <span style="width: 9px; height: 9px; border-radius: 50%; background: #10b981;"></span>
                    Disponible
                </span>
            </div>
        </div>

        {{-- GRID DE ROSCOS --}}
        <div class="bolsa-grid">
            @forelse($bolsas as $bolsa)
                @include('bolsas.partials.rosco-card', ['bolsa' => $bolsa])
            @empty
                <div class="bolsa-empty">
                    <i class="fas fa-wallet" aria-hidden="true"></i>
                    <h4>No se encontraron bolsas</h4>
                    <p>No hay bolsas registradas con los criterios de búsqueda actuales.</p>
                    @can('pedidos.manage')
                        <a href="{{ route('bolsas.create') }}" class="bolsa-btn bolsa-btn--primary mt-2">
                            <i class="fas fa-plus"></i> Crear primera bolsa
                        </a>
                    @endcan
                </div>
            @endforelse
        </div>

        @if($bolsas->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $bolsas->links() }}
            </div>
        @endif
    </section>
@endsection

@section('js')
    @vite(['resources/js/ayuda-tours.js'])
@endsection
