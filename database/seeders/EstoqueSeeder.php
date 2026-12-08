<?php

namespace Database\Seeders;

use App\Models\EstoqueCategoria;
use App\Models\EstoqueProduto;
use App\Models\EstoqueLote;
use App\Models\EstoqueMovimento;
use Illuminate\Database\Seeder;

class EstoqueSeeder extends Seeder
{
    public function run(): void
    {
        // Categoria: Hematologia
        $categHemato = EstoqueCategoria::create([
            'nome'           => 'Hematologia',
            'descricao'      => 'Produtos para análises hematológicas',
            'status'         => 'activo',
            'user_id_criacao' => 1,
        ]);

        // Categoria: Bioquímica
        $categBioquim = EstoqueCategoria::create([
            'nome'           => 'Bioquímica',
            'descricao'      => 'Produtos para análises bioquímicas',
            'status'         => 'activo',
            'user_id_criacao' => 1,
        ]);

        // Categoria: Medicamentos
        $categMed = EstoqueCategoria::create([
            'nome'           => 'Medicamentos',
            'descricao'      => 'Medicamentos diversos',
            'status'         => 'activo',
            'user_id_criacao' => 1,
        ]);

        // Produto 1: Glicose
        $prodGlicose = EstoqueProduto::create([
            'categoria_id'           => $categBioquim->id,
            'codigo_produto'         => 'GLI001',
            'nome'                   => 'Glicose 500mg',
            'descricao'              => 'Solução de glicose para análise',
            'tipo'                   => 'medicamento',
            'unidade'                => 'ml',
            'requer_lote'            => true,
            'preco_venda_padrao'     => 25.50,
            'preco_custo_padrao'     => 12.00,
            'status'                 => 'activo',
            'user_id_criacao'        => 1,
        ]);

        // Lote para Glicose
        $lotGli = EstoqueLote::create([
            'produto_id'      => $prodGlicose->id,
            'lote_codigo'     => 'GLI-2024-001',
            'data_validade'   => now()->addYears(2),
            'quantidade_inicial' => 100,
            'status'          => 'activo',
            'user_id_criacao' => 1,
        ]);

        EstoqueMovimento::create([
            'produto_id'      => $prodGlicose->id,
            'lote_id'         => $lotGli->id,
            'tipo_movimento'  => 'entrada',
            'quantidade'      => 100,
            'custo_unitario'  => 12.00,
            'referencia_tipo' => 'estoque_lote',
            'referencia_id'   => $lotGli->id,
            'observacoes'     => 'Entrada por registo de lote',
            'user_id_criacao' => 1,
            'status'          => 'activo',
        ]);

        // Produto 2: Amoxicilina
        $prodAmox = EstoqueProduto::create([
            'categoria_id'           => $categMed->id,
            'codigo_produto'         => 'AMX001',
            'nome'                   => 'Amoxicilina 500mg',
            'descricao'              => 'Antibiótico beta-lactâmico',
            'tipo'                   => 'medicamento',
            'unidade'                => 'comprimido',
            'requer_lote'            => true,
            'preco_venda_padrao'     => 15.00,
            'preco_custo_padrao'     => 8.00,
            'status'                 => 'activo',
            'user_id_criacao'        => 1,
        ]);

        $lotAmox = EstoqueLote::create([
            'produto_id'      => $prodAmox->id,
            'lote_codigo'     => 'AMX-2024-001',
            'data_validade'   => now()->addYears(3),
            'quantidade_inicial' => 500,
            'status'          => 'activo',
            'user_id_criacao' => 1,
        ]);

        EstoqueMovimento::create([
            'produto_id'      => $prodAmox->id,
            'lote_id'         => $lotAmox->id,
            'tipo_movimento'  => 'entrada',
            'quantidade'      => 500,
            'custo_unitario'  => 8.00,
            'referencia_tipo' => 'estoque_lote',
            'referencia_id'   => $lotAmox->id,
            'observacoes'     => 'Entrada por registo de lote',
            'user_id_criacao' => 1,
            'status'          => 'activo',
        ]);

        // Produto 3: Paracetamol
        $prodPara = EstoqueProduto::create([
            'categoria_id'           => $categMed->id,
            'codigo_produto'         => 'PARA001',
            'nome'                   => 'Paracetamol 500mg',
            'descricao'              => 'Analgésico e antitérmico',
            'tipo'                   => 'medicamento',
            'unidade'                => 'comprimido',
            'requer_lote'            => true,
            'preco_venda_padrao'     => 10.00,
            'preco_custo_padrao'     => 5.50,
            'status'                 => 'activo',
            'user_id_criacao'        => 1,
        ]);

        $lotPara = EstoqueLote::create([
            'produto_id'      => $prodPara->id,
            'lote_codigo'     => 'PARA-2024-001',
            'data_validade'   => now()->addYears(2),
            'quantidade_inicial' => 1000,
            'status'          => 'activo',
            'user_id_criacao' => 1,
        ]);

        EstoqueMovimento::create([
            'produto_id'      => $prodPara->id,
            'lote_id'         => $lotPara->id,
            'tipo_movimento'  => 'entrada',
            'quantidade'      => 1000,
            'custo_unitario'  => 5.50,
            'referencia_tipo' => 'estoque_lote',
            'referencia_id'   => $lotPara->id,
            'observacoes'     => 'Entrada por registo de lote',
            'user_id_criacao' => 1,
            'status'          => 'activo',
        ]);

        echo "✅ EstoqueSeeder: 3 categorias, 3 produtos, 3 lotes criados!\\n";
    }
}
