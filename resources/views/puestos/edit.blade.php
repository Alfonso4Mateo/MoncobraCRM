@extends('adminlte::page')

@section('title', 'Matriz de Formación y EPIs - ' . $puesto->nombre)

@section('css')
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        .puesto-edit-shell { font-family: 'Manrope', sans-serif; padding: 14px; }

        .header-panel {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 20px 24px;
            margin-bottom: 18px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.04);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 16px;
        }
        .header-kicker {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.72rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            margin-bottom: 6px;
        }
        .header-badge-id {
            background: #e0f2fe;
            color: #0369a1;
            padding: 2px 8px;
            border-radius: 6px;
            font-weight: 800;
            font-size: 0.7rem;
        }
        .header-badge-norma {
            background: #f1f5f9;
            color: #475569;
            padding: 2px 8px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 0.7rem;
        }
        .header-title-input {
            font-size: 1.65rem;
            font-weight: 800;
            color: #0f2942;
            border: 1px solid transparent;
            background: transparent;
            padding: 2px 8px;
            margin-left: -8px;
            border-radius: 8px;
            transition: all 0.2s;
            min-width: 260px;
        }
        .header-title-input:hover,
        .header-title-input:focus {
            border-color: #cbd5e1;
            background: #f8fafc;
            outline: none;
        }

        .header-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
        .btn-top-action {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 15px;
            border-radius: 10px;
            font-size: 0.82rem;
            font-weight: 800;
            text-decoration: none !important;
            border: 1px solid transparent;
            transition: all 0.18s ease;
        }
        .btn-top-action--ghost {
            background: #f8fafc;
            border-color: #dbe3ef;
            color: #334155 !important;
        }
        .btn-top-action--ghost:hover { background: #eef2f7; }
        .btn-top-action--csv {
            background: #eef6ff;
            border-color: #bfdbfe;
            color: #1d4ed8 !important;
        }
        .btn-top-action--csv:hover { background: #dbeafe; }

        .macro-container {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 22px 24px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.04);
        }
        .section-tabs-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            border-bottom: 2px solid #f1f5f9;
            margin-bottom: 22px;
        }
        .section-tabs { display: flex; gap: 8px; }
        .tab-btn {
            background: none;
            border: none;
            cursor: pointer;
            padding: 12px 18px;
            font-weight: 800;
            font-size: 0.9rem;
            color: #64748b;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.15s ease;
        }
        .tab-btn:hover { color: #0f2942; }
        .tab-btn.is-active { color: #0f2942; border-bottom-color: #0f2942; }
        .tab-btn .tab-count {
            background: #eef2f7;
            color: #64748b;
            font-size: 0.72rem;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 999px;
        }
        .tab-btn.is-active .tab-count { background: #0f2942; color: #fff; }
        .tab-panel { display: none; }
        .tab-panel.is-active { display: block; }

        .tab-subhead {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 14px;
            margin-bottom: 18px;
        }
        .tab-subhead h4 { font-weight: 800; color: #0f2942; margin: 0 0 4px 0; font-size: 1.15rem; }
        .tab-subhead p { color: #64748b; margin: 0; font-size: 0.86rem; }
        .tab-search-input {
            border: 1px solid #dbe3ef;
            background: #f8fafc;
            border-radius: 10px;
            padding: 8px 14px;
            font-size: 0.85rem;
            min-width: 250px;
            color: #1e293b;
        }
        .tab-search-input:focus {
            background: #fff;
            border-color: #0284c7;
            outline: none;
        }

        .category-group { margin-bottom: 20px; }
        .category-title {
            font-size: 0.8rem;
            font-weight: 800;
            color: #475569;
            margin-bottom: 10px;
            padding-bottom: 8px;
            border-bottom: 2px solid #f1f5f9;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .course-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 14px;
            border: 1px solid #edf2f7;
            border-radius: 10px;
            margin-bottom: 8px;
            background: #f8fafc;
            transition: all 0.2s;
            gap: 10px;
        }
        .course-item:hover { border-color: #cbd5e1; background: #fff; }
        .course-item.is-checked { background: #f0f9ff; border-color: #bae6fd; }
        .course-name { font-weight: 700; color: #1e293b; font-size: 0.88rem; line-height: 1.3; }

        .course-toggle { position: relative; width: 46px; height: 24px; display: inline-block; margin: 0; flex-shrink: 0; }
        .course-toggle input { opacity: 0; width: 0; height: 0; }
        .course-toggle__track { position: absolute; inset: 0; background: #cbd5e1; border-radius: 999px; transition: all .18s ease; cursor: pointer; }
        .course-toggle__thumb { position: absolute; top: 3px; left: 3px; width: 18px; height: 18px; background: #fff; border-radius: 50%; box-shadow: 0 2px 6px rgba(15, 23, 42, .16); transition: all .18s ease; }
        .course-toggle input:checked + .course-toggle__track { background: #0f2942; }
        .course-toggle input:checked + .course-toggle__track .course-toggle__thumb { transform: translateX(22px); }

        .epi-banner-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            padding: 12px 16px;
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            margin-bottom: 16px;
        }
        .epi-banner-meta {
            display: flex;
            align-items: center;
            gap: 16px;
            font-size: 0.8rem;
            font-weight: 700;
            color: #475569;
        }
        .btn-pdf-epi {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 16px;
            border-radius: 10px;
            background: linear-gradient(135deg, #dc2626, #b91c1c);
            color: #fff !important;
            font-size: 0.82rem;
            font-weight: 800;
            text-decoration: none !important;
            box-shadow: 0 6px 14px rgba(220, 38, 38, 0.22);
            transition: transform 0.15s ease, opacity 0.15s ease;
            border: none;
            cursor: pointer;
        }
        .btn-pdf-epi:hover { transform: translateY(-1px); opacity: 0.95; }

        .epi-item-title-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }
        .epi-item-name {
            font-weight: 800;
            color: #0f2942;
            font-size: 0.9rem;
            text-transform: uppercase;
        }
        .epi-norma-pill {
            background: #e2e8f0;
            color: #334155;
            font-size: 0.68rem;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 6px;
            letter-spacing: 0.03em;
        }
        .epi-inv-pill {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            color: #166534;
            font-size: 0.68rem;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 6px;
            letter-spacing: 0.02em;
        }
        .puesto-assign-item__desc {
            font-size: 0.78rem;
            color: #64748b;
            margin-top: 3px;
            display: block;
        }

        .qty-stepper {
            display: inline-flex;
            align-items: center;
            background: #fff;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            overflow: hidden;
            height: 34px;
        }
        .qty-step-btn {
            width: 30px;
            height: 100%;
            border: none;
            background: #f8fafc;
            color: #334155;
            font-weight: 800;
            font-size: 0.9rem;
            cursor: pointer;
            transition: background 0.15s;
        }
        .qty-step-btn:hover { background: #e2e8f0; }
        .qty-input {
            width: 46px;
            height: 100%;
            border: none;
            border-left: 1px solid #e2e8f0;
            border-right: 1px solid #e2e8f0;
            text-align: center;
            font-weight: 800;
            font-size: 0.88rem;
            color: #0f2942;
            -moz-appearance: textfield;
        }
        .qty-input::-webkit-outer-spin-button,
        .qty-input::-webkit-inner-spin-button { -webkit-appearance: none; margin: 0; }

        .btn-save {
            background: #0f2942;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 11px 24px;
            font-weight: 800;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            box-shadow: 0 8px 16px rgba(15, 41, 66, 0.16);
            transition: all 0.18s;
        }
        .btn-save:hover { background: #173e67; color: white; transform: translateY(-1px); }

        .epi-kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
            margin-top: 20px;
        }
        .epi-kpi-card {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px 18px;
        }
        .epi-kpi-card__label {
            font-size: 0.68rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.07em;
            color: #64748b;
            margin-bottom: 6px;
        }
        .epi-kpi-card__value {
            font-size: 1.35rem;
            font-weight: 800;
            color: #0f2942;
        }
        .epi-kpi-card__sub {
            font-size: 0.76rem;
            color: #64748b;
            margin-top: 4px;
        }

        .epis-empty { padding: 34px; text-align: center; border: 2px dashed #cbd5e1; border-radius: 12px; color: #64748b; }

        /* PANEL PARTIDO (OPCIÓN B) */
        .epi-builder-grid {
            display: grid;
            grid-template-columns: 1fr 1.15fr;
            gap: 20px;
            align-items: start;
        }
        .epi-builder-col {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 16px;
            display: flex;
            flex-direction: column;
            height: 580px;
        }
        .epi-builder-col--assigned {
            background: #fff;
            border: 2px solid #0f2942;
            box-shadow: 0 10px 25px rgba(15, 41, 66, 0.05);
        }
        .epi-builder-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
            padding-bottom: 12px;
            margin-bottom: 12px;
            border-bottom: 1px solid #e2e8f0;
        }
        .epi-builder-head h5 {
            margin: 0;
            font-size: 0.95rem;
            font-weight: 800;
            color: #0f2942;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .epi-builder-filters {
            display: grid;
            grid-template-columns: 1fr 180px;
            gap: 8px;
            margin-bottom: 12px;
        }
        .epi-builder-filters input,
        .epi-builder-filters select {
            border: 1px solid #cbd5e1;
            border-radius: 9px;
            padding: 7px 11px;
            font-size: 0.82rem;
            font-weight: 600;
            background: #fff;
            color: #1e293b;
        }
        .epi-builder-scroll {
            flex: 1;
            overflow-y: auto;
            padding-right: 4px;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .epi-catalog-item,
        .epi-assigned-item {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            padding: 11px 14px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            transition: all 0.15s ease;
        }
        .epi-catalog-item:hover {
            border-color: #0284c7;
            box-shadow: 0 4px 10px rgba(2, 132, 199, 0.06);
        }
        .epi-assigned-item {
            background: #f8fbff;
            border-color: #bae6fd;
        }
        .btn-epi-add {
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.78rem;
            font-weight: 800;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
            transition: all 0.15s;
        }
        .btn-epi-add:hover {
            background: #0284c7;
            color: #fff;
            border-color: #0284c7;
        }
        .btn-epi-remove {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: 1px solid #fecaca;
            background: #fef2f2;
            color: #dc2626;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.15s;
        }
        .btn-epi-remove:hover {
            background: #dc2626;
            color: #fff;
        }
        .epi-column-empty {
            margin: auto;
            text-align: center;
            color: #94a3b8;
            padding: 24px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        @media (max-width: 992px) {
            .epi-builder-grid { grid-template-columns: 1fr; }
            .epi-builder-col { height: 420px; }
            .epi-builder-filters { grid-template-columns: 1fr; }
        }
        @media (max-width: 900px) {
            .epi-kpi-grid { grid-template-columns: 1fr; }
            .section-tabs { overflow-x: auto; }
        }
    </style>
@endsection

@section('content')
    <section class="puesto-edit-shell">
        @if (session('success'))
            <div class="alert alert-success" style="border-radius: 12px; font-weight: 700;">
                <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" style="border-radius: 12px; font-weight: 600;">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="header-panel">
            <div>
                <div class="header-kicker">
                    <span>CONFIGURANDO MATRIZ PARA:</span>
                    <span class="header-badge-id">ID PUESTO: PRF-{{ str_pad((string) $puesto->id, 3, '0', STR_PAD_LEFT) }}</span>
                    <span class="header-badge-norma">ISO 45001 • RD 773/1997</span>
                </div>

                <form action="{{ route('puestos.update', $puesto->id) }}" method="POST" class="d-flex align-items-center" style="gap: 8px;">
                    @csrf
                    @method('PUT')
                    <input type="text" name="nombre" value="{{ $puesto->nombre }}" class="header-title-input" required title="Haz clic para renombrar el puesto">
                    <button type="submit" class="btn btn-sm btn-outline-secondary" style="border-radius: 8px; font-weight: 700;" title="Guardar nuevo nombre">
                        <i class="fas fa-save"></i>
                    </button>
                </form>
            </div>

            <div class="header-actions">
                <button type="button" class="btn-top-action btn-top-action--ghost js-start-erp-tour" data-tour="puestos-edit" title="Guía interactiva paso a paso">
                    <i class="fas fa-question-circle"></i> ¿Cómo funciona?
                </button>
                <a href="{{ route('puestos.index') }}" class="btn-top-action btn-top-action--ghost">
                    <i class="fas fa-arrow-left"></i> Volver al Catálogo
                </a>

                <a href="{{ route('puestos.auditoria', $puesto->id) }}" class="btn-top-action btn-top-action--ghost">
                    <i class="fas fa-chart-bar"></i> Ver Auditoría
                </a>

                @canany(['cursos.export', 'cursos.normas', 'cursos.view'])
                    <a href="{{ route('puestos.auditoria.export', $puesto->id) }}" class="btn-top-action btn-top-action--csv">
                        <i class="fas fa-file-excel"></i> Descargar Auditoría CSV
                    </a>
                @endcanany
            </div>
        </div>

        <div class="macro-container">

            <div class="section-tabs-bar">
                <div class="section-tabs" id="puesto-tabs">
                    <button type="button" class="tab-btn" data-tab="cursos">
                        <i class="fas fa-graduation-cap"></i> CURSOS OBLIGATORIOS
                        <span class="tab-count" id="badge-count-cursos">{{ count($cursosAsignados) }}</span>
                    </button>
                    <button type="button" class="tab-btn" data-tab="epis">
                        <i class="fas fa-hard-hat"></i> DOTACIÓN DE EPIS
                        <span class="tab-count" id="badge-count-epis">{{ count($episAsignados) }}</span>
                    </button>
                </div>

                <div style="font-size: 0.78rem; color: #64748b; font-weight: 700;">
                    <i class="fas fa-shield-alt text-primary mr-1"></i> Norma Oficial SST-0840-002-1-2 Rev. 4
                </div>
            </div>

            <!-- PESTAÑA 1: CURSOS OBLIGATORIOS -->
            <div class="tab-panel" data-panel="cursos">
                <div class="tab-subhead">
                    <div>
                        <h4>Asignación de Cursos Obligatorios</h4>
                        <p>Activa los cursos que el sistema deberá exigir e inyectar automáticamente a cualquier trabajador que ocupe este puesto.</p>
                    </div>
                    <input type="search" id="search-cursos-input" class="tab-search-input" placeholder="Filtrar curso por nombre..." autocomplete="off">
                </div>

                <form action="{{ route('puestos.sync-cursos', $puesto->id) }}" method="POST">
                    @csrf

                    <div class="row" id="cursos-categories-grid">
                        @forelse ($cursosPorCategoria as $categoria => $cursos)
                            <div class="col-md-6 col-lg-4 js-curso-cat-col">
                                <div class="category-group">
                                    <div class="category-title">
                                        <span>{{ $categoria }}</span>
                                        <span class="badge badge-light">{{ $cursos->count() }} módulos</span>
                                    </div>

                                    @foreach ($cursos as $curso)
                                        @php
                                            $cursoActivo = in_array($curso->id, $cursosAsignados);
                                        @endphp
                                        <div class="course-item js-curso-row {{ $cursoActivo ? 'is-checked' : '' }}" data-name="{{ mb_strtolower($curso->nombre) }}">
                                            <span class="course-name">{{ $curso->nombre }}</span>

                                            <label class="course-toggle" title="Marcar como obligatorio">
                                                <input type="checkbox" name="cursos[]" value="{{ $curso->id }}" class="js-curso-checkbox" @checked($cursoActivo)>
                                                <span class="course-toggle__track"><span class="course-toggle__thumb"></span></span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @empty
                            <div class="col-12">
                                <div class="epis-empty">
                                    <i class="fas fa-graduation-cap fa-2x mb-2 text-muted"></i>
                                    <p class="mb-0">No hay cursos registrados en el catálogo de esta sede.</p>
                                </div>
                            </div>
                        @endforelse
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
                        <span class="text-muted small font-weight-bold">
                            <i class="fas fa-info-circle mr-1"></i> Al guardar, los cursos activos se asignarán automáticamente a los trabajadores con este perfil.
                        </span>
                        <button type="submit" class="btn-save">
                            <i class="fas fa-save"></i> Guardar Matriz de Cursos
                        </button>
                    </div>
                </form>
            </div>

            <!-- PESTAÑA 2: DOTACIÓN DE EPIS -->
            <div class="tab-panel" data-panel="epis">
                <div class="tab-subhead">
                    <div>
                        <h4>Dotación de EPIs Obligatorios <span class="header-badge-norma ml-1">RD 773/1997</span></h4>
                        <p>Añade desde el catálogo izquierdo los Equipos de Protección Individual requeridos para este perfil y ajusta sus unidades.</p>
                    </div>
                </div>

                <div class="epi-banner-actions">
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        @canany(['cursos.view', 'cursos.normas', 'cursos.export', 'personal.export'])
                            <button type="button" class="btn-pdf-epi" data-toggle="modal" data-target="#modal-config-pdf">
                                <i class="fas fa-sliders-h"></i> Parametrizar y Sacar Documento EPIs
                            </button>
                        @endcanany
                    </div>

                    <div class="epi-banner-meta">
                        <span><i class="fas fa-check-circle text-success mr-1"></i> Formato Oficial SST-0840-002-1-2</span>
                        <span><i class="fas fa-layer-group text-primary mr-1"></i> <strong id="epi-prescritos-text">{{ count($episAsignados) }}</strong> de {{ $episDisponibles->count() }} ítems prescritos</span>
                    </div>
                </div>

                <form action="{{ route('puestos.sync-epis', $puesto->id) }}" method="POST" id="form-sync-epis">
                    @csrf

                    @if ($episDisponibles->isEmpty())
                        @if(isset($episInactivosAsignados) && $episInactivosAsignados->isNotEmpty())
                            <div class="d-flex flex-column mb-3" style="gap: 8px;">
                                @foreach($episInactivosAsignados as $epiBaja)
                                    <div class="epi-assigned-item js-inactive-epi-item"
                                        id="inactive-epi-{{ $epiBaja->id }}"
                                        style="background: #fffbeb; border: 1px dashed #f59e0b;">
                                        <input type="hidden" name="epis_inactivos_mantener[]" value="{{ $epiBaja->id }}" id="keep-inactive-{{ $epiBaja->id }}">

                                        <div style="min-width: 0; flex: 1;">
                                            <div class="epi-item-title-row">
                                                <span class="epi-item-name" style="color: #92400e; text-decoration: line-through;">{{ $epiBaja->nombre }}</span>
                                                <span class="badge badge-warning" style="font-size: 0.68rem; font-weight: 800; background: #fef3c7; color: #b45309; border: 1px solid #fcd34d;">
                                                    <i class="fas fa-exclamation-triangle mr-1"></i> DADO DE BAJA (NO CUENTA EN PERFIL)
                                                </span>
                                            </div>
                                            <span class="puesto-assign-item__desc" style="color: #b45309; font-weight: 600;">
                                                Equipo retirado/no homologado ({{ (int) ($epiBaja->pivot->cantidad ?? 1) }} uds.). Elimínalo de la lista y guarda para limpiar el perfil.
                                            </span>
                                        </div>

                                        <button type="button"
                                                class="btn-epi-remove js-btn-remove-inactive-epi"
                                                data-epi-id="{{ $epiBaja->id }}"
                                                title="Retirar definitivamente este EPI obsoleto del puesto">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>
                            <div class="mt-3 pt-3 border-top d-flex justify-content-end">
                                <button type="submit" class="btn-save">
                                    <i class="fas fa-save"></i> Guardar Dotación de EPIs
                                </button>
                            </div>
                        @else
                            <div class="epis-empty">
                                <i class="fas fa-hard-hat fa-2x mb-2 text-muted"></i>
                                <p class="mb-1">Todavía no hay EPIs activos en el catálogo.</p>
                                <a href="{{ route('epis.index') }}" style="font-weight: 800; color: #0369a1;">
                                    Ir a Gestionar Catálogo de EPIs <i class="fas fa-arrow-right ml-1"></i>
                                </a>
                            </div>
                        @endif
                    @else
                        @php
                            $categoriasEpi = $episDisponibles->pluck('categoria')->filter()->unique()->sort()->values();
                        @endphp

                        <div class="epi-builder-grid">
                            <!-- COLUMNA IZQUIERDA: CATÁLOGO DISPONIBLE -->
                            <div class="epi-builder-col">
                                <div class="epi-builder-head">
                                    <h5><i class="fas fa-boxes text-secondary"></i> Catálogo Disponible</h5>
                                    <span class="badge badge-secondary" id="count-catalog-available">0 disponibles</span>
                                </div>

                                <div class="epi-builder-filters">
                                    <input type="search" id="search-epis-input" placeholder="Buscar EPI, SKU o norma..." autocomplete="off">
                                    <select id="filter-epis-category">
                                        <option value="all">Todas las categorías</option>
                                        @foreach ($categoriasEpi as $cat)
                                            <option value="{{ mb_strtolower($cat) }}">{{ $cat }}</option>
                                        @endforeach
                                        <option value="sin categoría">Sin categoría</option>
                                    </select>
                                </div>

                                <div class="epi-builder-scroll" id="epi-available-list">

                                    {{-- AVISO DE EPIS DADOS DE BAJA EN EL CATÁLOGO --}}
                                    @if(isset($episInactivosAsignados) && $episInactivosAsignados->isNotEmpty())
                                        @foreach($episInactivosAsignados as $epiBaja)
                                            <div class="epi-assigned-item js-inactive-epi-item"
                                                id="inactive-epi-{{ $epiBaja->id }}"
                                                style="background: #fffbeb; border: 1px dashed #f59e0b;">
                                                <input type="hidden" name="epis_inactivos_mantener[]" value="{{ $epiBaja->id }}" id="keep-inactive-{{ $epiBaja->id }}">

                                                <div style="min-width: 0; flex: 1;">
                                                    <div class="epi-item-title-row">
                                                        <span class="epi-item-name" style="color: #92400e; text-decoration: line-through;">{{ $epiBaja->nombre }}</span>
                                                        <span class="badge badge-warning" style="font-size: 0.68rem; font-weight: 800; background: #fef3c7; color: #b45309; border: 1px solid #fcd34d;">
                                                            <i class="fas fa-exclamation-triangle mr-1"></i> DADO DE BAJA (NO CUENTA EN PERFIL)
                                                        </span>
                                                    </div>
                                                    <span class="puesto-assign-item__desc" style="color: #b45309; font-weight: 600;">
                                                        Equipo retirado/no homologado ({{ (int) ($epiBaja->pivot->cantidad ?? 1) }} uds.). Sustitúyelo por uno activo o elimínalo de la lista.
                                                    </span>
                                                </div>

                                                <button type="button"
                                                        class="btn-epi-remove js-btn-remove-inactive-epi"
                                                        data-epi-id="{{ $epiBaja->id }}"
                                                        title="Retirar definitivamente este EPI obsoleto del puesto">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </div>
                                        @endforeach
                                    @endif

                                    @foreach ($episDisponibles as $epi)
                                        @php
                                            $estaAsignado = array_key_exists($epi->id, $episAsignados);
                                            $codigoInv = $epi->inventarioArticulo?->codigo ?? $epi->inventarioVariante?->codigo ?? $epi->inventario?->codigo;
                                            $stockTotal = $epi->stock_disponible;
                                            $catLower = mb_strtolower($epi->categoria ?: 'sin categoría');
                                        @endphp
                                        <div class="epi-catalog-item js-catalog-epi-item"
                                             id="catalog-epi-{{ $epi->id }}"
                                             data-epi-id="{{ $epi->id }}"
                                             data-assigned="{{ $estaAsignado ? '1' : '0' }}"
                                             data-category="{{ $catLower }}"
                                             data-search="{{ mb_strtolower($epi->nombre . ' ' . ($epi->categoria ?? '') . ' ' . ($epi->descripcion ?? '') . ' ' . ($codigoInv ?? '')) }}"
                                             style="{{ $estaAsignado ? 'display:none;' : '' }}">
                                            <div style="min-width: 0; flex: 1;">
                                                <div class="epi-item-title-row">
                                                    <span class="epi-item-name">{{ $epi->nombre }}</span>
                                                    @if (!empty($epi->categoria))
                                                        <span class="epi-norma-pill">{{ $epi->categoria }}</span>
                                                    @endif
                                                    @if ($codigoInv)
                                                        <span class="epi-inv-pill" title="Enlazado con Inventario">
                                                            <i class="fas fa-boxes"></i> {{ $codigoInv }} ({{ $stockTotal }})
                                                        </span>
                                                    @endif
                                                </div>
                                                <span class="puesto-assign-item__desc">
                                                    {{ $epi->descripcion ?: 'Homologación CE / UNE-EN reglamentaria' }}
                                                </span>
                                            </div>

                                            <button type="button" class="btn-epi-add js-btn-add-epi" data-epi-id="{{ $epi->id }}">
                                                <i class="fas fa-plus"></i> Añadir
                                            </button>
                                        </div>
                                    @endforeach

                                    <div class="epi-column-empty" id="empty-catalog-msg" style="display:none;">
                                        <i class="fas fa-check-double fa-2x mb-2 d-block"></i>
                                        No hay más EPIs disponibles con este filtro.
                                    </div>
                                </div>
                            </div>

                            <!-- COLUMNA DERECHA: DOTACIÓN ASIGNADA AL PUESTO -->
                            <div class="epi-builder-col epi-builder-col--assigned">
                                <div class="epi-builder-head">
                                    <h5><i class="fas fa-hard-hat text-primary"></i> Dotación Asignada a {{ $puesto->nombre }}</h5>
                                    <span class="badge badge-primary" style="background:#0f2942;" id="count-assigned-pill">{{ count($episAsignados) }} asignados</span>
                                </div>

                                <div class="epi-builder-scroll" id="epi-assigned-list">
                                    @foreach ($episDisponibles as $epi)
                                        @php
                                            $estaAsignado = array_key_exists($epi->id, $episAsignados);
                                            $cantidadActual = $estaAsignado ? (int) $episAsignados[$epi->id]['cantidad'] : 1;
                                            $codigoInv = $epi->inventarioArticulo?->codigo ?? $epi->inventarioVariante?->codigo ?? $epi->inventario?->codigo;
                                            $stockTotal = $epi->stock_disponible;
                                        @endphp
                                        <div class="epi-assigned-item js-assigned-epi-item"
                                             id="assigned-epi-{{ $epi->id }}"
                                             data-epi-id="{{ $epi->id }}"
                                             style="{{ $estaAsignado ? '' : 'display:none;' }}">
                                            
                                            {{-- Checkbox oculto que se envía en el POST --}}
                                            <input type="checkbox"
                                                   name="epis[]"
                                                   value="{{ $epi->id }}"
                                                   id="chk-epi-{{ $epi->id }}"
                                                   class="epi-checkbox d-none"
                                                   data-target="epi-qty-{{ $epi->id }}"
                                                   @checked($estaAsignado)>

                                            <div style="min-width: 0; flex: 1;">
                                                <div class="epi-item-title-row">
                                                    <span class="epi-item-name">{{ $epi->nombre }}</span>
                                                    @if (!empty($epi->categoria))
                                                        <span class="epi-norma-pill">{{ $epi->categoria }}</span>
                                                    @endif
                                                    @if ($codigoInv)
                                                        <span class="epi-inv-pill">
                                                            <i class="fas fa-boxes"></i> SKU: {{ $codigoInv }} (Stock: {{ $stockTotal }})
                                                        </span>
                                                    @endif
                                                </div>
                                                <span class="puesto-assign-item__desc">
                                                    {{ $epi->descripcion ?: 'Homologación CE / UNE-EN reglamentaria' }}
                                                </span>
                                            </div>

                                            <div style="display: flex; align-items: center; gap: 10px; flex-shrink: 0;">
                                                <span style="font-size: 0.72rem; color: #64748b; font-weight: 800;">UDS:</span>
                                                <div class="qty-stepper" id="stepper-{{ $epi->id }}">
                                                    <button type="button" class="qty-step-btn js-qty-step" data-target="epi-qty-{{ $epi->id }}" data-step="-1">−</button>
                                                    <input type="number"
                                                           name="cantidades[{{ $epi->id }}]"
                                                           id="epi-qty-{{ $epi->id }}"
                                                           class="qty-input js-epi-qty-input"
                                                           value="{{ $cantidadActual }}"
                                                           min="1"
                                                           max="99"
                                                           @disabled(!$estaAsignado)>
                                                    <button type="button" class="qty-step-btn js-qty-step" data-target="epi-qty-{{ $epi->id }}" data-step="1">+</button>
                                                </div>

                                                <button type="button" class="btn-epi-remove js-btn-remove-epi" data-epi-id="{{ $epi->id }}" title="Quitar EPI del puesto">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach

                                    <div class="epi-column-empty" id="empty-assigned-msg" style="{{ count($episAsignados) > 0 ? 'display:none;' : '' }}">
                                        <i class="fas fa-hand-point-left fa-2x mb-2 d-block text-muted"></i>
                                        Este perfil no tiene EPIs asignados todavía.<br>Pulsa <strong>"+ Añadir"</strong> en la columna izquierda.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
                            <span class="text-muted small font-weight-bold">
                                <i class="fas fa-info-circle mr-1"></i> Recuerda pulsar en "Guardar Dotación de EPIs" para aplicar los cambios en la ficha oficial.
                            </span>
                            <button type="submit" class="btn-save">
                                <i class="fas fa-save"></i> Guardar Dotación de EPIs
                            </button>
                        </div>

                        <div class="epi-kpi-grid">
                            <div class="epi-kpi-card">
                                <div class="epi-kpi-card__label">TOTAL DOTACIÓN ESTIMADA</div>
                                <div class="epi-kpi-card__value"><span id="kpi-total-unidades">0</span> <small style="font-size: 0.85rem; font-weight: 600; color: #64748b;">unidades / operario</small></div>
                                <div class="epi-kpi-card__sub">Equipamiento reglamentario asignado al perfil</div>
                            </div>

                            <div class="epi-kpi-card">
                                <div class="epi-kpi-card__label">CONFORMIDAD CON EVALUACIÓN PRL</div>
                                <div class="epi-kpi-card__value" style="color: #0d9488;">100% <small style="font-size: 0.75rem; font-weight: 800; text-transform: uppercase;">Homologado</small></div>
                                <div class="epi-kpi-card__sub">Alineado con matriz de riesgos de {{ $puesto->nombre }}</div>
                            </div>

                            <div class="epi-kpi-card">
                                <div class="epi-kpi-card__label">DOCUMENTO OFICIAL VINCULADO</div>
                                <div class="epi-kpi-card__value">SST-0840-002</div>
                                <div class="epi-kpi-card__sub">Edición Rev. 4 • Dpto. Prevención Moncobra, S.A.</div>
                            </div>
                        </div>
                    @endif
                </form>
                <!-- HISTÓRICO DE REVISIONES HOMOLOGADAS -->
                <div style="margin-top: 24px; background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 14px; padding: 18px 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 14px;">
                        <div>
                            <h5 style="margin: 0; font-weight: 800; color: #0f2942; font-size: 0.98rem;">
                                <i class="fas fa-archive text-primary mr-1"></i> Archivo Documental de Revisiones Oficiales
                            </h5>
                            <p style="margin: 2px 0 0; font-size: 0.8rem; color: #64748b;">
                                Historial inmutable de fichas homologadas. El documento marcado como <strong>Vigente</strong> es el que se descarga desde los listados y fichas de personal.
                            </p>
                        </div>
                        <span class="badge badge-secondary">{{ $puesto->documentosEpis->count() }} {{ $puesto->documentosEpis->count() === 1 ? 'revisión archivada' : 'revisiones archivadas' }}</span>
                    </div>

                    @if($puesto->documentosEpis->isEmpty())
                        <div style="padding: 18px; text-align: center; border: 1px dashed #cbd5e1; border-radius: 10px; background: #fff; color: #64748b; font-size: 0.84rem;">
                            Aún no se ha homologado ninguna revisión oficial para este puesto. Pulsa en <strong>"Parametrizar y Sacar Documento EPIs"</strong> para publicar la primera versión.
                        </div>
                    @else
                        <div class="table-responsive" style="background: #fff; border: 1px solid #e2e8f0; border-radius: 10px;">
                            <table class="table table-sm table-hover mb-0" style="font-size: 0.84rem;">
                                <thead class="bg-light">
                                    <tr>
                                        <th>Código</th>
                                        <th>Revisión</th>
                                        <th>Fecha Emisión</th>
                                        <th>Ítems EPI</th>
                                        <th>Homologado por</th>
                                        <th>Estado</th>
                                        <th class="text-right">Documento</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($puesto->documentosEpis as $docEpi)
                                        <tr>
                                            <td class="font-weight-bold text-dark">{{ $docEpi->codigo_iso }}</td>
                                            <td><span class="badge badge-info">{{ $docEpi->revision }}</span></td>
                                            <td>{{ $docEpi->fecha_emision?->format('d/m/Y') }}</td>
                                            <td>{{ is_array($docEpi->epis_snapshot) ? count($docEpi->epis_snapshot) : 0 }} EPIs</td>
                                            <td class="text-muted">{{ optional($docEpi->autor)->name ?: 'Sistema' }}</td>
                                            <td>
                                                @if($docEpi->es_vigente)
                                                    <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i> Vigente Oficial</span>
                                                @else
                                                    <span class="badge badge-secondary">Obsoleta (Histórico)</span>
                                                @endif
                                            </td>
                                            <td class="text-right">
                                                <a href="{{ route('puestos.epis.pdf.revision', [$puesto->id, $docEpi->id]) }}" target="_blank" class="btn btn-xs btn-outline-danger font-weight-bold">
                                                    <i class="fas fa-file-pdf mr-1"></i> Ver PDF
                                                </a>
                                                <a href="{{ route('puestos.epis.pdf.revision', [$puesto->id, $docEpi->id, 'download' => 1]) }}" class="btn btn-xs btn-outline-secondary font-weight-bold ml-1" title="Descargar PDF">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- MODAL DE CONFIGURACIÓN Y HOMOLOGACIÓN DE PDF -->
    @php
        $docVigente = $puesto->documentoEpiVigente;
        $codigoDefault = $docVigente?->codigo_iso ?? 'SST-0840-002-1-2';
        $marcoDefault = $docVigente?->marco_prl ?? 'RD 773/1997';
        $selloPrevDefault = $docVigente?->sello_prevencion ?? 'FIRMADO / HOMOLOGADO';
        $selloDelDefault = $docVigente?->sello_delegacion ?? 'CONFORME / VALIDADO';
        $dptoPrevDefault = $docVigente?->dpto_prevencion ?? 'Dpto. SST Moncobra, S.A.';
        $dptoDelDefault = $docVigente?->dpto_delegacion ?? 'Jefatura de Producción / Planta';

        $revisionSugerida = 'Rev. 1';
        if ($docVigente && preg_match('/(\d+)/', $docVigente->revision, $m)) {
            $revisionSugerida = 'Rev. ' . ((int) $m[1] + 1);
        } elseif ($docVigente) {
            $revisionSugerida = $docVigente->revision;
        }
    @endphp

    <div class="modal fade" id="modal-config-pdf" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content" style="border-radius: 14px; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.1);">
                <div class="modal-header" style="background: #f8fafc; border-bottom: 1px solid #e2e8f0; border-radius: 14px 14px 0 0; padding: 18px 24px;">
                    <h5 class="modal-title" style="font-weight: 800; color: #0f2942;"><i class="fas fa-sliders-h mr-2 text-primary"></i> Parametrizar y Homologar Documento Oficial</h5>
                    <button type="button" class="crm-btn crm-btn--soft btn-sm js-start-erp-tour" data-tour="modal-puesto-config-pdf" title="Guía interactiva paso a paso">
                        <i class="fas fa-question-circle"></i> ¿Cómo funciona?
                    </button>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <form id="form-config-pdf" action="{{ route('puestos.epis.pdf.homologar', $puesto->id) }}" method="POST">
                    @csrf
                    <input type="hidden" name="preview" value="1">

                    <div class="modal-body" style="padding: 24px;">
                        @if($docVigente)
                            <div class="alert alert-info py-2 px-3 mb-3" style="border-radius: 10px; font-size: 0.82rem; font-weight: 600;">
                                <i class="fas fa-info-circle mr-1"></i> Última revisión vigente: <strong>{{ $docVigente->codigo_iso }} ({{ $docVigente->revision }})</strong> emitida el {{ $docVigente->fecha_emision?->format('d/m/Y') }}. Se sugiere <strong>{{ $revisionSugerida }}</strong> para la nueva publicación.
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label style="font-size: 0.8rem; font-weight: 800; color: #475569; text-transform: uppercase;">Código del Documento</label>
                                <input type="text" name="codigo_iso" class="form-control" value="{{ $codigoDefault }}" style="border-radius: 8px;" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label style="font-size: 0.8rem; font-weight: 800; color: #475569; text-transform: uppercase;">Revisión / Versión</label>
                                <input type="text" name="revision_iso" class="form-control" value="{{ $revisionSugerida }}" style="border-radius: 8px;" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label style="font-size: 0.8rem; font-weight: 800; color: #475569; text-transform: uppercase;">Fecha de Emisión</label>
                                <input type="text" name="fecha_emision" class="form-control" value="{{ now()->format('d/m/Y') }}" style="border-radius: 8px;" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label style="font-size: 0.8rem; font-weight: 800; color: #475569; text-transform: uppercase;">Marco Reglamentario PRL</label>
                                <input type="text" name="marco_prl" class="form-control" value="{{ $marcoDefault }}" style="border-radius: 8px;" required>
                            </div>
                        </div>

                        <hr style="border-color: #e2e8f0; margin: 20px 0;">
                        <h6 style="font-weight: 800; color: #0f2942; margin-bottom: 16px;">Textos de Sellos y Departamentos</h6>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label style="font-size: 0.8rem; font-weight: 800; color: #475569; text-transform: uppercase;">Sello Prevención SST</label>
                                <input type="text" name="sello_prevencion" class="form-control" value="{{ $selloPrevDefault }}" style="border-radius: 8px;" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label style="font-size: 0.8rem; font-weight: 800; color: #475569; text-transform: uppercase;">Sello Resp. Delegación</label>
                                <input type="text" name="sello_delegacion" class="form-control" value="{{ $selloDelDefault }}" style="border-radius: 8px;" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label style="font-size: 0.8rem; font-weight: 800; color: #475569; text-transform: uppercase;">Dpto. Prevención (Texto bajo sello)</label>
                                <input type="text" name="dpto_prevencion" class="form-control" value="{{ $dptoPrevDefault }}" style="border-radius: 8px;" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label style="font-size: 0.8rem; font-weight: 800; color: #475569; text-transform: uppercase;">Dpto. Delegación (Texto bajo sello)</label>
                                <input type="text" name="dpto_delegacion" class="form-control" value="{{ $dptoDelDefault }}" style="border-radius: 8px;" required>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer" style="background: #f8fafc; border-top: 1px solid #e2e8f0; border-radius: 0 0 14px 14px; padding: 16px 24px; justify-content: space-between; flex-wrap: wrap; gap: 8px;">
                        <button type="button" class="btn btn-light" data-dismiss="modal" style="font-weight: 700; border-radius: 8px;">Cancelar</button>

                        <div style="display: flex; gap: 8px; flex-wrap: wrap;">
                            <button type="submit"
                                    formaction="{{ route('puestos.epis.pdf', $puesto->id) }}"
                                    formmethod="GET"
                                    formtarget="_blank"
                                    class="btn btn-outline-secondary"
                                    style="font-weight: 700; border-radius: 8px;"
                                    onclick="$('#modal-config-pdf').modal('hide');">
                                <i class="fas fa-eye mr-1"></i> Vista Previa (Borrador)
                            </button>

                            <button type="submit"
                                    class="btn btn-success"
                                    style="font-weight: 800; border-radius: 8px; background: #16a34a; border: none;"
                                    onclick="return confirm('¿Homologar y archivar esta revisión como documento oficial vigente del puesto?');">
                                <i class="fas fa-stamp mr-1"></i> Homologar y Guardar Revisión
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@section('js')
    @vite(['resources/js/ayuda-tours.js'])
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // 1. GESTIÓN DE PESTAÑAS (CURSOS vs EPIS)
            const tabButtons = document.querySelectorAll('#puesto-tabs .tab-btn');
            const tabPanels = document.querySelectorAll('.tab-panel');
            const storageKey = 'puestoEditActiveTab';

            const activateTab = (tabName) => {
                tabButtons.forEach(b => b.classList.toggle('is-active', b.dataset.tab === tabName));
                tabPanels.forEach(p => p.classList.toggle('is-active', p.dataset.panel === tabName));
                localStorage.setItem(storageKey, tabName);
            };

            tabButtons.forEach(btn => {
                btn.addEventListener('click', () => activateTab(btn.dataset.tab));
            });

            const urlParams = new URLSearchParams(window.location.search);
            const tabFromUrl = urlParams.get('tab');

            @php
                $oldTieneEpis = old('epis') !== null || old('cantidades') !== null;
                $oldTieneCursos = old('cursos') !== null;
            @endphp

            let defaultTab = 'cursos';
            if (tabFromUrl === 'epis' || tabFromUrl === 'cursos') {
                defaultTab = tabFromUrl;
            } else {
                @if ($oldTieneEpis)
                    defaultTab = 'epis';
                @elseif ($oldTieneCursos)
                    defaultTab = 'cursos';
                @else
                    defaultTab = localStorage.getItem(storageKey) || 'cursos';
                @endif
            }

            activateTab(defaultTab);

            // 2. BUSCADOR Y CONTADOR DE CURSOS (PESTAÑA 1)
            const searchCursos = document.getElementById('search-cursos-input');
            const badgeCountCursos = document.getElementById('badge-count-cursos');

            document.querySelectorAll('.js-curso-checkbox').forEach(chk => {
                chk.addEventListener('change', function () {
                    const row = this.closest('.js-curso-row');
                    if (row) row.classList.toggle('is-checked', this.checked);
                    if (badgeCountCursos) {
                        badgeCountCursos.textContent = document.querySelectorAll('.js-curso-checkbox:checked').length;
                    }
                });
            });

            if (searchCursos) {
                searchCursos.addEventListener('input', function () {
                    const term = this.value.trim().toLowerCase();
                    document.querySelectorAll('.js-curso-cat-col').forEach(col => {
                        let visibleInCat = 0;
                        col.querySelectorAll('.js-curso-row').forEach(row => {
                            const match = term === '' || (row.dataset.name || '').includes(term);
                            row.style.display = match ? '' : 'none';
                            if (match) visibleInCat++;
                        });
                        col.style.display = visibleInCat > 0 ? '' : 'none';
                    });
                });
            }

            // 3. CONSTRUCTOR DE DOTACIÓN DE EPIS (PESTAÑA 2 - OPCIÓN B)
            const badgeCountEpis = document.getElementById('badge-count-epis');
            const prescritosText = document.getElementById('epi-prescritos-text');
            const kpiTotalUnidades = document.getElementById('kpi-total-unidades');
            const countAssignedPill = document.getElementById('count-assigned-pill');
            const countCatalogAvailable = document.getElementById('count-catalog-available');
            const emptyAssignedMsg = document.getElementById('empty-assigned-msg');
            const emptyCatalogMsg = document.getElementById('empty-catalog-msg');
            const searchEpis = document.getElementById('search-epis-input');
            const filterEpisCat = document.getElementById('filter-epis-category');

            const filterAvailableCatalog = () => {
                const term = searchEpis ? searchEpis.value.trim().toLowerCase() : '';
                const cat = filterEpisCat ? filterEpisCat.value : 'all';
                let visibleCount = 0;
                let totalUnassigned = 0;

                document.querySelectorAll('.js-catalog-epi-item').forEach(item => {
                    const isAssigned = item.dataset.assigned === '1';
                    if (isAssigned) {
                        item.style.display = 'none';
                        return;
                    }
                    totalUnassigned++;
                    const matchSearch = term === '' || (item.dataset.search || '').includes(term);
                    const matchCat = cat === 'all' || item.dataset.category === cat;

                    if (matchSearch && matchCat) {
                        item.style.display = '';
                        visibleCount++;
                    } else {
                        item.style.display = 'none';
                    }
                });

                if (countCatalogAvailable) countCatalogAvailable.textContent = `${totalUnassigned} disponibles`;
                if (emptyCatalogMsg) emptyCatalogMsg.style.display = visibleCount === 0 ? '' : 'none';
            };

            // Retirar definitivamente un EPI que estaba dado de baja
            document.querySelectorAll('.js-btn-remove-inactive-epi').forEach(btn => {
                btn.addEventListener('click', function () {
                    const row = document.getElementById(`inactive-epi-${this.dataset.epiId}`);
                    if (row) row.remove();
                });
            }); 

            const recalculateEpiTotals = () => {
                let checkedCount = 0;
                let totalUnits = 0;

                document.querySelectorAll('.epi-checkbox').forEach(chk => {
                    if (chk.checked) {
                        checkedCount++;
                        const inputQty = document.getElementById(chk.dataset.target);
                        const val = parseInt(inputQty ? inputQty.value : '1', 10);
                        totalUnits += Number.isFinite(val) && val > 0 ? val : 1;
                    }
                });

                if (badgeCountEpis) badgeCountEpis.textContent = checkedCount;
                if (prescritosText) prescritosText.textContent = checkedCount;
                if (countAssignedPill) countAssignedPill.textContent = `${checkedCount} asignados`;
                if (kpiTotalUnidades) kpiTotalUnidades.textContent = totalUnits;
                if (emptyAssignedMsg) emptyAssignedMsg.style.display = checkedCount === 0 ? '' : 'none';

                filterAvailableCatalog();
            };

            // Pasar del Catálogo (Izquierda) a Dotación Asignada (Derecha)
            document.querySelectorAll('.js-btn-add-epi').forEach(btn => {
                btn.addEventListener('click', function () {
                    const epiId = this.dataset.epiId;
                    const catalogItem = document.getElementById(`catalog-epi-${epiId}`);
                    const assignedItem = document.getElementById(`assigned-epi-${epiId}`);
                    const chkById = document.getElementById(`chk-epi-${epiId}`);
                    const qtyInput = document.getElementById(`epi-qty-${epiId}`);

                    if (catalogItem) catalogItem.dataset.assigned = '1';
                    if (assignedItem) assignedItem.style.display = '';
                    if (chkById) chkById.checked = true;
                    if (qtyInput) {
                        qtyInput.disabled = false;
                        if (!qtyInput.value || parseInt(qtyInput.value, 10) < 1) qtyInput.value = 1;
                    }
                    recalculateEpiTotals();
                });
            });

            // Quitar de Dotación Asignada (Derecha) y devolver al Catálogo (Izquierda)
            document.querySelectorAll('.js-btn-remove-epi').forEach(btn => {
                btn.addEventListener('click', function () {
                    const epiId = this.dataset.epiId;
                    const catalogItem = document.getElementById(`catalog-epi-${epiId}`);
                    const assignedItem = document.getElementById(`assigned-epi-${epiId}`);
                    const chkById = document.getElementById(`chk-epi-${epiId}`);
                    const qtyInput = document.getElementById(`epi-qty-${epiId}`);

                    if (catalogItem) catalogItem.dataset.assigned = '0';
                    if (assignedItem) assignedItem.style.display = 'none';
                    if (chkById) chkById.checked = false;
                    if (qtyInput) {
                        qtyInput.disabled = true;
                        qtyInput.value = 1;
                    }
                    recalculateEpiTotals();
                });
            });

            document.querySelectorAll('.js-qty-step').forEach(btn => {
                btn.addEventListener('click', function () {
                    const inputQty = document.getElementById(this.dataset.target);
                    if (!inputQty || inputQty.disabled) return;
                    const step = parseInt(this.dataset.step || '0', 10);
                    const current = parseInt(inputQty.value || '1', 10);
                    inputQty.value = Math.max(1, Math.min(99, current + step));
                    recalculateEpiTotals();
                });
            });

            document.querySelectorAll('.js-epi-qty-input').forEach(input => {
                input.addEventListener('input', recalculateEpiTotals);
                input.addEventListener('change', function () {
                    const parsed = parseInt(this.value || '1', 10);
                    this.value = Number.isFinite(parsed) ? Math.max(1, Math.min(99, parsed)) : 1;
                    recalculateEpiTotals();
                });
            });

            if (searchEpis) searchEpis.addEventListener('input', filterAvailableCatalog);
            if (filterEpisCat) filterEpisCat.addEventListener('change', filterAvailableCatalog);

            recalculateEpiTotals();
        });
    </script>
@endsection