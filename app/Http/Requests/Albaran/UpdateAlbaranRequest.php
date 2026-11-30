<?php

namespace App\Http\Requests\Albaran;

use App\Http\Requests\Albaran\Concerns\ValidatesAlbaranImputaciones;
use Illuminate\Foundation\Http\FormRequest;

class UpdateAlbaranRequest extends FormRequest
{
    use ValidatesAlbaranImputaciones;

    public function authorize(): bool
    {
        return $this->user() && $this->user()->can('albaranes.manage');
    }
}
