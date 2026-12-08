<?php

namespace App\Http\Requests\Faturacao;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFacturaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id'            => 'required|exists:faturacao_clientes,id',
            'episodio_id'           => 'nullable|exists:episodios,id',
            'data_vencimento'       => 'nullable|date',
            'moeda'                 => 'nullable|string|max:10',
            'desconto'              => 'nullable|numeric|min:0',
            'observacoes'           => 'nullable|string|max:10000',
            'itens'                 => 'required|array|min:1',
            'itens.*.tipo_item'     => 'required|string|in:servico,produto',
            'itens.*.descricao'     => 'required|string|max:255',
            'itens.*.quantidade'    => 'required|numeric|min:0.0001',
            'itens.*.preco_unitario' => 'required|numeric|min:0',
            'itens.*.produto_id'    => 'nullable|exists:estoque_produtos,id',
            'status'                => 'nullable|string|in:activo,inactivo',
        ];
    }

    public function messages(): array
    {
        return [
            'cliente_id.required' => 'Cliente obrigatório.',
            'itens.required'      => 'Adicione pelo menos um item.',
        ];
    }
}
