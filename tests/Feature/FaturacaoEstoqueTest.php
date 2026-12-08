<?php

namespace Tests\Feature;

use App\Models\EstoqueCategoria;
use App\Models\EstoqueLocal;
use App\Models\EstoqueProduto;
use App\Models\EstoqueSaldo;
use App\Models\FaturacaoFatura;
use App\Services\Estoque\SaldoEstoqueService;

class FaturacaoEstoqueTest extends HospitalTestCase
{
    private function fatura(float $total = 1000.0, array $extra = []): FaturacaoFatura
    {
        static $n = 0;
        $n++;

        $userId = $this->utilizador('Administrador')->id;
        $cliente = \App\Models\FaturacaoCliente::create([
            'tipo_cliente' => 'externo', 'nome' => "Cliente {$n}", 'user_id_criacao' => $userId,
        ]);

        return FaturacaoFatura::create($extra + [
            'cliente_id' => $cliente->id,
            'codigo_fatura' => "FAT-TESTE-{$n}",
            'tipo_documento' => 'factura',
            'subtotal' => $total,
            'total' => $total,
            'situacao' => 'Emitida',
            'user_id_criacao' => $userId,
        ]);
    }

    private function pagar(FaturacaoFatura $f, float $valor, $user)
    {
        return $this->actingAs($user)->postJson(route('faturacao_pagamentos.store', codificar($f->id)), [
            'forma_pagamento' => 'numerario', 'valor' => $valor,
        ]);
    }

    public function test_pagamento_parcial_e_total_actualizam_a_situacao(): void
    {
        $caixa = $this->utilizador('Super Administrador');
        $f = $this->fatura(1000);

        $this->pagar($f, 400, $caixa)->assertOk();
        $f->refresh();
        $this->assertSame('Parcial', $f->situacao);
        $this->assertEquals(400, $f->total_pago);

        $this->pagar($f, 600, $caixa)->assertOk();
        $f->refresh();
        $this->assertSame('Paga', $f->situacao);
        $this->assertEquals(1000, $f->total_pago);
    }

    public function test_nao_aceita_pagamento_acima_da_divida(): void
    {
        $caixa = $this->utilizador('Super Administrador');
        $f = $this->fatura(1000);
        $this->pagar($f, 900, $caixa)->assertOk();

        $this->pagar($f, 200, $caixa)->assertStatus(422);

        $this->assertEquals(900, $f->fresh()->total_pago);
        $this->assertSame(1, $f->pagamentos()->count());
    }

    public function test_nao_aceita_pagamento_em_fatura_ja_paga(): void
    {
        $caixa = $this->utilizador('Super Administrador');
        $f = $this->fatura(500);
        $this->pagar($f, 500, $caixa)->assertOk();

        $this->pagar($f, 1, $caixa)->assertStatus(422);
        $this->assertSame(1, $f->pagamentos()->count());
    }

    public function test_fatura_com_pagamentos_nao_se_elimina(): void
    {
        $admin = $this->utilizador('Super Administrador');
        $f = $this->fatura(300);
        $this->pagar($f, 100, $admin)->assertOk();

        $this->actingAs($admin)->deleteJson(route('faturacao_faturas.destroy', codificar($f->id)), ['motivo' => 'Eliminação por engano'])
            ->assertStatus(422);

        $this->assertNull($f->fresh()->deleted_at);
    }

    public function test_fatura_sem_pagamentos_pode_ser_eliminada_com_motivo(): void
    {
        $admin = $this->utilizador('Super Administrador');
        $f = $this->fatura(300);

        $this->actingAs($admin)->deleteJson(route('faturacao_faturas.destroy', codificar($f->id)), ['motivo' => 'Emitida por engano'])->assertOk();

        $this->assertSoftDeleted('faturacao_faturas', ['id' => $f->id]);
    }

    public function test_saldo_de_estoque_nao_fica_negativo(): void
    {
        $user = $this->utilizador('Administrador');
        $categoria = EstoqueCategoria::create(['nome' => 'Medicamentos', 'user_id_criacao' => $user->id] + $this->extraCategoria());
        $produto = EstoqueProduto::create(['categoria_id' => $categoria->id, 'codigo_produto' => 'P-1', 'nome' => 'Paracetamol', 'user_id_criacao' => $user->id]);
        $local = EstoqueLocal::create(['codigo' => 'L-1', 'nome' => 'Farmácia', 'tipo' => 'farmacia', 'user_id_criacao' => $user->id]);

        $servico = app(SaldoEstoqueService::class);
        $servico->adicionar($produto->id, null, $local->id, 10);

        $servico->baixar($produto->id, null, $local->id, 4);
        $this->assertSame(6.0, $servico->saldoDisponivel($produto->id, null, $local->id));

        $this->expectException(\RuntimeException::class);
        try {
            $servico->baixar($produto->id, null, $local->id, 7);
        } finally {
            $this->assertSame(6.0, $servico->saldoDisponivel($produto->id, null, $local->id), 'Uma baixa recusada não pode alterar o saldo');
        }
    }

    public function test_reserva_nao_excede_o_saldo_livre(): void
    {
        $user = $this->utilizador('Administrador');
        $categoria = EstoqueCategoria::create(['nome' => 'Consumíveis', 'user_id_criacao' => $user->id] + $this->extraCategoria());
        $produto = EstoqueProduto::create(['categoria_id' => $categoria->id, 'codigo_produto' => 'P-2', 'nome' => 'Luvas', 'user_id_criacao' => $user->id]);
        $local = EstoqueLocal::create(['codigo' => 'L-2', 'nome' => 'Armazém', 'tipo' => 'armazem_central', 'user_id_criacao' => $user->id]);

        $servico = app(SaldoEstoqueService::class);
        $servico->adicionar($produto->id, null, $local->id, 5);
        $servico->reservar($produto->id, null, $local->id, 4);

        $this->expectException(\RuntimeException::class);
        $servico->reservar($produto->id, null, $local->id, 2);
    }

    /** Campos extra obrigatórios da categoria, descobertos a partir do schema. */
    private function extraCategoria(): array
    {
        $extra = [];
        foreach (\Illuminate\Support\Facades\Schema::getColumns('estoque_categorias') as $c) {
            if (!$c['nullable'] && $c['default'] === null && !$c['auto_increment'] && !in_array($c['name'], ['nome', 'user_id_criacao', 'created_at', 'updated_at'], true)) {
                $extra[$c['name']] = 'CAT' . uniqid();
            }
        }

        return $extra;
    }
}
