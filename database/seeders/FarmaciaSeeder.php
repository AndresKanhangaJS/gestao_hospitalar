<?php

namespace Database\Seeders;

use App\Models\FarmaciaDispensacao;
use App\Models\FarmaciaDispensacaoItem;
use App\Models\EstoqueProduto;
use App\Models\EstoqueLote;
use App\Models\FaturacaoCliente;
use App\Models\Paciente;
use Illuminate\Database\Seeder;

class FarmaciaSeeder extends Seeder
{
    public function run(): void
    {
        // Obter um paciente e produto existente
        $paciente = Paciente::where('status', 'activo')->first();
        $produto = EstoqueProduto::where('status', 'activo')->first();
        $lote = EstoqueLote::where('status', 'activo')->first();

        if (!$paciente || !$produto || !$lote) {
            echo "⚠️ FarmaciaSeeder: Faltam dados (paciente/produto/lote). Saltando...\\n";
            return;
        }

        // Criar cliente para o paciente
        $cliente = FaturacaoCliente::firstOrCreate([
            'tipo_cliente' => 'paciente',
            'paciente_id'  => $paciente->id,
        ], [
            'nome'            => $paciente->nome_completo,
            'tipo_documento'  => $paciente->tipo_documento,
            'numero_documento' => $paciente->numero_documento,
            'telefone'        => $paciente->telefone,
            'email'           => $paciente->email,
            'morada'          => $paciente->morada,
            'status'          => 'activo',
            'user_id_criacao' => 1,
        ]);

        // Dispensação de exemplo
        $dispensacao = FarmaciaDispensacao::create([
            'codigo_dispensacao' => 'FD-' . date('Ymd') . '-ABC123',
            'episodio_id'        => null,
            'paciente_id'        => $paciente->id,
            'cliente_id'         => $cliente->id,
            'user_id_criacao'    => 1,
            'situacao'           => 'Entregue',
            'data_dispensacao'   => now(),
            'observacoes'        => 'Dispensação de seed',
            'total'              => 0,
            'status'             => 'activo',
        ]);

        // Item de dispensação
        $quantidade = 5;
        $preco = 15.00;
        $valor_total = $quantidade * $preco;

        $item = FarmaciaDispensacaoItem::create([
            'dispensacao_id'       => $dispensacao->id,
            'produto_id'           => $produto->id,
            'lote_id'              => $lote->id,
            'quantidade_solicitada' => $quantidade,
            'quantidade_dispensada' => $quantidade,
            'preco_unitario'       => $preco,
            'valor_total'          => $valor_total,
            'status'               => 'activo',
        ]);

        $dispensacao->update(['total' => $valor_total]);

        echo "✅ FarmaciaSeeder: 1 dispensação com item criada!\\n";
    }
}
