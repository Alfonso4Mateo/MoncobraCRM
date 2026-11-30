@extends('adminlte::page')

@section('title', 'Pedidos de Clientes - MoncobraCRM')

@section('css')
    @vite(['resources/css/pedidos-clientes-index.css'])
    <style>
        .pedido-chip--comprometido {
            background-color: #e0f2fe !important;
            color: #0369a1 !important;
            border: 1px solid #bae6fd !important;
            font-weight: 700;
        }
        .pedidos-search-card {
            background: #ffffff;
            border: 1px solid #e3e9f3;
            border-radius: 18px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, .06);
            padding: 20px 22px;
        }
        .crm-search-form { display: grid; gap: 16px; }
        .crm-search-copy { display: grid; gap: 4px; }
        .crm-search-label { color: #2563eb; font-size: .72rem; font-weight: 700; letter-spacing: .12em; text-transform: uppercase; }
        .crm-search-copy h2 { margin: 0; color: #0f172a; font-size: 1.05rem; font-weight: 700; }
        .crm-search-copy p { margin: 0; color: #64748b; font-size: .88rem; }
        .crm-search-grid-pedidos {
            display: grid;
            grid-template-columns: minmax(0, 1.8fr) minmax(130px, .7fr) minmax(130px, .7fr) minmax(150px, .85fr) auto;
            gap: 12px;
            align-items: end;
        }
        @media (max-width: 1100px) {
            .crm-search-grid-pedidos { grid-template-columns: 1fr 1fr; }
            .crm-input-group-pedidos { grid-column: 1 / -1; }
            .crm-search-actions { grid-column: 1 / -1; }
        }
        @media (max-width: 600px) {
            .crm-search-grid-pedidos { grid-template-columns: 1fr; }
        }
        .crm-input-group {
            display: flex; align-items: center; gap: 12px; min-height: 46px; border: 1px solid #e3e9f3; border-radius: 14px; padding: 0 16px; background: #f8fafc;
            transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
        }
        .crm-input-group:focus-within {
            border-color: rgba(37, 99, 235, .45); box-shadow: 0 0 0 4px rgba(37, 99, 235, .08); background: #fff;
        }
        .crm-input-group i { color: #94a3b8; font-size: .95rem; }
        .crm-input-group input {
            width: 100%; border: 0; outline: none; background: transparent; color: #1f2937; font-size: .9rem;
        }
        .crm-filter-field { display: grid; gap: 5px; }
        .crm-filter-field label {
            color: #64748b; font-size: .7rem; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; margin: 0;
        }
        .crm-filter-field input, .crm-filter-field select {
            min-height: 46px; border: 1px solid #e3e9f3; border-radius: 12px; padding: 0 12px; background: #fff; color: #1f2937; font-size: .86rem; font-weight: 600; width: 100%;
        }
        .crm-search-actions { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .crm-search-btn, .crm-reset-btn {
            display: inline-flex; align-items: center; justify-content: center; min-height: 46px; padding: 0 16px; border-radius: 14px; font-size: .86rem; font-weight: 700; text-decoration: none !important; transition: transform .18s ease, box-shadow .18s ease;
        }
        .crm-search-btn {
            border: 0; background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%); color: #fff !important; box-shadow: 0 10px 20px rgba(37, 99, 235, .18);
        }
        .crm-search-btn:hover { transform: translateY(-1px); color: #fff !important; }
        .crm-reset-btn { border: 1px solid #e3e9f3; color: #1f2937 !important; background: #fff; }
        .crm-reset-btn:hover { color: #2563eb !important; border-color: rgba(37, 99, 235, .25); }
    </style>
@endsection

@section('content_header')
    <div class="pedidos-clientes-header">
        <div class="pedidos-clientes-header__copy">
            <h1>Pedidos de Clientes</h1>
            <p>Trazabilidad completa desde presupuesto hasta albarán.</p>
        </div>

        <div class="pedidos-clientes-header__actions">
            <button type="button" class="crm-btn crm-btn--soft btn-sm js-start-erp-tour" data-tour="pedidos-clientes-index" title="Guía interactiva paso a paso">
                <i class="fas fa-question-circle" aria-hidden="true"></i> ¿Cómo funciona?
            </button>
            @can('pedidos.manage')
            <a href="{{ route('pedidos-clientes.create') }}" class="pedidos-clientes-create-btn">
                <i class="fas fa-plus" aria-hidden="true"></i>
                Nuevo Pedido
            </a>
            @endcan

            <a href="{{ route('bolsas.index') }}" class="pedidos-clientes-create-btn">
                <i class="fas fa-wallet" aria-hidden="true"></i>
                Bolsas de Clientes
            </a>
        </div>
    </div>
@endsection

@section('content')
    @php
        $estadosFiltro = ['' => 'Todos'] + ($estadosFiltro ?? []);

        $estadoActual = (string) ($estadoActual ?? '');
        $searchActual = (string) ($searchActual ?? '');
        $desdeActual = (string) ($desdeActual ?? '');
        $hastaActual = (string) ($hastaActual ?? '');
        $bolsaActual = (bool) ($bolsaActual ?? false);
        $variacionPedidosTexto = $variacionPedidosPorcentaje >= 0
            ? '+' . number_format($variacionPedidosPorcentaje, 1, ',', '.') . '%'
            : number_format($variacionPedidosPorcentaje, 1, ',', '.') . '%';
        $urgentesTexto = $albaranesPendientesRelacionados > 0
            ? $albaranesPendientesRelacionados . ' urgentes'
            : 'Sin urgencias';
    @endphp

    <section class="pedidos-clientes-shell">
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-circle-check"></i>
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-triangle-exclamation"></i>
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <section class="pedidos-clientes-stats">
            <article class="pedido-stat-card pedido-stat-card--blue">
                <div class="pedido-stat-card__icon"><i class="fas fa-clipboard-list" aria-hidden="true"></i></div>
                <span class="pedido-stat-card__label">Pedidos activos</span>
                <div class="pedido-stat-card__value">{{ number_format($pedidosActivos, 0, ',', '.') }}</div>
                <div class="pedido-stat-card__note"><strong>{{ $variacionPedidosTexto }}</strong> con respecto al mes anterior</div>
            </article>

            <article class="pedido-stat-card pedido-stat-card--orange">
                <div class="pedido-stat-card__icon"><i class="fas fa-truck-loading" aria-hidden="true"></i></div>
                <span class="pedido-stat-card__label">Pendientes de albarán</span>
                <div class="pedido-stat-card__value">{{ number_format($pendientesAlbaran, 0, ',', '.') }}</div>
                <div class="pedido-stat-card__note"><strong>{{ $urgentesTexto }}</strong> requiere atención logística</div>
            </article>

            <article class="pedido-stat-card pedido-stat-card--navy">
                <div class="pedido-stat-card__icon"><i class="fas fa-wallet" aria-hidden="true"></i></div>
                <span class="pedido-stat-card__label">Facturación mensual</span>
                <div class="pedido-stat-card__value pedido-stat-card__value--currency">€{{ number_format($facturacionMensual, 0, ',', '.') }}</div>
                <div class="pedido-stat-card__note"><strong>{{ $porcentajeMeta }}% meta</strong></div>
                <div class="pedido-progress">
                    <span style="width: {{ $porcentajeMeta }}%"></span>
                </div>
            </article>
        </section>

        <div class="pedidos-search-card">
            <form method="GET" action="{{ route('pedidos-clientes.index') }}" class="crm-search-form">
                <div class="crm-search-copy">
                    <span class="crm-search-label">Buscador</span>
                    <h2>Encuentra pedidos por número, CC, cliente, presupuesto o importe</h2>
                    <p>Usa texto libre y combina rango de fechas con estado para acotar resultados.</p>
                </div>

                <div class="crm-search-grid-pedidos">
                    <div class="crm-input-group crm-input-group-pedidos">
                        <i class="fas fa-search"></i>
                        <input type="search" id="search" name="search" value="{{ $searchActual }}" placeholder="Buscar por Nº pedido, CC, cliente, presupuesto o importe..." autocomplete="off">
                    </div>

                    <div class="crm-filter-field">
                        <label for="desde">Desde</label>
                        <input type="date" id="desde" name="desde" value="{{ $desdeActual }}">
                    </div>

                    <div class="crm-filter-field">
                        <label for="hasta">Hasta</label>
                        <input type="date" id="hasta" name="hasta" value="{{ $hastaActual }}">
                    </div>

                    <div class="crm-filter-field">
                        <label for="estado">Estado</label>
                        <select id="estado" name="estado">
                            @foreach ($estadosFiltro as $value => $label)
                                <option value="{{ $value }}" @selected($estadoActual === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="crm-search-actions">
                        <button type="submit" class="crm-search-btn">Buscar</button>
                        @if($searchActual !== '' || $estadoActual !== '' || $desdeActual !== '' || $hastaActual !== '' || $bolsaActual)
                            <a href="{{ route('pedidos-clientes.index') }}" class="crm-reset-btn">Limpiar</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>

        <article class="pedidos-clientes-card">
            <header class="pedidos-clientes-card__header">
                <div>
                    <h3>Registro general de pedidos</h3>
                    <p>{{ $pedidos->total() }} pedidos</p>
                </div>

                <div class="pedidos-clientes-card__actions">
                    @canany(['clientes.export', 'pedidos.download'])
                    <a href="{{ route('pedidos-clientes.index', array_merge(request()->query(), ['export' => 'csv'])) }}" class="pedido-action-btn pedido-action-btn--soft">
                        <i class="fas fa-download" aria-hidden="true"></i>
                        Exportar
                    </a>
                    @endcanany
                </div>
            </header>

            <div class="table-responsive pedidos-clientes-table-wrap">
                <table class="table pedidos-clientes-table">
                    <thead>
                        <tr>
                            <th>Doc.</th>
                            <th>Pedido-cliente</th>
                            <th>Nº-Ref-Interna</th>
                            <th>Presupuesto origen</th>
                            <th>Bolsa</th>
                            <th>Cliente</th>
                            <th>CC</th>
                            <th>Fecha</th>
                            <th>Estado</th>
                            <th>Albarán asociado</th>
                            <th>Facturación</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pedidos as $pedido)
                            @php
                                $fechaPedido = optional($pedido->fecha_pedido);
                                $totalPedido = round((float) ($pedido->ui_total ?? 0), 2);
                            @endphp
                            
                            <tr class="{{ $pedido->bolsa ? 'bg-pedido-bolsa' : '' }}">
                                <td data-label="Doc.">
                                    @php
                                        $archivoPedido = $pedido->archivo_pdf;
                                    @endphp
                                    @if ($archivoPedido)
                                        @php
                                            $extensionPedido = strtolower(pathinfo($archivoPedido, PATHINFO_EXTENSION));
                                            $tipoDocumentoPedido = in_array($extensionPedido, ['jpg', 'jpeg', 'png', 'webp'], true) ? 'image' : 'pdf';
                                        @endphp
                                        <button type="button" class="presupuesto-action-btn presupuesto-action-btn--view js-pedido-doc"
                                                data-toggle="modal" data-target="#pedidoDocModal"
                                                data-document-url="{{ route('pedidos-clientes.adjunto', $pedido) }}"
                                                data-document-type="{{ $tipoDocumentoPedido }}"
                                                title="Ver documento adjunto">
                                            <i class="fas {{ $tipoDocumentoPedido === 'image' ? 'fa-image' : 'fa-file-pdf' }}"></i>
                                        </button>
                                    @else
                                        @can('pedidos.manage')
                                            <a href="{{ route('pedidos-clientes.edit', $pedido) }}" class="pedido-muted" title="Sin documento: adjuntar desde editar">
                                                <i class="fas fa-paperclip"></i>
                                            </a>
                                        @else
                                            <span class="pedido-muted" title="Sin documento adjunto">—</span>
                                        @endcan
                                    @endif
                                </td>
                                <td data-label="Pedido-cliente" style="max-width: 160px; white-space: normal; overflow-wrap: anywhere; word-break: break-word;">
                                    @can('pedidos.view')
                                    <a href="{{ route('pedidos-clientes.show', $pedido) }}" class="pedido-code-link" style="display:inline-block; max-width: 160px; white-space: normal; overflow-wrap: anywhere; word-break: break-word;">
                                        {{ $pedido->referencia_manual ?: 'Sin referencia' }}
                                    </a>
                                    @else
                                    <span style="display:inline-block; max-width: 160px; white-space: normal; overflow-wrap: anywhere; word-break: break-word;">
                                        {{ $pedido->referencia_manual ?: 'Sin referencia' }}
                                    </span>
                                    @endcan
                                </td>
                                <td data-label="Nº-Ref-Interna" style="max-width: 140px; white-space: normal; overflow-wrap: anywhere; word-break: break-word;">
                                    <span style="display:inline-block; max-width: 140px; white-space: normal; overflow-wrap: anywhere; word-break: break-word;">
                                        {{ $pedido->numero_pedido}}
                                    </span>
                                </td>  
                                <td data-label="Presupuesto origen">
                                    @if ($pedido->presupuesto_id && $pedido->ui_presupuesto_numero)
                                        @can('presupuestos.view')
                                        <a href="{{ route('presupuestos.show', $pedido->presupuesto_id) }}" class="pedido-code-link pedido-code-link--soft">
                                            {{ $pedido->ui_presupuesto_numero }}
                                        </a>
                                        @else
                                        <span class="pedido-muted">{{ $pedido->ui_presupuesto_numero }}</span>
                                        @endcan
                                    @else
                                        <span class="pedido-muted">—</span>
                                    @endif
                                </td>
                                <td data-label="Bolsa">
                                    @if ($pedido->bolsa_id)
                                        @php
                                            // Buscamos la referencia de la bolsa. Si no tiene, mostramos su ID.
                                            $refBolsa = $pedido->bolsaGlobal?->numero 
                                                ?? \App\Models\Bolsa::find($pedido->bolsa_id)?->numero 
                                                ?? 'Bolsa #' . $pedido->bolsa_id;
                                        @endphp
                                        <a href="{{ route('bolsas.show', $pedido->bolsa_id) }}" class="badge badge-info p-2 text-white" style="background-color: #3b82f6;" title="Ver detalle de la bolsa global">
                                            <i class="fas fa-briefcase mr-1"></i> {{ $refBolsa }}
                                        </a>
                                    @elseif ($pedido->bolsa)
                                        {{-- Es un pedido modo bolsa, pero suelto --}}
                                        <span class="badge badge-secondary p-2">
                                            <i class="fas fa-layer-group mr-1"></i> Bolsa Suelta
                                        </span>
                                    @else
                                        <span class="pedido-muted">—</span>
                                    @endif
                                </td>
                                <td data-label="Cliente">
                                    <div class="pedido-client-cell">
                                        <strong>{{ $pedido->cliente?->empresa_nombre ?? 'Sin cliente' }}</strong>
                                        @if ($pedido->cliente?->localidad)
                                            <span>{{ $pedido->cliente->localidad }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td data-label="CC (Centro de Coste)">
                                    <span class="pedido-ot-pill">{{ $pedido->ot ?: 'Sin CC' }}</span>
                                </td>
                                <td data-label="Fecha">
                                    <span class="pedido-date">{{ $fechaPedido ? $fechaPedido->format('d M Y') : '—' }}</span>
                                </td>
                                <td data-label="Estado">
                                    <span class="{{ $pedido->ui_estado_class ?? 'pedido-chip pedido-chip--pending' }}">{{ $pedido->ui_estado_label ?? 'Pendiente' }}</span>
                                </td>
                                <td data-label="Documentos">
                                    @php
                                        $albaranesCount = (int) ($pedido->ui_albaranes_count ?? 0);
                                    @endphp

                                    @if($albaranesCount > 0)
                                        @can('albaranes.view')
                                        <a href="{{ route('pedidos-clientes.albaranes', $pedido) }}" class="pedido-albaran-btn pedido-albaran-btn--view" title="Gestionar albaranes">
                                            <i class="fas fa-file-invoice" aria-hidden="true"></i>
                                            Albaranes ({{ $albaranesCount }})
                                        </a>
                                        @else
                                        <span class="pedido-albaran-btn" style="background: #f1f5f9; color: #94a3b8; cursor: not-allowed;">
                                            <i class="fas fa-lock"></i> Albaranes ({{ $albaranesCount }})
                                        </span>
                                        @endcan
                                    @else
                                        @can('albaranes.manage')
                                            @if(($pedido->estado ?? '') !== 'facturado')
                                                <a href="{{ route('albaranes.create', ['pedido_id' => $pedido->id, 'pedido_cliente' => $pedido->numero_pedido, 'cliente_id' => $pedido->id_cliente, 'ot' => $pedido->ot]) }}" class="pedido-albaran-btn" title="Crear albarán para este pedido">
                                                    <i class="fas fa-plus" aria-hidden="true"></i>
                                                    Albarán
                                                </a>
                                            @else
                                                <span class="pedido-muted">—</span>
                                            @endif
                                        @else
                                            <span class="pedido-muted">—</span>
                                        @endcan
                                    @endif
                                </td>
                                <td data-label="Facturación">
                                    <div class="pedido-facturacion-cell">
                                        @if ($pedido->ui_es_abierta ?? false)
                                            <div class="pedido-facturacion-line">
                                                <span class="pedido-facturacion-label" style="color:#0369a1; font-weight:700;"><i class="fas fa-unlock-alt"></i> Partida Abierta</span>
                                            </div>
                                            <div class="pedido-facturacion-line">
                                                <span class="pedido-facturacion-label">Comprometido:</span>
                                                <strong class="pedido-total" style="color:#0369a1;">{{ number_format($pedido->ui_total_facturaciones ?? 0, 2, ',', '.') }}€</strong>
                                            </div>
                                        @else
                                            <div class="pedido-facturacion-line">
                                                <span class="pedido-facturacion-label">Total:</span>
                                                <strong class="pedido-total">{{ number_format($pedido->ui_total, 2, ',', '.') }}€</strong>
                                            </div>
                                            <div class="pedido-facturacion-line">
                                                <span class="pedido-facturacion-label">Comprometido:</span>
                                                <strong>{{ number_format($pedido->ui_total_facturaciones ?? 0, 2, ',', '.') }}€</strong>
                                            </div>
                                            <div class="pedido-facturacion-line pedido-facturacion-line--pending">
                                                <span class="pedido-facturacion-label">Disponible:</span>
                                                <strong>{{ number_format($pedido->ui_pendiente, 2, ',', '.') }}€</strong>
                                            </div>
                                        @endif
                                    </div>
                                </td>
                                <td data-label="Acciones">
                                    <div class="presupuesto-action-group">

                                        @can('pedidos.manage')
                                        <a href="{{ route('pedidos-clientes.edit', $pedido) }}" class="presupuesto-action-btn presupuesto-action-btn--edit" aria-label="Editar pedido" title="Editar pedido">
                                            <i class="fas fa-pen"></i>
                                        </a>
                                        @endcan

                                        @can('pedidos.download')
                                        <a href="{{ route('pedidos-clientes.preview', $pedido) }}" class="presupuesto-action-btn presupuesto-action-btn--view" aria-label="Previsualizar PDF del pedido" title="Previsualizar PDF del pedido">
                                            <i class="fas fa-file-pdf"></i>
                                        </a>
                                        @endcan

                                        @can('pedidos.manage')
                                            @php
                                                $dropdownId = 'pedido-estado-dropdown-' . $pedido->id;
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
                                                    <form method="POST" action="{{ route('pedidos-clientes.estado.update', $pedido) }}" class="m-0">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button class="dropdown-item" type="submit" name="estado" value="pendiente">Pendiente</button>
                                                        <button class="dropdown-item" type="submit" name="estado" value="comprometido">Comprometido</button>
                                                        <button class="dropdown-item" type="submit" name="estado" value="facturado_parcial">Facturado parcial</button>
                                                        <button class="dropdown-item" type="submit" name="estado" value="facturado">Facturado (Cerrar)</button>
                                                    </form>
                                                </div>
                                            </div>
                                        @endcan

                                        @can('pedidos.delete')
                                            <button
                                                type="button"
                                                class="presupuesto-action-btn presupuesto-action-btn--danger"
                                                data-delete-pedido
                                                data-delete-url="{{ route('pedidos-clientes.destroy', $pedido) }}"
                                                data-pedido-numero="{{ $pedido->numero_pedido }}"
                                                data-presupuesto-numero="{{ $pedido->ui_presupuesto_numero ?? 'Sin presupuesto' }}"
                                                data-albaranes-count="{{ $albaranesCount }}"
                                                aria-label="Eliminar pedido"
                                                title="Eliminar pedido"
                                            >
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="12">
                                    <div class="pedido-empty-state">
                                        <i class="fas fa-truck"></i>
                                        <h4>No hay pedidos de cliente para mostrar</h4>
                                        <p>Prueba a cambiar los filtros o crea un pedido nuevo para empezar.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pedidos-clientes-pagination">
                {{ $pedidos->links() }}
            </div>
        </article>

        <form id="pedido-delete-form" method="POST" class="d-none">
            @csrf
            @method('DELETE')
        </form>

        <div class="modal fade" id="pedidoDocModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-file-alt mr-2"></i>Documento del pedido</h5>
                        <button type="button" class="crm-btn crm-btn--soft btn-sm js-start-erp-tour ml-auto mr-2" data-tour="modal-pedido-doc" title="Guía interactiva paso a paso">
                            <i class="fas fa-question-circle"></i> ¿Cómo funciona?
                        </button>
                        <a id="pedidoDocModalOpen" href="#" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary mr-3">
                            <i class="fas fa-external-link-alt mr-1"></i>Abrir en pestaña nueva
                        </a>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-center" id="pedidoDocModalBody"></div>
                </div>
            </div>
        </div>

        <div class="modal fade pedido-delete-modal pedido-delete-modal--blocked" id="pedidoDeleteBlockedModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered pedido-delete-modal__dialog" role="document">
                <div class="modal-content pedido-delete-modal__content">
                    <div class="modal-header pedido-delete-modal__header">
                        <div class="pedido-delete-modal__title-wrap">
                            <span class="pedido-delete-modal__icon pedido-delete-modal__icon--blocked">
                                <i class="fas fa-ban" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h5 class="modal-title">No se puede borrar el pedido</h5>
                                <p class="pedido-delete-modal__subtitle">El pedido tiene albaranes asociados.</p>
                            </div>
                        </div>
                        <button type="button" class="close pedido-delete-modal__close" data-dismiss="modal" aria-label="Cerrar">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body pedido-delete-modal__body">
                        <p class="pedido-delete-modal__message mb-0" id="pedidoDeleteBlockedMessage"></p>
                    </div>
                    <div class="modal-footer pedido-delete-modal__footer">
                        <button type="button" class="btn pedido-delete-modal__btn pedido-delete-modal__btn--primary" data-dismiss="modal">Aceptar</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="modal fade pedido-delete-modal pedido-delete-modal--confirm" id="pedidoDeleteConfirmModal" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered pedido-delete-modal__dialog" role="document">
                <div class="modal-content pedido-delete-modal__content">
                    <div class="modal-header pedido-delete-modal__header">
                        <div class="pedido-delete-modal__title-wrap">
                            <span class="pedido-delete-modal__icon pedido-delete-modal__icon--danger">
                                <i class="fas fa-trash-alt" aria-hidden="true"></i>
                            </span>
                            <div>
                                <h5 class="modal-title">Eliminar pedido</h5>
                                <p class="pedido-delete-modal__subtitle">Acción irreversible con reactivación del presupuesto.</p>
                            </div>
                        </div>
                        <button type="button" class="close pedido-delete-modal__close" data-dismiss="modal" aria-label="Cerrar">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body pedido-delete-modal__body">
                        <p id="pedidoDeleteConfirmMessage" class="pedido-delete-modal__message mb-0"></p>
                    </div>
                    <div class="modal-footer pedido-delete-modal__footer">
                        <button type="button" class="btn pedido-delete-modal__btn pedido-delete-modal__btn--ghost" data-dismiss="modal">Cancelar</button>
                        <button type="button" class="btn pedido-delete-modal__btn pedido-delete-modal__btn--danger" id="pedidoDeleteConfirmButton">Eliminar</button>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection

@section('js')
    @vite(['resources/js/ayuda-tours.js'])
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteForm = document.getElementById('pedido-delete-form');
            const confirmModal = document.getElementById('pedidoDeleteConfirmModal');
            const blockedModal = document.getElementById('pedidoDeleteBlockedModal');
            const confirmMessage = document.getElementById('pedidoDeleteConfirmMessage');
            const blockedMessage = document.getElementById('pedidoDeleteBlockedMessage');
            const confirmButton = document.getElementById('pedidoDeleteConfirmButton');
            const pedidoDocModalBody = document.getElementById('pedidoDocModalBody');
            const pedidoDocModalOpen = document.getElementById('pedidoDocModalOpen');
            let pedidoDocBlobUrl = null;

            document.querySelectorAll('.js-pedido-doc').forEach(function (button) {
                button.addEventListener('click', function () {
                    const url = button.dataset.documentUrl;

                    if (pedidoDocModalOpen) {
                        pedidoDocModalOpen.href = url;
                    }

                    pedidoDocModalBody.innerHTML = '<div class="py-5 text-muted"><i class="fas fa-spinner fa-spin mr-2"></i>Cargando documento...</div>';

                    if (pedidoDocBlobUrl) {
                        URL.revokeObjectURL(pedidoDocBlobUrl);
                        pedidoDocBlobUrl = null;
                    }

                    const jsonUrl = url + (url.indexOf('?') === -1 ? '?' : '&') + 'json=1';
                    fetch(jsonUrl, {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        credentials: 'same-origin'
                    })
                        .then(function (response) {
                            if (!response.ok) {
                                throw new Error('Error ' + response.status);
                            }
                            return response.json();
                        })
                        .then(function (data) {
                            if (!data.ok || !data.base64 || !data.mime) {
                                throw new Error('Respuesta de documento no válida');
                            }

                            const binary = atob(data.base64);
                            const bytes = new Uint8Array(binary.length);
                            for (let i = 0; i < binary.length; i++) {
                                bytes[i] = binary.charCodeAt(i);
                            }
                            const blob = new Blob([bytes], { type: data.mime });
                            pedidoDocBlobUrl = URL.createObjectURL(blob);
                            if (pedidoDocModalOpen) {
                                pedidoDocModalOpen.href = pedidoDocBlobUrl;
                            }
                            pedidoDocModalBody.innerHTML = data.type === 'image'
                                ? '<img src="' + pedidoDocBlobUrl + '" class="img-fluid rounded" alt="Documento del pedido">'
                                : '<iframe src="' + pedidoDocBlobUrl + '" style="width:100%; height:75vh; border:none;" title="PDF del pedido"></iframe>';
                        })
                        .catch(function (error) {
                            pedidoDocModalBody.innerHTML = '<div class="alert alert-danger mb-0">No se pudo cargar el documento: ' + error.message + '</div>';
                        });
                });
            });

            if (window.$) {
                window.$('#pedidoDocModal').on('hidden.bs.modal', function () {
                    if (pedidoDocBlobUrl) {
                        URL.revokeObjectURL(pedidoDocBlobUrl);
                        pedidoDocBlobUrl = null;
                    }
                    pedidoDocModalBody.innerHTML = '';
                });
            }

            let currentDeleteUrl = '';

            const showModal = (modalElement) => {
                if (!modalElement) {
                    return;
                }

                if (window.$ && typeof window.$(modalElement).modal === 'function') {
                    window.$(modalElement).modal('show');
                    return;
                }

                modalElement.classList.add('show');
                modalElement.style.display = 'block';
                modalElement.setAttribute('aria-modal', 'true');
            };

            document.querySelectorAll('[data-delete-pedido]').forEach((button) => {
                button.addEventListener('click', function () {
                    const deleteUrl = this.getAttribute('data-delete-url') || '';
                    const pedidoNumero = this.getAttribute('data-pedido-numero') || '';
                    const presupuestoNumero = this.getAttribute('data-presupuesto-numero') || 'Sin presupuesto';
                    const albaranesCount = Number.parseInt(this.getAttribute('data-albaranes-count') || '0', 10);

                    currentDeleteUrl = deleteUrl;

                    if (albaranesCount > 0) {
                        blockedMessage.textContent = `Este pedido tiene ${albaranesCount} albarán/es asignado/s y no podrá ser borrado.`;
                        showModal(blockedModal);
                        return;
                    }

                    confirmMessage.textContent = `¿Seguro que quieres borrar este pedido? El presupuesto ${presupuestoNumero} pasará a estado pendiente.`;
                    showModal(confirmModal);
                });
            });

            if (confirmButton) {
                confirmButton.addEventListener('click', function () {
                    if (!currentDeleteUrl || !deleteForm) {
                        return;
                    }

                    deleteForm.setAttribute('action', currentDeleteUrl);
                    deleteForm.submit();
                });
            }

        }); 
    </script>
@endsection