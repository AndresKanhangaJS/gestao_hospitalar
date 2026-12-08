<?php

namespace App\Services\Estoque;

use App\Models\EstoqueReserva;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ReservaEstoqueService
{
    public function __construct(
        protected SaldoEstoqueService $saldoEstoqueService
    ) {
    }

    public function criar(array $dados): EstoqueReserva
    {
        return DB::transaction(function () use ($dados) {
            $this->saldoEstoqueService->reservar(
                $dados['produto_id'],
                $dados['lote_id'] ?? null,
                $dados['local_id'],
                (float) $dados['quantidade']
            );

            return EstoqueReserva::create([
                'produto_id' => $dados['produto_id'],
                'lote_id' => $dados['lote_id'] ?? null,
                'local_id' => $dados['local_id'],
                'quantidade' => $dados['quantidade'],
                'status' => $dados['status'] ?? 'activa',
                'referencia_tipo' => $dados['referencia_tipo'] ?? null,
                'referencia_id' => $dados['referencia_id'] ?? null,
                'reservado_em' => $dados['reservado_em'] ?? now(),
                'expira_em' => $dados['expira_em'] ?? null,
                'observacoes' => $dados['observacoes'] ?? null,
                'user_id_criacao' => $dados['user_id_criacao'],
                'user_id_atualizacao' => $dados['user_id_atualizacao'] ?? null,
            ]);
        });
    }

    public function cancelar(EstoqueReserva $reserva, ?int $userId = null): EstoqueReserva
    {
        return DB::transaction(function () use ($reserva, $userId) {
            if ($reserva->status !== 'activa') {
                throw new RuntimeException('A reserva não está activa.');
            }

            $this->saldoEstoqueService->liberarReserva(
                $reserva->produto_id,
                $reserva->lote_id,
                $reserva->local_id,
                (float) $reserva->quantidade
            );

            $reserva->update([
                'status' => 'cancelada',
                'user_id_atualizacao' => $userId,
            ]);

            return $reserva->refresh();
        });
    }

    public function consumir(EstoqueReserva $reserva, ?int $userId = null): EstoqueReserva
    {
        return DB::transaction(function () use ($reserva, $userId) {
            if ($reserva->status !== 'activa') {
                throw new RuntimeException('A reserva não está activa.');
            }

            $this->saldoEstoqueService->baixarReservado(
                $reserva->produto_id,
                $reserva->lote_id,
                $reserva->local_id,
                (float) $reserva->quantidade
            );

            $reserva->update([
                'status' => 'consumida',
                'user_id_atualizacao' => $userId,
            ]);

            return $reserva->refresh();
        });
    }
}
