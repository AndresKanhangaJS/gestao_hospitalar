<?php

namespace App\Http\Controllers;

use App\Http\Requests\Estoque\StoreMovimentoRequest;
use App\Models\EstoqueMovimento;
use App\Models\EstoqueProduto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class EstoqueMovimentoController extends Controller
{
    public function index(Request $request)
    {
        $query = EstoqueMovimento::with(['produto', 'lote']);

        if ($request->filled('produto_id')) {
            $query->where('produto_id', $request->produto_id);
        }

        if ($request->filled('tipo_movimento')) {
            $query->where('tipo_movimento', $request->tipo_movimento);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('observacoes', 'like', "%{$search}%")
                    ->orWhereHas('produto', function ($q2) use ($search) {
                        $q2->where('nome', 'like', "%{$search}%");
                    });
            });
        }

        $movimentos = $query->latest()->paginate(15)->withQueryString();

        return view('estoque.movimentos.index', compact('movimentos'));
    }

    public function create()
    {
        $produtos = EstoqueProduto::where('status', 'activo')->orderBy('nome')->get();
        return view('estoque.movimentos.registar', compact('produtos'));
    }

    public function store(StoreMovimentoRequest $request): JsonResponse
    {
        try {
            $movimento = EstoqueMovimento::create(array_merge($request->validated(), [
                'user_id_criacao' => auth()->id(),
                'status' => 'activo',
            ]));

            return response()->json([
                'success' => true,
                'message' => 'Movimento registado com sucesso!',
                'data' => $movimento->load(['produto', 'lote']),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao registar movimento.',
                'errors' => ['general' => $e->getMessage()]
            ], 500);
        }
    }
}
