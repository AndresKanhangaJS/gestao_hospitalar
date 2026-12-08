<?php

namespace App\Http\Requests\Estoque;

use Illuminate\Foundation\Http\FormRequest;

class StoreMovimentoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'produto_id'     => 'required|exists:estoque_produtos,id',
            'lote_id'        => 'nullable|exists:estoque_lotes,id',
            'tipo_movimento' => 'required|string|in:entrada,ajuste_positivo,saida,ajuste_negativo,dispensacao,venda,consumo',
            'quantidade'     => 'required|numeric|min:0.0001',
            'custo_unitario' => 'nullable|numeric|min:0',
            'observacoes'    => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'produto_id.required'     => 'Produto obrigatório.',
            'tipo_movimento.required' => 'Tipo de movimento obrigatório.',
            'quantidade.required'     => 'Quantidade obrigatória.',
        ];
    }
}
