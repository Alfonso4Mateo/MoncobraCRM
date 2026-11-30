<?php

namespace App\Http\Requests\Albaran\Concerns;

use App\Models\Bolsa;
use App\Models\Cliente;
use App\Models\PedidoCliente;
use Illuminate\Validation\Validator;

trait ValidatesAlbaranImputaciones
{
    public function rules(): array
    {
        $proyectoId = (int) $this->session()->get('active_proyecto_id');

        return [
            'cliente_id' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) use ($proyectoId) {
                    $exists = Cliente::where('id', $value)
                        ->where('proyecto_id', $proyectoId)
                        ->whereNull('deleted_at')
                        ->exists();
                    if (!$exists) {
                        $fail('El cliente seleccionado no es válido o no pertenece al proyecto activo.');
                    }
                },
            ],
            'fecha' => ['required', 'date'],
            'numero' => ['nullable', 'string', 'max:50'],
            'pedido_cliente' => ['nullable', 'string', 'max:255'],
            'ot' => ['nullable', 'string', 'max:255'],
            'titulo' => ['nullable', 'string', 'max:255'],
            'descripcion' => ['nullable', 'string'],
            'lista_articulos' => ['nullable', 'string'],
            'estado' => ['nullable', 'string', 'in:pendiente,comprometido,facturado'],
            'importe_total' => ['required', 'numeric', 'gt:0'],
            'imputaciones' => ['nullable', 'array'],
            'imputaciones.*.bolsa_id' => [
                'required',
                'integer',
                'distinct',
                function ($attribute, $value, $fail) use ($proyectoId) {
                    $bolsa = Bolsa::where('id', $value)
                        ->where('proyecto_id', $proyectoId)
                        ->first();
                    if (!$bolsa) {
                        $fail('La bolsa seleccionada no pertenece al proyecto activo.');
                    } elseif ($this->input('cliente_id') && (int) $bolsa->id_cliente !== (int) $this->input('cliente_id')) {
                        $fail('La bolsa seleccionada no pertenece al cliente indicado.');
                    }
                },
            ],
            'imputaciones.*.importe_imputado' => ['required', 'numeric', 'gt:0'],
            'imputaciones.*.orden' => ['nullable', 'integer', 'min:0'],
            'imputaciones_pedidos' => ['nullable', 'array'],
            'imputaciones_pedidos.*.pedido_id' => [
                'required',
                'integer',
                'distinct',
                function ($attribute, $value, $fail) use ($proyectoId) {
                    $pedido = PedidoCliente::where('id', $value)
                        ->where('proyecto_id', $proyectoId)
                        ->whereNull('deleted_at')
                        ->first();
                    if (!$pedido) {
                        $fail('El pedido seleccionado no pertenece al proyecto activo.');
                    } elseif ($this->input('cliente_id') && (int) $pedido->id_cliente !== (int) $this->input('cliente_id')) {
                        $fail('El pedido seleccionado no pertenece al cliente indicado.');
                    }
                },
            ],
            'imputaciones_pedidos.*.importe_imputado' => ['required', 'numeric', 'gt:0'],
            'imputaciones_pedidos.*.orden' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function ($validator) {
            $total = (float) $this->input('importe_total', 0);
            $imputacionesBolsas = $this->input('imputaciones', []);
            $imputacionesPedidos = $this->input('imputaciones_pedidos', []);

            $bolsasList = is_array($imputacionesBolsas) ? $imputacionesBolsas : [];
            $pedidosList = is_array($imputacionesPedidos) ? $imputacionesPedidos : [];

            if (count($bolsasList) + count($pedidosList) === 0) {
                $validator->errors()->add(
                    'imputaciones',
                    'Debes imputar el albarán al menos a una bolsa o a un pedido de cliente.'
                );
                return;
            }

            $suma = 0.0;
            foreach ($bolsasList as $imp) {
                $suma += (float) ($imp['importe_imputado'] ?? 0);
            }
            foreach ($pedidosList as $imp) {
                $suma += (float) ($imp['importe_imputado'] ?? 0);
            }

            if (abs(round($suma, 2) - round($total, 2)) > 0.005) {
                $diff = round($total - $suma, 2);
                $validator->errors()->add(
                    'imputaciones',
                    'El reparto total entre bolsas y pedidos debe coincidir exactamente con el importe del albarán (' . number_format($total, 2, ',', '.') . ' €). Descuadre actual: ' . number_format($diff, 2, ',', '.') . ' €.'
                );
            }

            $rawLineas = json_decode((string) $this->input('lista_articulos', '[]'), true);
            $lineas = is_array($rawLineas) ? array_values(array_filter($rawLineas, 'is_array')) : [];

            if ($lineas !== []) {
                $sumLineas = round(collect($lineas)->sum(fn ($l) => (float) ($l['total'] ?? 0)), 2);
                if ($sumLineas > round($total, 2) + 0.005) {
                    $validator->errors()->add(
                        'lista_articulos',
                        'Has superado el límite establecido: las líneas a facturar (' . number_format($sumLineas, 2, ',', '.') . ' €) superan el importe total del albarán (' . number_format($total, 2, ',', '.') . ' €).'
                    );
                }
            }
        });
    }

    public function messages(): array
    {
        return [
            'cliente_id.required' => 'Debes seleccionar un cliente.',
            'fecha.required' => 'La fecha del albarán es obligatoria.',
            'importe_total.required' => 'El importe total del albarán es obligatorio.',
            'importe_total.gt' => 'El importe total debe ser estrictamente mayor que cero.',
            'archivo_pdf.mimes' => 'El archivo adjunto debe ser en formato PDF.',
            'archivo_pdf.max' => 'El archivo PDF no puede superar los 20 MB.',
            'imputaciones.*.bolsa_id.distinct' => 'No puedes imputar a la misma bolsa en más de una fila.',
            'imputaciones.*.importe_imputado.gt' => 'El importe imputado en cada bolsa debe ser estrictamente mayor que cero.',
            'imputaciones_pedidos.*.pedido_id.distinct' => 'No puedes imputar al mismo pedido en más de una fila.',
            'imputaciones_pedidos.*.importe_imputado.gt' => 'El importe imputado en cada pedido debe ser estrictamente mayor que cero.',
        ];
    }
}
