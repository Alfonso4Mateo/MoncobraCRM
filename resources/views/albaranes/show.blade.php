@extends('adminlte::page')

@section('title', $titulo ?? 'Detalle de Albarán - FactuMon')

@section('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/albaranes-form.css', 'resources/css/document-states.css'])
@endsection

@section('content')
<section class="albaran-ui">
    <div class="albaran-shell albaran-shell--detail">
        <header class="albaran-hero">
            <div>
                <div class="albaran-eyebrow">
                    <a href="{{ route('albaranes.index') }}">Albaranes</a>
                    <span>/</span>
                    <span>{{ $albaran->numero ?: ('ALB-' . $albaran->id) }}</span>
                </div>
                <h1>
                    {{ $albaran->numero ?: ('Albarán #' . $albaran->id) }}
                    @if($albaran->estado === 'facturado')
                        <span class="estado-pill estado-pill--facturado">Facturado</span>
                    @elseif($albaran->estado === 'comprometido')
                        <span class="estado-pill estado-pill--comprometido">Comprometido</span>
                    @else
                        <span class="estado-pill estado-pill--pendiente">Pendiente</span>
                    @endif
                </h1>
                <p>{{ $albaran->titulo ?: 'Detalle de certificación, imputaciones y trazabilidad del albarán.' }}</p>
            </div>

            <div class="albaran-hero-actions">
                <button type="button" class="albaran-btn albaran-btn--soft js-start-erp-tour" data-tour="albaranes-show" title="Guía interactiva paso a paso">
                    <i class="fas fa-question-circle" aria-hidden="true"></i> ¿Cómo funciona?
                </button>
                <a href="{{ route('albaranes.index') }}" class="albaran-btn albaran-btn--soft">
                    <i class="fas fa-arrow-left"></i> Listado
                </a>
                <a href="{{ route('albaranes.preview', $albaran) }}" class="albaran-btn albaran-btn--pdf">
                    <i class="fas fa-file-pdf"></i> Ver PDF
                </a>
                <a href="{{ route('albaranes.pdf.download', $albaran) }}" class="albaran-btn albaran-btn--soft">
                    <i class="fas fa-download"></i> Descargar
                </a>

                @can('albaranes.manage')
                    <div class="dropdown">
                        <button class="albaran-btn albaran-btn--soft dropdown-toggle" type="button" id="dropdownEstado" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-exchange-alt"></i> Estado
                        </button>
                        <div class="dropdown-menu dropdown-menu-right shadow-sm" aria-labelledby="dropdownEstado">
                            <form action="{{ route('albaranes.estado.update', $albaran) }}" method="POST" class="m-0">
                                @csrf
                                @method('PATCH')
                                <button type="submit" name="estado" value="pendiente" class="dropdown-item {{ $albaran->estado === 'pendiente' ? 'active' : '' }}">
                                    <i class="fas fa-clock mr-2 text-warning"></i> Pendiente
                                </button>
                                <button type="submit" name="estado" value="comprometido" class="dropdown-item {{ $albaran->estado === 'comprometido' ? 'active' : '' }}">
                                    <i class="fas fa-handshake mr-2" style="color: #ea580c;"></i> Comprometido
                                </button>
                                <button type="submit" name="estado" value="facturado" class="dropdown-item {{ $albaran->estado === 'facturado' ? 'active' : '' }}">
                                    <i class="fas fa-check-circle mr-2 text-success"></i> Facturado
                                </button>
                            </form>
                        </div>
                    </div>

                    <a href="{{ route('albaranes.edit', $albaran) }}" class="albaran-btn albaran-btn--primary">
                        <i class="fas fa-pencil-alt"></i> Editar
                    </a>
                @endcan

                @can('albaranes.delete')
                    <form action="{{ route('albaranes.destroy', $albaran) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('¿Seguro que deseas eliminar este albarán? Las imputaciones en bolsas y pedidos serán liberadas.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="albaran-btn albaran-btn--danger" title="Eliminar albarán">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </form>
                @endcan
            </div>
        </header>

        @if(session('success'))
            <div class="albaran-alert albaran-alert--success" role="alert">
                <i class="fas fa-check-circle mt-1"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        <div class="albaran-detail-grid">
            {{-- COLUMNA IZQUIERDA: RESUMEN DE INFORMACIÓN BÁSICA --}}
            <div class="albaran-panel">
                <div class="albaran-panel__head">
                    <div>
                        <h2><i class="fas fa-info-circle text-primary"></i> Información Básica</h2>
                    </div>
                </div>

                <div class="detail-stat-box">
                    <span class="detail-meta-label d-block">Importe Total Certificado</span>
                    <span class="h3 font-weight-bold text-primary mb-0">
                        {{ number_format($albaran->total, 2, ',', '.') }} €
                    </span>
                </div>

                <div class="detail-meta-row">
                    <span class="detail-meta-label">Nº de Albarán</span>
                    <span class="detail-meta-value">{{ $albaran->numero ?: ('ALB-' . $albaran->id) }}</span>
                </div>

                <div class="detail-meta-row">
                    <span class="detail-meta-label">Estado</span>
                    <span class="detail-meta-value">{{ ucfirst($albaran->estado) }}</span>
                </div>

                <div class="detail-meta-row">
                    <span class="detail-meta-label">Cliente</span>
                    <span class="detail-meta-value">
                        @if($albaran->cliente)
                            <a href="{{ route('clientes.show', $albaran->cliente_id) }}" class="text-primary" style="text-decoration: none;">
                                {{ $albaran->cliente->empresa_nombre }}
                            </a>
                        @else
                            Sin cliente
                        @endif
                    </span>
                </div>

                <div class="detail-meta-row">
                    <span class="detail-meta-label">Fecha de Emisión</span>
                    <span class="detail-meta-value">{{ $albaran->fecha ? $albaran->fecha->format('d/m/Y H:i') : '-' }}</span>
                </div>

                <div class="detail-meta-row">
                    <span class="detail-meta-label">Nº de Pedido (Cliente)</span>
                    <span class="detail-meta-value">{{ $albaran->pedido_cliente ?: 'No especificado' }}</span>
                </div>

                <div class="detail-meta-row">
                    <span class="detail-meta-label">CC (Centro de Coste)</span>
                    <span class="detail-meta-value">{{ $albaran->ot ?: 'No especificado' }}</span>
                </div>

                <div class="detail-meta-row">
                    <span class="detail-meta-label">Título / Concepto</span>
                    <span class="detail-meta-value">{{ $albaran->titulo ?: 'Albarán de cliente' }}</span>
                </div>

                <div class="detail-meta-row">
                    <span class="detail-meta-label">Documento PDF Oficial</span>
                    <div class="mt-1 d-flex align-items-center justify-content-between p-2 rounded" style="background:#f8fbff;border:1px solid #dbe4f0;border-radius:10px !important;">
                        <span class="small font-weight-bold text-truncate mr-2">
                            <i class="fas fa-file-pdf text-danger mr-1"></i>
                            {{ $albaran->numero ?: ('ALB-' . $albaran->id) }}.pdf
                        </span>
                        <a href="{{ route('albaranes.preview', $albaran) }}" class="btn btn-xs btn-outline-danger font-weight-bold">
                            Abrir
                        </a>
                    </div>
                </div>
            </div>

            {{-- COLUMNA DERECHA: LÍNEAS, IMPUTACIONES Y ACTIVIDAD --}}
            <div class="d-flex flex-column" style="gap: 18px;">
                @php
                    $lineasDetalle = collect((array) $albaran->lista_articulos)->filter(function ($l) {
                        return is_array($l) && (
                            trim((string) ($l['descripcion'] ?? ($l['articulo'] ?? ''))) !== '' ||
                            (float) ($l['total'] ?? 0) > 0
                        );
                    })->values();
                @endphp

                @if($lineasDetalle->isNotEmpty())
                    <div class="albaran-panel albaran-panel--table">
                        <div class="albaran-panel__head">
                            <div>
                                <h2><i class="fas fa-list-ol text-primary"></i> Líneas Facturadas ({{ $lineasDetalle->count() }})</h2>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table albaran-imputaciones-table">
                                <thead>
                                    <tr>
                                        <th>Nombre / Concepto</th>
                                        <th>Medida</th>
                                        <th class="text-right">Uds.</th>
                                        <th class="text-right">P. Unit.</th>
                                        <th class="text-right">Margen</th>
                                        <th class="text-right">Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($lineasDetalle as $linea)
                                        @php
                                            $pu = (float) ($linea['precio_unitario'] ?? 0);
                                            $margen = (float) ($linea['margen'] ?? 0);
                                            $cant = (float) ($linea['cantidad'] ?? 0);
                                            $totalLinea = (float) ($linea['total'] ?? 0);
                                        @endphp
                                        <tr>
                                            <td class="font-weight-bold text-dark">{{ $linea['descripcion'] ?? ($linea['articulo'] ?? '') }}</td>
                                            <td>{{ $linea['medida'] ?? 'ud' }}</td>
                                            <td class="text-right">{{ number_format($cant, 2, ',', '.') }}</td>
                                            <td class="text-right">{{ number_format($pu, 2, ',', '.') }} €</td>
                                            <td class="text-right">{{ number_format($margen, 2, ',', '.') }} %</td>
                                            <td class="text-right font-weight-bold text-primary">{{ number_format($totalLinea, 2, ',', '.') }} €</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif

                @if(trim((string) ($albaran->descripcion ?? '')) !== '')
                    <div class="albaran-panel">
                        <div class="albaran-panel__head">
                            <div>
                                <h2><i class="fas fa-align-left text-primary"></i> Descripción de la entrega o servicio prestado</h2>
                            </div>
                        </div>
                        <div style="color: #1e293b; font-size: .92rem; line-height: 1.65; white-space: pre-wrap;">{{ trim((string) $albaran->descripcion) }}</div>
                    </div>
                @endif

                @if($albaran->imputacionesBolsas->count() > 0)
                    <div class="albaran-panel albaran-panel--table">
                        <div class="albaran-panel__head">
                            <div>
                                <h2><i class="fas fa-wallet text-success"></i> Imputaciones en Bolsas ({{ $albaran->imputacionesBolsas->count() }})</h2>
                            </div>
                            @can('albaranes.manage')
                                <a href="{{ route('albaranes.edit', $albaran) }}" class="albaran-btn albaran-btn--outline-blue">
                                    <i class="fas fa-sliders-h"></i> Reajustar reparto
                                </a>
                            @endcan
                        </div>

                        <div class="table-responsive">
                            <table class="table albaran-imputaciones-table">
                                <thead>
                                    <tr>
                                        <th>Bolsa Destino</th>
                                        <th>Tipo / Grupo</th>
                                        <th>Presupuesto Origen</th>
                                        <th>Importe Cargado</th>
                                        <th>Saldo Disponible Actual</th>
                                        <th class="text-right">Detalle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($albaran->imputacionesBolsas as $imp)
                                        @php $bolsa = $imp->bolsa; @endphp
                                        @if($bolsa)
                                            <tr>
                                                <td>
                                                    <a href="{{ route('bolsas.show', $bolsa) }}" class="font-weight-bold text-primary" style="text-decoration:none;">
                                                        <i class="fas fa-wallet mr-1"></i>
                                                        {{ $bolsa->numero ?: ('Bolsa #' . $bolsa->id) }}
                                                    </a>
                                                </td>
                                                <td>
                                                    <span class="badge badge-light border">{{ $bolsa->tipo_bolsa ?: 'GENERAL' }}</span>
                                                </td>
                                                <td>
                                                    @if($bolsa->presupuesto_id && $bolsa->presupuesto)
                                                        <a href="{{ route('presupuestos.show', $bolsa->presupuesto_id) }}" class="text-muted font-weight-bold" style="text-decoration: none;">
                                                            {{ $bolsa->presupuesto->numero }}
                                                        </a>
                                                    @else
                                                        <span class="text-muted small">Histórico</span>
                                                    @endif
                                                </td>
                                                <td class="font-weight-bold text-success" style="font-size: 0.98rem;">
                                                    {{ number_format($imp->importe_imputado, 2, ',', '.') }} €
                                                </td>
                                                <td>
                                                    <span class="font-weight-bold {{ $bolsa->saldoDisponibleUi() > 0 ? 'text-dark' : 'text-danger' }}">
                                                        {{ number_format($bolsa->saldoDisponibleUi(), 2, ',', '.') }} €
                                                    </span>
                                                </td>
                                                <td class="text-right">
                                                    <a href="{{ route('bolsas.show', $bolsa) }}" class="albaran-btn albaran-btn--soft" style="min-height:32px;padding:0 10px;" title="Ver bolsa">
                                                        <i class="fas fa-arrow-right"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" class="text-right font-weight-bold">Suma Imputada en Bolsas:</th>
                                        <th class="font-weight-bold text-primary" style="font-size: 1rem;">
                                            {{ number_format($albaran->imputacionesBolsas->sum('importe_imputado'), 2, ',', '.') }} €
                                        </th>
                                        <th colspan="2"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                @endif

                @if($albaran->pedidosClientes->count() > 0)
                    <div class="albaran-panel albaran-panel--table">
                        <div class="albaran-panel__head">
                            <div>
                                <h2><i class="fas fa-shopping-cart text-info"></i> Imputaciones en Pedidos de Cliente ({{ $albaran->pedidosClientes->count() }})</h2>
                            </div>
                            @can('albaranes.manage')
                                <a href="{{ route('albaranes.edit', $albaran) }}" class="albaran-btn albaran-btn--outline-blue">
                                    <i class="fas fa-sliders-h"></i> Reajustar reparto
                                </a>
                            @endcan
                        </div>

                        <div class="table-responsive">
                            <table class="table albaran-imputaciones-table">
                                <thead>
                                    <tr>
                                        <th>Pedido Destino</th>
                                        <th>Presupuesto Origen</th>
                                        <th>Importe Cargado</th>
                                        <th>Pendiente del Pedido</th>
                                        <th class="text-right">Detalle</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($albaran->pedidosClientes as $pedido)
                                        @php
                                            $montoCargado = (float) ($pedido->pivot->importe_imputado ?? 0);
                                            if ($montoCargado <= 0.001) {
                                                $montoCargado = (float) $albaran->total;
                                            }
                                            $pendientePedido = $pedido->pendienteFacturar();
                                        @endphp
                                        <tr>
                                            <td>
                                                <a href="{{ route('pedidos-clientes.albaranes', $pedido) }}" class="font-weight-bold text-info" style="text-decoration:none;">
                                                    <i class="fas fa-shopping-cart mr-1"></i>
                                                    {{ $pedido->numero_pedido ?: ('Pedido #' . $pedido->id) }}
                                                </a>
                                            </td>
                                            <td>
                                                @if($pedido->presupuesto_id && $pedido->presupuesto)
                                                    <a href="{{ route('presupuestos.show', $pedido->presupuesto_id) }}" class="text-muted font-weight-bold" style="text-decoration: none;">
                                                        {{ $pedido->presupuesto->numero }}
                                                    </a>
                                                @else
                                                    <span class="text-muted small">Directo</span>
                                                @endif
                                            </td>
                                            <td class="font-weight-bold text-success" style="font-size: 0.98rem;">
                                                {{ number_format($montoCargado, 2, ',', '.') }} €
                                            </td>
                                            <td>
                                                <span class="font-weight-bold {{ $pendientePedido > 0 ? 'text-dark' : 'text-danger' }}">
                                                    {{ number_format($pendientePedido, 2, ',', '.') }} €
                                                </span>
                                            </td>
                                            <td class="text-right">
                                                <a href="{{ route('pedidos-clientes.albaranes', $pedido) }}" class="albaran-btn albaran-btn--soft" style="min-height:32px;padding:0 10px;" title="Ver albaranes del pedido">
                                                    <i class="fas fa-arrow-right"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="2" class="text-right font-weight-bold">Suma Imputada en Pedidos:</th>
                                        <th class="font-weight-bold text-info" style="font-size: 1rem;">
                                            {{ number_format($albaran->pedidosClientes->sum(fn ($p) => (float) ($p->pivot->importe_imputado ?? 0) > 0.001 ? (float) $p->pivot->importe_imputado : (float) $albaran->total), 2, ',', '.') }} €
                                        </th>
                                        <th colspan="2"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                @endif

                @if($albaran->imputacionesBolsas->count() === 0 && $albaran->pedidosClientes->count() === 0)
                    <div class="albaran-panel p-5 text-center text-muted">
                        <i class="fas fa-history fa-3x mb-3 text-secondary"></i>
                        <h6 class="font-weight-bold text-dark">Albarán Histórico Sin Imputaciones</h6>
                        <p class="mb-3">Este albarán proviene del modelo anterior y aún no está imputado a bolsas ni a pedidos.</p>
                        @can('albaranes.manage')
                            <a href="{{ route('albaranes.edit', $albaran) }}" class="albaran-btn albaran-btn--primary">
                                <i class="fas fa-plus"></i> Regularizar e Imputar
                            </a>
                        @endcan
                    </div>
                @endif

                @include('partials.document-activity-chatter', ['activities' => $activities ?? collect()])
            </div>
        </div>
    </div>
</section>
@endsection

@section('js')
    @vite(['resources/js/ayuda-tours.js'])
@endsection
