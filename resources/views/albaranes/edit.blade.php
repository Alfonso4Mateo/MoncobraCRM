@extends('adminlte::page')

@section('title', $titulo ?? 'Editar Albarán - FactuMon')

@section('css')
    @vite(['resources/css/presupuestos-create.css', 'resources/css/albaranes-form.css'])
    <style>
        .albaran-items-grid-5 {
            display: grid;
            grid-template-columns: repeat(5, minmax(0, 1fr));
            gap: 0.75rem;
        }
        .albaran-items-grid-5 .field-span-all {
            grid-column: 1 / -1;
        }
        .albaran-targets-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            margin-top: 0.5rem;
        }
        .albaran-target-chip {
            display: inline-flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 0.5rem;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e3a8a;
            border-radius: 8px;
            padding: 0.45rem 0.75rem;
            font-size: 0.8rem;
            font-weight: 600;
            max-width: 100%;
        }
        .albaran-target-chip > span {
            white-space: nowrap;
        }
        .albaran-target-chip__order {
            background: #1d4ed8;
            color: #fff;
            border-radius: 999px;
            width: 20px;
            height: 20px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 800;
            flex-shrink: 0;
        }
        .albaran-target-chip__charged {
            color: #15803d;
            font-weight: 800;
        }
        .albaran-target-chip__input {
            width: 96px !important;
            min-width: 96px !important;
            flex: 0 0 96px;
            height: 28px !important;
            padding: 0 8px !important;
            font-size: 0.8rem !important;
            font-weight: 700;
            color: #15803d !important;
            text-align: right;
            border: 1px solid #93c5fd !important;
            border-radius: 6px !important;
            background: #ffffff !important;
        }
        .albaran-target-chip__remove {
            border: none;
            background: transparent;
            color: #dc2626;
            font-weight: 800;
            font-size: 1rem;
            cursor: pointer;
            padding: 0 4px;
            line-height: 1;
            flex-shrink: 0;
        }
        @media (max-width: 767.98px) {
            .albaran-items-grid-5 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }
        #albaran-lineas-table {
            table-layout: auto;
            width: 100%;
        }
        #albaran-lineas-table th,
        #albaran-lineas-table td {
            width: auto !important;
            text-align: left !important;
            vertical-align: middle;
        }
        #albaran-lineas-table th:nth-child(1),
        #albaran-lineas-table td:nth-child(1) {
            min-width: 240px;
            width: 42% !important;
        }
        #albaran-lineas-table th:nth-child(2),
        #albaran-lineas-table td:nth-child(2) {
            width: 90px !important;
        }
        #albaran-lineas-table th:nth-child(3),
        #albaran-lineas-table td:nth-child(3) {
            width: 95px !important;
        }
        #albaran-lineas-table th:nth-child(4),
        #albaran-lineas-table td:nth-child(4) {
            width: 115px !important;
        }
        #albaran-lineas-table th:nth-child(5),
        #albaran-lineas-table td:nth-child(5) {
            width: 95px !important;
        }
        #albaran-lineas-table th:nth-child(6),
        #albaran-lineas-table td:nth-child(6) {
            width: 120px !important;
        }
        #albaran-lineas-table th:nth-child(7),
        #albaran-lineas-table td:nth-child(7) {
            width: 48px !important;
            text-align: center !important;
        }
    </style>
@endsection

