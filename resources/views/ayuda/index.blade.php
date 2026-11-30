@extends('adminlte::page')

@section('title', 'Centro de Ayuda - MoncobraCRM')

@section('css')
    @vite(['resources/css/ayuda.css'])
@endsection

@section('content')
<div class="container-fluid py-3 px-md-4 ayuda-shell">
    {{-- Hero corporativo compacto con buscador --}}
    <section class="ayuda-hero">
        <div class="ayuda-hero-top">
            <div class="ayuda-hero-copy">
                <span class="ayuda-eyebrow">
                    <i class="fas fa-life-ring mr-1"></i> Centro de Ayuda MoncobraCRM
                </span>
                <h1 class="ayuda-hero-title">¿En qué módulo necesitas ayuda?</h1>
                <p class="ayuda-hero-subtitle">
                    Elige un módulo para ver su guía paso a paso, busca una duda concreta o consulta el glosario del ERP.
                </p>
            </div>
            @if($manualPdfExists)
                <div class="ayuda-hero-actions">
                    <a href="{{ asset('manual_usuario/Manual de uso FactuMon.pdf') }}" target="_blank" rel="noopener" class="btn ayuda-btn-light">
                        <i class="fas fa-file-pdf mr-2"></i> Manual PDF completo
                    </a>
                </div>
            @endif
        </div>

        <div class="ayuda-hero-search">
            <div class="ayuda-search-box">
                <i class="fas fa-search ayuda-search-icon"></i>
                <input
                    type="search"
                    id="ayuda-search"
                    class="ayuda-search-input"
                    placeholder="Buscar módulo, flujo, duda o término (ej: albarán, bolsa, QR, PRL, perfil)..."
                    autocomplete="off"
                >
                <button type="button" id="ayuda-search-clear" class="ayuda-search-clear" title="Limpiar búsqueda" hidden>
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div id="ayuda-search-status" class="ayuda-search-status">
                {{ $guides->count() }} guías disponibles para tu perfil
            </div>
        </div>
    </section>

    {{-- Barra de navegación principal: Pestañas de sección --}}
    <div class="ayuda-toolbar">
        <div class="ayuda-tabs" role="tablist" aria-label="Secciones de ayuda">
            <button type="button" class="ayuda-tab is-active" data-tab="modules">
                <i class="fas fa-th-large mr-2"></i> Módulos <span class="ayuda-tab-count">{{ $guides->count() }}</span>
            </button>
            @if(!empty($glossary))
                <button type="button" class="ayuda-tab" data-tab="glossary">
                    <i class="fas fa-spell-check mr-2"></i> Glosario ERP <span class="ayuda-tab-count">{{ count($glossary) }}</span>
                </button>
            @endif
            @if(!empty($globalFaqs))
                <button type="button" class="ayuda-tab" data-tab="faqs">
                    <i class="fas fa-comments mr-2"></i> Preguntas frecuentes <span class="ayuda-tab-count">{{ count($globalFaqs) }}</span>
                </button>
            @endif
        </div>

        <button type="button" id="ayuda-back-catalog" class="btn btn-outline-secondary btn-sm ayuda-back-btn" hidden>
            <i class="fas fa-arrow-left mr-1"></i> Volver a todos los módulos
        </button>
    </div>

    {{-- SECCIÓN 1: MÓDULOS (Catálogo de tarjetas) --}}
    <section id="ayuda-panel-modules" class="ayuda-panel">
        @if($areas->count() > 1)
            <div class="ayuda-area-pills" role="tablist" aria-label="Filtrar por área">
                <button type="button" class="ayuda-area-pill is-active" data-area="all">
                    Todas las áreas
                </button>
                @foreach($areas as $area)
                    <button type="button" class="ayuda-area-pill" data-area="{{ $area }}">
                        {{ $area }}
                    </button>
                @endforeach
            </div>
        @endif

        <div class="ayuda-quick-grid" id="ayuda-quick-grid">
            @foreach($guides as $guide)
                @php
                    $searchBlob = mb_strtolower(
                        $guide['area'] . ' ' .
                        $guide['title'] . ' ' .
                        $guide['summary'] . ' ' .
                        ($guide['keywords'] ?? '') . ' ' .
                        collect($guide['steps'] ?? [])->pluck('title')->implode(' ') . ' ' .
                        collect($guide['steps'] ?? [])->pluck('detail')->implode(' ') . ' ' .
                        collect($guide['rules'] ?? [])->implode(' ') . ' ' .
                        collect($guide['faqs'] ?? [])->map(fn($f) => ($f['q'] ?? '') . ' ' . ($f['a'] ?? ''))->implode(' ')
                    );
                @endphp
                <button
                    type="button"
                    class="ayuda-quick-card"
                    data-quick-guide
                    data-guide-id="{{ $guide['id'] }}"
                    data-area="{{ $guide['area'] }}"
                    data-search="{{ $searchBlob }}"
                >
                    <div class="ayuda-quick-card-top">
                        <span class="ayuda-quick-icon">
                            <i class="{{ $guide['icon'] }}"></i>
                        </span>
                        <span class="ayuda-quick-area">{{ $guide['area'] }}</span>
                    </div>
                    <h3 class="ayuda-quick-title">{{ $guide['title'] }}</h3>
                    <p class="ayuda-quick-summary">{{ \Illuminate\Support\Str::limit($guide['summary'], 105) }}</p>
                    <div class="ayuda-quick-foot">
                        <span><i class="far fa-check-square mr-1"></i> {{ count($guide['steps'] ?? []) }} pasos</span>
                        <span class="ayuda-quick-go">Abrir guía <i class="fas fa-arrow-right ml-1"></i></span>
                    </div>
                </button>
            @endforeach
        </div>

        <div id="ayuda-quick-empty" class="ayuda-empty-box" hidden>
            <i class="fas fa-search"></i>
            <p>No hay módulos que coincidan con tu búsqueda.</p>
        </div>
    </section>

    {{-- SECCIÓN 1B: VISTA DETALLADA DE UN MÓDULO (Oculta hasta seleccionar módulo) --}}
    <section id="ayuda-panel-detail" class="ayuda-panel" hidden>
        <div class="ayuda-layout">
            <aside class="ayuda-sidebar" aria-label="Otros módulos">
                <div class="ayuda-sidebar-head">
                    <span>Cambiar de módulo</span>
                </div>
                <div class="ayuda-nav-list" id="ayuda-nav-list">
                    @foreach($guides as $guide)
                        <button
                            type="button"
                            class="ayuda-nav-card {{ $guide['id'] === $activeGuideId ? 'is-active' : '' }}"
                            data-guide-id="{{ $guide['id'] }}"
                        >
                            <span class="ayuda-nav-icon">
                                <i class="{{ $guide['icon'] }}"></i>
                            </span>
                            <span class="ayuda-nav-body">
                                <span class="ayuda-nav-area">{{ $guide['area'] }}</span>
                                <span class="ayuda-nav-title">{{ $guide['title'] }}</span>
                            </span>
                        </button>
                    @endforeach
                </div>
            </aside>

            <main class="ayuda-detail-card">
                @forelse($guides as $guide)
                    <article
                        class="ayuda-guide-pane"
                        data-guide-id="{{ $guide['id'] }}"
                        @if($guide['id'] !== $activeGuideId) hidden @endif
                    >
                        <header class="ayuda-detail-header">
                            <div class="ayuda-detail-title-wrap">
                                <span class="ayuda-detail-icon">
                                    <i class="{{ $guide['icon'] }}"></i>
                                </span>
                                <div>
                                    <span class="ayuda-badge-area">{{ $guide['area'] }}</span>
                                    <h2 class="ayuda-detail-title">{{ $guide['title'] }}</h2>
                                </div>
                            </div>
                            <div class="ayuda-detail-actions">
                                @if(!empty($guide['tour_url']))
                                    <a href="{{ $guide['tour_url'] }}" class="btn btn-outline-primary btn-sm ayuda-action-btn">
                                        <i class="fas fa-magic mr-1"></i> Tour guiado
                                    </a>
                                @endif
                                @if(!empty($guide['route_url']))
                                    <a href="{{ $guide['route_url'] }}" class="btn btn-primary btn-sm ayuda-action-btn">
                                        <i class="fas fa-external-link-alt mr-1"></i> {{ $guide['cta'] ?? 'Abrir módulo' }}
                                    </a>
                                @endif
                            </div>
                        </header>

                        <p class="ayuda-detail-summary">{{ $guide['summary'] }}</p>

                        @if(!empty($guide['flow']))
                            <div class="ayuda-flow" aria-label="Flujo recomendado">
                                @foreach($guide['flow'] as $node)
                                    <div class="ayuda-flow-node">
                                        <strong>{{ $node['label'] }}</strong>
                                        @if(!empty($node['sub']))
                                            <span>{{ $node['sub'] }}</span>
                                        @endif
                                    </div>
                                    @if(!$loop->last)
                                        <span class="ayuda-flow-sep" aria-hidden="true">
                                            <i class="fas fa-arrow-right"></i>
                                        </span>
                                    @endif
                                @endforeach
                            </div>
                        @endif

                        @if(!empty($guide['steps']))
                            <div class="ayuda-progress-wrap">
                                <div class="ayuda-progress-head">
                                    <span><i class="fas fa-tasks mr-1"></i> Tu progreso en esta guía</span>
                                    <span class="ayuda-progress-text">0 / {{ count($guide['steps']) }} completados</span>
                                </div>
                                <div class="ayuda-progress-track">
                                    <div class="ayuda-progress-fill" style="width: 0%;"></div>
                                </div>
                            </div>

                            <section class="ayuda-steps-section">
                                <h3 class="ayuda-block-title">Paso a paso</h3>
                                <div class="ayuda-steps-list">
                                    @foreach($guide['steps'] as $sIndex => $step)
                                        <div class="ayuda-step-item" data-step-index="{{ $sIndex }}">
                                            <label class="ayuda-step-check-wrap" title="Marcar paso como completado">
                                                <input type="checkbox" class="ayuda-step-check-input">
                                                <span class="ayuda-step-num">{{ $sIndex + 1 }}</span>
                                            </label>
                                            <div class="ayuda-step-content">
                                                <h4 class="ayuda-step-title">{{ $step['title'] }}</h4>
                                                <p class="ayuda-step-detail">{{ $step['detail'] }}</p>
                                                @if(!empty($step['tip']))
                                                    <div class="ayuda-step-tip">
                                                        <i class="fas fa-lightbulb mr-1"></i>
                                                        <span><strong>Consejo:</strong> {{ $step['tip'] }}</span>
                                                    </div>
                                                @endif
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </section>
                        @endif

                        @if(!empty($guide['rules']))
                            <section class="ayuda-rules-box">
                                <h3 class="ayuda-rules-title">
                                    <i class="fas fa-shield-alt mr-1"></i> Reglas clave a tener en cuenta
                                </h3>
                                <ul class="ayuda-rules-list">
                                    @foreach($guide['rules'] as $rule)
                                        <li>{{ $rule }}</li>
                                    @endforeach
                                </ul>
                            </section>
                        @endif

                        @if(!empty($guide['faqs']))
                            <section class="ayuda-guide-faqs">
                                <h3 class="ayuda-block-title">
                                    <i class="fas fa-question-circle mr-1 text-primary"></i> Dudas frecuentes de este módulo
                                </h3>
                                <div class="ayuda-faq-stack">
                                    @foreach($guide['faqs'] as $faq)
                                        <details class="ayuda-faq-accordion">
                                            <summary class="ayuda-faq-trigger">
                                                <span>{{ $faq['q'] }}</span>
                                                <i class="fas fa-chevron-down ayuda-faq-chevron"></i>
                                            </summary>
                                            <div class="ayuda-faq-body">
                                                {{ $faq['a'] }}
                                            </div>
                                        </details>
                                    @endforeach
                                </div>
                            </section>
                        @endif
                    </article>
                @empty
                    <div class="ayuda-empty-box">
                        <i class="fas fa-lock"></i>
                        <p>No hay guías disponibles para tu rol actual.</p>
                    </div>
                @endforelse
            </main>
        </div>
    </section>

    {{-- SECCIÓN 2: GLOSARIO DEL ERP (Oculto hasta seleccionar pestaña o buscar) --}}
    @if(!empty($glossary))
        <section id="ayuda-panel-glossary" class="ayuda-panel" hidden>
            <div class="ayuda-panel-card">
                <div class="ayuda-section-head">
                    <div>
                        <h2 class="ayuda-section-title">Glosario rápido del ERP</h2>
                        <p class="ayuda-section-subtitle">Definiciones claras de los documentos y conceptos que conectan el sistema.</p>
                    </div>
                </div>
                <div class="ayuda-glossary-grid">
                    @foreach($glossary as $item)
                        <div
                            class="ayuda-glossary-card"
                            data-glossary-item
                            data-search="{{ mb_strtolower($item['term'] . ' ' . $item['desc']) }}"
                        >
                            <div class="ayuda-glossary-term">{{ $item['term'] }}</div>
                            <p class="ayuda-glossary-desc">{{ $item['desc'] }}</p>
                        </div>
                    @endforeach
                </div>
                <div id="ayuda-glossary-empty" class="ayuda-empty-box" hidden>
                    <i class="fas fa-search"></i>
                    <p>No hay términos del glosario que coincidan con tu búsqueda.</p>
                </div>
            </div>
        </section>
    @endif

    {{-- SECCIÓN 3: PREGUNTAS FRECUENTES GENERALES (Oculto hasta seleccionar pestaña o buscar) --}}
    @if(!empty($globalFaqs))
        <section id="ayuda-panel-faqs" class="ayuda-panel" hidden>
            <div class="ayuda-panel-card">
                <div class="ayuda-section-head">
                    <div>
                        <h2 class="ayuda-section-title">Preguntas frecuentes generales</h2>
                        <p class="ayuda-section-subtitle">Dudas comunes sobre permisos, accesos, PDFs y uso diario de la plataforma.</p>
                    </div>
                </div>
                <div class="ayuda-faq-stack">
                    @foreach($globalFaqs as $gFaq)
                        <details
                            class="ayuda-faq-accordion"
                            data-global-faq
                            data-search="{{ mb_strtolower($gFaq['q'] . ' ' . $gFaq['a']) }}"
                        >
                            <summary class="ayuda-faq-trigger">
                                <span>{{ $gFaq['q'] }}</span>
                                <i class="fas fa-chevron-down ayuda-faq-chevron"></i>
                            </summary>
                            <div class="ayuda-faq-body">
                                {{ $gFaq['a'] }}
                            </div>
                        </details>
                    @endforeach
                </div>
                <div id="ayuda-global-faqs-empty" class="ayuda-empty-box" hidden>
                    <i class="fas fa-search"></i>
                    <p>No hay preguntas generales que coincidan con tu búsqueda.</p>
                </div>
            </div>
        </section>
    @endif

    {{-- Pie de soporte discreto --}}
    <footer class="ayuda-support-bar">
        <div class="ayuda-support-copy">
            <i class="fas fa-headset"></i>
            <div>
                <strong>¿Necesitas ayuda adicional o acceso a otro módulo?</strong>
                <span>Contacta con el administrador del sistema para revisar tus permisos o resolver cualquier incidencia.</span>
            </div>
        </div>
        @if($manualPdfExists)
            <a href="{{ asset('manual_usuario/Manual de uso FactuMon.pdf') }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
                <i class="fas fa-file-pdf mr-1"></i> Descargar manual completo
            </a>
        @endif
    </footer>
