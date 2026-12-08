<?php

namespace App\Services\Estoque;

use App\Models\EstoqueMovimento;
use App\Support\Estoque\TipoMovimentoEstoque;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class MovimentoEstoqueService
{
    public function __construct(
        protected SaldoEstoqueService $saldoEstoqueService
    ) {
    }

    public function entrada(array $dados): EstoqueMovimento
    {
        return DB::transaction(function () use ($dados) {
            $movimento = EstoqueMovimento::create([
                'produto_id' => $dados['produto_id'],
                'lote_id' => $dados['lote_id'] ?? null,
                'local_destino_id' => $dados['local_destino_id'],
                'tipo_movimento' => $dados['tipo_movimento'] ?? TipoMovimentoEstoque::ENTRADA,
                'natureza_movimento' => 'entrada',
                'quantidade' => $dados['quantidade'],
                'custo_unitario' => $dados['custo_unitario'] ?? null,
                'referencia_tipo' => $dados['referencia_tipo'] ?? null,
                'referencia_id' => $dados['referencia_id'] ?? null,
                'reserva_id' => $dados['reserva_id'] ?? null,
                'observacoes' => $dados['observacoes'] ?? null,
                'user_id_criacao' => $dados['user_id_criacao'],
                'status' => $dados['status'] ?? 'activo',
                'data_movimento' => $dados['data_movimento'] ?? now(),
                'afeta_saldo' => $dados['afeta_saldo'] ?? true,
                'gerado_automaticamente' => $dados['gerado_automaticamente'] ?? false,
            ]);

            if ($movimento->afeta_saldo) {
                $this->saldoEstoqueService->adicionar(
                    $movimento->produto_id,
                    $movimento->lote_id,
                    $movimento->local_destino_id,
                    (float) $movimento->quantidade
                );
            }

            return $movimento;
        });
    }

    public function saida(array $dados): EstoqueMovimento
    {
        return DB::transaction(function () use ($dados) {
            if (empty($dados['local_origem_id'])) {
                throw new RuntimeException('Local de origem é obrigatório para saída.');
            }

            $movimento = EstoqueMovimento::create([
                'produto_id' => $dados['produto_id'],
                'lote_id' => $dados['lote_id'] ?? null,
                'local_origem_id' => $dados['local_origem_id'],
                'tipo_movimento' => $dados['tipo_movimento'] ?? TipoMovimentoEstoque::SAIDA,
                'natureza_movimento' => 'saida',
                'quantidade' => $dados['quantidade'],
                'custo_unitario' => $dados['custo_unitario'] ?? null,
                'referencia_tipo' => $dados['referencia_tipo'] ?? null,
                'referencia_id' => $dados['referencia_id'] ?? null,
                'reserva_id' => $dados['reserva_id'] ?? null,
                'observacoes' => $dados['observacoes'] ?? null,
                'user_id_criacao' => $dados['user_id_criacao'],
                'status' => $dados['status'] ?? 'activo',
                'data_movimento' => $dados['data_movimento'] ?? now(),
                'afeta_saldo' => $dados['afeta_saldo'] ?? true,
                'gerado_automaticamente' => $dados['gerado_automaticamente'] ?? false,
            ]);

            if ($movimento->afeta_saldo) {
                $this->saldoEstoqueService->baixar(
                    $movimento->produto_id,
                    $movimento->lote_id,
                    $movimento->local_origem_id,
                    (float) $movimento->quantidade
                );
            }

            return $movimento;
        });
    }

    public function transferencia(array $dados): array
    {
        return DB::transaction(function () use ($dados) {
            if (empty($dados['local_origem_id']) || empty($dados['local_destino_id'])) {
                throw new RuntimeException('Origem e destino são obrigatórios para transferência.');
            }

            $saida = $this->saida([
                'produto_id' => $dados['produto_id'],
                'lote_id' => $dados['lote_id'] ?? null,
                'local_origem_id' => $dados['local_origem_id'],
                'tipo_movimento' => TipoMovimentoEstoque::TRANSFERENCIA,
                'quantidade' => $dados['quantidade'],
                'custo_unitario' => $dados['custo_unitario'] ?? null,
                'referencia_tipo' => $dados['referencia_tipo'] ?? null,
                'referencia_id' => $dados['referencia_id'] ?? null,
                'observacoes' => $dados['observacoes'] ?? 'Transferência de stock',
                'user_id_criacao' => $dados['user_id_criacao'],
                'status' => $dados['status'] ?? 'activo',
                'data_movimento' => $dados['data_movimento'] ?? now(),
                'gerado_automaticamente' => $dados['gerado_automaticamente'] ?? false,
            ]);

            $entrada = $this->entrada([
                'produto_id' => $dados['produto_id'],
                'lote_id' => $dados['lote_id'] ?? null,
                'local_destino_id' => $dados['local_destino_id'],
                'tipo_movimento' => TipoMovimentoEstoque::TRANSFERENCIA,
                'quantidade' => $dados['quantidade'],
                'custo_unitario' => $dados['custo_unitario'] ?? null,
                'referencia_tipo' => $dados['referencia_tipo'] ?? null,
                'referencia_id' => $dados['referencia_id'] ?? null,
                'observacoes' => $dados['observacoes'] ?? 'Transferência de stock',
                'user_id_criacao' => $dados['user_id_criacao'],
                'status' => $dados['status'] ?? 'activo',
                'data_movimento' => $dados['data_movimento'] ?? now(),
                'gerado_automaticamente' => $dados['gerado_automaticamente'] ?? false,
            ]);

            return compact('saida', 'entrada');
        });
    }
}
