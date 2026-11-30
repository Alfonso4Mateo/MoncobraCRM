/**
 * Módulo de Imputación Multi-Bolsa / Multi-Pedido y Líneas de Facturación para Albaranes (FactuMon)
 */

document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('albaran-facturacion-form');
    if (!form) return;

    const clienteSelect = document.getElementById('albaran_cliente_id');
    const importeTotalInput = document.getElementById('albaran_importe_total');
    const rowsContainer = document.getElementById('imputaciones-rows-container');
    const addBolsaBtn = document.getElementById('btn-add-imputacion-row');
    const addPedidoBtn = document.getElementById('btn-add-imputacion-pedido-row');
    const submitBtn = document.getElementById('btn-submit-albaran');
    const statusBox = document.getElementById('imputaciones-status-box');
    const totalImputadoBadge = document.getElementById('badge-total-imputado');
    const pendienteAsignarBadge = document.getElementById('badge-pendiente-asignar');

    // Controles de Líneas a Facturar
    const lineasTbody = document.getElementById('albaran-lineas-tbody');
    const lineasEmpty = document.getElementById('albaran-lineas-empty');
    const lineasHiddenInput = document.getElementById('albaran_lista_articulos');
    const addLineaLibreBtn = document.getElementById('btn-add-albaran-linea');
    const countLineasBadge = document.getElementById('badge-count-lineas');
    const totalLineasBadge = document.getElementById('badge-total-lineas');

    const albaranId = parseInt(form.dataset.albaranId || '0', 10);
    const isEditMode = albaranId > 0;

    let availableBolsas = Array.isArray(window.initialBolsasData) ? window.initialBolsasData : [];
    let availablePedidos = Array.isArray(window.initialPedidosData) ? window.initialPedidosData : [];
    let manualTotalLocked = false;
    const initialImputaciones = Array.isArray(window.initialImputacionesData) ? window.initialImputacionesData : [];
    const initialImputacionesPedidos = Array.isArray(window.initialImputacionesPedidosData) ? window.initialImputacionesPedidosData : [];
    const initialLineas = Array.isArray(window.initialLineasData) ? window.initialLineasData : [];

    const formatMoney = (val) => {
        const num = Number(val) || 0;
        return num.toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' €';
    };

    const round2 = (num) => Math.round((Number(num) + Number.EPSILON) * 100) / 100;

    const parseNum = (val) => {
        if (val === null || val === undefined || val === '') return 0;
        const normalized = String(val).replace(',', '.');
        const num = parseFloat(normalized);
        return isNaN(num) ? 0 : num;
    };

    const escapeHtml = (str) =>
        String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');

    // =========================================================
    // GESTIÓN DE LÍNEAS A FACTURAR (lista_articulos)
    // =========================================================
    const getSelectedImputacionTargets = () => {
        if (!rowsContainer) return [];
        const targets = [];
        rowsContainer.querySelectorAll('.imputacion-row').forEach((impRow) => {
            const type = impRow.dataset.type || 'bolsa';
            const select = impRow.querySelector(type === 'pedido' ? '.select-pedido' : '.select-bolsa');
            const targetId = parseInt(select?.value || '0', 10);
            if (targetId <= 0) return;

            const list = type === 'pedido' ? availablePedidos : availableBolsas;
            const item = list.find((entry) => entry.id === targetId);
            const rawNum = item?.numero || `${type === 'pedido' ? 'Pedido' : 'Bolsa'} #${targetId}`;
            const prefix = type === 'pedido' ? 'Pedido' : 'Bolsa';
            const label = rawNum.toLowerCase().startsWith(prefix.toLowerCase()) ? rawNum : `${prefix} ${rawNum}`;

            targets.push({
                key: `${type}:${targetId}`,
                type,
                id: targetId,
                label,
            });
        });
        return targets;
    };

    const renderLineaOrigenSelects = () => {
        if (!lineasTbody) return;
        const targets = getSelectedImputacionTargets();

        lineasTbody.querySelectorAll('tr.albaran-linea-row').forEach((tr) => {
            const sel = tr.querySelector('.js-linea-origen');
            if (!sel) return;

            let curType = tr.dataset.origenType || '';
            let curId = tr.dataset.origenId || '';
            let curKey = (curType && curId) ? `${curType}:${curId}` : '';

            // Si no tiene origen asignado (o ya no existe arriba) y hay al menos un target, asignamos el primero
            if ((!curKey || !targets.some((t) => t.key === curKey)) && targets.length > 0) {
                curKey = targets[0].key;
                tr.dataset.origenType = targets[0].type;
                tr.dataset.origenId = String(targets[0].id);
                tr.dataset.origenLabel = targets[0].label;
            }

            if (targets.length === 0) {
                sel.innerHTML = '<option value="">Selecciona bolsa o pedido arriba</option>';
                return;
            }

            sel.innerHTML = targets.map((t) => `
                <option value="${escapeHtml(t.key)}" ${t.key === curKey ? 'selected' : ''}>
                    ${escapeHtml(t.label)}
                </option>
            `).join('');
        });

        // Sincronizar también el selector superior del constructor estilo Presupuestos
        const builderOrigen = document.getElementById('item_origen');
        if (builderOrigen) {
            const prevVal = builderOrigen.value || '';
            if (targets.length === 0) {
                builderOrigen.innerHTML = '<option value="">Selecciona bolsa o pedido arriba</option>';
            } else {
                const selectedVal = targets.some((t) => t.key === prevVal) ? prevVal : targets[0].key;
                builderOrigen.innerHTML = targets.map((t) => `
                    <option value="${escapeHtml(t.key)}" ${t.key === selectedVal ? 'selected' : ''}>
                        ${escapeHtml(t.label)}
                    </option>
                `).join('');
            }
        }
    };

    const getLineasFromDom = () => {
        if (!lineasTbody) return [];
        return Array.from(lineasTbody.querySelectorAll('tr.albaran-linea-row')).map((tr) => {
            const cant = round2(parseNum(tr.querySelector('.js-linea-cant')?.value));
            const pu = round2(parseNum(tr.querySelector('.js-linea-pu')?.value));
            const margen = Math.min(1000, Math.max(0, round2(parseNum(tr.querySelector('.js-linea-margen')?.value))));
            const pConMargen = round2(pu * (1 + margen / 100));
            const total = round2(parseNum(tr.querySelector('.js-linea-total')?.value));
            const desc = (tr.querySelector('.js-linea-desc')?.value || '').trim();
            const medida = (tr.querySelector('.js-linea-medida')?.value || 'ud').trim() || 'ud';

            return {
                articulo: desc,
                descripcion: desc,
                medida,
                cantidad: cant,
                precio_unitario: pu,
                margen,
                precio_con_margen: pConMargen,
                total,
                origen_type: tr.dataset.origenType || null,
                origen_id: tr.dataset.origenId ? parseInt(tr.dataset.origenId, 10) : null,
                origen_label: tr.dataset.origenLabel || null,
                pedido_linea_max: tr.dataset.pedidoLineaMax ? parseNum(tr.dataset.pedidoLineaMax) : null,
            };
        });
    };

    const syncLineasToHiddenAndTotals = (syncTotalAlbaran = true) => {
        if (!lineasTbody) return;
        const rows = Array.from(lineasTbody.querySelectorAll('tr.albaran-linea-row'));
        const lineas = getLineasFromDom();

        if (lineasHiddenInput) {
            lineasHiddenInput.value = JSON.stringify(lineas);
        }

        if (lineasEmpty) {
            lineasEmpty.classList.toggle('d-none', rows.length > 0);
        }

        const sumLineas = round2(lineas.reduce((acc, l) => acc + (Number(l.total) || 0), 0));
        if (countLineasBadge) countLineasBadge.textContent = String(lineas.length);
        if (totalLineasBadge) totalLineasBadge.textContent = formatMoney(sumLineas);

        if (syncTotalAlbaran && importeTotalInput && (!manualTotalLocked || importeTotalInput.type === 'hidden')) {
            if (rows.length > 0 || importeTotalInput.type === 'hidden') {
                importeTotalInput.value = sumLineas.toFixed(2);
            }
        }

        if (syncTotalAlbaran) {
            distributeTotalInOrder();
        } else {
            renderTargetPickerAndChips();
        }
        recalculateTotalsAndValidate();
    };

    const targetPicker = document.getElementById('albaran-target-picker');
    const selectedTargetsBox = document.getElementById('albaran-selected-targets');

    const renderTargetPickerAndChips = () => {
        if (!targetPicker && !selectedTargetsBox) return;

        const chosenKeys = new Set();
        const chips = [];

        if (rowsContainer) {
            Array.from(rowsContainer.querySelectorAll('.imputacion-row')).forEach((impRow, idx) => {
                const type = impRow.dataset.type || 'bolsa';
                const isPedido = type === 'pedido';
                const select = impRow.querySelector(isPedido ? '.select-pedido' : '.select-bolsa');
                const input = impRow.querySelector('.input-importe');
                const targetId = parseInt(select?.value || '0', 10);
                if (targetId <= 0) return;

                const key = `${type}:${targetId}`;
                chosenKeys.add(key);

                const list = isPedido ? availablePedidos : availableBolsas;
                const item = list.find((entry) => entry.id === targetId);
                const label = item?.numero || `${isPedido ? 'Pedido' : 'Bolsa'} #${targetId}`;
                const disp = item ? (isEditMode ? item.disponible_editable_num : item.disponible_num) : 0;
                const charged = round2(parseNum(input?.value || 0));

                chips.push({ idx: idx + 1, key, type, targetId, label, disp, charged, impRow });
            });
        }

        if (targetPicker) {
            if (!clienteSelect?.value) {
                targetPicker.innerHTML = '<option value="">Selecciona primero un cliente...</option>';
            } else if (availableBolsas.length === 0 && availablePedidos.length === 0) {
                targetPicker.innerHTML = '<option value="">Este cliente no tiene bolsas ni pedidos disponibles</option>';
            } else {
                let html = '<option value="">-- Selecciona una bolsa o pedido para añadir --</option>';
                const bolsasAvail = availableBolsas.filter((b) => !chosenKeys.has(`bolsa:${b.id}`));
                const pedidosAvail = availablePedidos.filter((p) => !chosenKeys.has(`pedido:${p.id}`));

                if (bolsasAvail.length > 0) {
                    html += '<optgroup label="Bolsas Globales">';
                    bolsasAvail.forEach((b) => {
                        const disp = isEditMode ? b.disponible_editable_num : b.disponible_num;
                        html += `<option value="bolsa:${b.id}">${escapeHtml(b.numero)} · Disp: ${formatMoney(disp)}</option>`;
                    });
                    html += '</optgroup>';
                }
                if (pedidosAvail.length > 0) {
                    html += '<optgroup label="Pedidos de Cliente">';
                    pedidosAvail.forEach((p) => {
                        const disp = isEditMode ? p.disponible_editable_num : p.disponible_num;
                        html += `<option value="pedido:${p.id}">${escapeHtml(p.numero)} · Disp: ${formatMoney(disp)}</option>`;
                    });
                    html += '</optgroup>';
                }
                targetPicker.innerHTML = html;
            }
        }

        if (selectedTargetsBox) {
            selectedTargetsBox.innerHTML = '';
            chips.forEach((chip) => {
                const el = document.createElement('span');
                el.className = 'albaran-target-chip';
                el.innerHTML = `
                    <span class="albaran-target-chip__order">${chip.idx}</span>
                    <span>${escapeHtml(chip.label)}</span>
                    <span class="text-muted">(Disp: ${formatMoney(chip.disp)})</span>
                    <span>→</span>
                    <input type="number" step="0.01" min="0" max="${chip.disp}" class="albaran-target-chip__input" value="${chip.charged.toFixed(2)}" title="Importe a cargar en este destino (€)">
                    <span>€</span>
                    <button type="button" class="albaran-target-chip__remove" title="Quitar">×</button>
                `;
                const chipInput = el.querySelector('.albaran-target-chip__input');
                chipInput?.addEventListener('input', () => {
                    const rowImpInput = chip.impRow.querySelector('.input-importe');
                    if (rowImpInput) {
                        rowImpInput.value = chipInput.value;
                    }
                    const val = round2(parseNum(chipInput.value));
                    chipInput.classList.toggle('is-invalid', val < 0 || val > chip.disp + 0.001);
                    recalculateTotalsAndValidate();
                });
                el.querySelector('.albaran-target-chip__remove')?.addEventListener('click', () => {
                    chip.impRow.remove();
                    reindexRows();
                    renderOptionsInAllRows();
                    distributeTotalInOrder();
                    recalculateTotalsAndValidate();
                });
                selectedTargetsBox.appendChild(el);
            });
        }
    };

    const distributeTotalInOrder = () => {
        if (!rowsContainer || !importeTotalInput) return;
        const totalAlbaran = round2(parseNum(importeTotalInput.value));
        let remaining = Math.max(0, totalAlbaran);

        rowsContainer.querySelectorAll('.imputacion-row').forEach((impRow) => {
            const type = impRow.dataset.type || 'bolsa';
            const isPedido = type === 'pedido';
            const select = impRow.querySelector(isPedido ? '.select-pedido' : '.select-bolsa');
            const input = impRow.querySelector('.input-importe');
            if (!select || !input) return;

            const targetId = parseInt(select.value || '0', 10);
            if (targetId <= 0) {
                input.value = '';
                return;
            }

            const list = isPedido ? availablePedidos : availableBolsas;
            const item = list.find((entry) => entry.id === targetId);
            const dispMax = item
                ? Math.max(0, round2(isEditMode ? item.disponible_editable_num : item.disponible_num))
                : remaining;

            const allocated = round2(Math.min(remaining, dispMax));
            input.value = allocated.toFixed(2);
            remaining = round2(Math.max(0, remaining - allocated));
        });

        renderTargetPickerAndChips();
    };

    const addLineaRow = (data = {}, syncTotals = true) => {
        if (!lineasTbody) return;

        const desc = data.descripcion ?? data.articulo ?? '';
        const medida = data.medida ?? data.unidad ?? 'ud';
        const cant = data.cantidad !== undefined ? parseNum(data.cantidad) : 1;
        const pu = data.precio_unitario !== undefined ? parseNum(data.precio_unitario) : parseNum(data.precio);
        const margen = data.margen !== undefined ? parseNum(data.margen) : 0;
        const pConMargen = round2(pu * (1 + margen / 100));
        const total = data.total !== undefined ? parseNum(data.total) : round2(cant * pConMargen);

        const origenType = data.origen_type || '';
        const origenId = data.origen_id ? String(data.origen_id) : '';
        const origenLabel = data.origen_label || (origenType === '' ? 'Libre' : `${origenType === 'pedido' ? 'Pedido' : 'Bolsa'} #${origenId}`);

        const tr = document.createElement('tr');
        tr.className = 'albaran-linea-row';
        tr.dataset.origenType = origenType;
        tr.dataset.origenId = origenId;
        tr.dataset.origenLabel = origenLabel;
        if (data.pedido_linea_max !== undefined && data.pedido_linea_max !== null && parseNum(data.pedido_linea_max) > 0) {
            tr.dataset.pedidoLineaMax = round2(parseNum(data.pedido_linea_max)).toFixed(2);
        }

        tr.innerHTML = `
            <td>
                <input type="text" class="form-control form-control-sm js-linea-desc" value="${escapeHtml(desc)}" placeholder="Nombre o concepto a facturar">
            </td>
            <td>
                <input type="text" class="form-control form-control-sm js-linea-medida" value="${escapeHtml(medida)}" placeholder="ud">
            </td>
            <td>
                <input type="number" step="0.01" min="0" class="form-control form-control-sm text-right js-linea-cant" value="${cant}">
            </td>
            <td>
                <input type="number" step="0.01" min="0" class="form-control form-control-sm text-right js-linea-pu" value="${pu.toFixed(2)}">
            </td>
            <td>
                <input type="number" step="0.01" min="0" max="1000" class="form-control form-control-sm text-right js-linea-margen" value="${margen}">
            </td>
            <td>
                <input type="number" step="0.01" min="0" class="form-control form-control-sm text-right font-weight-bold text-primary js-linea-total" value="${total.toFixed(2)}">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-xs btn-outline-danger js-remove-linea" title="Quitar línea">
                    <i class="fas fa-times"></i>
                </button>
            </td>
        `;

        lineasTbody.appendChild(tr);

        const origenSelect = tr.querySelector('.js-linea-origen');
        const descInput = tr.querySelector('.js-linea-desc');
        const medidaInput = tr.querySelector('.js-linea-medida');
        const cantInput = tr.querySelector('.js-linea-cant');
        const puInput = tr.querySelector('.js-linea-pu');
        const margenInput = tr.querySelector('.js-linea-margen');
        const totalInput = tr.querySelector('.js-linea-total');
        const removeBtn = tr.querySelector('.js-remove-linea');

        renderLineaOrigenSelects();

        origenSelect?.addEventListener('change', () => {
            const val = origenSelect.value || '';
            const [newType, newId] = val.split(':');
            const target = getSelectedImputacionTargets().find((t) => t.key === val);
            tr.dataset.origenType = newType || '';
            tr.dataset.origenId = newId || '';
            tr.dataset.origenLabel = target?.label || '';
            syncLineasToHiddenAndTotals(true);
        });

        const recalcRowFromUnits = () => {
            const c = Math.max(0, parseNum(cantInput.value));
            const p = Math.max(0, parseNum(puInput.value));
            const m = Math.min(1000, Math.max(0, parseNum(margenInput.value)));
            const pcm = round2(p * (1 + m / 100));
            totalInput.value = round2(c * pcm).toFixed(2);
            syncLineasToHiddenAndTotals(true);
        };

        [cantInput, puInput, margenInput].forEach((inp) => {
            inp.addEventListener('input', recalcRowFromUnits);
        });

        [descInput, medidaInput].forEach((inp) => {
            inp.addEventListener('input', () => syncLineasToHiddenAndTotals(false));
        });

        totalInput.addEventListener('input', () => syncLineasToHiddenAndTotals(true));

        removeBtn.addEventListener('click', () => {
            tr.remove();
            syncLineasToHiddenAndTotals(true);
        });

        if (syncTotals) {
            syncLineasToHiddenAndTotals(true);
        }
    };

    const hasLineasForOrigin = (type, targetId) => {
        if (!lineasTbody) return false;
        return Array.from(lineasTbody.querySelectorAll('tr.albaran-linea-row')).some(
            (tr) => tr.dataset.origenType === type && parseInt(tr.dataset.origenId || '0', 10) === targetId
        );
    };

    const removeLineasForOrigin = (type, targetId) => {
        if (!lineasTbody || !targetId) return;
        let removed = false;
        Array.from(lineasTbody.querySelectorAll('tr.albaran-linea-row')).forEach((tr) => {
            if (tr.dataset.origenType === type && parseInt(tr.dataset.origenId || '0', 10) === targetId) {
                tr.remove();
                removed = true;
            }
        });
        if (removed) {
            syncLineasToHiddenAndTotals(true);
        }
    };

    const importLineasFromItem = (type, item) => {
        if (!item || !Array.isArray(item.lista_articulos) || item.lista_articulos.length === 0) return;
        item.lista_articulos.forEach((l) => {
            addLineaRow({
                ...l,
                origen_type: type,
                origen_id: item.id,
                origen_label: item.numero || `${type === 'pedido' ? 'Pedido' : 'Bolsa'} #${item.id}`,
                pedido_linea_max: type === 'pedido' ? round2(parseNum(l.total)) : null,
            }, false);
        });
        syncLineasToHiddenAndTotals(true);
    };

    // =========================================================
    // CARGA DE BOLSAS Y PEDIDOS DEL CLIENTE
    // =========================================================
    const fetchTargetsForCliente = async (clienteId) => {
        if (!clienteId || parseInt(clienteId, 10) <= 0) {
            availableBolsas = [];
            availablePedidos = [];
            renderOptionsInAllRows();
            recalculateTotalsAndValidate();
            return;
        }

        const qs = isEditMode ? `?albaran_id=${albaranId}` : '';

        try {
            const [resBolsas, resPedidos] = await Promise.all([
                fetch(`/api/clientes/${clienteId}/bolsas-disponibles${qs}`, {
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                }),
                fetch(`/api/clientes/${clienteId}/pedidos-disponibles${qs}`, {
                    credentials: 'same-origin',
                    headers: { Accept: 'application/json' },
                }),
            ]);

            if (resBolsas.ok) {
                const dataB = await resBolsas.json();
                availableBolsas = Array.isArray(dataB.bolsas) ? dataB.bolsas : [];
            }
            if (resPedidos.ok) {
                const dataP = await resPedidos.json();
                availablePedidos = Array.isArray(dataP.pedidos) ? dataP.pedidos : [];
            }

            renderOptionsInAllRows();
            recalculateTotalsAndValidate();
        } catch (err) {
            console.error('Error al cargar bolsas y pedidos del cliente:', err);
        }
    };

    const renderOptionsForType = (type) => {
        const isPedido = type === 'pedido';
        const rows = rowsContainer.querySelectorAll(`.imputacion-row[data-type="${type}"]`);
        const selectClass = isPedido ? '.select-pedido' : '.select-bolsa';
        const items = isPedido ? availablePedidos : availableBolsas;

        const selectedIds = [];
        rows.forEach((r) => {
            const val = parseInt(r.querySelector(selectClass).value || '0', 10);
            if (val > 0) selectedIds.push(val);
        });

        rows.forEach((r) => {
            const select = r.querySelector(selectClass);
            const currentVal = parseInt(select.value || '0', 10);

            let html = isPedido
                ? '<option value="">-- Selecciona un pedido destino --</option>'
                : '<option value="">-- Selecciona una bolsa destino --</option>';

            items.forEach((item) => {
                const isSelectedInOtherRow = selectedIds.includes(item.id) && item.id !== currentVal;
                const isSelected = item.id === currentVal;
                const disabledAttr = isSelectedInOtherRow ? 'disabled' : '';
                const selectedAttr = isSelected ? 'selected' : '';
                const dispTexto = formatMoney(isEditMode ? item.disponible_editable_num : item.disponible_num);

                if (isPedido) {
                    const refTexto = item.numero || `Pedido #${item.id}`;
                    const extraRef = item.referencia_manual ? ` (${item.referencia_manual})` : '';
                    const extraPresupuesto = item.presupuesto_numero ? ` [Presup: ${item.presupuesto_numero}]` : '';
                    html += `<option value="${item.id}" ${disabledAttr} ${selectedAttr}>
                        ${refTexto}${extraRef}${extraPresupuesto} · Disp: ${dispTexto}
                    </option>`;
                } else {
                    const refTexto = item.numero || `Bolsa #${item.id}`;
                    const extraPresupuesto = item.presupuesto_numero ? ` [Presup: ${item.presupuesto_numero}]` : '';
                    html += `<option value="${item.id}" ${disabledAttr} ${selectedAttr}>
                        ${refTexto} (${item.tipo_bolsa})${extraPresupuesto} · Disp: ${dispTexto}
                    </option>`;
                }
            });

            select.innerHTML = html;
            if (currentVal > 0) select.value = String(currentVal);
            updateRowMeta(r);
        });
    };

    const renderOptionsInAllRows = () => {
        renderOptionsForType('bolsa');
        renderOptionsForType('pedido');
        renderLineaOrigenSelects();
        renderTargetPickerAndChips();
    };

    const updateRowMeta = (row) => {
        const type = row.dataset.type || 'bolsa';
        const isPedido = type === 'pedido';
        const select = row.querySelector(isPedido ? '.select-pedido' : '.select-bolsa');
        const targetId = parseInt(select.value || '0', 10);
        const metaContainer = row.querySelector('.row-target-meta');
        const addLineaTargetBtn = row.querySelector('.btn-add-linea-target');
        const importLineasBtn = row.querySelector('.btn-import-lineas-target');

        if (!targetId) {
            metaContainer.innerHTML = `<span class="text-muted small">Selecciona ${isPedido ? 'un pedido' : 'una bolsa'} para ver su saldo disponible.</span>`;
            if (addLineaTargetBtn) addLineaTargetBtn.classList.add('d-none');
            if (importLineasBtn) importLineasBtn.classList.add('d-none');
            return;
        }

        const list = isPedido ? availablePedidos : availableBolsas;
        const item = list.find((entry) => entry.id === targetId);
        if (!item) {
            metaContainer.innerHTML = '';
            return;
        }

        const dispMax = isEditMode ? item.disponible_editable_num : item.disponible_num;
        let infoTexto = `Disponible: <strong>${formatMoney(dispMax)}</strong> (Total ${isPedido ? 'pedido' : 'bolsa'}: ${formatMoney(item.total)})`;
        if (isEditMode && item.importe_previo > 0) {
            infoTexto += ` <small class="text-muted">(incluye ${formatMoney(item.importe_previo)} imputados previamente)</small>`;
        }
        metaContainer.innerHTML = `<span class="badge badge-light border p-1">${infoTexto}</span>`;

        if (addLineaTargetBtn) addLineaTargetBtn.classList.remove('d-none');
        if (importLineasBtn) {
            const hasTemplateLines = Array.isArray(item.lista_articulos) && item.lista_articulos.length > 0;
            importLineasBtn.classList.toggle('d-none', !hasTemplateLines);
        }
    };

    const reindexRows = () => {
        ['bolsa', 'pedido'].forEach((type) => {
            const isPedido = type === 'pedido';
            const prefix = isPedido ? 'imputaciones_pedidos' : 'imputaciones';
            const fieldKey = isPedido ? 'pedido_id' : 'bolsa_id';
            const selectClass = isPedido ? '.select-pedido' : '.select-bolsa';

            const rows = rowsContainer.querySelectorAll(`.imputacion-row[data-type="${type}"]`);
            rows.forEach((r, idx) => {
                const select = r.querySelector(selectClass);
                const inputImporte = r.querySelector('.input-importe');
                const inputOrden = r.querySelector('.input-orden');

                select.name = `${prefix}[${idx}][${fieldKey}]`;
                inputImporte.name = `${prefix}[${idx}][importe_imputado]`;
                if (inputOrden) {
                    inputOrden.name = `${prefix}[${idx}][orden]`;
                    inputOrden.value = idx;
                }
            });
        });
    };

    const addImputacionRow = (type = 'bolsa', initialData = null) => {
        const isPedido = type === 'pedido';
        const rowId = 'row-' + type + '-' + Date.now() + '-' + Math.floor(Math.random() * 1000);
        const prefix = isPedido ? 'imputaciones_pedidos' : 'imputaciones';
        const fieldKey = isPedido ? 'pedido_id' : 'bolsa_id';
        const index = rowsContainer.querySelectorAll(`.imputacion-row[data-type="${type}"]`).length;

        const row = document.createElement('div');
        row.className = `imputacion-row card p-3 mb-3 ${isPedido ? 'border-left-info' : 'border-left-primary'}`;
        row.dataset.type = type;
        row.dataset.prevTargetId = initialData ? String(isPedido ? (initialData.pedido_id || '') : (initialData.bolsa_id || '')) : '';
        row.id = rowId;

        const targetIdInit = initialData ? (isPedido ? initialData.pedido_id : initialData.bolsa_id) : '';
        const importeInit = initialData ? initialData.importe_imputado : '';

        row.innerHTML = `
            <div class="row align-items-center">
                <div class="col-md-5 mb-2 mb-md-0">
                    <label class="font-weight-bold small text-muted mb-1">
                        <span class="badge ${isPedido ? 'badge-info' : 'badge-primary'} mr-1">${isPedido ? 'Pedido' : 'Bolsa'}</span>
                        ${isPedido ? 'Pedido destino:' : 'Bolsa destino:'}
                    </label>
                    <select name="${prefix}[${index}][${fieldKey}]" class="form-control ${isPedido ? 'select-pedido' : 'select-bolsa'}" required>
                        <option value="">Cargando...</option>
                    </select>
                    <div class="row-target-meta mt-1"></div>
                </div>
                <div class="col-md-3 mb-2 mb-md-0">
                    <label class="font-weight-bold small text-muted mb-1">Importe a imputar (€):</label>
                    <div class="input-group">
                        <input type="number" step="0.01" min="0.01" name="${prefix}[${index}][importe_imputado]"
                            class="form-control font-weight-bold input-importe"
                            value="${importeInit}" placeholder="0.00" required>
                        <div class="input-group-append">
                            <span class="input-group-text font-weight-bold">€</span>
                        </div>
                    </div>
                    <small class="row-error text-danger font-weight-bold d-block mt-1" style="display: none;"></small>
                </div>
                <div class="col-md-4 text-md-right">
                    <label class="d-none d-md-block small text-muted mb-1">&nbsp;</label>
                    <div class="d-flex flex-wrap justify-content-md-end" style="gap: 6px;">
                        <button type="button" class="btn btn-outline-danger btn-sm btn-remove-row" title="Quitar fila">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                    <input type="hidden" name="${prefix}[${index}][orden]" value="${index}" class="input-orden">
                </div>
            </div>
        `;

        rowsContainer.appendChild(row);

        const select = row.querySelector(isPedido ? '.select-pedido' : '.select-bolsa');
        const inputImporte = row.querySelector('.input-importe');
        const btnRemove = row.querySelector('.btn-remove-row');

        select.addEventListener('change', () => {
            row.dataset.prevTargetId = select.value || '';

            renderOptionsForType(type);
            distributeTotalInOrder();
            recalculateTotalsAndValidate();
        });

        inputImporte.addEventListener('input', recalculateTotalsAndValidate);

        btnRemove.addEventListener('click', () => {
            row.remove();
            reindexRows();
            renderOptionsInAllRows();
            distributeTotalInOrder();
            recalculateTotalsAndValidate();
        });

        renderOptionsForType(type);
        if (targetIdInit) {
            select.value = String(targetIdInit);
            row.dataset.prevTargetId = String(targetIdInit);
            updateRowMeta(row);
        }

        if (!isEditMode) {
            distributeTotalInOrder();
        }
        recalculateTotalsAndValidate();
    };

    const recalculateTotalsAndValidate = () => {
        const totalAlbaran = round2(parseNum(importeTotalInput.value));
        const rows = rowsContainer.querySelectorAll('.imputacion-row');
        const lineas = getLineasFromDom();
        const sumLineas = round2(lineas.reduce((acc, l) => acc + (Number(l.total) || 0), 0));

        let sumaImputado = 0.0;
        let hasRowError = false;
        let lineBudgetErrorMsg = '';
        let totalExceedsLimit = false;

        // Validar presupuesto máximo individual por línea importada de Pedido
        if (lineasTbody) {
            Array.from(lineasTbody.querySelectorAll('tr.albaran-linea-row')).forEach((tr) => {
                const totalInput = tr.querySelector('.js-linea-total');
                const maxLinea = parseNum(tr.dataset.pedidoLineaMax || 0);
                const valLinea = round2(parseNum(totalInput?.value || 0));

                if (tr.dataset.origenType === 'pedido' && maxLinea > 0 && valLinea > maxLinea + 0.001) {
                    totalInput?.classList.add('is-invalid');
                    if (!lineBudgetErrorMsg) {
                        const desc = tr.querySelector('.js-linea-desc')?.value || 'Línea de pedido';
                        lineBudgetErrorMsg = `La línea "${desc}" (${formatMoney(valLinea)}) supera su presupuesto original en el pedido (${formatMoney(maxLinea)}).`;
                    }
                } else {
                    totalInput?.classList.remove('is-invalid');
                }
            });
        }

        if (lineas.length > 0 && totalAlbaran > 0 && sumLineas > totalAlbaran + 0.001) {
            totalExceedsLimit = true;
            importeTotalInput?.classList.add('is-invalid');
        } else {
            importeTotalInput?.classList.remove('is-invalid');
        }

        rows.forEach((r) => {
            const type = r.dataset.type || 'bolsa';
            const isPedido = type === 'pedido';
            const select = r.querySelector(isPedido ? '.select-pedido' : '.select-bolsa');
            const input = r.querySelector('.input-importe');
            const errorEl = r.querySelector('.row-error');

            const targetId = parseInt(select.value || '0', 10);
            const importe = round2(parseNum(input.value));
            sumaImputado += importe;

            let rowMsg = '';

            if (targetId > 0) {
                const list = isPedido ? availablePedidos : availableBolsas;
                const item = list.find((entry) => entry.id === targetId);
                if (item) {
                    const dispMax = isEditMode ? item.disponible_editable_num : item.disponible_num;
                    if (importe > dispMax + 0.001) {
                        rowMsg = `Excede el saldo disponible (${formatMoney(dispMax)})`;
                        hasRowError = true;
                    }
                }
            }

            if (importe < 0) {
                rowMsg = 'El importe no puede ser negativo';
                hasRowError = true;
            }

            if (rowMsg !== '') {
                input.classList.add('is-invalid');
                errorEl.textContent = rowMsg;
                errorEl.style.display = 'block';
            } else {
                input.classList.remove('is-invalid');
                errorEl.textContent = '';
                errorEl.style.display = 'none';
            }
        });

        sumaImputado = round2(sumaImputado);
        const pendienteAsignar = round2(totalAlbaran - sumaImputado);

        if (totalImputadoBadge) totalImputadoBadge.textContent = formatMoney(sumaImputado);
        if (pendienteAsignarBadge) pendienteAsignarBadge.textContent = formatMoney(Math.abs(pendienteAsignar));

        let statusHtml = '';
        let isValid = true;

        if (rows.length === 0 || totalAlbaran <= 0) {
            statusHtml = '';
            isValid = false;
        } else if (totalExceedsLimit) {
            statusHtml = `
                <div class="alert alert-danger mb-0 py-2">
                    <i class="fas fa-ban mr-1"></i>
                    Has superado el límite establecido: las líneas a facturar (<strong>${formatMoney(sumLineas)}</strong>) superan el Importe Total del albarán (<strong>${formatMoney(totalAlbaran)}</strong>). Reduce las líneas o ajusta el importe total.
                </div>
            `;
            isValid = false;
        } else if (lineBudgetErrorMsg !== '') {
            statusHtml = `
                <div class="alert alert-danger mb-0 py-2">
                    <i class="fas fa-ban mr-1"></i>
                    ${escapeHtml(lineBudgetErrorMsg)}
                </div>
            `;
            isValid = false;
        } else if (hasRowError) {
            statusHtml = `
                <div class="alert alert-danger mb-0 py-2">
                    <i class="fas fa-times-circle mr-1"></i>
                    Corrige los importes que superan el saldo disponible o las líneas incluidas en las bolsas/pedidos seleccionados.
                </div>
            `;
            isValid = false;
        } else if (pendienteAsignar > 0.001) {
            statusHtml = `
                <div class="alert alert-danger mb-0 py-2">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    El importe del albarán (<strong>${formatMoney(totalAlbaran)}</strong>) supera el saldo disponible de las bolsas/pedidos seleccionados. Faltan <strong>${formatMoney(pendienteAsignar)}</strong> por cubrir: <strong>añade otra bolsa o pedido</strong>.
                </div>
            `;
            isValid = false;
        } else if (pendienteAsignar < -0.001) {
            statusHtml = `
                <div class="alert alert-danger mb-0 py-2">
                    <i class="fas fa-times-circle mr-1"></i>
                    El reparto excede el total del albarán en <strong>${formatMoney(Math.abs(pendienteAsignar))}</strong>. Reduce importes.
                </div>
            `;
            isValid = false;
        } else {
            statusHtml = `
                <div class="alert alert-success mb-0 py-2 font-weight-bold">
                    <i class="fas fa-check-circle mr-1"></i>
                    Reparto exacto y cuadrado al 100% (${formatMoney(totalAlbaran)}). Listo para guardar.
                </div>
            `;
            isValid = true;
        }

        statusBox.innerHTML = statusHtml;

        const autoFillBtn = document.getElementById('btn-auto-fill-last');
        if (autoFillBtn) {
            autoFillBtn.addEventListener('click', () => {
                const lastRow = rowsContainer.querySelector('.imputacion-row:last-child');
                if (lastRow) {
                    const input = lastRow.querySelector('.input-importe');
                    const currentVal = parseNum(input.value);
                    input.value = round2(currentVal + pendienteAsignar).toFixed(2);
                    recalculateTotalsAndValidate();
                }
            });
        }

        if (submitBtn) {
            submitBtn.disabled = !isValid;
        }
    };

    if (clienteSelect) {
        clienteSelect.addEventListener('change', () => {
            const nuevoClienteId = clienteSelect.value;
            const tieneFilasConDatos = Array.from(rowsContainer.querySelectorAll('.imputacion-row')).some((r) => {
                const select = r.querySelector('.select-bolsa, .select-pedido');
                return (select?.value || '') !== '' || (r.querySelector('.input-importe')?.value || '') !== '';
            });

            if (tieneFilasConDatos && !confirm('Al cambiar el cliente se vaciará el reparto y las líneas vinculadas. ¿Continuar?')) {
                return;
            }

            rowsContainer.innerHTML = '';
            if (lineasTbody) {
                lineasTbody.innerHTML = '';
                syncLineasToHiddenAndTotals(false);
            }
            fetchTargetsForCliente(nuevoClienteId);
        });
    }

    if (importeTotalInput) {
        importeTotalInput.addEventListener('input', () => {
            manualTotalLocked = parseNum(importeTotalInput.value) > 0;
            distributeTotalInOrder();
            recalculateTotalsAndValidate();
        });
    }

    if (targetPicker) {
        targetPicker.addEventListener('change', () => {
            const val = targetPicker.value || '';
            if (!val) return;
            const [type, idStr] = val.split(':');
            const id = parseInt(idStr || '0', 10);
            if (!type || id <= 0) return;

            addImputacionRow(type, type === 'pedido' ? { pedido_id: id } : { bolsa_id: id });
            targetPicker.value = '';
            renderOptionsInAllRows();
            distributeTotalInOrder();
            recalculateTotalsAndValidate();
        });
    }

    if (addBolsaBtn) {
        addBolsaBtn.addEventListener('click', () => {
            if (availableBolsas.length === 0) {
                alert('No hay bolsas disponibles para este cliente o aún no has seleccionado un cliente.');
                return;
            }
            addImputacionRow('bolsa');
        });
    }

    if (addPedidoBtn) {
        addPedidoBtn.addEventListener('click', () => {
            if (availablePedidos.length === 0) {
                alert('No hay pedidos disponibles para este cliente o aún no has seleccionado un cliente.');
                return;
            }
            addImputacionRow('pedido');
        });
    }

    const builderDescInput = document.getElementById('item_descripcion');
    const builderOrigenSelect = document.getElementById('item_origen');
    const builderMedidaInput = document.getElementById('item_medida');
    const builderCantInput = document.getElementById('item_cantidad');
    const builderPuInput = document.getElementById('item_precio_unitario');
    const builderMargenInput = document.getElementById('item_margen');
    const builderTotalInput = document.getElementById('item_total');

    const recalcBuilderTotal = () => {
        if (!builderTotalInput) return;
        const c = Math.max(0, parseNum(builderCantInput?.value));
        const p = Math.max(0, parseNum(builderPuInput?.value));
        const m = Math.min(1000, Math.max(0, parseNum(builderMargenInput?.value)));
        const pcm = round2(p * (1 + m / 100));
        builderTotalInput.value = round2(c * pcm).toFixed(2);
    };

    [builderCantInput, builderPuInput, builderMargenInput].forEach((inp) => {
        inp?.addEventListener('input', recalcBuilderTotal);
    });

    if (addLineaLibreBtn) {
        addLineaLibreBtn.addEventListener('click', () => {
            if (builderDescInput) {
                const desc = builderDescInput.value.trim();
                if (!desc) {
                    alert('Escribe el nombre o descripción de la línea.');
                    builderDescInput.focus();
                    return;
                }

                const medida = (builderMedidaInput?.value || 'ud').trim() || 'ud';
                const cant = Math.max(0, round2(parseNum(builderCantInput?.value ?? 1)));
                const pu = Math.max(0, round2(parseNum(builderPuInput?.value ?? 0)));
                const margen = Math.min(1000, Math.max(0, round2(parseNum(builderMargenInput?.value ?? 0))));
                const total = Math.max(0, round2(parseNum(builderTotalInput?.value ?? (cant * round2(pu * (1 + margen / 100))))));

                addLineaRow({
                    descripcion: desc,
                    medida,
                    cantidad: cant,
                    precio_unitario: pu,
                    margen,
                    total,
                }, true);

                builderDescInput.value = '';
                if (builderCantInput) builderCantInput.value = '1';
                if (builderPuInput) builderPuInput.value = '';
                if (builderMargenInput) builderMargenInput.value = '0';
                if (builderTotalInput) builderTotalInput.value = '';
                builderDescInput.focus();
                return;
            }

            addLineaRow({
                descripcion: '',
                medida: 'ud',
                cantidad: 1,
                precio_unitario: 0,
                margen: 0,
                total: 0,
            }, true);
        });
    }

    if (form && rowsContainer) {
        form.addEventListener('submit', () => {
            // Eliminar filas sobrantes con importe 0,00 € (cuando las anteriores ya cubrieron el total)
            rowsContainer.querySelectorAll('.imputacion-row').forEach((r) => {
                const impVal = round2(parseNum(r.querySelector('.input-importe')?.value));
                if (impVal <= 0) {
                    r.remove();
                }
            });
            reindexRows();
        });
    }

    // Carga inicial
    const bootstrapInitialRows = async () => {
        if (!isEditMode && clienteSelect && clienteSelect.value && availableBolsas.length === 0 && availablePedidos.length === 0) {
            await fetchTargetsForCliente(clienteSelect.value);
        }

        if (initialLineas.length > 0) {
            initialLineas.forEach((l) => addLineaRow(l, false));
            syncLineasToHiddenAndTotals(false);
        }

        if (initialImputaciones.length > 0) {
            initialImputaciones.forEach((imp) => addImputacionRow('bolsa', imp));
        }
        if (initialImputacionesPedidos.length > 0) {
            initialImputacionesPedidos.forEach((imp) => addImputacionRow('pedido', imp));
        }

        if (initialImputaciones.length === 0 && initialImputacionesPedidos.length === 0) {
            if (window.bolsaPreseleccionadaId && availableBolsas.length > 0) {
                addImputacionRow('bolsa', {
                    bolsa_id: window.bolsaPreseleccionadaId,
                    importe_imputado: importeTotalInput.value || '',
                });
            }
            if (window.pedidoPreseleccionadoId && availablePedidos.length > 0) {
                addImputacionRow('pedido', {
                    pedido_id: window.pedidoPreseleccionadoId,
                    importe_imputado: importeTotalInput.value || '',
                });
            }
        }

        renderOptionsInAllRows();
        syncLineasToHiddenAndTotals(false);
        recalculateTotalsAndValidate();
    };

    bootstrapInitialRows();
});
