<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Albarán {{ $albaran->numero ?? '' }}</title>
    <style>
        /* MÁRGENES FÍSICOS DE LA PÁGINA */
        @page { size: A4; margin: 15mm; }
        
        /* RESET BÁSICO */
        html, body { margin: 20px; padding: 20px; font-family: Arial, Helvetica, sans-serif; color: #17385d; }
        table, tr, td, th, div, span, p { font-family: Arial, Helvetica, sans-serif; }
        
        /* EL BODY VUELVE A LA NORMALIDAD */
        body {
            box-sizing: border-box;
        }

        /* ESTILOS DE TEXTO Y CAJAS COMUNES */
        .muted { color: #6b7b8f; font-size: 12px; }
        
        /* CLASES COMPARTIDAS PARA RECUADROS (MONCOBRA, CLIENTE Y PRESUPUESTO ASOCIADO) */
        .box-header-cell { background: #2a6fb0; color: #fff; padding: 6px 8px; font-weight: 700; font-size: 13px; }
        .box-body-cell { background: #f0f6ff; padding: 8px; font-size: 13px; color: #17385d; line-height: 1.4; }
        
        /* BLOQUES SECUNDARIOS (DOCUMENTO, NÚMERO, FECHA) */
        .meta-header { background: #2a6fb0; color: #fff; padding: 6px; font-weight: 700; font-size: 12px; text-align: center; border: 1px solid #2a6fb0; }
        .meta-body { background: #fff; padding: 10px; font-weight: bold; text-align: center; border: 1px solid #2a6fb0; border-top: none; }

        /* TABLA DE ARTÍCULOS - FORMATO NORMAL (MÁS LEÍBLE Y ESPACIOSO) */
        .doc-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 20px; 
            font-size: 12px; 
            border-bottom: 1px solid #7db0e4; 
        }
        .doc-table th { background: #2a6fb0; color: #fff; padding: 8px 10px; text-align: left; }
        .doc-table td { 
            border-left: 1px solid #7db0e4; 
            border-right: 1px solid #7db0e4; 
            border-top: none;
            border-bottom: none;
            padding: 8px 10px; 
            vertical-align: top; 
            word-wrap: break-word; 
        }

        /* CLASE DINÁMICA COMPACTA (SE ACTIVA SOLO SI HAY MUCHO TEXTO) */
        .doc-table.compact {
            margin-top: 15px;
            font-size: 10.5px; 
        }
        .doc-table.compact th {
            padding: 5px 6px;
        }
        .doc-table.compact td {
            padding: 4px 6px; 
        }

        .evitar-salto {
            white-space: nowrap;
        }

        /* BLOQUE DEL TOTAL */
        .total-block {
            width: 100%;
            margin-top: 10px;
        }
        .total-box {
            background: #2a6fb0;
            color: #fff;
            padding: 8px 14px;
            border-radius: 6px;
            margin-top: 4px;
            display: inline-flex;
            flex-wrap: wrap;
            align-items: baseline;
            justify-content: center;
            gap: 6px;
            max-width: 100%;
            font-size: 14px;
            line-height: 1.2;
        }
        .total-box__label {
            font-weight: 700;
        }
        .total-box__value {
            font-weight: 700;
            overflow-wrap: anywhere;
            word-break: break-word;
        }
    </style>
</head>
<body>

    <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 15px;">
        <tr>
            <td width="50%" valign="top">
                <img src="{{ public_path('images/moncobra-1l.png') }}" alt="logo" style="max-height: 80px; max-width: 250px;">
            </td>
            <td width="70%" align="right" valign="top">
                <img src="{{ public_path('images/aenor.png') }}" alt="aenor" style="max-height: 80px; margin-left: 5px;">
                <img src="{{ public_path('images/aenor2.png') }}" alt="aenor2" style="max-height: 80px; margin-left: 5px;">
                <img src="{{ public_path('images/aenor3.jpg') }}" alt="aenor3" style="max-height: 80px; margin-left: 5px;">
                <img src="{{ public_path('images/eqa.png') }}" alt="eqa" style="max-height: 80px; margin-left: 5px;">
            </td>
        </tr>
    </table>

    @if (!empty($with_presupuesto) && !empty($presupuesto))
        <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 15px;">
            <tr>
                <td width="100%" valign="top">
                    <table width="100%" cellpadding="0" cellspacing="0" style="border: 3px solid #2a6fb0; background: #f0f6ff;">
                        <tr>
                            <td class="box-header-cell" valign="middle" style="height: 1px;">PRESUPUESTO ASOCIADO</td>
                        </tr>
                        <tr>
                            <td class="box-body-cell" valign="top">
                                <strong>Nº:</strong> {{ $presupuesto->numero ?? '' }} &nbsp;&nbsp;
                                <strong>Fecha:</strong> {{ optional($presupuesto->fecha)->format('d/m/Y') ?? '' }}<br>
                                @if(!empty($presupuesto->validez_oferta))
                                    <div style="margin-top:8px;"><strong>Validez de la oferta:</strong> {{ $presupuesto->validez_oferta }}</div>
                                @endif
                                @if(!empty($presupuesto->exclusiones))
                                    <div style="margin-top:8px;"><strong>Exclusiones:</strong><br>{!! nl2br(e($presupuesto->exclusiones)) !!}</div>
                                @endif
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    @endif

    <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 15px;">
        <tr>
            <!-- TABLA IZQUIERDA (MONCOBRA) REESTRUCTURADA -->
            <td width="48%" valign="top">
                <table width="100%" cellpadding="0" cellspacing="0" style="border: 3px solid #2a6fb0; background: #f0f6ff; height: 125px;">
                    <tr>
                        <td class="box-header-cell" valign="middle" style="height: 1px;">Moncobra, S.A.</td>
                    </tr>
                    <tr>
                        <td class="box-body-cell" valign="top">
                            <strong>Eufrates 44</strong><br>
                            <strong>Sevilla</strong><br>
                            <strong>41020 Sevilla</strong><br>
                            <strong>A78990413</strong>
                        </td>
                    </tr>
                </table>
            </td>
            
            <td width="4%"></td>
            
            <!-- TABLA DERECHA (CLIENTE) CLONADA -->
            <td width="48%" valign="top">
                <table width="100%" cellpadding="0" cellspacing="0" style="border: 3px solid #2a6fb0; background: #f0f6ff; height: 125px;">
                    <tr>
                        <td class="box-header-cell" valign="middle" style="height: 1px;">{{ optional($albaran->cliente)->empresa_nombre ?? 'Cliente' }}</td>
                    </tr>
                    <tr>
                        <td class="box-body-cell" valign="top">
                            <strong>{{ optional($albaran->cliente)->direccion ?? '' }}</strong><br>
                            <strong>{{ optional($albaran->cliente)->provincia ?? '' }}</strong><br>
                            <strong>{{ optional($albaran->cliente)->codigo_postal ?? '' }} {{ optional($albaran->cliente)->localidad ?? '' }}</strong><br>
                            <strong>{{ optional($albaran->cliente)->cif_nif ?? '' }}</strong>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    @php
        $imputacionesBolsas = $albaran->relationLoaded('imputacionesBolsas')
            ? $albaran->imputacionesBolsas
            : $albaran->imputacionesBolsas()->with('bolsa.presupuesto')->orderBy('orden')->get();

        $pedidosImputados = $albaran->relationLoaded('pedidosClientes')
            ? $albaran->pedidosClientes
            : (method_exists($albaran, 'pedidosClientes') ? $albaran->pedidosClientes()->with('presupuesto')->get() : collect());

        $numeroPedidoReferencia = $pedidosImputados
            ->map(fn ($ped) => trim((string) ($ped->referencia_manual ?: ($ped->numero_pedido ?? ''))))
            ->filter()
            ->unique()
            ->implode(', ');

        if ($numeroPedidoReferencia === '') {
            $numeroPedidoReferencia = trim((string) ($albaran->pedido_cliente ?? ''));
        }
        if ($numeroPedidoReferencia === '' && $imputacionesBolsas->isNotEmpty()) {
            $numeroPedidoReferencia = $imputacionesBolsas
                ->map(fn ($imp) => trim((string) ($imp->bolsa?->numero ?? '')))
                ->filter()
                ->unique()
                ->implode(', ');
        }
    @endphp

    <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 15px;">
        <tr>
            <td width="23.5%" valign="top">
                <div class="meta-header">DOCUMENTO</div>
                <div class="meta-body">ALBARÁN</div>
            </td>
            
            <td width="2%"></td> <td width="23.5%" valign="top">
                <div class="meta-header">NÚMERO</div>
                <div class="meta-body">{{ $albaran->numero ?? '' }}</div>
            </td>
            
            <td width="2%"></td> <td width="23.5%" valign="top">
                <div class="meta-header">FECHA</div>
                <div class="meta-body">{{ optional($albaran->fecha)->format('d/m/Y') ?? ($albaran->fecha ?? '') }}</div>
            </td>

            <td width="2%"></td> <td width="23.5%" valign="top">
                <div class="meta-header">Nº DE PEDIDO</div>
                <div class="meta-body">{{ $numeroPedidoReferencia }}</div>
            </td>
        </tr>
    </table>

    @php
        $lineasValidas = collect((array) $albaran->lista_articulos)->filter(function ($line) {
            if (!is_array($line)) { return false; }
            $descripcion = trim((string) ($line['descripcion'] ?? ''));
            $articulo = trim((string) ($line['articulo'] ?? ''));
            $cantidad = (float) ($line['cantidad'] ?? 0);
            $precioUnitario = (float) ($line['precio_unitario'] ?? ($line['precio'] ?? 0));
            $total = (float) ($line['total'] ?? 0);
            return $descripcion !== '' || $articulo !== '' || $cantidad > 0 || $precioUnitario > 0 || $total > 0;
        })->values();

        // --- LÓGICA DE COMPRESIÓN DINÁMICA ---
        $usarFormatoCompacto = false;
        $totalLineasVisuales = 0;

        foreach($lineasValidas as $line) {
            $texto = trim((string) ($line['descripcion'] ?? $line['articulo'] ?? ''));
            $longitud = strlen($texto);
            $saltosLinea = substr_count($texto, "\n");
            
            // Estimamos el espacio visual consumido
            $lineasEstimadas = $saltosLinea + ceil($longitud / 80) + 1;
            $totalLineasVisuales += $lineasEstimadas;

            // Si hay mucho texto, activamos el formato compacto
            if ($longitud > 250 || $totalLineasVisuales > 15) {
                $usarFormatoCompacto = true;
                break; 
            }
        }
    @endphp

    @php
        $valorado = $valorado ?? true;
        $imputacionesMixtas = collect();

        foreach ($imputacionesBolsas as $imp) {
            $bolsa = $imp->bolsa;
            $imputacionesMixtas->push([
                'origen' => 'Bolsa',
                'referencia' => $bolsa?->numero ?: ('Bolsa #' . $imp->bolsa_id),
                'detalle' => $bolsa?->tipo_bolsa ?: 'GENERAL',
                'presupuesto' => $bolsa?->presupuesto?->numero ?: '-',
                'importe' => (float) $imp->importe_imputado,
            ]);
        }

        foreach ($pedidosImputados as $ped) {
            $montoPedido = (float) ($ped->pivot->importe_imputado ?? 0);
            if ($montoPedido <= 0.001 && $imputacionesBolsas->isEmpty() && $pedidosImputados->count() === 1) {
                $montoPedido = (float) $albaran->total;
            }
            $refPedido = trim((string) ($ped->numero_pedido ?: ('Pedido #' . $ped->id)));
            $detallePedido = trim((string) ($ped->referencia_manual ?? '')) !== ''
                ? 'Ref.: ' . trim((string) $ped->referencia_manual)
                : 'Pedido de cliente';

            $imputacionesMixtas->push([
                'origen' => 'Pedido',
                'referencia' => $refPedido,
                'detalle' => $detallePedido,
                'presupuesto' => $ped->presupuesto?->numero ?: '-',
                'importe' => $montoPedido,
            ]);
        }
    @endphp
    @if ($lineasValidas->isNotEmpty())
        <table class="doc-table {{ $usarFormatoCompacto ? 'compact' : '' }}">
            <thead>
                <tr>
                    <th width="5%">Pos.</th>
                    <th width="{{ $valorado ? '49%' : '75%' }}">Descripción</th>
                    <th width="{{ $valorado ? '9%' : '10%' }}" style="text-align:right;">Cant.</th>
                    <th width="{{ $valorado ? '7%' : '10%' }}" style="text-align:center;">Ud.</th>
                    @if ($valorado)
                        <th width="14%" style="text-align:right;">Precio</th>
                        <th width="16%" style="text-align:right;">Total</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($lineasValidas as $i => $line)
                    @php
                        $esModoImporte = ($line['modo_consumo'] ?? 'cantidad') === 'importe';
                        $lineTotal = (float) ($line['total'] ?? 0);
                        if ($esModoImporte) {
                            $cantidad = 1.0;
                            $precioConMargen = $lineTotal;
                        } else {
                            $cantidad = (float) ($line['cantidad'] ?? 0);
                            $precioUnitario = (float) ($line['precio_unitario'] ?? ($line['precio'] ?? 0));
                            $margen = (float) ($line['margen'] ?? 0);
                            $precioConMargen = isset($line['precio_con_margen']) ? (float) $line['precio_con_margen'] : ($precioUnitario * (1 + ($margen / 100)));
                        }
                        $medida = $line['medida'] ?? ($line['unidad'] ?? null);
                        $medida = is_string($medida) ? trim($medida) : $medida;

                        // --- LIMPIEZA DE SÍMBOLOS '&' ---
                        $textoDesc = $line['descripcion'] ?? $line['articulo'] ?? '';
                        $textoLimpio = preg_replace('/&{2,}/', '', $textoDesc);
                        $textoLimpio = preg_replace('/^\s*&\s*$/m', '', $textoLimpio);
                    @endphp
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td style="white-space: pre-wrap;">{!! nl2br(e($textoLimpio)) !!}</td>
                        <td align="right" class="evitar-salto">{{ number_format($cantidad, 2, ',', '.') }}</td>
                        <td align="center">{{ $medida ? e($medida) : '' }}</td>
                        @if ($valorado)
                            <td align="right" class="evitar-salto">{{ number_format($precioConMargen, 2, ',', '.') }} €</td>
                            <td align="right" class="evitar-salto">{{ number_format($lineTotal, 2, ',', '.') }} €</td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    @elseif ($imputacionesMixtas->isNotEmpty())
        <table class="doc-table">
            <thead>
                <tr>
                    <th width="{{ $valorado ? '7%' : '9%' }}">Pos.</th>
                    <th width="{{ $valorado ? '12%' : '14%' }}">Origen</th>
                    <th width="{{ $valorado ? '28%' : '35%' }}">Referencia</th>
                    <th width="{{ $valorado ? '17%' : '20%' }}">Tipo / Detalle</th>
                    <th width="{{ $valorado ? '16%' : '22%' }}">Presupuesto</th>
                    @if ($valorado)
                        <th width="20%" style="text-align:right;">Importe Cargado</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($imputacionesMixtas as $i => $item)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td><strong>{{ $item['origen'] }}</strong></td>
                        <td><strong>{{ $item['referencia'] }}</strong></td>
                        <td>{{ $item['detalle'] }}</td>
                        <td>{{ $item['presupuesto'] }}</td>
                        @if ($valorado)
                            <td align="right" class="evitar-salto"><strong>{{ number_format((float) $item['importe'], 2, ',', '.') }} €</strong></td>
                        @endif
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    @if (trim((string) ($albaran->descripcion ?? '')) !== '')
        <table width="100%" cellpadding="0" cellspacing="0" style="border: 2px solid #2a6fb0; background: #ffffff; margin-top: 10px; margin-bottom: 18px; font-family: Arial, Helvetica, sans-serif;">
            <tr>
                <td class="box-header-cell" valign="middle" style="height: 1px; font-family: Arial, Helvetica, sans-serif;">DESCRIPCIÓN DE LA ENTREGA O SERVICIO PRESTADO</td>
            </tr>
            <tr>
                <td valign="top" style="padding: 12px 14px; min-height: 180px; height: 180px; font-family: Arial, Helvetica, sans-serif; font-size: 12px; color: #17385d; line-height: 1.45; background: #ffffff;">
                    {!! nl2br(e(trim((string) $albaran->descripcion))) !!}
                </td>
            </tr>
        </table>
    @endif

    @if ($valorado)
        <div class="total-block">
            <table width="100%" cellpadding="0" cellspacing="0" style="margin-bottom: 15px;">
                <tr>
                    <td align="right">
                        <div class="total-box">
                            <span class="total-box__label">Importe Total:</span>
                            <span class="total-box__value">{{ number_format((float) ($albaran->total ?? 0), 2, ',', '.') }} €</span>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
    @endif

</body>
</html>