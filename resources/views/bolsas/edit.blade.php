@extends('adminlte::page')

@section('title', $titulo ?? 'Editar Bolsa - FactuMon')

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
                <h1>{{ $titulo ?? 'Editar Bolsa de Cliente' }}</h1>
                <p>Actualiza la referencia, presupuesto vinculado o el tope económico de la bolsa.</p>
            </div>
            <div class="bolsa-hero-actions">
                <button type="button" class="bolsa-btn bolsa-btn--soft js-start-erp-tour" data-tour="bolsas-edit" title="Guía interactiva paso a paso">
                    <i class="fas fa-question-circle" aria-hidden="true"></i> ¿Cómo funciona?
                </button>
                <a href="{{ route('bolsas.show', $bolsa) }}" class="bolsa-btn bolsa-btn--soft">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i> Volver al detalle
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

        <form action="{{ route('bolsas.update', $bolsa) }}" method="POST" class="bolsa-panel">
            @csrf
            @method('PUT')
            <div class="bolsa-panel__head">
                <div>
                    <h2>Datos de la Bolsa</h2>
                    <p>{{ $bolsa->numero ?: ('Bolsa #' . $bolsa->id) }}</p>
                </div>
            </div>

            <div class="bolsa-form-grid">
                {{-- CLIENTE --}}
                <div class="bolsa-field">
                    <label for="id_cliente">Cliente <span class="req">*</span></label>
                    <select name="id_cliente" id="id_cliente" required>
                        @foreach($clientes as $cliente)
                            <option value="{{ $cliente->id }}" {{ (string) old('id_cliente', $bolsa->id_cliente) === (string) $cliente->id ? 'selected' : '' }}>
                                {{ $cliente->empresa_nombre }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- PRESUPUESTO ASOCIADO --}}
                <div class="bolsa-field">
                    <label for="presupuesto_id">
                        Presupuesto de Origen
                        @if($bolsa->presupuesto_id !== null)
                            <span class="req">*</span>
                        @else
                            <span class="bolsa-chip bolsa-chip--muted ml-1">Opcional (Histórico)</span>
                        @endif
                    </label>
                    <select name="presupuesto_id" id="presupuesto_id">
                        <option value="">-- Sin presupuesto vinculado --</option>
                        @foreach($presupuestos as $presupuesto)
                            <option value="{{ $presupuesto->id }}"
                                {{ (string) old('presupuesto_id', $bolsa->presupuesto_id) === (string) $presupuesto->id ? 'selected' : '' }}>
                                {{ $presupuesto->numero }} - {{ Str::limit($presupuesto->titulo, 35) }} ({{ number_format($presupuesto->total, 2, ',', '.') }} €) [{{ mb_strtoupper($presupuesto->estado) }}]
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- NÚMERO / REFERENCIA --}}
                <div class="bolsa-field">
                    <label for="numero">Referencia / Identificador de Bolsa</label>
                    <input type="text" name="numero" id="numero"
                        value="{{ old('numero', $bolsa->numero) }}"
                        placeholder="Ej. BOLSA-2026-001">
                </div>

                {{-- TIPO DE BOLSA --}}
                <div class="bolsa-field">
                    <label for="tipo_bolsa">Tipo / Grupo de Bolsa</label>
                    <input type="text" name="tipo_bolsa" id="tipo_bolsa"
                        value="{{ old('tipo_bolsa', $bolsa->tipo_bolsa) }}">
                </div>

                {{-- TOTAL / TOPE --}}
                <div class="bolsa-field">
                    <label for="total">Importe Total / Fondo de Bolsa <span class="req">*</span></label>
                    <div class="bolsa-money">
                        <input type="number" step="0.01" min="0.01" max="1000000000" name="total" id="total"
                            value="{{ old('total', $bolsa->total) }}" required>
                        <span>€</span>
                    </div>
                    @php $consumido = $bolsa->totalConsumido(); @endphp
                    @if($consumido > 0)
                        <small class="warn">
                            Total actualmente consumido/comprometido: {{ number_format($consumido, 2, ',', '.') }} €. No puedes bajar el tope de esa cifra.
                        </small>
                    @endif
                </div>

                {{-- FECHA --}}
                <div class="bolsa-field">
                    <label for="fecha">Fecha de Apertura</label>
                    <input type="date" name="fecha" id="fecha"
                        value="{{ old('fecha', $bolsa->fecha ? $bolsa->fecha->format('Y-m-d') : '') }}">
                </div>
            </div>

            <div class="bolsa-actions">
                <a href="{{ route('bolsas.show', $bolsa) }}" class="bolsa-btn bolsa-btn--soft">Cancelar</a>
                <button type="submit" class="bolsa-btn bolsa-btn--primary">
                    <i class="fas fa-check" aria-hidden="true"></i> Actualizar Bolsa
                </button>
            </div>
        </form>
    </div>
</section>
@endsection

@section('js')
    @vite(['resources/js/ayuda-tours.js'])
@endsection
