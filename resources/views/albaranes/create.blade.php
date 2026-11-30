@extends('adminlte::page')

@section('title', $titulo ?? 'Nuevo Albarán - FactuMon')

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
            <strong>No se pudo guardar el albarán.</strong>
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
                <h2 class="mb-0">Albarán cliente</h2>
            </div>
            <div class="d-flex align-items-center" style="gap:8px;">
                <button type="button" class="crm-btn crm-btn--soft btn-sm js-start-erp-tour" data-tour="albaranes-create" title="Guía interactiva paso a paso">
                    <i class="fas fa-question-circle" aria-hidden="true"></i> ¿Cómo funciona?
                </button>
                <a href="{{ route('albaranes.index') }}" class="crm-btn crm-btn--soft btn-sm">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i> Volver
                </a>
            </div>
        </header>

        <form id="albaran-facturacion-form" action="{{ route('albaranes.store') }}" method="POST" data-albaran-id="0" novalidate>
            @csrf
            <input type="hidden" id="albaran_importe_total" name="importe_total" value="{{ old('importe_total', '0.00') }}">

            <div class="presupuesto-grid">
                <div class="field-group">
                    <label for="numero">Número de albarán</label>
                    <input type="text" id="numero" name="numero" value="{{ old('numero', $siguienteNumero) }}" placeholder="Ej. A0001-26" class="@error('numero') is-invalid @enderror" maxlength="50">
                    <small class="pdf-help">Puedes modificarlo manualmente. Si lo dejas vacío, se usará el siguiente correlativo automático.</small>
                </div>

                <div class="field-group">
                    <label for="fecha">Fecha de emisión <span class="text-danger">*</span></label>
                    <input type="date" id="fecha" name="fecha" value="{{ old('fecha', date('Y-m-d')) }}" class="@error('fecha') is-invalid @enderror" required>
                </div>

                <div class="field-group">
                    <label for="albaran_cliente_id">Cliente <span class="text-danger">*</span></label>
                    <select id="albaran_cliente_id" name="cliente_id" class="@error('cliente_id') is-invalid @enderror" required>
                        <option value="">Seleccione un cliente...</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}" {{ (string) old('cliente_id', $clientePreseleccionadoId) === (string) $cliente->id ? 'selected' : '' }}>
                                {{ $cliente->empresa_nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="field-group">
                    <label for="estado">Estado inicial</label>
                    <select id="estado" name="estado" class="@error('estado') is-invalid @enderror">
                        <option value="pendiente" {{ old('estado', 'pendiente') === 'pendiente' ? 'selected' : '' }}>Pendiente</option>
                        <option value="comprometido" {{ old('estado') === 'comprometido' ? 'selected' : '' }}>Comprometido</option>
                        <option value="facturado" {{ old('estado') === 'facturado' ? 'selected' : '' }}>Facturado</option>
                    </select>
                </div>

                <div class="field-group">
                    <label for="ot">CC (Centro de Coste)</label>
                    <input
                        type="text"
                        id="ot"
                        name="ot"
                        list="cc_frecuentes"
                        value="{{ old('ot', $otPreseleccionada ?? '') }}"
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
                        value="{{ old('pedido_cliente', $pedidoClienteTextoPreseleccionado ?? '') }}"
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
                        value="{{ old('titulo') }}"
                        placeholder="Ej: Certificación de trabajos realizados"
                        class="@error('titulo') is-invalid @enderror"
                        maxlength="255"
                    >
                </div>

                <div class="field-group field-full">
                    <label for="albaran-target-picker">Bolsas / Pedidos a imputar <span class="text-danger">*</span></label>
                    <select id="albaran-target-picker">
                        <option value="">Selecciona primero un cliente...</option>
                    </select>
                    <small class="pdf-help">El importe total de las líneas se cargará automáticamente en el orden en que añadas las bolsas o pedidos.</small>
                    <div id="albaran-selected-targets" class="albaran-targets-chips"></div>
                    <div id="imputaciones-rows-container" class="d-none"></div>
                    <div id="imputaciones-status-box" class="mt-2"></div>
                </div>
            </div>

            {{-- ARTÍCULOS / LÍNEAS A FACTURAR (ESTILO PRESUPUESTOS) --}}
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

                    <input type="hidden" name="lista_articulos" id="albaran_lista_articulos" value='@json(old("lista_articulos") ? json_decode(old("lista_articulos"), true) : [])'>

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
                    <a href="{{ route('albaranes.index') }}" class="btn-neutral btn-salir">
                        <i class="fas fa-times" aria-hidden="true"></i>
                        Salir
                    </a>
                    <button type="submit" class="btn-guardar" id="btn-submit-albaran" disabled>
                        <i class="fas fa-save" aria-hidden="true"></i>
                        Guardar Albarán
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
        window.initialBolsasData = [];
        window.initialPedidosData = [];
        window.initialImputacionesData = @json(old('imputaciones', []));
        window.initialImputacionesPedidosData = @json(old('imputaciones_pedidos', []));
        window.initialLineasData = @json(old('lista_articulos') ? json_decode(old('lista_articulos'), true) : []);
        window.bolsaPreseleccionadaId = {{ (int) $bolsaPreseleccionadaId }};
        window.pedidoPreseleccionadoId = {{ (int) ($pedidoPreseleccionadoId ?? 0) }};
    </script>
@endsection
