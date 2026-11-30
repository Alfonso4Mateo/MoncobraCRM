import ApexCharts from 'apexcharts';

function formatEuro(val) {
    const num = Number(val || 0);
    return num.toLocaleString('es-ES', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }) + ' €';
}

function formatCompactEuro(val) {
    const num = Number(val || 0);
    if (Math.abs(num) >= 1000) {
        return (num / 1000).toLocaleString('es-ES', { maximumFractionDigits: 1 }) + 'k €';
    }
    return num.toLocaleString('es-ES', { maximumFractionDigits: 0 }) + ' €';
}

function formatMb(val) {
    const num = Number(val || 0);
    return num.toLocaleString('es-ES', {
        minimumFractionDigits: 2,
        maximumFractionDigits: 2,
    }) + ' MB';
}

function formatDecimal(val) {
    const num = Number(val || 0);
    return num.toLocaleString('es-ES', {
        minimumFractionDigits: 1,
        maximumFractionDigits: 2,
    });
}

function formatCount(val) {
    const num = Number(val || 0);
    return Math.round(num).toLocaleString('es-ES');
}

function normalizeCartesianSeries(cfg) {
    const raw = Array.isArray(cfg.series) ? cfg.series : [];
    if (raw.length > 0 && typeof raw[0] === 'object' && raw[0] !== null && Array.isArray(raw[0].data)) {
        return raw;
    }

    const defaultName = cfg.series_name || (cfg.value_unit === 'eur' ? 'Importe' : 'Total');
    return [{
        name: defaultName,
        data: raw.map((v) => Number(v || 0)),
    }];
}

function buildChartOptions(cfg) {
    const unit = cfg.value_unit || 'count';
    const isEuro = unit === 'eur';
    const valueFormatter = unit === 'eur'
        ? formatEuro
        : (unit === 'mb' ? formatMb : (unit === 'decimal' ? formatDecimal : formatCount));
    const axisFormatter = unit === 'eur'
        ? formatCompactEuro
        : (unit === 'mb' ? formatMb : (unit === 'decimal' ? formatDecimal : formatCount));

    if (cfg.type === 'donut') {
        const series = (cfg.series || []).map((v) => Number(v || 0));
        return {
            chart: {
                type: 'donut',
                height: 245,
                fontFamily: 'inherit',
                toolbar: { show: false },
            },
            labels: cfg.labels || [],
            series,
            colors: cfg.colors || ['#173e67', '#0f766e', '#d97706', '#2563eb', '#dc2626'],
            legend: {
                position: 'bottom',
                fontSize: '12px',
            },
            dataLabels: {
                enabled: true,
                formatter: (val) => `${Math.round(val)}%`,
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '62%',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total',
                                formatter: (w) => {
                                    const sum = w.globals.seriesTotals.reduce((a, b) => a + b, 0);
                                    return isEuro ? formatCompactEuro(sum) : formatCount(sum);
                                },
                            },
                        },
                    },
                },
            },
            tooltip: {
                y: {
                    formatter: (val) => valueFormatter(val),
                },
            },
        };
    }

    if (cfg.type === 'area') {
        return {
            chart: {
                type: 'area',
                height: 245,
                fontFamily: 'inherit',
                toolbar: { show: false },
            },
            series: normalizeCartesianSeries(cfg),
            xaxis: {
                categories: cfg.labels || [],
                labels: {
                    style: { fontSize: '11px', colors: '#64748b' },
                },
            },
            yaxis: {
                labels: {
                    style: { fontSize: '11px', colors: '#64748b' },
                    formatter: (val) => axisFormatter(val),
                },
            },
            colors: cfg.colors || ['#0f766e'],
            stroke: {
                curve: 'smooth',
                width: 2.5,
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.36,
                    opacityTo: 0.05,
                },
            },
            dataLabels: { enabled: false },
            grid: {
                borderColor: '#e2e8f0',
                strokeDashArray: 4,
            },
            tooltip: {
                y: {
                    formatter: (val) => valueFormatter(val),
                },
            },
        };
    }

    return {
        chart: {
            type: 'bar',
            height: 245,
            stacked: Boolean(cfg.stacked),
            fontFamily: 'inherit',
            toolbar: { show: false },
        },
        series: normalizeCartesianSeries(cfg),
        xaxis: {
            categories: cfg.labels || [],
            labels: {
                style: { fontSize: '11px', colors: '#64748b' },
            },
        },
        yaxis: {
            labels: {
                style: { fontSize: '11px', colors: '#64748b' },
                formatter: (val) => axisFormatter(val),
            },
        },
        colors: cfg.colors || ['#173e67'],
        plotOptions: {
            bar: {
                borderRadius: 6,
                columnWidth: '48%',
            },
        },
        dataLabels: { enabled: false },
        grid: {
            borderColor: '#e2e8f0',
            strokeDashArray: 4,
        },
        tooltip: {
            y: {
                formatter: (val) => valueFormatter(val),
            },
        },
    };
}

