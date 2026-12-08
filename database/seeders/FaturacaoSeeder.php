<?php

namespace Database\Seeders;

use App\Models\FaturacaoCliente;
use App\Models\FaturacaoFatura;
use App\Models\FaturacaoFaturaItem;
use App\Models\Paciente;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FaturacaoSeeder extends Seeder
{
    public function run(): void
    {
        $paciente = Paciente::where('status', 'activo')->first();

        if (!$paciente) {
            echo "⚠️ FaturacaoSeeder: Nenhum paciente. Saltando...\\n";
            return;
        }

        // Cliente
        $cliente = FaturacaoCliente::firstOrCreate([
            'tipo_cliente' => 'paciente',
            'paciente_id'  => $paciente->id,
        ], [
            'nome'            => $paciente->nome_completo,
            'tipo_documento'  => $paciente->tipo_documento,
            'numero_documento' => $paciente->numero_documento,
            'status'          => 'activo',
            'user_id_criacao' => 1,
        ]);

        // Fatura
        $codigo = 'FAT-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        $subtotal = 150.00;
        $desconto = 10.00;
        $total = $subtotal - $desconto;

        $fatura = FaturacaoFatura::create([
            'codigo_fatura'    => $codigo,
            'tipo_documento'   => 'factura',
            'cliente_id'       => $cliente->id,
            'paciente_id'      => $paciente->id,
            'data_vencimento'  => now()->addDays(15),
            'moeda'            => 'AOA',
            'subtotal'         => $subtotal,
            'desconto'         => $desconto,
            'total'            => $total,
            'total_pago'       => 0,
            'situacao'         => 'Emitida',
            'status'           => 'activo',
            'user_id_criacao'  => 1,
            'observacoes'      => 'Fatura de seed',
        ]);

        // Items
        FaturacaoFaturaItem::create([
            'fatura_id'        => $fatura->id,
            'tipo_item'        => 'servico',
            'descricao'        => 'Consulta Médica',
            'quantidade'       => 1,
            'preco_unitario'   => 100.00,
            'total_item'       => 100.00,
            'status'           => 'activo',
        ]);

        FaturacaoFaturaItem::create([
            'fatura_id'        => $fatura->id,
            'tipo_item'        => 'servico',
            'descricao'        => 'Taxa Administrativa',
            'quantidade'       => 1,
            'preco_unitario'   => 50.00,
            'total_item'       => 50.00,
            'status'           => 'activo',
        ]);

        echo "✅ FaturacaoSeeder: 1 fatura com 2 itens criada!\\n";
    }
}
