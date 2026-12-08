<?php

namespace App\Http\Controllers;

use App\Http\Requests\Estoque\StoreProdutoRequest;
use App\Http\Requests\Estoque\UpdateProdutoRequest;
use App\Models\EstoqueCategoria;
use App\Models\EstoqueProduto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EstoqueProdutoController extends Controller
{
    public function index(Request $request)
    {
        $query = EstoqueProduto::with('categoria');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nome', 'like', "%{$search}%")
                    ->orWhere('codigo_produto', 'like', "%{$search}%")
                    ->orWhere('descricao', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tipo')) {
            $query->where('tipo', $request->tipo);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $produtos = $query->orderBy('nome')->paginate(12)->withQueryString();

        return view('estoque.produtos.index', compact('produtos'));
    }

    public function create()
    {
        $categorias = EstoqueCategoria::where('status', 'activo')->orderBy('nome')->get();
        return view('estoque.produtos.registar', compact('categorias'));
    }

    public function store(StoreProdutoRequest $request): JsonResponse
    {
        try {
            $produto = DB::transaction(function () use ($request) {
                return EstoqueProduto::create(array_merge($request->validated(), [
                    'requer_lote'    => $request->has('requer_lote') ? 1 : 0,
                    'status'         => $request->status ?? 'activo',
                    'user_id_criacao' => auth()->id(),
                ]));
            });

            return response()->json([
                'success' => true,
                'message' => 'Produto "' . $produto->nome . '" registado com sucesso!',
                'data' => $produto,
                'redirect' => route('estoque_produtos.index'),
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao registar produto.',
                'errors' => ['general' => $e->getMessage()]
            ], 500);
        }
    }

    public function edit($id)
    {
        $produto = EstoqueProduto::findOrFail(decodificar($id));
        $categorias = EstoqueCategoria::where('status', 'activo')->orderBy('nome')->get();
        return view('estoque.produtos.editar', compact('produto', 'categorias'));
    }

    public function update(UpdateProdutoRequest $request, $id): JsonResponse
    {
        $produto = EstoqueProduto::findOrFail(decodificar($id));

        try {
            $produto->update(array_merge($request->validated(), [
                'requer_lote'    => $request->has('requer_lote') ? 1 : 0,
                'status'         => $request->status ?? $produto->status,
                'user_id_atualizacao' => auth()->id(),
            ]));

            return response()->json([
                'success' => true,
                'message' => 'Alterações gravadas com sucesso!',
                'data' => $produto,
                'redirect' => route('estoque_produtos.index'),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar produto.',
                'errors' => ['general' => $e->getMessage()]
            ], 500);
        }
    }

    public function destroy(Request $request, $id): JsonResponse
    {
        $validated = $request->validate([
            'motivo' => ['required', 'string', 'min:10'],
        ]);

        $produto = EstoqueProduto::findOrFail(decodificar($id));

        try {
            $produto->update([
                'motivo_exclusao' => $validated['motivo'],
                'status' => 'eliminado',
                'user_id_delete' => auth()->id(),
            ]);

            $produto->delete();

            return response()->json([
                'success' => true,
                'message' => 'Produto removido com sucesso.',
                'redirect' => route('estoque_produtos.index'),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover produto.',
                'errors' => ['general' => $e->getMessage()]
            ], 500);
        }
    }
}
