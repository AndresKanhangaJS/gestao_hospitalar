<?php

namespace App\Http\Controllers;

use App\Http\Requests\Estoque\StoreLoteRequest;
use App\Http\Requests\Estoque\UpdateLoteRequest;
use App\Services\Estoque\MovimentoEstoqueService;
use App\Support\Estoque\TipoMovimentoEstoque;
use App\Models\EstoqueLote;
use App\Models\EstoqueLocal;
use App\Models\EstoqueProduto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EstoqueLoteController extends Controller
{
    public function __construct(
        protected MovimentoEstoqueService $movimentoEstoqueService
    ) {}

    public function index($id)
    {
        $produto = EstoqueProduto::findOrFail(decodificar($id));

        $lotes = EstoqueLote::with(['saldos.local'])
            ->withSum('saldos', 'quantidade_disponivel')
            ->where('produto_id', $produto->id)
            ->orderBy('data_validade')
            ->get();

        return view('estoque.lotes.index', compact('produto', 'lotes'));
    }

    public function create($id)
    {
        $produto = EstoqueProduto::findOrFail(decodificar($id));

        $locais = EstoqueLocal::activos()
            ->orderBy('nome')
            ->get();

        return view('estoque.lotes.registar', compact('produto', 'locais'));
    }

    public function store(StoreLoteRequest $request, $id): JsonResponse
    {
        $produto = EstoqueProduto::findOrFail(decodificar($id));

        try {
            $localDestinoId = (int) $request->input('local_destino_id');

            $lote = DB::transaction(function () use ($request, $produto, $localDestinoId) {
                $lote = EstoqueLote::create([
                    'produto_id' => $produto->id,
                    'lote_codigo' => $request->lote_codigo,
                    'data_fabricacao' => $request->data_fabricacao,
                    'data_validade' => $request->data_validade,
                    'quantidade_inicial' => $request->quantidade_inicial,
                    'fornecedor_nome' => $request->fornecedor_nome,
                    'documento_entrada' => $request->documento_entrada,
                    'numero_registo' => $request->numero_registo,
                    'custo_unitario_entrada' => $request->custo_unitario ?? $produto->preco_custo_padrao,
                    'status' => 'activo',
                    'bloqueado' => false,
                    'user_id_criacao' => auth()->id(),
                ]);

                $this->movimentoEstoqueService->entrada([
                    'produto_id' => $produto->id,
                    'lote_id' => $lote->id,
                    'local_destino_id' => $localDestinoId,
                    'tipo_movimento' => TipoMovimentoEstoque::ENTRADA,
                    'quantidade' => (float) $request->quantidade_inicial,
                    'custo_unitario' => $request->custo_unitario ?? $produto->preco_custo_padrao,
                    'referencia_tipo' => 'estoque_lote',
                    'referencia_id' => $lote->id,
                    'observacoes' => 'Entrada por registo de lote',
                    'user_id_criacao' => auth()->id(),
                    'status' => 'activo',
                ]);

                return $lote;
            });

            return response()->json([
                'success' => true,
                'message' => 'Lote registado com sucesso!',
                'data' => $lote->load('produto'),
                'redirect' => route('estoque_lotes.index', ['produto' => codificar($lote->produto_id)]),
            ], 201);
        } catch (\Throwable $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao registar lote.',
                'errors' => ['general' => $e->getMessage()],
            ], 500);
        }
    }

    public function show($id): JsonResponse
    {
        $lote = EstoqueLote::with(['produto', 'movimentos', 'saldos.local'])
            ->findOrFail(decodificar($id));

        return response()->json(['data' => $lote]);
    }

    public function edit($id)
    {
        $lote = EstoqueLote::with(['produto', 'saldos.local'])
            ->findOrFail(decodificar($id));

        $locais = EstoqueLocal::activos()
            ->orderBy('nome')
            ->get();

        return view('estoque.lotes.editar', compact('lote', 'locais'));
    }

    public function update(UpdateLoteRequest $request, $id): JsonResponse
    {
        $lote = EstoqueLote::findOrFail(decodificar($id));

        try {
            $lote->update(array_merge($request->validated(), [
                'bloqueado' => $request->has('bloqueado') ? 1 : 0,
                'user_id_atualizacao' => auth()->id(),
            ]));

            return response()->json([
                'success' => true,
                'message' => 'Lote atualizado com sucesso!',
                'data' => $lote->load('produto'),
                'redirect' => route('estoque_lotes.index', ['produto' => codificar($lote->produto_id)]),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar lote.',
                'errors' => ['general' => $e->getMessage()]
            ], 500);
        }
    }

    public function destroy(Request $request, $id): JsonResponse
    {
        $validated = $request->validate([
            'motivo' => ['required', 'string', 'min:10'],
        ]);

        $lote = EstoqueLote::findOrFail(decodificar($id));

        try {
            $lote->update([
                'motivo_exclusao' => $validated['motivo'],
                'status' => 'eliminado',
                'user_id_delete' => auth()->id(),
            ]);

            $lote->delete();

            return response()->json([
                'success' => true,
                'message' => 'Lote removido com sucesso.',
                'redirect' => route('estoque_lotes.index', ['produto' => codificar($lote->produto_id)]),
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao remover lote.',
                'errors' => ['general' => $e->getMessage()]
            ], 500);
        }
    }
}
