<?php

namespace App\Http\Requests\Farmacia;

use Illuminate\Foundation\Http\FormRequest;

class StoreDispensacaoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'episodio_id'                    => 'nullable|exists:episodios,id',
            'cliente_id'                     => 'nullable|exists:faturacao_clientes,id',
            'cliente_nome'                   => 'required_if:cliente_id,',
            'cliente_tipo_documento'         => 'nullable|string|max:50',
            'cliente_numero_documento'       => 'nullable|string|max:30',
            'cliente_telefone'               => 'nullable|string|max:20',
            'cliente_email'                  => 'nullable|email|max:255',
            'itens'                          => 'required|array|min:1',
            'itens.*.produto_id'             => 'required|exists:estoque_produtos,id',
            'itens.*.lote_id'                => 'required|exists:estoque_lotes,id',
            'itens.*.quantidade'             => 'required|numeric|min:0.0001',
            'itens.*.preco_unitario'         => 'nullable|numeric|min:0',
            'observacoes'                    => 'nullable|string|max:1000',
            'criar_fatura'                   => 'nullable|boolean',
            'moeda'                          => 'nullable|string|max:10',
        ];
    }

    public function messages(): array
    {
        return [
            'itens.required'        => 'Adicione pelo menos um item.',
            'itens.min'             => 'Adicione pelo menos um item.',
            'cliente_nome.required_if' => 'Forneça um nome de cliente (externo).',
            'itens.*.produto_id.required' => 'Produto obrigatório em cada item.',
            'itens.*.quantidade.required' => 'Quantidade obrigatória em cada item.',
        ];
    }
}
