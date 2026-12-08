<?php

namespace App\Http\Requests\Faturacao;

use Illuminate\Foundation\Http\FormRequest;

class StorePagamentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'forma_pagamento' => 'required|string|max:30|in:dinheiro,cartao,transferencia,cheque,voucher,outro',
            'valor'           => 'required|numeric|min:0.01',
            'data_pagamento'  => 'nullable|date',
            'referencia'      => 'nullable|string|max:120',
        ];
    }

    public function messages(): array
    {
        return [
            'forma_pagamento.required' => 'Forma de pagamento obrigatória.',
            'valor.required'           => 'Valor obrigatório.',
            'valor.min'                => 'Valor deve ser maior que 0.',
        ];
    }
}
