@php
    $tope = (float) $bolsa->total;
    $pendiente = $bolsa->totalPendiente();
    $comprometido = $bolsa->totalComprometido();
    $facturado = $bolsa->totalFacturado();
    $disponible = $bolsa->saldoDisponibleUi();

    if ($tope > 0) {
        $pctPend = min(100, round(($pendiente / $tope) * 100, 2));
        $pctComp = min(100 - $pctPend, round(($comprometido / $tope) * 100, 2));
        $pctFact = min(100 - $pctPend - $pctComp, round(($facturado / $tope) * 100, 2));

        $stop1 = $pctPend;
        $stop2 = $stop1 + $pctComp;
        $stop3 = $stop2 + $pctFact;

        $conicCss = "conic-gradient(#f59e0b 0% {$stop1}%, #ea580c {$stop1}% {$stop2}%, #2563eb {$stop2}% {$stop3}%, #10b981 {$stop3}% 100%)";
        $centerVal = number_format($disponible, 2, ',', '.') . ' €';
        $centerLabel = 'Disponible';
        $centerColor = $disponible > 0 ? '#10b981' : '#dc2626';
    } else {
        $conicCss = "conic-gradient(#e2e8f0 0% 100%)";
        $centerVal = '0,00 €';
        $centerLabel = 'Sin Saldo';
        $centerColor = '#64748b';
    }
@endphp

<article class="bolsa-card">
    <div class="bolsa-card__head">
        <div class="d-flex justify-content-between align-items-center">
            <span class="bolsa-chip">
                <i class="fas fa-tag" aria-hidden="true"></i>
                {{ mb_strtoupper($bolsa->tipo_bolsa ?: 'GENERAL') }}
            </span>
            <span class="bolsa-chip bolsa-chip--muted">
                Tope: {{ number_format($tope, 2, ',', '.') }} €
            </span>
        </div>

        <h3 class="bolsa-card__client" title="{{ $bolsa->cliente->empresa_nombre ?? 'Sin cliente' }}">
            {{ $bolsa->cliente->empresa_nombre ?? 'Sin cliente' }}
        </h3>

        <p class="bolsa-card__ref">
            <strong>{{ $bolsa->numero ?: ('Bolsa #' . $bolsa->id) }}</strong>
            @if($bolsa->presupuesto_id && $bolsa->presupuesto)
                · <a href="{{ route('presupuestos.show', $bolsa->presupuesto_id) }}" class="text-primary font-weight-bold" style="text-decoration: none;" title="Ver Presupuesto origen">
                    <i class="fas fa-file-invoice mr-1"></i>{{ $bolsa->presupuesto->numero }}
                </a>
            @else
                · <span class="text-muted">Histórico</span>
            @endif
        </p>
    </div>

    {{-- ROSCO DE 4 SEGMENTOS --}}
    <div class="bolsa-ring">
        <div class="bolsa-ring__chart" style="background: {{ $conicCss }};">
            <div class="bolsa-ring__inner">
                <span class="bolsa-ring__value" style="color: {{ $centerColor }}; font-size: 1.05rem;">
                    {{ $centerVal }}
                </span>
                <span class="bolsa-ring__label">{{ $centerLabel }}</span>
            </div>
        </div>
    </div>

    {{-- 4 SEGMENTOS EN ESTADÍSTICAS --}}
    <div class="bolsa-stats">
        <div class="bolsa-stat" style="background: #fffbeb; border-color: #fde68a;">
            <span class="bolsa-stat__label" style="color: #b45309;">
                <span style="width: 7px; height: 7px; border-radius: 50%; background: #f59e0b; display: inline-block; margin-right: 3px;"></span>
                Pendiente
            </span>
            <p class="bolsa-stat__value" style="color: #92400e;">{{ number_format($pendiente, 2, ',', '.') }} €</p>
        </div>

        <div class="bolsa-stat" style="background: #fff7ed; border-color: #fed7aa;">
            <span class="bolsa-stat__label" style="color: #c2410c;">
                <span style="width: 7px; height: 7px; border-radius: 50%; background: #ea580c; display: inline-block; margin-right: 3px;"></span>
                Comprometido
            </span>
            <p class="bolsa-stat__value" style="color: #9a3412;">{{ number_format($comprometido, 2, ',', '.') }} €</p>
        </div>

        <div class="bolsa-stat" style="background: #eff6ff; border-color: #bfdbfe;">
            <span class="bolsa-stat__label" style="color: #1d4ed8;">
                <span style="width: 7px; height: 7px; border-radius: 50%; background: #2563eb; display: inline-block; margin-right: 3px;"></span>
                Facturado
            </span>
            <p class="bolsa-stat__value" style="color: #1e40af;">{{ number_format($facturado, 2, ',', '.') }} €</p>
        </div>

        <div class="bolsa-stat" style="background: #ecfdf5; border-color: #a7f3d0;">
            <span class="bolsa-stat__label" style="color: #047857;">
                <span style="width: 7px; height: 7px; border-radius: 50%; background: #10b981; display: inline-block; margin-right: 3px;"></span>
                Disponible
            </span>
            <p class="bolsa-stat__value" style="color: #065f46;">{{ number_format($disponible, 2, ',', '.') }} €</p>
        </div>
    </div>

    {{-- ACCIONES --}}
    <div class="bolsa-card__actions">
        <a href="{{ route('bolsas.show', $bolsa) }}" class="bolsa-btn bolsa-btn--ghost bolsa-btn--sm bolsa-btn--grow">
            <i class="fas fa-eye" aria-hidden="true"></i> Detalle
        </a>
        @can('pedidos.manage')
            <a href="{{ route('bolsas.edit', $bolsa) }}" class="bolsa-btn bolsa-btn--soft bolsa-btn--sm bolsa-btn--icon" title="Editar bolsa" aria-label="Editar bolsa">
                <i class="fas fa-pencil-alt" aria-hidden="true"></i>
            </a>
        @endcan
        @can('pedidos.delete')
            @if(!$bolsa->imputaciones()->exists())
                <form action="{{ route('bolsas.destroy', $bolsa) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar esta bolsa vacía?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bolsa-btn bolsa-btn--danger bolsa-btn--sm bolsa-btn--icon" title="Eliminar bolsa" aria-label="Eliminar bolsa">
                        <i class="fas fa-trash-alt" aria-hidden="true"></i>
                    </button>
                </form>
            @endif
        @endcan
    </div>
</article>
