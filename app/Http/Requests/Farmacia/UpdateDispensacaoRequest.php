<?php

namespace App\Http\Requests\Farmacia;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDispensacaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'episodio_id'            => 'nullable|exists:episodios,id',
            'cliente_id'             => 'nullable|exists:faturacao_clientes,id',
            'itens'                  => 'required|array|min:1',
            'itens.*.produto_id'     => 'required|exists:estoque_produtos,id',
            'itens.*.lote_id'        => 'required|exists:estoque_lotes,id',
            'itens.*.quantidade'     => 'required|numeric|min:0.0001',
            'itens.*.preco_unitario' => 'nullable|numeric|min:0',
            'observacoes'            => 'nullable|string|max:1000',
        ];
    }

    public function messages(): array
    {
        return [
            'itens.required' => 'Adicione pelo menos um item.',
        ];
    }
}
