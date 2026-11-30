@extends('adminlte::page')

@section('title', 'Centro de Saneamiento')

@section('css')
<style>
    .orphans-shell {
        font-family: var(--crm-font, 'Manrope', 'Segoe UI', sans-serif);
        color: var(--crm-ink, #0f2237);
    }
    .orphans-head h1 {
        color: var(--crm-navy, #173e67);
        font-weight: 800;
        font-size: 1.55rem;
        letter-spacing: -0.02em;
        margin-bottom: 4px;
    }
    .orphans-head p {
        color: var(--crm-muted, #667085);
        font-size: 0.9rem;
        margin-bottom: 0;
    }
    .orphans-kpi {
        background: #ffffff;
        border: 1px solid var(--crm-line, #e2e8f0);
        border-left: 4px solid var(--crm-navy, #173e67);
        border-radius: var(--crm-radius, 14px);
        box-shadow: var(--crm-shadow, 0 12px 28px rgba(15, 23, 42, 0.05));
        padding: 12px 18px;
        min-width: 170px;
    }
    .orphans-kpi__label {
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--crm-muted, #667085);
    }
    .orphans-kpi__value {
        font-size: 1.4rem;
        font-weight: 800;
        color: var(--crm-navy, #173e67);
        line-height: 1.2;
    }
    .orphans-module-card {
        background: #ffffff;
        border: 1px solid var(--crm-line, #e2e8f0);
        border-radius: var(--crm-radius, 14px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.04);
        transition: border-color 0.16s ease, box-shadow 0.16s ease, transform 0.16s ease;
    }
    .orphans-module-card:hover {
        border-color: var(--crm-navy-light, #2f6b9c);
        transform: translateY(-1px);
    }
    .orphans-module-card.is-active {
        border-color: var(--crm-navy, #173e67);
        box-shadow: 0 0 0 2px rgba(23, 62, 103, 0.12);
    }
    .orphans-card {
        background: #ffffff;
        border: 1px solid var(--crm-line, #e2e8f0);
        border-radius: var(--crm-radius, 14px);
        box-shadow: var(--crm-shadow, 0 12px 28px rgba(15, 23, 42, 0.05));
        overflow: hidden;
    }
    .orphans-filters .form-control {
        border: 1px solid var(--crm-input-line, #dbe3ef);
        border-radius: var(--crm-radius-sm, 10px);
        min-height: 40px;
        font-size: 0.86rem;
        font-weight: 600;
        color: var(--crm-ink, #0f2237);
        background: #ffffff;
    }
    .orphans-filters .form-control:focus {
        outline: none;
        border-color: var(--crm-navy, #173e67);
        box-shadow: 0 0 0 3px rgba(23, 62, 103, 0.10);
    }
    .orphans-pill {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 999px;
        font-size: 0.75rem;
        font-weight: 700;
        line-height: 1.2;
    }
    .orphans-pill--navy {
        background: #eef3f8;
        color: #173e67;
        border: 1px solid #dbe3ef;
    }
    .orphans-pill--warn {
        background: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .orphans-pill--danger {
        background: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .orphans-pill--neutral {
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }
    .orphans-btn-danger-soft {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        background: #fef2f2;
        border: 1px solid #fecaca;
        color: #b91c1c;
        border-radius: var(--crm-radius-sm, 10px);
        padding: 9px 16px;
        font-size: 0.85rem;
        font-weight: 700;
        min-height: 40px;
        transition: all 0.16s ease;
    }
    .orphans-btn-danger-soft:hover {
        background: #fee2e2;
        color: #991b1b;
    }
    .orphans-table thead th {
        background: #f8fafc;
        border-top: 0;
        border-bottom: 1px solid var(--crm-line, #e2e8f0);
        color: var(--crm-muted, #667085);
        font-size: 0.74rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        padding: 12px 14px;
    }
    .orphans-table tbody td {
        vertical-align: middle;
        padding: 12px 14px;
        border-color: #eef2f6;
        font-size: 0.88rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid py-3 orphans-shell">
    @if(session('success') || session('warning'))
        <div class="alert alert-{{ session('warning') ? 'warning' : 'success' }}" style="border-radius:12px;">
            {{ session('success') ?? session('warning') }}
        </div>
    @endif

    <div class="d-flex flex-wrap justify-content-between align-items-start mb-4" style="gap:16px;">
        <div class="orphans-head">
            <h1>Centro de Saneamiento de Datos Huérfanos</h1>
            <p>Detecta registros sin sede asignada, con referencias a proyectos eliminados o con relaciones principales rotas.</p>
            <p class="small text-muted mt-1">
                <strong>Rescatar</strong> vincula el registro a una sede activa para devolverlo a la operativa; <strong>Eliminar</strong> lo borra definitivamente si no tiene dependencias.
            </p>
        </div>
        <div class="d-flex flex-wrap align-items-center" style="gap:12px;">
            <button type="button" class="crm-btn crm-btn--soft btn-sm js-start-erp-tour" data-tour="admin-orphans-index" title="Guía interactiva paso a paso">
                <i class="fas fa-question-circle"></i> ¿Cómo funciona?
            </button>
            <div class="orphans-kpi">
                <div class="orphans-kpi__label">Total detectados</div>
                <div class="orphans-kpi__value">{{ $totalHuerfanos }}</div>
            </div>
            <div class="orphans-kpi">
                <div class="orphans-kpi__label">Con sede sugerida</div>
                <div class="orphans-kpi__value">{{ $totalSugeridos }}</div>
            </div>
        </div>
    </div>

    <div class="row mb-2">
        @forelse($resumenModulos->filter(fn ($count) => $count > 0) as $modulo => $count)
            <div class="col-sm-6 col-md-4 col-lg-3 mb-3">
                <a class="card h-100 text-decoration-none orphans-module-card {{ $moduloFiltro === $modulo ? 'is-active' : '' }}"
                   href="{{ route('admin.orphans.index', ['modulo' => $modulo, 'area' => $areaFiltro, 'motivo' => $motivoFiltro, 'q' => $query]) }}">
                    <div class="card-body py-3 px-3">
                        <div class="text-muted small font-weight-bold mb-1">{{ $catalogoModelos[$modulo]['area'] ?? 'Sistema' }}</div>
                        <div class="font-weight-bold mb-2" style="color:#173e67; font-size:0.98rem;">{{ $catalogoModelos[$modulo]['label'] ?? $modulo }}</div>
                        <span class="orphans-pill orphans-pill--danger">{{ $count }} incidencia(s)</span>
                    </div>
                </a>
            </div>
        @empty
            <div class="col-12 mb-3">
                <div class="alert alert-success mb-0" style="border-radius:12px;">Sistema íntegro: 0 registros huérfanos detectados.</div>
            </div>
        @endforelse
    </div>

    <div class="orphans-card">
        <div class="card-header bg-white py-3" style="border-bottom:1px solid #e2e8f0;">
            <form method="GET" action="{{ route('admin.orphans.index') }}" class="form-row align-items-end orphans-filters">
                <div class="col-md-2 mb-2 mb-md-0">
                    <label for="area" class="small font-weight-bold text-uppercase text-muted">Área</label>
                    <select class="form-control" id="area" name="area">
                        <option value="all">Todas</option>
                        @foreach($areas as $area)
                            @if(($resumenAreas[$area] ?? 0) > 0)
                                <option value="{{ $area }}" @selected($areaFiltro === $area)>{{ $area }} ({{ $resumenAreas[$area] }})</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 mb-2 mb-md-0">
                    <label for="modulo" class="small font-weight-bold text-uppercase text-muted">Módulo</label>
                    <select class="form-control" id="modulo" name="modulo">
                        <option value="all">Todos</option>
                        @foreach($catalogoModelos as $modulo => $definition)
                            @if(($resumenModulos[$modulo] ?? 0) > 0)
                                <option value="{{ $modulo }}" @selected($moduloFiltro === $modulo)>{{ $definition['label'] ?? $modulo }} ({{ $resumenModulos[$modulo] }})</option>
                            @endif
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 mb-2 mb-md-0">
                    <label for="motivo" class="small font-weight-bold text-uppercase text-muted">Motivo</label>
                    <select class="form-control" id="motivo" name="motivo">
                        <option value="all">Todos</option>
                        <option value="sin_sede" @selected($motivoFiltro === 'sin_sede')>Sin sede asignada ({{ $resumenMotivos['sin_sede'] ?? 0 }})</option>
                        <option value="proyecto_inexistente" @selected($motivoFiltro === 'proyecto_inexistente')>Proyecto inexistente ({{ $resumenMotivos['proyecto_inexistente'] ?? 0 }})</option>
                        <option value="relacion_rota" @selected($motivoFiltro === 'relacion_rota')>Relación rota ({{ $resumenMotivos['relacion_rota'] ?? 0 }})</option>
                    </select>
                </div>
                <div class="col-md-3 mb-2 mb-md-0">
                    <label for="q" class="small font-weight-bold text-uppercase text-muted">Buscar</label>
                    <input class="form-control" id="q" name="q" value="{{ $query }}" placeholder="Referencia, cliente, sede o ID">
                </div>
                <div class="col-md-2 d-flex" style="gap:8px;">
                    <button class="crm-btn crm-btn--primary" type="submit" style="min-height:40px;"><i class="fas fa-search"></i> Filtrar</button>
                    <a href="{{ route('admin.orphans.index') }}" class="crm-btn crm-btn--soft" style="min-height:40px;" title="Limpiar filtros"><i class="fas fa-eraser"></i></a>
                </div>
            </form>
        </div>

        <form method="POST" id="bulk-form">
            @csrf
            <div class="card-body border-bottom d-flex flex-wrap align-items-end orphans-filters" style="gap:12px; background:#f8fafc;">
                <div>
                    <label for="proyecto_id" class="small font-weight-bold text-uppercase text-muted">Sede / Proyecto destino</label>
                    <select class="form-control" id="proyecto_id" name="proyecto_id" form="assign-form" required>
                        @foreach($proyectos as $proyecto)
                            <option value="{{ $proyecto->id }}" @selected((int) $proyectoActivoId === (int) $proyecto->id)>{{ $proyecto->nombre }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="crm-btn crm-btn--primary" type="submit" form="assign-form" style="min-height:40px;">
                    <i class="fas fa-link"></i> Asignar seleccionados a esta sede
                </button>
                <button class="orphans-btn-danger-soft" type="submit" form="destroy-form" onclick="return confirm('¿Eliminar los registros seleccionados? Esta acción no se puede deshacer.')">
                    <i class="fas fa-trash-alt"></i> Eliminar seleccionados
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('admin.orphans.assign') }}" id="assign-form">@csrf</form>
        <form method="POST" action="{{ route('admin.orphans.assign') }}" id="single-assign-form">
            @csrf
            <input type="hidden" name="proyecto_id" id="single-assign-proyecto">
            <input type="hidden" name="items[]" id="single-assign-item">
        </form>
        <form method="POST" action="{{ route('admin.orphans.destroy') }}" id="destroy-form">
            @csrf
            @method('DELETE')
        </form>

        <div class="table-responsive">
            <table class="table table-hover mb-0 orphans-table">
                <thead>
                    <tr>
                        <th><input type="checkbox" id="check-all"></th>
                        <th>Área / Módulo</th>
                        <th>ID</th>
                        <th>Referencia y contexto</th>
                        <th>Motivo</th>
                        <th>Sede sugerida</th>
                        <th>Fecha creación</th>
                        <th class="text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($registros as $item)
                        <tr>
                            <td><input class="item-check" type="checkbox" name="items[]" value="{{ $item->model_key }}:{{ $item->id }}"></td>
                            <td>
                                <div class="small text-muted font-weight-bold mb-1">{{ $item->area }}</div>
                                <span class="orphans-pill orphans-pill--navy">{{ $item->label }}</span>
                            </td>
                            <td><span class="text-muted font-weight-bold">#{{ $item->id }}</span></td>
                            <td>
                                <div class="font-weight-bold" style="color:#0f2237;">{{ $item->reference }}</div>
                                @if(!empty($item->context))
                                    <div class="small text-muted">{{ $item->context }}</div>
                                @endif
                            </td>
                            <td>
                                @if($item->reason_code === 'sin_sede')
                                    <span class="orphans-pill orphans-pill--warn">{{ $item->reason }}</span>
                                @elseif($item->reason_code === 'proyecto_inexistente')
                                    <span class="orphans-pill orphans-pill--danger">{{ $item->reason }}</span>
                                @else
                                    <span class="orphans-pill orphans-pill--neutral">{{ $item->reason }}</span>
                                @endif
                            </td>
                            <td>
                                @if($item->suggested_proyecto_id)
                                    <div class="font-weight-bold small" style="color:#173e67;">{{ $item->suggested_proyecto_nombre }}</div>
                                    <div class="small text-muted">{{ $item->suggestion_source }}</div>
                                @else
                                    <span class="text-muted small">Sin sugerencia</span>
                                @endif
                            </td>
                            <td class="text-muted small">{{ $item->created_at?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td class="text-right text-nowrap">
                                <button type="button"
                                        class="crm-btn crm-btn--soft btn-sm js-inspect-orphan"
                                        style="padding:6px 11px; font-size:0.78rem;"
                                        data-item="{{ $item->model_key }}:{{ $item->id }}"
                                        title="Inspeccionar registro y dependencias">
                                    <i class="fas fa-eye"></i> Detalle
                                </button>
                                @if($item->can_assign_project && $item->suggested_proyecto_id)
                                    <button type="button"
                                            class="crm-btn crm-btn--primary btn-sm js-single-rescue"
                                            style="padding:6px 11px; font-size:0.78rem;"
                                            data-item="{{ $item->model_key }}:{{ $item->id }}"
                                            data-proyecto="{{ $item->suggested_proyecto_id }}"
                                            title="Aplicar sede sugerida: {{ $item->suggested_proyecto_nombre }}">
                                        Aplicar sugerida
                                    </button>
                                @elseif($item->can_assign_project)
                                    <button type="button"
                                            class="crm-btn crm-btn--primary btn-sm js-single-rescue"
                                            style="padding:6px 11px; font-size:0.78rem;"
                                            data-item="{{ $item->model_key }}:{{ $item->id }}">
                                        Rescatar
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">No hay registros huérfanos para este filtro.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer bg-white" style="border-top:1px solid #e2e8f0;">{{ $registros->links() }}</div>
    </div>
</div>

<div class="modal fade" id="orphan-detail-modal" tabindex="-1" role="dialog" aria-labelledby="orphan-detail-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
        <div class="modal-content">
            <div class="modal-header bg-white" style="border-bottom:1px solid #e2e8f0;">
                <h5 class="modal-title font-weight-bold" id="orphan-detail-title" style="color:#173e67;">Detalle del registro huérfano</h5>
                <button type="button" class="crm-btn crm-btn--soft btn-sm js-start-erp-tour" data-tour="modal-orphan-detail" title="Guía interactiva paso a paso">
                    <i class="fas fa-question-circle"></i> ¿Cómo funciona?
                </button>
                <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body" id="orphan-detail-body">
                <div class="text-center py-4 text-muted">Cargando información del registro...</div>
            </div>
            <div class="modal-footer bg-white justify-content-between" style="border-top:1px solid #e2e8f0;">
                <div id="orphan-detail-suggestion-actions"></div>
                <button type="button" class="crm-btn crm-btn--soft" data-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('js')
@vite(['resources/js/ayuda-tours.js'])
<script>
document.getElementById('check-all')?.addEventListener('change', function () {
    document.querySelectorAll('.item-check').forEach((checkbox) => checkbox.checked = this.checked);
});

document.querySelectorAll('.js-single-rescue').forEach((btn) => btn.addEventListener('click', function () {
    const proyectoSelect = document.getElementById('proyecto_id');
    const singleForm = document.getElementById('single-assign-form');
    if (!singleForm) return;
    const targetProyecto = this.dataset.proyecto || (proyectoSelect ? proyectoSelect.value : '');
    if (!targetProyecto) return;
    document.getElementById('single-assign-proyecto').value = targetProyecto;
    document.getElementById('single-assign-item').value = this.dataset.item;
    singleForm.submit();
}));

document.querySelectorAll('#assign-form, #destroy-form').forEach((form) => form.addEventListener('submit', function () {
    this.querySelectorAll('input[type="checkbox"].item-check').forEach((oldCopy) => oldCopy.remove());
    document.querySelectorAll('.item-check:checked').forEach((checkbox) => {
        if (checkbox.form !== this) {
            const copy = checkbox.cloneNode(true);
            copy.classList.remove('item-check');
            copy.style.display = 'none';
            copy.setAttribute('form', this.id);
            this.appendChild(copy);
        }
    });
}));

const detailUrl = @json(route('admin.orphans.detail'));
const escapeHtml = (str) => String(str ?? '')
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#039;');

document.querySelectorAll('.js-inspect-orphan').forEach((btn) => btn.addEventListener('click', async function () {
    const item = this.dataset.item;
    const body = document.getElementById('orphan-detail-body');
    const actions = document.getElementById('orphan-detail-suggestion-actions');
    const title = document.getElementById('orphan-detail-title');

    title.textContent = 'Inspeccionando ' + item + '...';
    body.innerHTML = '<div class="text-center py-4 text-muted"><i class="fas fa-spinner fa-spin mr-2"></i>Cargando información y dependencias...</div>';
    actions.innerHTML = '';
    $('#orphan-detail-modal').modal('show');

    try {
        const res = await fetch(detailUrl + '?item=' + encodeURIComponent(item), {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        });
        if (!res.ok) throw new Error('Error al consultar el detalle');
        const data = await res.json();

        title.textContent = `${data.label} #${data.id} — ${data.reference}`;

        let depsHtml = '<div class="alert alert-success py-2 small mb-3">Sin dependencias referenciales detectadas: se puede eliminar si no es necesario.</div>';
        if (data.has_dependencies) {
            const itemsList = data.dependencies
                .map((d) => `<li><code>${escapeHtml(d.table)}.${escapeHtml(d.column)}</code>: <strong>${d.count}</strong> registro(s)</li>`)
                .join('');
            depsHtml = `<div class="alert alert-warning py-2 small mb-3"><strong>Atención — Tiene dependencias activas:</strong><ul class="mb-0 pl-3 mt-1">${itemsList}</ul></div>`;
        }

        let suggestionHtml = '';
        if (data.suggested_proyecto_id) {
            suggestionHtml = `<div class="alert alert-info py-2 small mb-3"><strong>Sede sugerida:</strong> ${escapeHtml(data.suggested_proyecto_nombre)} (${escapeHtml(data.suggestion_source)})</div>`;
            actions.innerHTML = `<button type="button" class="crm-btn crm-btn--primary" id="modal-apply-suggestion">Rescatar en ${escapeHtml(data.suggested_proyecto_nombre)}</button>`;
            document.getElementById('modal-apply-suggestion').addEventListener('click', () => {
                document.getElementById('single-assign-proyecto').value = data.suggested_proyecto_id;
                document.getElementById('single-assign-item').value = item;
                document.getElementById('single-assign-form').submit();
            });
        }

        const rowsHtml = (data.attributes || [])
            .map((attr) => `<tr><th class="text-muted small" style="width:32%;"><code>${escapeHtml(attr.field)}</code></th><td class="small" style="word-break:break-word;">${escapeHtml(attr.value)}</td></tr>`)
            .join('');

        body.innerHTML = `
            <div class="mb-3 small text-muted">
                <strong>Área:</strong> ${escapeHtml(data.area)} &middot;
                <strong>Creado:</strong> ${escapeHtml(data.created_at)} &middot;
                <strong>Actualizado:</strong> ${escapeHtml(data.updated_at)}
            </div>
            ${data.context ? `<p class="mb-3 font-weight-bold text-dark">${escapeHtml(data.context)}</p>` : ''}
            ${suggestionHtml}
            ${depsHtml}
            <h6 class="font-weight-bold text-uppercase text-muted small mb-2">Atributos del registro</h6>
            <div class="table-responsive" style="max-height:320px;">
                <table class="table table-sm table-bordered mb-0">
                    <tbody>${rowsHtml}</tbody>
                </table>
            </div>
        `;
    } catch (err) {
        body.innerHTML = '<div class="alert alert-danger mb-0">No se pudo cargar el detalle del registro.</div>';
    }
}));
</script>
@endsection