</div>
@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('ayuda-search');
    const clearBtn = document.getElementById('ayuda-search-clear');
    const searchStatus = document.getElementById('ayuda-search-status');

    const tabs = Array.from(document.querySelectorAll('.ayuda-tab'));
    const backBtn = document.getElementById('ayuda-back-catalog');
    const areaPills = Array.from(document.querySelectorAll('.ayuda-area-pill'));

    const panelModules = document.getElementById('ayuda-panel-modules');
    const panelDetail = document.getElementById('ayuda-panel-detail');
    const panelGlossary = document.getElementById('ayuda-panel-glossary');
    const panelFaqs = document.getElementById('ayuda-panel-faqs');

    const quickCards = Array.from(document.querySelectorAll('[data-quick-guide]'));
    const navCards = Array.from(document.querySelectorAll('.ayuda-nav-card'));
    const guidePanes = Array.from(document.querySelectorAll('.ayuda-guide-pane'));

    const quickEmpty = document.getElementById('ayuda-quick-empty');
    const glossaryItems = Array.from(document.querySelectorAll('[data-glossary-item]'));
    const glossaryEmpty = document.getElementById('ayuda-glossary-empty');
    const globalFaqItems = Array.from(document.querySelectorAll('[data-global-faq]'));
    const globalFaqEmpty = document.getElementById('ayuda-global-faqs-empty');

    let activeTab = 'modules'; // 'modules' | 'glossary' | 'faqs'
    let inDetailMode = false;
    let activeArea = 'all';
    let activeGuideId = @json($activeGuideId);

    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('guia') || urlParams.has('modulo')) {
        inDetailMode = true;
    }

    function normalizeText(value) {
        return (value || '')
            .toString()
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '');
    }

    function renderViewState() {
        const query = normalizeText(searchInput ? searchInput.value.trim() : '');

        tabs.forEach(tab => {
            tab.classList.toggle('is-active', tab.dataset.tab === activeTab);
        });

        if (query) {
            // Modo búsqueda: muestra coincidencias en las secciones que tienen resultados
            if (panelModules) panelModules.hidden = false;
            if (panelDetail) panelDetail.hidden = true;
            if (panelGlossary) panelGlossary.hidden = false;
            if (panelFaqs) panelFaqs.hidden = false;
            if (backBtn) backBtn.hidden = true;
            return;
        }

        if (activeTab === 'modules') {
            if (panelModules) panelModules.hidden = inDetailMode;
            if (panelDetail) panelDetail.hidden = !inDetailMode;
            if (panelGlossary) panelGlossary.hidden = true;
            if (panelFaqs) panelFaqs.hidden = true;
            if (backBtn) backBtn.hidden = !inDetailMode;
        } else if (activeTab === 'glossary') {
            if (panelModules) panelModules.hidden = true;
            if (panelDetail) panelDetail.hidden = true;
            if (panelGlossary) panelGlossary.hidden = false;
            if (panelFaqs) panelFaqs.hidden = true;
            if (backBtn) backBtn.hidden = true;
        } else if (activeTab === 'faqs') {
            if (panelModules) panelModules.hidden = true;
            if (panelDetail) panelDetail.hidden = true;
            if (panelGlossary) panelGlossary.hidden = true;
            if (panelFaqs) panelFaqs.hidden = false;
            if (backBtn) backBtn.hidden = true;
        }
    }

    function updateProgress(pane) {
        const checks = Array.from(pane.querySelectorAll('.ayuda-step-check-input'));
        if (!checks.length) return;
        const done = checks.filter(c => c.checked).length;
        const pct = Math.round((done / checks.length) * 100);
        const fill = pane.querySelector('.ayuda-progress-fill');
        const text = pane.querySelector('.ayuda-progress-text');
        if (fill) fill.style.width = pct + '%';
        if (text) text.textContent = done + ' / ' + checks.length + ' completados';
    }

    function initStepCheckboxes() {
        guidePanes.forEach(pane => {
            const guideId = pane.dataset.guideId;
            const storageKey = 'moncobracrm_ayuda_steps_' + guideId;
            let saved = [];
            try {
                saved = JSON.parse(localStorage.getItem(storageKey) || '[]');
            } catch (e) {
                saved = [];
            }

            const checks = Array.from(pane.querySelectorAll('.ayuda-step-check-input'));
            checks.forEach((checkbox, idx) => {
                const item = checkbox.closest('.ayuda-step-item');
                if (saved.includes(idx)) {
                    checkbox.checked = true;
                    if (item) item.classList.add('is-done');
                }
                checkbox.addEventListener('change', () => {
                    if (item) item.classList.toggle('is-done', checkbox.checked);
                    const current = checks
                        .map((c, i) => (c.checked ? i : -1))
                        .filter(i => i !== -1);
                    try {
                        localStorage.setItem(storageKey, JSON.stringify(current));
                    } catch (e) {}
                    updateProgress(pane);
                });
            });

            updateProgress(pane);
        });
    }

    function openGuide(guideId) {
        if (!guideId) return;
        activeGuideId = guideId;
        activeTab = 'modules';
        inDetailMode = true;

        if (searchInput && searchInput.value.trim() !== '') {
            searchInput.value = '';
            applyFilters();
        }

        navCards.forEach(card => {
            card.classList.toggle('is-active', card.dataset.guideId === guideId);
        });
        guidePanes.forEach(pane => {
            pane.hidden = pane.dataset.guideId !== guideId;
        });

        try {
            const url = new URL(window.location.href);
            url.searchParams.set('guia', guideId);
            url.searchParams.delete('modulo');
            window.history.replaceState({}, '', url.toString());
        } catch (e) {}

        renderViewState();
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }

    function backToCatalog() {
        inDetailMode = false;
        activeTab = 'modules';
        try {
            const url = new URL(window.location.href);
            url.searchParams.delete('guia');
            url.searchParams.delete('modulo');
            window.history.replaceState({}, '', url.toString());
        } catch (e) {}
        renderViewState();
    }

    function applyFilters() {
        const query = normalizeText(searchInput ? searchInput.value.trim() : '');
        if (clearBtn) clearBtn.hidden = !query;

        let visibleGuides = 0;
        quickCards.forEach(card => {
            const areaMatch = query ? true : (activeArea === 'all' || card.dataset.area === activeArea);
            const textMatch = !query || normalizeText(card.dataset.search).includes(query);
            const show = areaMatch && textMatch;
            card.hidden = !show;
            if (show) visibleGuides++;
        });
        if (quickEmpty) quickEmpty.hidden = visibleGuides > 0;

        let visibleGlossary = 0;
        glossaryItems.forEach(item => {
            const match = !query || normalizeText(item.dataset.search).includes(query);
            item.hidden = !match;
            if (match) visibleGlossary++;
        });
        if (glossaryEmpty) glossaryEmpty.hidden = visibleGlossary > 0;

        let visibleFaqs = 0;
        globalFaqItems.forEach(item => {
            const match = !query || normalizeText(item.dataset.search).includes(query);
            item.hidden = !match;
            if (match) {
                visibleFaqs++;
                if (query) item.open = true;
            }
        });
        if (globalFaqEmpty) globalFaqEmpty.hidden = visibleFaqs > 0;

        if (searchStatus) {
            if (query) {
                searchStatus.textContent = visibleGuides + ' módulos, ' + visibleGlossary + ' términos y ' + visibleFaqs + ' preguntas coinciden';
            } else if (activeArea !== 'all') {
                searchStatus.textContent = visibleGuides + ' guías en ' + activeArea;
            } else {
                searchStatus.textContent = visibleGuides + ' guías disponibles para tu perfil';
            }
        }

        renderViewState();
    }

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            activeTab = tab.dataset.tab || 'modules';
            if (activeTab === 'modules') {
                inDetailMode = false;
            }
            if (searchInput && searchInput.value.trim() !== '') {
                searchInput.value = '';
                applyFilters();
                return;
            }
            renderViewState();
        });
    });

    if (backBtn) {
        backBtn.addEventListener('click', backToCatalog);
    }

    areaPills.forEach(pill => {
        pill.addEventListener('click', () => {
            activeArea = pill.dataset.area || 'all';
            areaPills.forEach(p => p.classList.toggle('is-active', p === pill));
            applyFilters();
        });
    });

    quickCards.forEach(card => {
        card.addEventListener('click', () => openGuide(card.dataset.guideId));
    });

    navCards.forEach(card => {
        card.addEventListener('click', () => openGuide(card.dataset.guideId));
    });

    if (searchInput) {
        searchInput.addEventListener('input', applyFilters);
    }

    if (clearBtn && searchInput) {
        clearBtn.addEventListener('click', () => {
            searchInput.value = '';
            applyFilters();
            searchInput.focus();
        });
    }

    initStepCheckboxes();
    applyFilters();
});
</script>
@endsection
