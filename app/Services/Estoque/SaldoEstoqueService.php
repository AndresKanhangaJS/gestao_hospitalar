<?php

namespace App\Services\Estoque;

use App\Models\EstoqueSaldo;
use RuntimeException;

class SaldoEstoqueService
{
    public function obterOuCriar(int $produtoId, ?int $loteId, int $localId): EstoqueSaldo
    {
        return EstoqueSaldo::firstOrCreate(
            [
                'produto_id' => $produtoId,
                'lote_id' => $loteId,
                'local_id' => $localId,
            ],
            [
                'quantidade_disponivel' => 0,
                'quantidade_reservada' => 0,
                'quantidade_avariada' => 0,
            ]
        );
    }

    /**
     * Obtém o saldo com bloqueio de linha (FOR UPDATE) para impedir que duas
     * operações simultâneas leiam o mesmo saldo e vendam o mesmo stock.
     * Deve ser chamado dentro de uma transacção.
     */
    private function bloquear(int $produtoId, ?int $loteId, int $localId): EstoqueSaldo
    {
        $saldo = $this->obterOuCriar($produtoId, $loteId, $localId);

        return EstoqueSaldo::whereKey($saldo->id)->lockForUpdate()->firstOrFail();
    }

    public function adicionar(int $produtoId, ?int $loteId, int $localId, float $quantidade): EstoqueSaldo
    {
        $saldo = $this->bloquear($produtoId, $loteId, $localId);

        $saldo->increment('quantidade_disponivel', $quantidade);
        $saldo->refresh();

        return $saldo;
    }

    public function baixar(int $produtoId, ?int $loteId, int $localId, float $quantidade): EstoqueSaldo
    {
        $saldo = $this->bloquear($produtoId, $loteId, $localId);

        if ((float) $saldo->quantidade_disponivel < $quantidade) {
            throw new RuntimeException('Saldo insuficiente no stock.');
        }

        $saldo->decrement('quantidade_disponivel', $quantidade);
        $saldo->refresh();

        return $saldo;
    }

    public function reservar(int $produtoId, ?int $loteId, int $localId, float $quantidade): EstoqueSaldo
    {
        $saldo = $this->bloquear($produtoId, $loteId, $localId);

        $livre = (float) $saldo->quantidade_disponivel - (float) $saldo->quantidade_reservada;

        if ($livre < $quantidade) {
            throw new RuntimeException('Quantidade livre insuficiente para reserva.');
        }

        $saldo->increment('quantidade_reservada', $quantidade);
        $saldo->refresh();

        return $saldo;
    }

    public function liberarReserva(int $produtoId, ?int $loteId, int $localId, float $quantidade): EstoqueSaldo
    {
        $saldo = $this->bloquear($produtoId, $loteId, $localId);

        if ((float) $saldo->quantidade_reservada < $quantidade) {
            throw new RuntimeException('Quantidade reservada insuficiente para liberação.');
        }

        $saldo->decrement('quantidade_reservada', $quantidade);
        $saldo->refresh();

        return $saldo;
    }

    public function baixarReservado(int $produtoId, ?int $loteId, int $localId, float $quantidade): EstoqueSaldo
    {
        $saldo = $this->bloquear($produtoId, $loteId, $localId);

        if ((float) $saldo->quantidade_reservada < $quantidade) {
            throw new RuntimeException('Quantidade reservada insuficiente.');
        }

        if ((float) $saldo->quantidade_disponivel < $quantidade) {
            throw new RuntimeException('Quantidade disponível insuficiente.');
        }

        $saldo->decrement('quantidade_reservada', $quantidade);
        $saldo->decrement('quantidade_disponivel', $quantidade);
        $saldo->refresh();

        return $saldo;
    }

    public function saldoDisponivel(int $produtoId, ?int $loteId, int $localId): float
    {
        $saldo = EstoqueSaldo::where('produto_id', $produtoId)
            ->where('local_id', $localId)
            ->where('lote_id', $loteId)
            ->first();

        if (!$saldo) {
            return 0;
        }

        return (float) $saldo->quantidade_disponivel;
    }

    public function saldoLivre(int $produtoId, ?int $loteId, int $localId): float
    {
        $saldo = EstoqueSaldo::where('produto_id', $produtoId)
            ->where('local_id', $localId)
            ->where('lote_id', $loteId)
            ->first();

        if (!$saldo) {
            return 0;
        }

        return (float) $saldo->quantidade_disponivel - (float) $saldo->quantidade_reservada;
    }
}
