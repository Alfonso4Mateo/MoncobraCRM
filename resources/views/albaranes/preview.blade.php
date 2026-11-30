@extends('adminlte::page')

@section('title', 'Visor de Albarán - ' . ($albaran->numero ?: $albaran->id))

@section('css')
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/albaranes-form.css'])
@endsection

@section('content')
@php
    $valorado = $valorado ?? true;
    $pdfUrl = $pdfUrl ?? route('albaranes.pdf.file', ['albaran' => $albaran->id, 'valorado' => $valorado ? 1 : 0]);
    $downloadUrl = $downloadUrl ?? route('albaranes.pdf.download', ['albaran' => $albaran->id, 'valorado' => $valorado ? 1 : 0]);
@endphp
<section class="albaran-ui">
    <div class="albaran-shell albaran-shell--detail">
        <header class="albaran-hero">
            <div>
                <div class="albaran-eyebrow">
                    <a href="{{ route('albaranes.index') }}">Albaranes</a>
                    <span>/</span>
                    <a href="{{ route('albaranes.show', $albaran) }}">{{ $albaran->numero ?: ('ALB-' . $albaran->id) }}</a>
                    <span>/</span>
                    <span>Previsualizar PDF</span>
                </div>
                <h1>Documento Albarán: {{ $albaran->numero ?: ('ALB-' . $albaran->id) }}</h1>
                <p>Alterna entre versión con o sin valoración económica antes de descargar o imprimir el albarán.</p>
            </div>

            <div class="albaran-hero-actions">
                <button type="button" class="albaran-btn albaran-btn--soft js-start-erp-tour" data-tour="albaranes-preview" title="Guía interactiva paso a paso">
                    <i class="fas fa-question-circle" aria-hidden="true"></i> ¿Cómo funciona?
                </button>
                <a href="{{ route('albaranes.show', $albaran) }}" class="albaran-btn albaran-btn--soft">
                    <i class="fas fa-arrow-left" aria-hidden="true"></i> Volver al albarán
                </a>

                <a href="{{ route('albaranes.preview', ['albaran' => $albaran->id, 'valorado' => 1]) }}"
                   class="albaran-btn {{ $valorado ? 'albaran-btn--primary' : 'albaran-btn--soft' }}">
                    <i class="fas fa-euro-sign" aria-hidden="true"></i> Con valoración
                </a>

                <a href="{{ route('albaranes.preview', ['albaran' => $albaran->id, 'valorado' => 0]) }}"
                   class="albaran-btn {{ !$valorado ? 'albaran-btn--primary' : 'albaran-btn--soft' }}">
                    <i class="fas fa-eye-slash" aria-hidden="true"></i> Sin valoración
                </a>

                <a href="{{ $downloadUrl }}" class="albaran-btn albaran-btn--pdf">
                    <i class="fas fa-download" aria-hidden="true"></i> Descargar PDF
                </a>
            </div>
        </header>

        <div class="albaran-panel albaran-panel--table" style="height: 82vh;">
            <iframe src="{{ $pdfUrl }}" width="100%" height="100%" style="border: none; display: block;"></iframe>
        </div>
    </div>
</section>
@endsection

@section('js')
    @vite(['resources/js/ayuda-tours.js'])
@endsection
