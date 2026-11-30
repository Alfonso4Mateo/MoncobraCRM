<?php

namespace App\Http\Requests\Bolsa;

use App\Models\Cliente;
use App\Models\Presupuesto;
use Illuminate\Foundation\Http\FormRequest;

class StoreBolsaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() && $this->user()->can('pedidos.manage');
    }

    public function rules(): array
    {
        $proyectoId = (int) $this->session()->get('active_proyecto_id');

        return [
            'id_cliente' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) use ($proyectoId) {
                    $exists = Cliente::where('id', $value)
                        ->where('proyecto_id', $proyectoId)
                        ->whereNull('deleted_at')
                        ->exists();
                    if (!$exists) {
                        $fail('El cliente seleccionado no pertenece al proyecto activo.');
                    }
                },
            ],
            'presupuesto_id' => [
                'required',
                'integer',
                function ($attribute, $value, $fail) use ($proyectoId) {
                    $presupuesto = Presupuesto::where('id', $value)
                        ->where('proyecto_id', $proyectoId)
                        ->whereNull('deleted_at')
                        ->first();
                    if (!$presupuesto) {
                        $fail('El presupuesto seleccionado no pertenece al proyecto activo.');
                    } elseif ($this->input('id_cliente') && (int) $presupuesto->cliente_id !== (int) $this->input('id_cliente')) {
                        $fail('El presupuesto seleccionado no pertenece al cliente seleccionado.');
                    }
                },
            ],
            'numero' => ['nullable', 'string', 'max:80'],
            'tipo_bolsa' => ['nullable', 'string', 'max:60'],
            'total' => ['required', 'numeric', 'gt:0', 'max:1000000000'],
            'fecha' => ['nullable', 'date'],
        ];
    }

    public function messages(): array
    {
        return [
            'id_cliente.required' => 'Debes seleccionar un cliente.',
            'presupuesto_id.required' => 'Debes asociar un presupuesto al pedido bolsa.',
            'total.required' => 'El importe total de la bolsa es obligatorio.',
            'total.gt' => 'El importe total de la bolsa debe ser mayor que cero.',
        ];
    }
}
