<?php

namespace App\Services\Estoque;

use App\Models\EstoqueLote;
use App\Models\EstoqueSaldo;
use Illuminate\Support\Collection;

class FefoEstoqueService
{
    public function lotesDisponiveisPorFefo(int $produtoId, int $localId): Collection
    {
        return EstoqueSaldo::query()
            ->with(['lote', 'produto'])
            ->where('produto_id', $produtoId)
            ->where('local_id', $localId)
            ->where('quantidade_disponivel', '>', 0)
            ->whereHas('lote', function ($q) {
                $q->where('status', 'activo')
                    ->where('bloqueado', false)
                    ->where(function ($sub) {
                        $sub->whereNull('data_validade')
                            ->orWhereDate('data_validade', '>=', now()->toDateString());
                    });
            })
            ->join('estoque_lotes', 'estoque_lotes.id', '=', 'estoque_saldos.lote_id')
            ->orderByRaw('CASE WHEN estoque_lotes.data_validade IS NULL THEN 1 ELSE 0 END')
            ->orderBy('estoque_lotes.data_validade')
            ->select('estoque_saldos.*')
            ->get();
    }
}