@section('content')
<section class="presupuesto-create-ui">

    @if ($errors->any())
        <div class="alert alert-danger presupuesto-errors" role="alert">
            <strong>No se pudo actualizar el albarán.</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <article class="presupuesto-card">
        <header class="d-flex flex-wrap align-items-center justify-content-between" style="gap:10px;">
            <div class="d-flex align-items-center" style="gap:10px;">
                <i class="fas fa-truck-loading" aria-hidden="true"></i>
                <h2 class="mb-0">Editar albarán · {{ $albaran->numero ?: ('ALB-' . $albaran->id) }}</h2>
            </div>
            <div class="d-flex align-items-center" style="gap:8px;">
                <button type="button" class="crm-btn crm-btn--soft btn-sm js-start-erp-tour" data-tour="albaranes-edit" title="Guía interactiva paso a paso">
                    <i class="fas fa-question-circle" aria-hidden="true"></i> ¿Cómo funciona?
                </button>
                <a href="{{ route('albaranes.preview', $albaran) }}" class="crm-btn crm-btn--soft btn-sm">
                    <i class="fas fa-file-pdf text-danger" aria-hidden="true"></i> Ver PDF
                </a>
                <a href="{{ route('albaranes.show', $albaran) }}" class="crm-btn crm-btn--soft btn-sm">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i> Volver
                </a>
            </div>
        </header>

        <form id="albaran-facturacion-form" action="{{ route('albaranes.update', $albaran) }}" method="POST" data-albaran-id="{{ $albaran->id }}" novalidate>
            @csrf
            @method('PUT')
            <input type="hidden" id="albaran_importe_total" name="importe_total" value="{{ old('importe_total', $albaran->total) }}">

            <div class="presupuesto-grid">
                <div class="field-group">
                    <label for="numero">Número de albarán</label>
                    <input type="text" id="numero" value="{{ $albaran->numero }}" readonly>
                </div>

                <div class="field-group">
                    <label for="fecha">Fecha de emisión <span class="text-danger">*</span></label>
                    <input type="date" id="fecha" name="fecha" value="{{ old('fecha', $albaran->fecha ? $albaran->fecha->format('Y-m-d') : date('Y-m-d')) }}" class="@error('fecha') is-invalid @enderror" required>
                </div>

                <div class="field-group">
                    <label for="albaran_cliente_id">Cliente <span class="text-danger">*</span></label>
                    <select id="albaran_cliente_id" name="cliente_id" class="@error('cliente_id') is-invalid @enderror" required>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}" {{ (string) old('cliente_id', $albaran->cliente_id) === (string) $cliente->id ? 'selected' : '' }}>
                                {{ $cliente->empresa_nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field-group">
                    <label for="estado">Estado</label>
                    <select id="estado" name="estado" class="@error('estado') is-invalid @enderror">
                        <option value="pendiente" {{ old('estado', $albaran->estado) === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="comprometido" {{ old('estado', $albaran->estado) === 'comprometido' ? 'selected' : '' }}>Comprometido</option>
                        <option value="facturado" {{ old('estado', $albaran->estado) === 'facturado' ? 'selected' : '' }}>Facturado</option>
                    </select>
                </div>

                <div class="field-group">
                    <label for="ot">CC (Centro de Coste)</label>
                    <input
                        type="text"
                        id="ot"
                        name="ot"
                        list="cc_frecuentes"
                        value="{{ old('ot', $albaran->ot) }}"
                        placeholder="Referencia CC"
                        class="@error('ot') is-invalid @enderror"
                        maxlength="255"
                        autocomplete="off"
                    >
                    <datalist id="cc_frecuentes">
                        @foreach($centrosCoste as $cc)
                            <option value="{{ $cc->etiqueta_completa }}">
                        @endforeach
                    </datalist>
                </div>

                <div class="field-group">
                    <label for="pedido_cliente">Nº de Pedido (Cliente)</label>
                    <input
                        type="text"
                        id="pedido_cliente"
                        name="pedido_cliente"
                        value="{{ old('pedido_cliente', $albaran->pedido_cliente) }}"
                        placeholder="Ej. PED-2026-001 (opcional)"
                        class="@error('pedido_cliente') is-invalid @enderror"
                        maxlength="255"
                    >
                </div>

                <div class="field-group field-full">
                    <label for="titulo">Título / Concepto del albarán</label>
                    <input
                        type="text"
                        id="titulo"
                        name="titulo"
                        value="{{ old('titulo', $albaran->titulo) }}"
                        placeholder="Ej: Certificación de trabajos realizados"
                        class="@error('titulo') is-invalid @enderror"
                        maxlength="255"
                    >
                </div>

                <div class="field-group field-full">
                    <label for="albaran-target-picker">Bolsas / Pedidos a imputar <span class="text-danger">*</span></label>
                    <select id="albaran-target-picker">
                        <option value="">-- Selecciona una bolsa o pedido para añadir --</option>
                    </select>
                    <small class="pdf-help">El importe total de las líneas se cargará automáticamente en el orden en que añadas las bolsas o pedidos, y puedes ajustar cada importe manualmente.</small>
                    <div id="albaran-selected-targets" class="albaran-targets-chips"></div>
                    <div id="imputaciones-rows-container" class="d-none"></div>
                    <div id="imputaciones-status-box" class="mt-2"></div>
                </div>
            </div>

            {{-- ARTÍCULOS / LÍNEAS A FACTURAR (ESTILO PRESUPUESTOS) --}}
            @php
                $initialLineasData = old('lista_articulos')
                    ? (json_decode(old('lista_articulos'), true) ?: [])
                    : (is_array($albaran->lista_articulos) ? $albaran->lista_articulos : []);
            @endphp

            <section class="items-builder mt-3" id="albaran-lineas-panel" aria-labelledby="items-builder-title">
                <header class="items-builder-head">
                    <span class="items-builder-eyebrow" id="items-builder-title">Artículos / Líneas del albarán</span>
                    <button type="button" id="btn-add-albaran-linea" class="btn-agregar-item">
                        Agregar línea
                    </button>
                </header>

                <div class="items-builder-body">
                    <div class="albaran-items-grid-5">
                        <div class="field-group field-span-all">
                            <label for="item_descripcion">Nombre / Descripción</label>
                            <textarea id="item_descripcion" rows="2" placeholder="Nombre o descripción del concepto o material a facturar"></textarea>
                        </div>
                        <div class="field-group">
                            <label for="item_medida">Medida</label>
                            <input type="text" id="item_medida" value="ud" placeholder="ud, kg, m...">
                        </div>
                        <div class="field-group">
                            <label for="item_cantidad">Unidades</label>
                            <input type="number" id="item_cantidad" min="0" max="1000000" step="0.01" value="1" placeholder="1">
                        </div>
                        <div class="field-group">
                            <label for="item_precio_unitario">Precio unitario (€)</label>
                            <input type="number" id="item_precio_unitario" min="0" max="10000000" step="0.01" placeholder="0.00">
                        </div>
                        <div class="field-group field-group-margen">
                            <label for="item_margen">Margen (%)</label>
                            <input type="number" id="item_margen" min="0" max="1000" step="0.01" value="0" placeholder="0">
                        </div>
                        <div class="field-group">
                            <label for="item_total">Total línea (€)</label>
                            <input type="number" id="item_total" min="0" max="10000000" step="0.01" placeholder="0.00" class="font-weight-bold text-primary">
                        </div>
                    </div>

                    <input type="hidden" name="lista_articulos" id="albaran_lista_articulos" value='@json($initialLineasData)'>

                    <div class="items-table-wrap mt-3">
                        <table class="items-table" id="albaran-lineas-table" aria-label="Listado de líneas del albarán">
                            <thead>
                                <tr>
                                    <th>Nombre / Concepto</th>
                                    <th style="width: 85px;">Medida</th>
                                    <th style="width: 90px;">Unidades</th>
                                    <th style="width: 110px;">P. unitario</th>
                                    <th style="width: 90px;">Margen</th>
                                    <th style="width: 115px;">Total</th>
                                    <th class="actions-col"></th>
                                </tr>
                            </thead>
                            <tbody id="albaran-lineas-tbody"></tbody>
                        </table>
                        <div class="items-empty-state" id="albaran-lineas-empty">
                            No hay líneas agregadas. Rellena los campos de arriba y pulsa <strong>Agregar línea</strong>.
                        </div>
                    </div>
                </div>
            </section>

            <footer class="presupuesto-actions">
                <div class="presupuesto-actions-left">
                    <a href="{{ route('albaranes.show', $albaran) }}" class="btn-neutral btn-salir">
                        <i class="fas fa-times" aria-hidden="true"></i>
                        Salir
                    </a>
                    <button type="submit" class="btn-guardar" id="btn-submit-albaran">
                        <i class="fas fa-save" aria-hidden="true"></i>
                        Actualizar Albarán
                    </button>
                </div>

                <div class="presupuesto-totals-box" aria-live="polite">
                    <div class="total-row">
                        <span>Líneas activas</span>
                        <strong id="badge-count-lineas">0</strong>
                    </div>
                    <div class="total-row total-final">
                        <span>Total albarán</span>
                        <strong id="badge-total-lineas">0,00 €</strong>
                    </div>
                </div>
            </footer>
        </form>
    </article>
</section>
@endsection

@section('js')
    @vite(['resources/js/albaranes-imputacion.js', 'resources/js/ayuda-tours.js'])
    <script>
        @php
            $normalizeLineas = function ($raw) {
                if (!is_array($raw)) return [];
                return collect($raw)->filter(fn ($l) => is_array($l))->map(function ($l) {
                    $cant = round((float) ($l['cantidad'] ?? 1), 2);
                    $pu = round((float) ($l['precio_unitario'] ?? ($l['precio'] ?? 0)), 2);
                    $margen = round((float) ($l['margen'] ?? 0), 2);
                    $pConMargen = round($pu * (1 + ($margen / 100)), 2);
                    $total = isset($l['total']) ? round((float) $l['total'], 2) : round($cant * $pConMargen, 2);
                    return [
                        'descripcion' => trim((string) ($l['descripcion'] ?? ($l['articulo'] ?? ''))),
                        'medida' => trim((string) ($l['medida'] ?? ($l['unidad'] ?? 'ud'))),
                        'cantidad' => $cant,
                        'precio_unitario' => $pu,
                        'margen' => $margen,
                        'precio_con_margen' => $pConMargen,
                        'total' => $total,
                    ];
                })->values()->all();
            };

            $initialBolsasData = $bolsasCliente->map(function ($b) use ($albaran, $normalizeLineas) {
                $previo = (float) ($albaran->imputacionesBolsas()->where('bolsa_id', $b->id)->value('importe_imputado') ?? 0);
                $dispActual = $b->saldoDisponible();
                $dispEditable = round($dispActual + $previo, 2);
                return [
                    'id' => $b->id,
                    'numero' => $b->numero ?: ('Bolsa #' . $b->id),
                    'tipo_bolsa' => $b->tipo_bolsa,
                    'total' => (float) $b->total,
                    'es_abierta' => false,
                    'disponible' => $dispActual,
                    'disponible_num' => $dispActual,
                    'importe_previo' => $previo,
                    'disponible_editable' => $dispEditable,
                    'disponible_editable_num' => $dispEditable,
                    'presupuesto_numero' => $b->presupuesto?->numero,
                    'lista_articulos' => $normalizeLineas($b->presupuesto?->lista_articulos),
                ];
            })->values();

            $initialImputaciones = old('imputaciones', $albaran->imputacionesBolsas->map(fn($imp) => [
                'bolsa_id' => $imp->bolsa_id,
                'importe_imputado' => $imp->importe_imputado,
                'orden' => $imp->orden,
            ])->values()->all());

            $initialPedidosData = ($pedidosCliente ?? collect())->map(function ($p) use ($albaran, $normalizeLineas) {
                $pivotAlbaran = $p->albaranesPivot->firstWhere('id', $albaran->id);
                $previo = 0.0;
                if ($pivotAlbaran) {
                    $imp = (float) ($pivotAlbaran->pivot->importe_imputado ?? 0);
                    $previo = $imp > 0.001 ? $imp : (float) $pivotAlbaran->total;
                }
                $dispActual = $p->pendienteFacturar();
                $dispEditable = $p->pendienteFacturar($albaran->id);
                $rawL = (is_array($p->lista_articulos) && count($p->lista_articulos) > 0)
                    ? $p->lista_articulos
                    : $p->presupuesto?->lista_articulos;
                return [
                    'id' => $p->id,
                    'numero' => $p->numero_pedido ?: ('Pedido #' . $p->id),
                    'referencia_manual' => $p->referencia_manual,
                    'ot' => $p->ot,
                    'total' => (float) $p->total,
                    'disponible' => $dispActual,
                    'disponible_num' => $dispActual,
                    'importe_previo' => round($previo, 2),
                    'disponible_editable' => $dispEditable,
                    'disponible_editable_num' => $dispEditable,
                    'presupuesto_numero' => $p->presupuesto?->numero,
                    'estado' => $p->estado,
                    'lista_articulos' => $normalizeLineas($rawL),
                ];
            })->values();

            $initialImputacionesPedidos = old('imputaciones_pedidos', $albaran->pedidosClientes->values()->map(function ($ped, $idx) use ($albaran) {
                $imp = (float) ($ped->pivot->importe_imputado ?? 0);
                return [
                    'pedido_id' => $ped->id,
                    'importe_imputado' => $imp > 0.001 ? $imp : (float) $albaran->total,
                    'orden' => $idx,
                ];
            })->all());
        @endphp

        window.initialBolsasData = @json($initialBolsasData);
        window.initialPedidosData = @json($initialPedidosData);
        window.initialImputacionesData = @json($initialImputaciones);
        window.initialImputacionesPedidosData = @json($initialImputacionesPedidos);
        window.initialLineasData = @json($initialLineasData);
        window.bolsaPreseleccionadaId = null;
        window.pedidoPreseleccionadoId = null;
    </script>
@endsection
