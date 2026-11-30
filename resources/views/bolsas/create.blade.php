@extends('adminlte::page')

@section('title', $titulo ?? 'Nueva Bolsa - FactuMon')

@section('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/bolsas.css'])
@endsection

@section('content')
<section class="bolsa-ui">
    <div class="bolsa-form-shell">
        <header class="bolsa-hero">
            <div>
                <div class="bolsa-eyebrow">{{ $breadcrumb ?? 'Bolsas' }}</div>
                <h1>{{ $titulo ?? 'Nueva Bolsa de Cliente' }}</h1>
                <p>Vincula un presupuesto y define el fondo económico disponible de la bolsa.</p>
            </div>
            <div class="bolsa-hero-actions">
                <button type="button" class="bolsa-btn bolsa-btn--soft js-start-erp-tour" data-tour="bolsas-create" title="Guía interactiva paso a paso">
                    <i class="fas fa-question-circle" aria-hidden="true"></i> ¿Cómo funciona?
                </button>
                <a href="{{ route('bolsas.index') }}" class="bolsa-btn bolsa-btn--soft">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i> Volver al listado
                </a>
            </div>
        </header>

        @if ($errors->any())
            <div class="bolsa-alert bolsa-alert--error">
                <i class="fas fa-exclamation-triangle mt-1"></i>
                <div>
                    <strong>Por favor, corrige los siguientes errores:</strong>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form action="{{ route('bolsas.store') }}" method="POST" class="bolsa-panel">
            @csrf
            <div class="bolsa-panel__head">
                <div>
                    <h2>Datos de la Bolsa</h2>
                    <p>Todas las bolsas operan con un fondo económico cerrado definido por su tope.</p>
                </div>
            </div>

            <div class="bolsa-form-grid">
                {{-- CLIENTE --}}
                <div class="bolsa-field">
                    <label for="id_cliente">Cliente <span class="req">*</span></label>
                    <select name="id_cliente" id="id_cliente" required>
                        <option value="">-- Selecciona cliente --</option>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}" {{ (string) old('id_cliente', $clientePreseleccionadoId) === (string) $cliente->id ? 'selected' : '' }}>
                                {{ $cliente->empresa_nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- PRESUPUESTO ASOCIADO (OBLIGATORIO) --}}
                <div class="bolsa-field">
                    <label for="presupuesto_id">Presupuesto de Origen <span class="req">*</span></label>
                    <select name="presupuesto_id" id="presupuesto_id" required>
                        <option value="">-- Selecciona presupuesto --</option>
                        @foreach($presupuestos as $presupuesto)
                            <option value="{{ $presupuesto->id }}"
                                data-total="{{ $presupuesto->total }}"
                                data-numero="{{ $presupuesto->numero }}"
                                {{ (string) old('presupuesto_id', $presupuestoPreseleccionado?->id) === (string) $presupuesto->id ? 'selected' : '' }}>
                                {{ $presupuesto->numero }} - {{ Str::limit($presupuesto->titulo, 35) }} ({{ number_format($presupuesto->total, 2, ',', '.') }} €) [{{ mb_strtoupper($presupuesto->estado) }}]
                            </option>
                        @endforeach
                    </select>
                    <small>Se muestran los presupuestos vigentes del cliente seleccionado.</small>
                </div>

                {{-- NÚMERO / REFERENCIA --}}
                <div class="bolsa-field">
                    <label for="numero">Referencia / Identificador de Bolsa</label>
                    <input type="text" name="numero" id="numero"
                        value="{{ old('numero', $presupuestoPreseleccionado ? 'BOLSA-' . $presupuestoPreseleccionado->numero : '') }}"
                        placeholder="Ej. BOLSA-2026-001">
                </div>

                {{-- TIPO DE BOLSA --}}
                <div class="bolsa-field">
                    <label for="tipo_bolsa">Tipo / Grupo de Bolsa</label>
                    <input type="text" name="tipo_bolsa" id="tipo_bolsa"
                        value="{{ old('tipo_bolsa', $tipoBolsaDefault ?? date('Y')) }}"
                        placeholder="Ej. {{ date('Y') }}, SERVICIOS, MANTENIMIENTO">
                </div>

                {{-- TOTAL / TOPE --}}
                <div class="bolsa-field">
                    <label for="total">Importe Total / Fondo de Bolsa <span class="req">*</span></label>
                    <div class="bolsa-money">
                        <input type="number" step="0.01" min="0.01" max="1000000000" name="total" id="total"
                            value="{{ old('total', $presupuestoPreseleccionado ? $presupuestoPreseleccionado->total : '') }}"
                            placeholder="0.00" required>
                        <span>€</span>
                    </div>
                    <small>Importe máximo disponible para imputar albaranes contra esta bolsa.</small>
                </div>

                {{-- FECHA --}}
                <div class="bolsa-field">
                    <label for="fecha">Fecha de Apertura</label>
                    <input type="date" name="fecha" id="fecha" value="{{ old('fecha', date('Y-m-d')) }}">
                </div>
            </div>

            <div class="bolsa-actions">
                <a href="{{ route('bolsas.index') }}" class="bolsa-btn bolsa-btn--soft">Cancelar</a>
                <button type="submit" class="bolsa-btn bolsa-btn--primary">
                    <i class="fas fa-check" aria-hidden="true"></i> Guardar Bolsa
                </button>
            </div>
        </form>
    </div>
</section>
@endsection

@section('js')
@vite(['resources/js/ayuda-tours.js'])
<script>
document.addEventListener('DOMContentLoaded', () => {
    const clienteSelect = document.getElementById('id_cliente');
    const presupuestoSelect = document.getElementById('presupuesto_id');
    const totalInput = document.getElementById('total');
    const numeroInput = document.getElementById('numero');

    if (clienteSelect) {
        clienteSelect.addEventListener('change', async () => {
            const clienteId = clienteSelect.value;
            if (!clienteId) {
                presupuestoSelect.innerHTML = '<option value="">-- Selecciona cliente primero --</option>';
                return;
            }

            try {
                presupuestoSelect.innerHTML = '<option value="">Cargando presupuestos...</option>';
                const res = await fetch(`/api/clientes/${clienteId}/presupuestos-disponibles`, {
                    headers: { 'Accept': 'application/json' }
                });
                if (res.ok) {
                    const data = await res.json();
                    let html = '<option value="">-- Selecciona presupuesto --</option>';
                    (data.presupuestos || []).forEach(p => {
                        const titulo = p.titulo ? p.titulo.substring(0, 35) : '';
                        const totalFormatted = (Number(p.total) || 0).toLocaleString('es-ES', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                        html += `<option value="${p.id}" data-total="${p.total}" data-numero="${p.numero}">
                            ${p.numero} - ${titulo} (${totalFormatted} €) [${String(p.estado).toUpperCase()}]
                        </option>`;
                    });
                    presupuestoSelect.innerHTML = html;
                }
            } catch (e) {
                console.error('Error al cargar presupuestos:', e);
            }
        });
    }

    if (presupuestoSelect) {
        presupuestoSelect.addEventListener('change', () => {
            const selected = presupuestoSelect.options[presupuestoSelect.selectedIndex];
            if (selected && selected.dataset.total) {
                if (!totalInput.value || parseFloat(totalInput.value) <= 0) {
                    totalInput.value = parseFloat(selected.dataset.total).toFixed(2);
                }
                if (!numeroInput.value && selected.dataset.numero) {
                    numeroInput.value = 'BOLSA-' + selected.dataset.numero;
                }
            }
        });
    }
});
</script>
@endsection
