<?php

namespace App\Http\Requests\Estoque;

use Illuminate\Foundation\Http\FormRequest;

class UpdateLoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'lote_codigo'        => 'required|string|max:100',
            'data_validade'      => 'nullable|date',
            'quantidade_inicial' => 'required|numeric|min:0.0001',
            'custo_unitario'     => 'nullable|numeric|min:0',
            'status'             => 'nullable|string|in:activo,inactivo',
        ];
    }

    public function messages(): array
    {
        return [
            'lote_codigo.required' => 'Código do lote obrigatório.',
        ];
    }
}
