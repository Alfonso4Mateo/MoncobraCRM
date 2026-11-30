@extends('adminlte::page')

@section('title', $titulo ?? 'Detalle de Bolsa - FactuMon')

@section('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/bolsas.css'])
    <style>
        .bolsa-detail-grid {
            display: grid;
            grid-template-columns: 330px minmax(0, 1fr);
            gap: 18px;
            align-items: start;
            margin-bottom: 18px;
        }
        @media (max-width: 991px) {
            .bolsa-detail-grid { grid-template-columns: 1fr; }
        }
        .crm-kpis-grid-5 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 14px;
            margin-bottom: 18px;
        }
        .crm-kpi-card {
            position: relative;
            overflow: hidden;
            min-height: 92px;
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
            top: 12px; right: 12px;
            width: 30px; height: 30px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: .82rem;
        }
        .crm-kpi-card__label {
            display: block;
            color: #6b7d92;
            font-size: .66rem;
            font-weight: 800;
            letter-spacing: .09em;
            text-transform: uppercase;
        }
        .crm-kpi-card__value {
            margin-top: 10px;
            color: #0f172a;
            font-size: 1.45rem;
            line-height: 1;
            font-weight: 800;
            letter-spacing: -0.03em;
        }
    </style>
@endsection

@section('content')
<section class="bolsa-ui">
    {{-- CABECERA --}}
    <header class="bolsa-hero">
        <div>
            <div class="bolsa-eyebrow">{{ $breadcrumb ?? 'Detalle de Bolsa' }}</div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h1 class="mr-2">{{ $bolsa->numero ?: ('Bolsa #' . $bolsa->id) }}</h1>
                <span class="bolsa-chip">{{ mb_strtoupper($bolsa->tipo_bolsa ?: 'GENERAL') }}</span>
            </div>
            <p class="mt-1">
                Cliente: <strong>{{ $bolsa->cliente->empresa_nombre ?? 'Sin cliente' }}</strong>
                @if($bolsa->fecha)
                    · Fecha apertura: {{ $bolsa->fecha->format('d/m/Y') }}
                @endif
            </p>
        </div>

        <div class="bolsa-hero-actions">
            <button type="button" class="bolsa-btn bolsa-btn--soft js-start-erp-tour" data-tour="bolsas-show" title="Guía interactiva paso a paso">
                <i class="fas fa-question-circle" aria-hidden="true"></i> ¿Cómo funciona?
            </button>
            <a href="{{ route('bolsas.index') }}" class="bolsa-btn bolsa-btn--soft">
                <i class="fas fa-arrow-left" aria-hidden="true"></i> Listado
            </a>
            @can('albaranes.manage')
                <a href="{{ route('albaranes.create', ['cliente_id' => $bolsa->id_cliente, 'bolsa_id' => $bolsa->id]) }}" class="bolsa-btn bolsa-btn--primary">
                    <i class="fas fa-file-invoice" aria-hidden="true"></i> Imputar Albarán
                </a>
            @endcan
            @can('pedidos.manage')
                <a href="{{ route('bolsas.edit', $bolsa) }}" class="bolsa-btn bolsa-btn--ghost">
                    <i class="fas fa-pencil-alt" aria-hidden="true"></i> Editar
                </a>
            @endcan
            @can('pedidos.delete')
                @if(!$bolsa->imputaciones()->exists())
                    <form action="{{ route('bolsas.destroy', $bolsa) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('¿Seguro que deseas eliminar esta bolsa vacía?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="bolsa-btn bolsa-btn--danger">
                            <i class="fas fa-trash-alt" aria-hidden="true"></i> Eliminar
                        </button>
                    </form>
                @endif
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

    {{-- KPIS DE LOS 4 SEGMENTOS + TOPE --}}
    <div class="crm-kpis-grid-5">
        <div class="crm-kpi-card" style="--kpi-accent: #0f2f53;">
            <div class="crm-kpi-card__icon" style="background:#eff4f9;color:#0f2f53;"><i class="fas fa-wallet"></i></div>
            <span class="crm-kpi-card__label">Fondo Total (Tope)</span>
            <div class="crm-kpi-card__value">{{ number_format((float) $bolsa->total, 2, ',', '.') }} €</div>
        </div>
        <div class="crm-kpi-card" style="--kpi-accent: #f59e0b;">
            <div class="crm-kpi-card__icon" style="background:#fffbeb;color:#d97706;"><i class="fas fa-clock"></i></div>
            <span class="crm-kpi-card__label">Pendiente</span>
            <div class="crm-kpi-card__value" style="color:#b45309;">{{ number_format($bolsa->totalPendiente(), 2, ',', '.') }} €</div>
        </div>
        <div class="crm-kpi-card" style="--kpi-accent: #ea580c;">
            <div class="crm-kpi-card__icon" style="background:#fff7ed;color:#ea580c;"><i class="fas fa-handshake"></i></div>
            <span class="crm-kpi-card__label">Comprometido</span>
            <div class="crm-kpi-card__value" style="color:#c2410c;">{{ number_format($bolsa->totalComprometido(), 2, ',', '.') }} €</div>
        </div>
        <div class="crm-kpi-card" style="--kpi-accent: #2563eb;">
            <div class="crm-kpi-card__icon" style="background:#eff6ff;color:#2563eb;"><i class="fas fa-check-circle"></i></div>
            <span class="crm-kpi-card__label">Facturado</span>
            <div class="crm-kpi-card__value" style="color:#1d4ed8;">{{ number_format($bolsa->totalFacturado(), 2, ',', '.') }} €</div>
        </div>
        <div class="crm-kpi-card" style="--kpi-accent: #10b981;">
            <div class="crm-kpi-card__icon" style="background:#ecfdf5;color:#059669;"><i class="fas fa-coins"></i></div>
            <span class="crm-kpi-card__label">Disponible</span>
            <div class="crm-kpi-card__value" style="color:#047857;">{{ number_format($bolsa->saldoDisponibleUi(), 2, ',', '.') }} €</div>
        </div>
    </div>

    {{-- PANEL SUPERIOR: ROSCO + INFORMACIÓN Y ALBARANES --}}
    <div class="bolsa-detail-grid">
        <div>
            @include('bolsas.partials.rosco-card', ['bolsa' => $bolsa])
        </div>

        <div class="bolsa-panel mb-0">
            <div class="bolsa-panel__head">
                <div>
                    <h2><i class="fas fa-info-circle mr-1"></i> Información de Origen</h2>
                    <p>Presupuesto y trazabilidad de la bolsa</p>
                </div>
            </div>

            <div class="row mb-4">
                <div class="col-sm-6 mb-2 mb-sm-0">
                    <span class="bolsa-stat__label text-left">Presupuesto Vinculado</span>
                    @if($bolsa->presupuesto_id && $bolsa->presupuesto)
                        <a href="{{ route('presupuestos.show', $bolsa->presupuesto_id) }}" class="h5 font-weight-bold text-primary d-inline-block mt-1" style="text-decoration: none;">
                            <i class="fas fa-file-invoice mr-1"></i> {{ $bolsa->presupuesto->numero }}
                        </a>
                        <p class="text-muted small mb-0">{{ $bolsa->presupuesto->titulo }}</p>
                    @else
                        <span class="bolsa-chip bolsa-chip--muted mt-1">Bolsa Histórica (Sin presupuesto vinculado)</span>
                    @endif
                </div>
                <div class="col-sm-6">
                    <span class="bolsa-stat__label text-left">Cliente</span>
                    <a href="{{ route('clientes.show', $bolsa->id_cliente) }}" class="h5 font-weight-bold text-dark d-inline-block mt-1" style="text-decoration: none;">
                        {{ $bolsa->cliente->empresa_nombre ?? 'Sin cliente' }}
                    </a>
                </div>
            </div>

            <hr class="my-3">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="m-0" style="font-size: 1rem; font-weight: 800; color: #173e67;">
                    <i class="fas fa-receipt mr-1"></i> Albaranes Imputados ({{ $bolsa->imputaciones->count() }})
                </h2>
                @can('albaranes.manage')
                    <a href="{{ route('albaranes.create', ['cliente_id' => $bolsa->id_cliente, 'bolsa_id' => $bolsa->id]) }}" class="bolsa-btn bolsa-btn--primary bolsa-btn--sm">
                        <i class="fas fa-plus"></i> Imputar albarán
                    </a>
                @endcan
            </div>

            @if($bolsa->imputaciones->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Fecha</th>
                                <th>Nº Albarán</th>
                                <th>CC</th>
                                <th>Total Albarán</th>
                                <th>Imputado a Bolsa</th>
                                <th>Estado</th>
                                <th>PDF</th>
                                <th class="text-right">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($bolsa->imputaciones as $imp)
                                @php $albaran = $imp->albaran; @endphp
                                @if($albaran)
                                    <tr>
                                        <td>{{ $albaran->fecha ? $albaran->fecha->format('d/m/Y') : '-' }}</td>
                                        <td>
                                            <a href="{{ route('albaranes.show', $albaran) }}" class="font-weight-bold text-primary">
                                                {{ $albaran->numero ?: ('ALB-' . $albaran->id) }}
                                            </a>
                                        </td>
                                        <td>
                                            @if($albaran->ot)
                                                <span class="badge badge-light border">{{ $albaran->ot }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td class="font-weight-bold">{{ number_format($albaran->total, 2, ',', '.') }} €</td>
                                        <td class="font-weight-bold text-success" style="font-size: 0.98rem;">
                                            {{ number_format($imp->importe_imputado, 2, ',', '.') }} €
                                        </td>
                                        <td>
                                            @if($albaran->estado === 'facturado')
                                                <span class="badge badge-success px-2 py-1" style="border-radius: 999px;">Facturado</span>
                                            @elseif($albaran->estado === 'comprometido')
                                                <span class="badge px-2 py-1" style="background-color: #ea580c; color: white; border-radius: 999px;">Comprometido</span>
                                            @else
                                                <span class="badge badge-warning px-2 py-1" style="border-radius: 999px;">Pendiente</span>
                                            @endif
                                        </td>
                                        <td>
                                            <a href="{{ route('albaranes.pdf.file', $albaran) }}" target="_blank" class="btn btn-xs btn-outline-danger font-weight-bold" title="Ver PDF">
                                                <i class="fas fa-file-pdf mr-1"></i> PDF
                                            </a>
                                        </td>
                                        <td class="text-right">
                                            <a href="{{ route('albaranes.show', $albaran) }}" class="bolsa-btn bolsa-btn--ghost bolsa-btn--sm bolsa-btn--icon" title="Ver albarán">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            @can('albaranes.manage')
                                                <a href="{{ route('albaranes.edit', $albaran) }}" class="bolsa-btn bolsa-btn--soft bolsa-btn--sm bolsa-btn--icon" title="Editar albarán">
                                                    <i class="fas fa-pencil-alt"></i>
                                                </a>
                                            @endcan
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="p-4 text-center text-muted" style="border: 1px dashed #dbe3ef; border-radius: 12px;">
                    <i class="fas fa-inbox fa-2x mb-2 text-secondary"></i>
                    <p class="mb-0 font-weight-bold">Esta bolsa no tiene albaranes imputados todavía.</p>
                    <small>Todo su fondo inicial se encuentra disponible.</small>
                </div>
            @endif
        </div>
    </div>

    {{-- AUDITORÍA / HISTORIAL DE ACTIVIDAD --}}
    @include('partials.document-activity-chatter', ['activities' => $activities ?? collect()])
</section>
@endsection

@section('js')
    @vite(['resources/js/ayuda-tours.js'])
@endsection
