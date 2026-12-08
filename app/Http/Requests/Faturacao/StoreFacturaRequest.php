<?php

namespace App\Http\Requests\Faturacao;

use Illuminate\Foundation\Http\FormRequest;

class StoreFacturaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id'                        => 'required|exists:faturacao_clientes,id',
            'episodio_id'                       => 'nullable|exists:episodios,id',
            'farmacia_dispensacao_id'           => 'nullable|exists:farmacia_dispensacoes,id',
            'tipo_documento'                    => 'nullable|string|in:factura,recibo,factura_recibo,proforma,nota_credito',
            'fatura_origem_id'                  => 'nullable|exists:faturacao_faturas,id',
            'motivo_nota_credito'               => 'nullable|string|max:10000',
            'data_vencimento'                   => 'nullable|date',
            'moeda'                             => 'nullable|string|max:10',
            'desconto'                          => 'nullable|numeric|min:0',
            'observacoes'                       => 'nullable|string|max:10000',
            'itens'                             => 'required|array|min:1',
            'itens.*.tipo_item'                 => 'required|string|in:servico,produto',
            'itens.*.descricao'                 => 'required|string|max:255',
            'itens.*.quantidade'                => 'required|numeric|min:0.0001',
            'itens.*.preco_unitario'            => 'required|numeric|min:0',
            'itens.*.produto_id'                => 'nullable|exists:estoque_produtos,id',
            'itens.*.farmacia_dispensacao_item_id' => 'nullable|exists:farmacia_dispensacao_itens,id',
        ];
    }

    public function messages(): array
    {
        return [
            'cliente_id.required'             => 'Cliente obrigatório.',
            'itens.required'                  => 'Adicione pelo menos um item à fatura.',
            'itens.*.descricao.required'      => 'Descrição obrigatória em cada item.',
            'itens.*.quantidade.required'     => 'Quantidade obrigatória em cada item.',
            'itens.*.preco_unitario.required' => 'Preço unitário obrigatório em cada item.',
        ];
    }
}
