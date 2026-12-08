<?php

namespace App\Http\Controllers;

use App\Models\EstoqueMovimento;
use App\Models\EstoqueProduto;
use App\Models\EstoqueLote;
use App\Models\FarmaciaDispensacao;
use App\Models\FarmaciaDispensacaoItem;
use App\Models\FaturacaoCliente;
use App\Models\FaturacaoFatura;
use App\Models\FaturacaoFaturaItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Models\Episodio;
use App\Models\Paciente;
use App\Models\Seguradora;
use App\Traits\ApiResponse;
use App\Services\Estoque\SaldoEstoqueService;
use App\Services\Estoque\MovimentoEstoqueService;

class FarmaciaDispensacaoController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected SaldoEstoqueService $saldoEstoqueService,
        protected MovimentoEstoqueService $movimentoEstoqueService
    ) {
    }

    private function tiposEntrada(): array
    {
        return ['entrada', 'ajuste_positivo'];
    }

    private function tiposSaida(): array
    {
        return ['saida', 'ajuste_negativo', 'dispensacao', 'venda', 'consumo'];
    }

    private function saldoLote(int $produtoId, int $loteId): float
    {
        $entrada = EstoqueMovimento::where('produto_id', $produtoId)
            ->where('lote_id', $loteId)
            ->whereIn('tipo_movimento', $this->tiposEntrada())
            ->sum('quantidade');

        $saida = EstoqueMovimento::where('produto_id', $produtoId)
            ->where('lote_id', $loteId)
            ->whereIn('tipo_movimento', $this->tiposSaida())
            ->sum('quantidade');

        return (float) $entrada - (float) $saida;
    }

    public function index(Request $request)
    {
        $query = FarmaciaDispensacao::with(['episodio.paciente', 'paciente', 'cliente']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('codigo_dispensacao', 'like', "%{$search}%")
                    ->orWhereHas('episodio.paciente', function ($q2) use ($search) {
                        $q2->where('nome_completo', 'like', "%{$search}%");
                    })
                    ->orWhereHas('cliente', function ($q2) use ($search) {
                        $q2->where('nome', 'like', "%{$search}%");
                    });
            });
        }

        $dispensacoes = $query->latest()->paginate(12)->withQueryString();

        return view('farmacia.dispensacoes.index', compact('dispensacoes'));
    }

    public function create()
    {
        $produtos = EstoqueProduto::where('status', 'activo')
            ->where('tipo', 'medicamento')
            ->orderBy('nome')
            ->get();

        $lotes = EstoqueLote::with('produto')
            ->whereHas('produto', function ($q) {
                $q->where('status', 'activo')
                    ->where('tipo', 'medicamento');
            })
            ->orderBy('data_validade')
            ->get();

        $episodios = Episodio::with(['paciente', 'medico'])->whereIn('situacao', ['Aguardando Triagem', 'Aguardando Atendimento'])->get();
        $clientes = FaturacaoCliente::where('status', 'activo')->orderBy('nome')->get();

        return view('farmacia.dispensacoes.registar', compact('produtos', 'episodios', 'clientes', 'lotes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'episodio_id' => ['nullable', 'exists:episodios,id'],
            'cliente_id' => ['nullable', 'exists:faturacao_clientes,id'],
            'cliente_nome' => ['nullable', 'string', 'max:255'],
            'cliente_tipo_documento' => ['nullable', 'string', 'max:50'],
            'cliente_numero_documento' => ['nullable', 'string', 'max:30'],
            'cliente_telefone' => ['nullable', 'string', 'max:20'],
            'cliente_email' => ['nullable', 'email', 'max:255'],

            'itens' => ['required', 'array', 'min:1'],
            'itens.*.produto_id' => ['required', 'exists:estoque_produtos,id'],
            'itens.*.lote_id' => ['required', 'exists:estoque_lotes,id'],
            'itens.*.quantidade' => ['required', 'numeric', 'min:0.0001'],
            'itens.*.preco_unitario' => ['nullable', 'numeric', 'min:0'],

            'criar_fatura' => ['nullable', 'boolean'],
        ]);

        try {
            $fatura = null;
            $dispensacao = DB::transaction(function () use ($request, $validated, &$fatura) {
                $episodio = null;
                $paciente = null;
                $seguradora = null;

                if (!empty($validated['episodio_id'])) {
                    $episodio = Episodio::with('paciente.seguradora')->findOrFail($validated['episodio_id']);
                    $paciente = $episodio->paciente;
                    $seguradora = $paciente ? $paciente->seguradora : null;
                }

                // Cliente: se não foi fornecido, criamos do zero (externo) ou via episódio (paciente)
                if (!empty($validated['cliente_id'])) {
                    $cliente = FaturacaoCliente::findOrFail($validated['cliente_id']);
                } else {
                    $tipoCliente = $paciente ? 'paciente' : 'externo';
                    $nome = $paciente ? $paciente->nome_completo : ($validated['cliente_nome'] ?? null);

                    if (!$nome) {
                        throw new \RuntimeException('É necessário informar o nome do cliente (externo).');
                    }

                    $cliente = FaturacaoCliente::create([
                        'tipo_cliente' => $tipoCliente,
                        'paciente_id' => $paciente ? $paciente->id : null,
                        'nome' => $nome,
                        'tipo_documento' => $paciente ? $paciente->tipo_documento : null,
                        'numero_documento' => $paciente ? $paciente->numero_documento : null,
                        'telefone' => $paciente ? $paciente->telefone : null,
                        'email' => $paciente ? $paciente->email : null,
                        'morada' => $paciente ? $paciente->morada : null,
                        'seguradora_id' => $seguradora ? $seguradora->id : null,
                        'user_id_criacao' => auth()->id(),
                        'status' => 'activo',
                    ]);

                    // Se for externo, sobrepõe dados informados no formulário
                    if (!$paciente) {
                        $cliente->update([
                            'tipo_documento' => $validated['cliente_tipo_documento'] ?? null,
                            'numero_documento' => $validated['cliente_numero_documento'] ?? null,
                            'telefone' => $validated['cliente_telefone'] ?? null,
                            'email' => $validated['cliente_email'] ?? null,
                        ]);
                    }
                }

                // Código simples
                $codigo = proxima_sequencia('FD');

                $dispensacao = FarmaciaDispensacao::create([
                    'codigo_dispensacao' => $codigo,
                    'episodio_id' => $episodio ? $episodio->id : null,
                    'paciente_id' => $paciente ? $paciente->id : null,
                    'cliente_id' => $cliente->id,
                    'user_id_criacao' => auth()->id(),
                    'situacao' => 'Entregue',
                    'data_dispensacao' => now(),
                    'observacoes' => $request->input('observacoes'),
                    'total' => 0,
                    'status' => 'activo',
                ]);

                $itensCriados = [];
                $total = 0.0;

                foreach ($validated['itens'] as $item) {
                    $produto = EstoqueProduto::findOrFail($item['produto_id']);
                    $lote = EstoqueLote::findOrFail($item['lote_id']);

                    if ($lote->produto_id !== $produto->id) {
                        throw new \RuntimeException('O lote selecionado não pertence ao produto.');
                    }

                    $quantidade = (float) $item['quantidade'];
                    //$saldo = $this->saldoLote((int) $produto->id, (int) $lote->id);
                    $saldo = $this->saldoEstoqueService->saldoLivre(
                        (int) $produto->id,
                        (int) $lote->id,
                        (int) $localOrigemId
                    );

                    if ($saldo < $quantidade) {
                        throw new \RuntimeException("Stock insuficiente para {$produto->nome} (lote {$lote->lote_codigo}). Disponível: {$saldo}");
                    }

                    $precoUnitario = array_key_exists('preco_unitario', $item) && $item['preco_unitario'] !== null
                        ? (float) $item['preco_unitario']
                        : (float) $produto->preco_venda_padrao;

                    $valorTotal = $precoUnitario * $quantidade;

                    $dispItem = FarmaciaDispensacaoItem::create([
                        'dispensacao_id' => $dispensacao->id,
                        'produto_id' => $produto->id,
                        'lote_id' => $lote->id,
                        'quantidade_solicitada' => $quantidade,
                        'quantidade_dispensada' => $quantidade,
                        'preco_unitario' => $precoUnitario,
                        'valor_total' => $valorTotal,
                        'status' => 'activo',
                    ]);

                    EstoqueMovimento::create([
                        'produto_id' => $produto->id,
                        'lote_id' => $lote->id,
                        'tipo_movimento' => 'dispensacao',
                        'quantidade' => $quantidade,
                        'custo_unitario' => null,
                        'referencia_tipo' => 'farmacia_dispensacao_item',
                        'referencia_id' => $dispItem->id,
                        'observacoes' => "Dispensação {$dispensacao->codigo_dispensacao}",
                        'user_id_criacao' => auth()->id(),
                        'status' => 'activo',
                    ]);

                    $itensCriados[] = $dispItem;
                    $total += $valorTotal;
                }

                $dispensacao->update([
                    'total' => $total,
                    'user_id_atualizacao' => auth()->id(),
                ]);

                if ($request->boolean('criar_fatura')) {
                    $codigoFatura = proxima_sequencia('FAT');

                    $fatura = FaturacaoFatura::create([
                        'codigo_fatura' => $codigoFatura,
                        'tipo_documento' => 'factura',
                        'cliente_id' => $cliente->id,
                        'episodio_id' => $episodio ? $episodio->id : null,
                        'paciente_id' => $paciente ? $paciente->id : null,
                        'farmacia_dispensacao_id' => $dispensacao->id,
                        'data_vencimento' => null,
                        'moeda' => $request->input('moeda'),
                        'subtotal' => $total,
                        'desconto' => 0,
                        'total' => $total,
                        'total_pago' => 0,
                        'situacao' => 'Emitida',
                        'status' => 'activo',
                        'user_id_criacao' => auth()->id(),
                        'observacoes' => 'Gerada a partir da dispensa',
                    ]);

                    foreach ($itensCriados as $dispItem) {
                        $produto = $dispItem->produto;

                        FaturacaoFaturaItem::create([
                            'fatura_id' => $fatura->id,
                            'tipo_item' => 'produto',
                            'produto_id' => $produto->id,
                            'farmacia_dispensacao_item_id' => $dispItem->id,
                            'descricao' => $produto->nome,
                            'quantidade' => $dispItem->quantidade_dispensada,
                            'preco_unitario' => $dispItem->preco_unitario,
                            'total_item' => $dispItem->valor_total,
                            'status' => 'activo',
                        ]);
                    }
                }

                return $dispensacao;
            });

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Dispensação registada com sucesso!',
                    'data' => [
                        'dispensacao' => $dispensacao->load(['itens.produto', 'itens.lote', 'cliente', 'episodio.paciente']),
                        'fatura' => $fatura,
                    ],
                    'redirect' => route('farmacia_dispensacoes.index'),
                ], 201);
            }

            return redirect()->route('farmacia_dispensacoes.index')->with('success', 'Dispensação registada com sucesso!');
        } catch (\Throwable $e) {
            if ($request->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage(),
                ], 422);
            }

            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    public function show($id)
    {
        $dispensacao = FarmaciaDispensacao::with([
            'itens.produto',
            'itens.lote',
            'episodio.paciente',
            'cliente',
        ])->findOrFail($id);

        return view('farmacia.dispensacoes.show', compact('dispensacao'));
    }

    public function edit($id)
    {
        $dispensacao = FarmaciaDispensacao::with([
            'itens.produto',
            'itens.lote',
            'episodio.paciente',
            'cliente',
        ])->findOrFail($id);

        $produtos = EstoqueProduto::where('status', 'activo')
            ->where('tipo', 'medicamento')
            ->orderBy('nome')
            ->get();

        $lotes = EstoqueLote::with('produto')
            ->whereHas('produto', function ($q) {
                $q->where('status', 'activo')
                    ->where('tipo', 'medicamento');
            })
            ->orderBy('data_validade')
            ->get();

        $episodios = Episodio::with(['paciente', 'medico'])
            ->whereIn('situacao', ['Aguardando Triagem', 'Aguardando Atendimento'])
            ->get();

        $clientes = FaturacaoCliente::where('status', 'activo')->orderBy('nome')->get();

        return view('farmacia.dispensacoes.editar', compact('dispensacao', 'produtos', 'lotes', 'episodios', 'clientes'));
    }

    public function update(Request $request, $id)
    {
        $dispensacao = FarmaciaDispensacao::findOrFail($id);

        $validated = $request->validate([
            'episodio_id' => ['nullable', 'exists:episodios,id'],
            'cliente_id' => ['nullable', 'exists:faturacao_clientes,id'],
            'cliente_nome' => ['nullable', 'string', 'max:255'],
            'cliente_tipo_documento' => ['nullable', 'string', 'max:50'],
            'cliente_numero_documento' => ['nullable', 'string', 'max:30'],
            'cliente_telefone' => ['nullable', 'string', 'max:20'],
            'cliente_email' => ['nullable', 'email', 'max:255'],

            'itens' => ['required', 'array', 'min:1'],
            'itens.*.produto_id' => ['required', 'exists:estoque_produtos,id'],
            'itens.*.lote_id' => ['required', 'exists:estoque_lotes,id'],
            'itens.*.quantidade' => ['required', 'numeric', 'min:0.0001'],
            'itens.*.preco_unitario' => ['nullable', 'numeric', 'min:0'],

            'criar_fatura' => ['nullable', 'boolean'],
        ]);

        try {
            $fatura = null;

            DB::transaction(function () use ($request, $validated, $dispensacao, &$fatura) {
                $episodio = null;
                $paciente = null;
                $seguradora = null;

                if (!empty($validated['episodio_id'])) {
                    $episodio = Episodio::with('paciente.seguradora')->findOrFail($validated['episodio_id']);
                    $paciente = $episodio->paciente;
                    $seguradora = $paciente ? $paciente->seguradora : null;
                }

                if (!empty($validated['cliente_id'])) {
                    $cliente = FaturacaoCliente::findOrFail($validated['cliente_id']);
                } else {
                    $tipoCliente = $paciente ? 'paciente' : 'externo';
                    $nome = $paciente ? $paciente->nome_completo : ($validated['cliente_nome'] ?? null);

                    if (!$nome) {
                        throw new \RuntimeException('É necessário informar o nome do cliente (externo).');
                    }

                    $cliente = FaturacaoCliente::create([
                        'tipo_cliente' => $tipoCliente,
                        'paciente_id' => $paciente ? $paciente->id : null,
                        'nome' => $nome,
                        'tipo_documento' => $paciente ? $paciente->tipo_documento : null,
                        'numero_documento' => $paciente ? $paciente->numero_documento : null,
                        'telefone' => $paciente ? $paciente->telefone : null,
                        'email' => $paciente ? $paciente->email : null,
                        'morada' => $paciente ? $paciente->morada : null,
                        'seguradora_id' => $seguradora ? $seguradora->id : null,
                        'user_id_criacao' => auth()->id(),
                        'status' => 'activo',
                    ]);

                    if (!$paciente) {
                        $cliente->update([
                            'tipo_documento' => $validated['cliente_tipo_documento'] ?? null,
                            'numero_documento' => $validated['cliente_numero_documento'] ?? null,
                            'telefone' => $validated['cliente_telefone'] ?? null,
                            'email' => $validated['cliente_email'] ?? null,
                        ]);
                    }
                }

                $dispensacao->update([
                    'episodio_id' => $episodio ? $episodio->id : null,
                    'paciente_id' => $paciente ? $paciente->id : null,
                    'cliente_id' => $cliente->id,
                    'user_id_atualizacao' => auth()->id(),
                ]);

                FarmaciaDispensacaoItem::where('dispensacao_id', $dispensacao->id)->delete();

                $total = 0.0;

                foreach ($validated['itens'] as $item) {
                    $produto = EstoqueProduto::findOrFail($item['produto_id']);
                    $lote = EstoqueLote::findOrFail($item['lote_id']);

                    if ($lote->produto_id !== $produto->id) {
                        throw new \RuntimeException('O lote selecionado não pertence ao produto.');
                    }

                    $quantidade = (float) $item['quantidade'];
                    $saldo = $this->saldoLote((int) $produto->id, (int) $lote->id);

                    if ($saldo < $quantidade) {
                        throw new \RuntimeException("Stock insuficiente para {$produto->nome} (lote {$lote->lote_codigo}). Disponível: {$saldo}");
                    }

                    $precoUnitario = isset($item['preco_unitario']) ? (float) $item['preco_unitario'] : (float) $produto->preco_venda_padrao;
                    $valorTotal = $precoUnitario * $quantidade;

                    FarmaciaDispensacaoItem::create([
                        'dispensacao_id' => $dispensacao->id,
                        'produto_id' => $produto->id,
                        'lote_id' => $lote->id,
                        'quantidade_solicitada' => $quantidade,
                        'quantidade_dispensada' => $quantidade,
                        'preco_unitario' => $precoUnitario,
                        'valor_total' => $valorTotal,
                        'status' => 'activo',
                    ]);

                    $total += $valorTotal;
                }

                $dispensacao->update(['total' => $total]);

                if ($request->boolean('criar_fatura')) {
                    $codigoFatura = proxima_sequencia('FAT');

                    $fatura = FaturacaoFatura::create([
                        'codigo_fatura' => $codigoFatura,
                        'tipo_documento' => 'factura',
                        'cliente_id' => $cliente->id,
                        'episodio_id' => $episodio ? $episodio->id : null,
                        'paciente_id' => $paciente ? $paciente->id : null,
                        'farmacia_dispensacao_id' => $dispensacao->id,
                        'data_vencimento' => null,
                        'moeda' => $request->input('moeda'),
                        'subtotal' => $total,
                        'desconto' => 0,
                        'total' => $total,
                        'total_pago' => 0,
                        'situacao' => 'Emitida',
                        'status' => 'activo',
                        'user_id_criacao' => auth()->id(),
                        'observacoes' => 'Gerada a partir da dispensa',
                    ]);

                    foreach ($dispensacao->itens as $dispItem) {
                        FaturacaoFaturaItem::create([
                            'fatura_id' => $fatura->id,
                            'tipo_item' => 'produto',
                            'produto_id' => $dispItem->produto_id,
                            'farmacia_dispensacao_item_id' => $dispItem->id,
                            'descricao' => $dispItem->produto->nome,
                            'quantidade' => $dispItem->quantidade_dispensada,
                            'preco_unitario' => $dispItem->preco_unitario,
                            'total_item' => $dispItem->valor_total,
                            'status' => 'activo',
                        ]);
                    }
                }
            });

            if ($request->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Dispensação atualizada com sucesso!',
                    'data' => [
                        'dispensacao' => $dispensacao->load(['itens.produto', 'itens.lote', 'cliente', 'episodio.paciente']),
                        'fatura' => $fatura,
                    ],
                    'redirect' => route('farmacia_dispensacoes.index'),
                ], 200);
            }

            return redirect()->route('farmacia_dispensacoes.index')->with('success', 'Dispensação atualizada com sucesso!');
        } catch (\Throwable $e) {
            if ($request->wantsJson()) {
                return $this->errorResponse($e->getMessage(), 422);
            }

            return redirect()->back()->with('error', $e->getMessage());
        }
    }
}

