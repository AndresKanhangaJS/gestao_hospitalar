<?php

namespace App\Http\Controllers;

use App\Models\Episodio;
use Illuminate\Http\JsonResponse;

abstract class Controller
{
    /**
     * Regra clínica: um episódio encerrado é só de leitura.
     * Devolve uma resposta 422 se o episódio estiver fechado; caso contrário null.
     */
    protected function bloquearSeEpisodioFechado(int|string $episodioId): ?JsonResponse
    {
        $episodio = Episodio::find($episodioId);

        if ($episodio && $episodio->situacao === 'Fechado') {
            return response()->json([
                'success' => false,
                'status'  => 'error',
                'message' => 'Este atendimento está encerrado e encontra-se em modo de leitura. Não são permitidas novas alterações clínicas.',
            ], 422);
        }

        return null;
    }
}
