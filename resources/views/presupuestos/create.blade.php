@extends('adminlte::page')

@section('title', 'Nuevo Presupuesto - MoncobraCRM')

@section('content')
    @php
        $volverUrl = $volverACliente && $clienteSeleccionadoId
            ? route('clientes.show', $clienteSeleccionadoId)
            : route('presupuestos.index');
    @endphp

    <section class="presupuesto-create-ui">

        @if ($errors->any())
            <div class="alert alert-danger presupuesto-errors" role="alert">
                <strong>No se pudo guardar el presupuesto.</strong>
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
                    <i class="fas fa-file-invoice-dollar" aria-hidden="true"></i>
                    <h2 class="mb-0">Presupuesto cliente</h2>
                </div>
                <button type="button" class="crm-btn crm-btn--soft btn-sm js-start-erp-tour" data-tour="presupuestos-create" title="Guía interactiva paso a paso">
                    <i class="fas fa-question-circle" aria-hidden="true"></i> ¿Cómo funciona?
                </button>
            </header>

            <form action="{{ route('presupuestos.store') }}" method="POST" enctype="multipart/form-data" novalidate id="form-crear-presupuesto">
                @csrf
                <input type="hidden" name="modo" value="{{ $modo }}">
                <input type="hidden" id="documento" name="documento" value="PRESUPUESTO">

                @if(isset($presupuesto) && $presupuesto->parent_id)
                    <input type="hidden" name="parent_id" value="{{ $presupuesto->parent_id }}">
                @endif

                @if ($volverACliente && $clienteSeleccionadoId)
                    <input type="hidden" name="redirect_cliente_id" value="{{ $clienteSeleccionadoId }}">
                @endif

                <div class="presupuesto-grid">
                    <div class="field-group">
                        <label for="numero">Numero</label>
                        <input type="text" id="numero" name="numero" value="{{ old('numero', $siguienteNumero ?? '') }}" placeholder="{{ $siguienteNumero ?? '' }}" class="@error('numero') is-invalid @enderror" maxlength="50">
                        <small class="pdf-help">Puedes modificarlo manualmente. Si lo dejas vacío, se usará el siguiente correlativo automático.</small>
                    </div>

                    <div class="field-group">
                        <label for="fecha">Fecha</label>
                        <input type="date" id="fecha" name="fecha" value="{{ old('fecha', now()->toDateString()) }}" class="@error('fecha') is-invalid @enderror" required>
                    </div>

                    <div class="field-group">
                        <label for="cliente_id">Cliente</label>
                        <select id="cliente_id" name="cliente_id" class="@error('cliente_id') is-invalid @enderror" required>
                            <option value="">Seleccione un cliente...</option>
                            @foreach ($clientes as $cliente)
                                <option value="{{ $cliente->id }}" {{ (string) old('cliente_id', $clienteSeleccionadoId ?: '') === (string) $cliente->id ? 'selected' : '' }}>
                                    {{ $cliente->empresa_nombre }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    @php
                        $tienePortada = (bool) old('con_portada', $presupuesto->con_portada ?? false);
                    @endphp

                    <div class="field-group field-full">
                        <label for="titulo">Título del presupuesto</label>
                        <input type="text"
                            id="titulo"
                            name="titulo"
                            value="{{ old('titulo', $presupuesto->titulo ?? '') }}"
                            placeholder="Ej: Suministro Equipos Informáticos para IT"
                            class="@error('titulo') is-invalid @enderror"
                            maxlength="255">

                        <div class="mt-2">
                            <input type="hidden" name="con_portada" id="input_con_portada" value="{{ $tienePortada ? '1' : '0' }}">
                            <button type="button"
                                    id="btn_toggle_portada"
                                    class="btn btn-sm {{ $tienePortada ? 'btn-primary' : 'btn-outline-secondary' }}"
                                    style="font-weight: 700; border-radius: 6px; padding: 6px 14px;"
                                    onclick="window.togglePortadaPresupuesto()">
                                <i class="fas {{ $tienePortada ? 'fa-check-square' : 'fa-file-image' }} mr-1" id="icon_toggle_portada"></i>
                                <span id="text_toggle_portada">
                                    {{ $tienePortada ? 'Portada activada (se incluirá como página 1)' : 'Generar portada' }}
                                </span>
                            </button>
                            <small class="form-text text-muted" id="help_toggle_portada" style="{{ $tienePortada ? '' : 'display:none;' }}">
                                El <strong>Título</strong> aparecerá centrado en la portada junto al cliente y el nº de presupuesto.
                            </small>
                        </div>
                    </div>

                    <div class="field-group">
                        <label for="ot">CC (Centro de Coste)</label>
                        <input 
                            type="text" 
                            id="ot" 
                            name="ot" 
                            list="cc_frecuentes"
                            value="{{ old('ot', $presupuesto->ot ?? '') }}" 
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
                        <label for="validez_oferta">Validez oferta</label>
                        <input type="text" id="validez_oferta" name="validez_oferta" value="{{ old('validez_oferta', $presupuesto->validez_oferta ?? '30 días') }}" placeholder="Ej: 30 días" class="@error('validez_oferta') is-invalid @enderror" maxlength="255">
                    </div>

                    <div class="field-group">
                        <label for="solicitante">Solicitante</label>
                        <input type="text" name="solicitante" id="solicitante" class="form-control" value="{{ old('solicitante', $presupuesto->solicitante ?? '') }}">
                    </div>

                    <div class="field-group">
                        <label for="destinatario">Destinatario</label>
                        <input type="text" name="destinatario" id="destinatario" class="form-control" value="{{ old('destinatario', $presupuesto->destinatario ?? '') }}">
                    </div>

                    <div class="field-group field-full">
                        <label for="exclusiones">Exclusiones</label>
                        <textarea id="exclusiones" name="exclusiones" rows="3" placeholder="Describa exclusiones relevantes" class="@error('exclusiones') is-invalid @enderror">{{ old('exclusiones', $presupuesto->exclusiones ?? 'Cualquier concepto no descrito en la oferta') }}</textarea>
                    </div>
                </div>

                <!-- INTERRUPTOR Y CAMPO DE DESCRIPCIÓN GENERAL -->
                <div class="card shadow-sm mt-3 mb-4" style="border-radius: 12px; border: 1px solid #e2e8f0; border-top: 4px solid #1f4f82;">
                    <div class="card-body pb-3 pt-3">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="switchDescripcionGeneral" {{ old('descripcion_general', $presupuesto->descripcion_general ?? '') ? 'checked' : '' }}>
                            <label class="custom-control-label font-weight-bold" style="color: #1f4f82; cursor: pointer;" for="switchDescripcionGeneral">
                                <i class="fas fa-align-left mr-1"></i> Añadir Descripción General al documento
                            </label>
                        </div>
                        
                        <div class="mt-3" id="contenedorDescripcionGeneral" style="{{ old('descripcion_general', $presupuesto->descripcion_general ?? '') ? 'display: block;' : 'display: none;' }}">
                            <label for="descripcion_general" class="font-weight-bold" style="font-size: 0.85rem; color: #5b6f87; text-transform: uppercase;">Descripción / Condiciones del presupuesto</label>
                            <textarea name="descripcion_general" id="descripcion_general" class="form-control" rows="4" style="border-radius: 8px;" placeholder="Escribe aquí la descripción general. Este texto ocupará todo el ancho de la hoja en el PDF generado...">{{ old('descripcion_general', $presupuesto->descripcion_general ?? '') }}</textarea>
                            <span class="text-muted mt-2 d-block" style="font-size: 0.75rem;"><i class="fas fa-info-circle"></i> Puedes usar saltos de línea. El texto se adaptará automáticamente en el documento final antes de la tabla de artículos.</span>
                        </div>
                    </div>
                </div>

                <section class="items-builder" aria-labelledby="items-builder-title">
                    <header class="items-builder-head">
                        <span class="items-builder-eyebrow" id="items-builder-title">Artículos</span>
                        <button type="button" id="btn_agregar_item" class="btn-agregar-item">
                            Agregar línea
                        </button>
                    </header>

                    <div class="items-builder-body">
                        <div class="items-form-grid">
                            <div class="field-group field-span-3">
                                <label for="item_descripcion">Descripción</label>
                                <textarea id="item_descripcion" rows="3" placeholder="Descripción detallada del material o servicio"></textarea>
                            </div>
                            <div class="field-group">
                                <label for="item_cantidad">Cantidad</label>
                                <input type="number" id="item_cantidad" min="0" max="1000000" step="0.01" placeholder="0">
                            </div>
                            <div class="field-group">
                                <label for="item_medida">Medida</label>
                                <input type="text" id="item_medida" value="und" placeholder="u, kg, m...">
                            </div>
                            <div class="field-group">
                                <label for="item_precio_unitario">Precio unitario</label>
                                <input type="number" id="item_precio_unitario" min="0" max="10000000" step="0.01" placeholder="0">
                            </div>
                            <div class="field-group field-group-margen">
                                <label for="item_margen">Margen (%)</label>
                                <input type="number" id="item_margen" min="0" max="1000" step="0.01" placeholder="0">
                            </div>
                        </div>

                        <input type="hidden" id="lista_articulos" name="lista_articulos" value='{{ old('lista_articulos', isset($presupuesto) && is_array($presupuesto->lista_articulos) ? json_encode($presupuesto->lista_articulos) : '[]') }}'>

                        <div class="items-table-wrap">
                            <table class="items-table" aria-label="Listado de items del presupuesto">
                                <thead>
                                    <tr>
                                        <th>Línea</th>
                                        <th>Descripción</th>
                                        <th>Cantidad</th>
                                        <th>Medida</th>
                                        <th>P. unitario</th>
                                        <th>Margen</th>
                                        <th>Total</th>
                                        <th class="actions-col"></th>
                                    </tr>
                                </thead>
                                <tbody id="items_tbody"></tbody>
                            </table>
                            <div class="items-empty-state" id="items_empty_state">No hay items agregados.</div>
                        </div>
                    </div>
                </section>

                <footer class="presupuesto-actions">
                    <div class="presupuesto-actions-left">
                        <button type="button" id="btn_eliminar_item" class="btn-neutral btn-eliminar" disabled>
                            <i class="fas fa-trash-alt" aria-hidden="true"></i>
                            Eliminar
                        </button>
                        <button type="button" id="btn_editar_item" class="btn-neutral btn-editar" disabled>
                            <i class="fas fa-pen" aria-hidden="true"></i>
                            Editar
                        </button>
                        <a href="{{ $volverUrl }}" class="btn-neutral btn-salir">
                            <i class="fas fa-times" aria-hidden="true"></i>
                            Salir
                        </a>
                        <button type="submit" class="btn-guardar" id="btn-submit-form">
                        <i class="fas fa-save" aria-hidden="true"></i>
                            Guardar
                        </button>
                    </div>

                    <div class="presupuesto-totals-box" aria-live="polite">
                        <div class="total-row">
                            <span>Subtotal</span>
                            <strong id="items_subtotal">0,00 EUR</strong>
                        </div>
                        <div class="total-row total-final">
                            <span>Total presupuesto</span>
                            <strong id="items_total">0,00 EUR</strong>
                        </div>
                    </div>
                </footer>
            </form>
        </article>
    </section>
@endsection

@section('css')
    @vite(['resources/css/presupuestos-create.css'])
@endsection

@section('js')
    @vite(['resources/js/ayuda-tours.js'])
    <script>
        (function () {
            const esc = (v) => String(v ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[c]));

            const hiddenInput = document.getElementById('lista_articulos');
            const tbody = document.getElementById('items_tbody');
            const subtotalEl = document.getElementById('items_subtotal');
            const totalEl = document.getElementById('items_total');

            const descripcionInput = document.getElementById('item_descripcion');
            const cantidadInput = document.getElementById('item_cantidad');
            const medidaInput = document.getElementById('item_medida');
            const precioInput = document.getElementById('item_precio_unitario');
            const margenInput = document.getElementById('item_margen');
            const emptyState = document.getElementById('items_empty_state');
            const addButton = document.getElementById('btn_agregar_item');
            const editButton = document.getElementById('btn_editar_item');
            const deleteButton = document.getElementById('btn_eliminar_item');

            // --- NUEVOS ELEMENTOS DESCRIPCIÓN GENERAL ---
            const switchDesc = document.getElementById('switchDescripcionGeneral');
            const containerDesc = document.getElementById('contenedorDescripcionGeneral');
            const inputDesc = document.getElementById('descripcion_general');

            const eur = new Intl.NumberFormat('es-ES', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            });

            const MAX_CANTIDAD = 1000000;
            const MAX_PRECIO = 10000000;
            const MAX_MARGEN = 1000;

            const qtyFmt = new Intl.NumberFormat('es-ES', { minimumFractionDigits: 0, maximumFractionDigits: 2 });

            const safeNumber = (value) => {
                const numeric = Number.parseFloat(String(value).replace(',', '.'));
                return Number.isFinite(numeric) ? numeric : 0;
            };

            const validateLineValues = (cantidad, precioUnitario, margen) => {
                if (cantidad > MAX_CANTIDAD) {
                    window.alert(`La cantidad no puede superar ${MAX_CANTIDAD}.`);
                    return false;
                }
                if (precioUnitario > MAX_PRECIO) {
                    window.alert(`El precio unitario no puede superar ${MAX_PRECIO}.`);
                    return false;
                }
                if (margen > MAX_MARGEN) {
                    window.alert(`El margen no puede superar ${MAX_MARGEN}%.`);
                    return false;
                }
                return true;
            };

            const parseItems = () => {
                try {
                    const parsed = JSON.parse(hiddenInput.value || '[]');
                    return Array.isArray(parsed) ? parsed : [];
                } catch (error) {
                    return [];
                }
            };

            const normalizeItem = (item) => {
                const cantidad = Math.max(0, safeNumber(item?.cantidad));
                const precioUnitario = Math.max(0, safeNumber(item?.precio_unitario));
                const margen = Math.max(0, safeNumber(item?.margen));
                const precioConMargen = Number((precioUnitario * (1 + (margen / 100))).toFixed(2));
                const total = cantidad * precioConMargen;

                return {
                    articulo: String(item?.articulo ?? '').trim(),
                    descripcion: String(item?.descripcion ?? '').trim(),
                    cantidad: Number(cantidad.toFixed(2)),
                    medida: String(item?.medida ?? item?.unidad ?? '').trim(),
                    precio_unitario: Number(precioUnitario.toFixed(2)),
                    margen: Number(margen.toFixed(2)),
                    total: Number(total.toFixed(2)),
                };
            };

            const items = parseItems()
                .filter((item) => item && typeof item === 'object')
                .map(normalizeItem)
                .filter((item) => item.descripcion !== '');
            let selectedIndex = -1;
            let editingIndex = null;

            const resetItemForm = () => {
                descripcionInput.value = '';
                cantidadInput.value = '0';
                medidaInput.value = 'und';
                precioInput.value = '0';
                margenInput.value = '0';
                editingIndex = null;
                addButton.textContent = 'Agregar';
            };

            const setButtonsState = () => {
                const hasSelection = selectedIndex >= 0 && selectedIndex < items.length;
                editButton.disabled = !hasSelection;
                deleteButton.disabled = !hasSelection;
            };

            const fillFormFromItem = (index) => {
                const item = items[index];
                if (!item) {
                    return;
                }

                descripcionInput.value = item.descripcion || '';
                cantidadInput.value = String(item.cantidad ?? '');
                medidaInput.value = String(item.medida ?? item.unidad ?? '');
                precioInput.value = String(item.precio_unitario ?? '');
                margenInput.value = String(item.margen ?? '');
                editingIndex = index;
                addButton.textContent = 'Actualizar';
                descripcionInput.focus();
            };

            const deleteItemAt = (index) => {
                if (index < 0 || index >= items.length) {
                    return;
                }

                items.splice(index, 1);

                if (editingIndex === index) {
                    resetItemForm();
                } else if (editingIndex !== null && editingIndex > index) {
                    editingIndex -= 1;
                }

                if (selectedIndex === index) {
                    selectedIndex = -1;
                } else if (selectedIndex > index) {
                    selectedIndex -= 1;
                }

                renderRows();
            };

            const syncHidden = () => {
                hiddenInput.value = JSON.stringify(items);
            };

            const renderTotals = () => {
                const subtotal = items.reduce((acc, item) => acc + safeNumber(item.total), 0);
                const total = subtotal;

                subtotalEl.textContent = `${eur.format(subtotal)} EUR`;
                totalEl.textContent = `${eur.format(total)} EUR`;
            };

            const renderRows = () => {
                if (items.length === 0) {
                    tbody.innerHTML = '';
                    emptyState.hidden = false;
                    renderTotals();
                    syncHidden();
                    setButtonsState();
                    return;
                }

                emptyState.hidden = true;

                tbody.innerHTML = items.map((item, index) => `
                    <tr class="${selectedIndex === index ? 'item-selected' : ''}" data-index="${index}">
                        <td>${String(index + 1).padStart(2, '0')}</td>
                        <td style="white-space: pre-wrap">${esc(item.descripcion)}</td>
                        <td style="text-align:right">${qtyFmt.format(Number(item.cantidad))}</td>
                        <td>${esc(item.medida)}</td>
                        <td>${eur.format(safeNumber(item.precio_unitario))} EUR</td>
                        <td>${eur.format(safeNumber(item.margen))} %</td>
                        <td>${eur.format(safeNumber(item.total))} EUR</td>
                        <td class="actions-col">
                            <div class="row-actions">
                                <button type="button" class="btn-row-action btn-edit-item" data-index="${index}" aria-label="Editar item" title="Editar item">
                                    <i class="fas fa-pen"></i>
                                </button>
                                <button type="button" class="btn-row-action btn-remove-item" data-index="${index}" aria-label="Eliminar item" title="Eliminar item">×</button>
                            </div>
                        </td>
                    </tr>
                `).join('');

                renderTotals();
                syncHidden();
                setButtonsState();
            };

            addButton.addEventListener('click', function () {
                const descripcion = descripcionInput.value.trim();
                const cantidad = Math.max(0, safeNumber(cantidadInput.value));
                const medida = String(medidaInput.value || '').trim() || 'und';
                const precioUnitario = Math.max(0, safeNumber(precioInput.value));
                const margen = Math.max(0, safeNumber(margenInput.value));

                if (!descripcion || cantidad <= 0) {
                    window.alert('Complete al menos la descripción y una cantidad mayor que cero.');
                    return;
                }

                if (!validateLineValues(cantidad, precioUnitario, margen)) {
                    return;
                }

                const precioConMargen = Number((precioUnitario * (1 + (margen / 100))).toFixed(2));
                const total = cantidad * precioConMargen;

                const payload = {
                    articulo: (editingIndex !== null && items[editingIndex]) ? String(items[editingIndex].articulo ?? '').trim() : '',
                    descripcion,
                    cantidad: Number(cantidad.toFixed(2)),
                    medida,
                    precio_unitario: Number(precioUnitario.toFixed(2)),
                    margen: Number(margen.toFixed(2)),
                    precio_con_margen: precioConMargen,
                    total: Number(total.toFixed(2)),
                };

                if (editingIndex !== null && editingIndex >= 0 && editingIndex < items.length) {
                    items[editingIndex] = payload;
                    selectedIndex = editingIndex;
                } else {
                    items.push(payload);
                    selectedIndex = items.length - 1;
                }

                editingIndex = null;
                addButton.textContent = 'Agregar';
                descripcionInput.value = '';
                cantidadInput.value = '';
                medidaInput.value = '';
                precioInput.value = '';
                margenInput.value = '';

                renderRows();
            });

            editButton.addEventListener('click', function () {
                if (selectedIndex < 0 || selectedIndex >= items.length) {
                    return;
                }

                fillFormFromItem(selectedIndex);
                renderRows();
            });

            deleteButton.addEventListener('click', function () {
                if (selectedIndex < 0 || selectedIndex >= items.length) {
                    return;
                }

                deleteItemAt(selectedIndex);
            });

            // --- LÓGICA EVENTO INTERRUPTOR DESCRIPCIÓN GENERAL ---
            if (switchDesc && containerDesc && inputDesc) {
                switchDesc.addEventListener('change', function () {
                    if (this.checked) {
                        containerDesc.style.opacity = '0';
                        containerDesc.style.display = 'block';
                        setTimeout(() => {
                            containerDesc.style.transition = 'opacity 0.3s ease';
                            containerDesc.style.opacity = '1';
                            inputDesc.focus();
                        }, 10);
                    } else {
                        inputDesc.value = '';
                        containerDesc.style.opacity = '0';
                        setTimeout(() => {
                            containerDesc.style.display = 'none';
                        }, 300);
                    }
                });
            }

            tbody.addEventListener('click', function (event) {
                const target = event.target;
                if (!(target instanceof HTMLElement)) {
                    return;
                }

                const removeButton = target.closest('.btn-remove-item');
                if (removeButton instanceof HTMLElement) {
                    const index = Number.parseInt(removeButton.dataset.index || '-1', 10);
                    deleteItemAt(index);
                    return;
                }

                const rowEditButton = target.closest('.btn-edit-item');
                if (rowEditButton instanceof HTMLElement) {
                    const index = Number.parseInt(rowEditButton.dataset.index || '-1', 10);
                    if (index >= 0 && index < items.length) {
                        selectedIndex = index;
                        fillFormFromItem(index);
                        renderRows();
                    }
                    return;
                }

                const row = target.closest('tr[data-index]');
                if (row instanceof HTMLElement) {
                    const index = Number.parseInt(row.dataset.index || '-1', 10);
                    if (index >= 0 && index < items.length) {
                        if (selectedIndex !== index) {
                            selectedIndex = index;
                            
                            const filaSeleccionadaPrevia = tbody.querySelector('.item-selected');
                            if (filaSeleccionadaPrevia) {
                                filaSeleccionadaPrevia.classList.remove('item-selected');
                            }
                            
                            row.classList.add('item-selected');
                            setButtonsState();
                        }
                    }
                }
            });

            renderRows();

            // --- PROTECCIÓN CONTRA DOBLE ENVÍO ---
            const form = document.getElementById('form-crear-presupuesto');
            if (form) {
                form.addEventListener('submit', function (e) {
                    const btnSubmit = document.getElementById('btn-submit-form');
                    if (btnSubmit) {
                        if (!form.checkValidity()) {
                            return; 
                        }
                        
                        btnSubmit.disabled = true;
                        btnSubmit.style.pointerEvents = 'none';
                        const anchoOriginal = btnSubmit.offsetWidth;
                        btnSubmit.style.width = anchoOriginal + 'px'; 
                        btnSubmit.innerHTML = '<i class="fas fa-spinner fa-spin" aria-hidden="true"></i> Procesando';
                    }
                });
            }

            window.togglePortadaPresupuesto = function () {
                const input = document.getElementById('input_con_portada');
                const btn = document.getElementById('btn_toggle_portada');
                const icon = document.getElementById('icon_toggle_portada');
                const text = document.getElementById('text_toggle_portada');
                const help = document.getElementById('help_toggle_portada');
                const tituloInput = document.getElementById('titulo');
                const activo = input.value === '1';

                if (activo) {
                    input.value = '0';
                    btn.classList.remove('btn-primary');
                    btn.classList.add('btn-outline-secondary');
                    icon.className = 'fas fa-file-image mr-1';
                    text.textContent = 'Generar portada';
                    help.style.display = 'none';
                } else {
                    input.value = '1';
                    btn.classList.remove('btn-outline-secondary');
                    btn.classList.add('btn-primary');
                    icon.className = 'fas fa-check-square mr-1';
                    text.textContent = 'Portada activada (se incluirá como página 1)';
                    help.style.display = 'block';
                    if (tituloInput && tituloInput.value.trim() === '') {
                        tituloInput.focus();
                    }
                }
            };
        })();
    </script>
@endsection