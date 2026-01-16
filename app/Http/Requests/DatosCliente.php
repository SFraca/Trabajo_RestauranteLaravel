<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DatosCliente extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre' => 'required|string|max:255',
            'telefono' => ['required', 'regex:/^[6789]\d{8}$/'],
            'tarjetaCredito' => 'required|digits_between:13,19',
            'idEmpresa' => 'required|exists:empresa_deliveries,id',
        ];
    }
}
