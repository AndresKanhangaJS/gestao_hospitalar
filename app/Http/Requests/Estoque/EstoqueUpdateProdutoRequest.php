<?php

namespace App\Http\Requests\Estoque;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProdutoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $produtoId = $this->route('produto')->id ?? decodificar($this->route('produto'));

        return [
            'categoria_id'       => 'required|exists:estoque_categorias,id',
            'codigo_produto'     => "required|string|max:50|unique:estoque_produtos,codigo_produto,{$produtoId}",
            'nome'               => 'required|string|max:255',
            'descricao'          => 'nullable|string|max:1000',
            'tipo'               => 'required|string|max:50|in:medicamento,consumivel,servico',
            'unidade'            => 'nullable|string|max:20',
            'requer_lote'        => 'nullable|boolean',
            'preco_venda_padrao' => 'nullable|numeric|min:0',
            'preco_custo_padrao' => 'nullable|numeric|min:0',
            'status'             => 'nullable|string|in:activo,inactivo',
        ];
    }

    public function messages(): array
    {
        return [
            'categoria_id.required'     => 'Categoria obrigatória.',
            'codigo_produto.unique'     => 'Este código já existe.',
            'nome.required'             => 'Nome do produto obrigatório.',
        ];
    }
}