function hasChartData(cfg) {
    if (!cfg) return false;
    if (cfg.type === 'donut') {
        return Array.isArray(cfg.series) && cfg.series.some((v) => Number(v) > 0);
    }
    return Array.isArray(cfg.labels) && cfg.labels.length > 0 && Array.isArray(cfg.series) && cfg.series.length > 0;
}

document.addEventListener('DOMContentLoaded', () => {
    const section = document.getElementById('dash-charts-section');
    const payloadEl = document.getElementById('dash-charts-payload');
    if (!section || !payloadEl) return;

    let payload = {};
    try {
        payload = JSON.parse(payloadEl.textContent || '{}');
    } catch {
        payload = {};
    }

    let catalog = {};
    const catalogEl = document.getElementById('dash-charts-catalog');
    if (catalogEl) {
        try {
            catalog = JSON.parse(catalogEl.textContent || '{}');
        } catch {
            catalog = {};
        }
    }

    const charts = payload.charts || {};
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const prefEndpoint = section.dataset.prefEndpoint || '';
    const storeEndpoint = section.dataset.storeEndpoint || '';
    const deleteBase = section.dataset.deleteBase || '';

    const grid = document.getElementById('dash-charts-grid');
    const emptyState = document.getElementById('dash-charts-empty');
    const customizeBtn = document.getElementById('btn-customize-charts');
    const customizeMenu = document.getElementById('dash-charts-customize-menu');
    const toggleAllBtn = document.getElementById('btn-toggle-all-charts');
    const toggleAllLabel = document.getElementById('btn-toggle-all-charts-label');

    const instances = {};

    const mountChart = (chartId, cfg) => {
        const host = document.getElementById(`dash-chart-${chartId}`);
        if (!host || instances[chartId]) return;

        if (!hasChartData(cfg)) {
            host.innerHTML = '<div class="dash-chart-nodata">Sin datos registrados para esta gráfica en la sede actual.</div>';
            return;
        }

        const instance = new ApexCharts(host, buildChartOptions(cfg));
        instance.render();
        instances[chartId] = instance;
    };

    const getCheckboxes = () => Array.from(document.querySelectorAll('.js-dash-chart-toggle'));

    const getVisibleIds = () =>
        getCheckboxes()
            .filter((cb) => cb.checked)
            .map((cb) => cb.value);

    const syncVisibilityUi = () => {
        const showSection = section.dataset.showSection === '1';
        const visibleIds = getVisibleIds();

        if (grid) {
            grid.classList.toggle('d-none', !showSection || visibleIds.length === 0);
        }

        if (emptyState) {
            emptyState.classList.toggle('d-none', !showSection || visibleIds.length > 0);
        }

        if (toggleAllBtn && toggleAllLabel) {
            toggleAllBtn.setAttribute('aria-pressed', showSection ? 'true' : 'false');
            toggleAllLabel.textContent = showSection ? 'Ocultar gráficas' : 'Mostrar gráficas';
            const icon = toggleAllBtn.querySelector('i');
            if (icon) {
                icon.className = showSection ? 'fas fa-eye-slash' : 'fas fa-eye';
            }
        }

        Array.from(document.querySelectorAll('.dash-chart-card[data-chart-id]')).forEach((card) => {
            const id = card.dataset.chartId;
            const visible = showSection && visibleIds.includes(id);
            card.classList.toggle('d-none', !visible);
            if (visible && charts[id]) {
                mountChart(id, charts[id]);
            }
        });
    };

    const savePreferences = async () => {
        if (!prefEndpoint || !csrfToken) return;
        try {
            await fetch(prefEndpoint, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
                body: JSON.stringify({
                    show_section: section.dataset.showSection === '1',
                    visible_charts: getVisibleIds(),
                }),
            });
        } catch {
            // Ignoramos fallo puntual de red sin bloquear el UI
        }
    };

    if (customizeBtn && customizeMenu) {
        customizeBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            customizeMenu.classList.toggle('d-none');
        });

        document.addEventListener('click', (e) => {
            if (!customizeMenu.contains(e.target) && e.target !== customizeBtn) {
                customizeMenu.classList.add('d-none');
            }
        });
    }

    document.addEventListener('change', (e) => {
        if (!e.target.classList?.contains('js-dash-chart-toggle')) return;
        syncVisibilityUi();
        savePreferences();
    });

    if (toggleAllBtn) {
        toggleAllBtn.addEventListener('click', () => {
            const currentlyVisible = section.dataset.showSection === '1';
            section.dataset.showSection = currentlyVisible ? '0' : '1';
            syncVisibilityUi();
            savePreferences();
        });
    }

    // Borrado de gráficas personalizadas
    document.addEventListener('click', async (e) => {
        const btn = e.target.closest?.('.js-delete-custom-chart');
        if (!btn) return;
        const chartId = btn.dataset.chartId;
        if (!chartId || !deleteBase || !csrfToken) return;

        if (!window.confirm('¿Seguro que quieres eliminar esta gráfica personalizada?')) return;

        btn.disabled = true;
        try {
            const res = await fetch(`${deleteBase}/${encodeURIComponent(chartId)}`, {
                method: 'DELETE',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                },
            });
            if (!res.ok) throw new Error('Error al eliminar');

            if (instances[chartId]) {
                instances[chartId].destroy();
                delete instances[chartId];
            }
            delete charts[chartId];

            document.querySelector(`.dash-chart-card[data-chart-id="${chartId}"]`)?.remove();
            document.querySelector(`.dash-charts-menu__item[data-chart-menu-id="${chartId}"]`)?.remove();
            syncVisibilityUi();
        } catch {
            btn.disabled = false;
            window.alert('No se pudo eliminar la gráfica en este momento.');
        }
    });

    // Constructor modal de nueva gráfica
    const form = document.getElementById('form-custom-chart');
    const sourceSelect = document.getElementById('custom-chart-source');
    const metricSelect = document.getElementById('custom-chart-metric');
    const groupSelect = document.getElementById('custom-chart-group');
    const rangeWrap = document.getElementById('custom-chart-range-wrap');
    const limitWrap = document.getElementById('custom-chart-limit-wrap');
    const errorBox = document.getElementById('custom-chart-error');
    const saveBtn = document.getElementById('btn-save-custom-chart');

    const RANKED_GROUPS = new Set(['cliente', 'ot', 'clase', 'almacen', 'departamento', 'puesto', 'curso', 'familia', 'ubicacion', 'categoria', 'trabajador']);
    const TIMED_GROUPS = new Set(['month', 'estado_month', 'tipo_month', 'salud_month', 'movimientos_month', 'revision_medica_month']);

    const syncGroupDependentControls = () => {
        if (limitWrap && groupSelect) {
            limitWrap.classList.toggle('d-none', !RANKED_GROUPS.has(groupSelect.value));
        }
        if (rangeWrap && sourceSelect && groupSelect) {
            const srcCfg = catalog[sourceSelect.value];
            const showRange = Boolean(srcCfg?.supports_range) || TIMED_GROUPS.has(groupSelect.value);
            rangeWrap.classList.toggle('d-none', !showRange);
        }
    };

    const populateSourceOptions = () => {
        if (!sourceSelect || !metricSelect || !groupSelect) return;
        const srcCfg = catalog[sourceSelect.value];
        if (!srcCfg) return;

        metricSelect.innerHTML = Object.entries(srcCfg.metrics || {})
            .map(([k, label]) => `<option value="${k}">${label}</option>`)
            .join('');

        groupSelect.innerHTML = Object.entries(srcCfg.groups || {})
            .map(([k, label]) => `<option value="${k}">${label}</option>`)
            .join('');

        syncGroupDependentControls();
    };

    if (sourceSelect) {
        populateSourceOptions();
        sourceSelect.addEventListener('change', populateSourceOptions);
    }

    if (groupSelect) {
        groupSelect.addEventListener('change', syncGroupDependentControls);
    }

    const escapeHtml = (str) =>
        String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');

    const appendNewChartToDom = (chart) => {
        charts[chart.id] = chart;

        if (customizeMenu) {
            const label = document.createElement('label');
            label.className = 'dash-charts-menu__item';
            label.dataset.chartMenuId = chart.id;
            label.innerHTML = `
                <input type="checkbox" class="js-dash-chart-toggle" value="${escapeHtml(chart.id)}" checked>
                <span>${escapeHtml(chart.title)}</span>
            `;
            customizeMenu.appendChild(label);
        }

        if (grid) {
            const card = document.createElement('article');
            card.className = 'dash-chart-card';
            card.dataset.chartId = chart.id;
            card.innerHTML = `
                <div class="dash-chart-card__head">
                    <div>
                        <h3>${escapeHtml(chart.title)}</h3>
                        <p>${escapeHtml(chart.subtitle)}</p>
                    </div>
                    <button type="button" class="dash-chart-delete-btn js-delete-custom-chart" data-chart-id="${escapeHtml(chart.id)}" title="Eliminar gráfica personalizada" aria-label="Eliminar gráfica ${escapeHtml(chart.title)}">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
                <div id="dash-chart-${escapeHtml(chart.id)}" class="dash-chart-canvas"></div>
            `;
            grid.appendChild(card);
        }

        section.dataset.showSection = '1';
        syncVisibilityUi();
    };

    if (form) {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            if (!storeEndpoint || !csrfToken) return;

            if (errorBox) {
                errorBox.classList.add('d-none');
                errorBox.textContent = '';
            }
            if (saveBtn) saveBtn.disabled = true;

            const formData = new FormData(form);
            const body = {
                title: formData.get('title'),
                source: formData.get('source'),
                metric: formData.get('metric'),
                group: formData.get('group'),
                type: formData.get('type'),
                range: formData.get('range') || '6m',
                limit: Number(formData.get('limit') ?? 8),
            };

            try {
                const res = await fetch(storeEndpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                    },
                    body: JSON.stringify(body),
                });

                const json = await res.json();
                if (!res.ok || !json.chart) {
                    throw new Error(json.message || 'Revisa los datos de la gráfica.');
                }

                appendNewChartToDom(json.chart);
                form.reset();
                populateSourceOptions();

                if (window.jQuery) {
                    window.jQuery('#modalCustomChart').modal('hide');
                } else {
                    document.querySelector('#modalCustomChart [data-dismiss="modal"]')?.click();
                }
            } catch (err) {
                if (errorBox) {
                    errorBox.textContent = err.message || 'No se pudo crear la gráfica.';
                    errorBox.classList.remove('d-none');
                }
            } finally {
                if (saveBtn) saveBtn.disabled = false;
            }
        });
    }

    syncVisibilityUi();
});
