<?php

namespace App\Http\Controllers;

use App\Models\EstoqueProduto;
use App\Models\FarmaciaDispensacaoItem;
use App\Models\FaturacaoCliente;
use App\Models\FaturacaoFatura;
use App\Models\FaturacaoFaturaItem;
use App\Models\Empresa;
use App\Models\Episodio;
use App\Models\Paciente;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Traits\ApiResponse;

class FaturacaoFaturaController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $query = FaturacaoFatura::with(['cliente', 'episodio.paciente', 'farmaciaDispensacao']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('codigo_fatura', 'like', "%{$search}%")
                    ->orWhereHas('cliente', function ($q2) use ($search) {
                        $q2->where('nome', 'like', "%{$search}%");
                    })
                    ->orWhereHas('episodio.paciente', function ($q2) use ($search) {
                        $q2->where('nome_completo', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $faturas = $query->latest()->paginate(12)->withQueryString();

        return view('faturacao.faturas.index', compact('faturas'));
    }

    public function create()
    {
        $clientes = FaturacaoCliente::where('status', 'activo')->orderBy('nome')->get();
        $episodios = Episodio::with('paciente')->orderBy('data_abertura', 'desc')->take(50)->get();
        $faturasOrigem = FaturacaoFatura::where('status', 'activo')
            ->where('tipo_documento', 'factura')
            ->with('cliente')
            ->orderByDesc('created_at')
            ->take(50)
            ->get();

        return view('faturacao.faturas.registar', compact('clientes', 'episodios', 'faturasOrigem'));
    }

    public function fromDispensacao($id)
    {
        $dispensacaoId = decodificar($id);
        $fatura = null;
        return redirect()->route('faturacao_faturas.create')->with('info', 'Funcionalidade de pré- preenchimento de fatura será implementada na próxima etapa.');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cliente_id' => ['required', 'exists:faturacao_clientes,id'],
            'episodio_id' => ['nullable', 'exists:episodios,id'],
            'farmacia_dispensacao_id' => ['nullable', 'exists:farmacia_dispensacoes,id'],
            'tipo_documento' => ['nullable', 'string', 'in:factura,recibo,factura_recibo,proforma,nota_credito'],
            'fatura_origem_id' => ['nullable', 'exists:faturacao_faturas,id'],
            'motivo_nota_credito' => ['nullable', 'string', 'max:10000'],
            'data_vencimento' => ['nullable', 'date'],
            'moeda' => ['nullable', 'string', 'max:10'],

            'itens' => ['required', 'array', 'min:1'],
            'itens.*.tipo_item' => ['required', 'string', 'in:servico,produto'],
            'itens.*.descricao' => ['required', 'string', 'max:255'],
            'itens.*.quantidade' => ['required', 'numeric', 'min:0.0001'],
            'itens.*.preco_unitario' => ['required', 'numeric', 'min:0'],
            'itens.*.produto_id' => ['nullable', 'exists:estoque_produtos,id'],
            'itens.*.farmacia_dispensacao_item_id' => ['nullable', 'exists:farmacia_dispensacao_itens,id'],
        ]);

        $result = DB::transaction(function () use ($request, $validated) {
            $codigo = proxima_sequencia('FAT');

            $subtotal = 0.0;
            foreach ($validated['itens'] as $it) {
                $subtotal += (float) $it['quantidade'] * (float) $it['preco_unitario'];
            }

            $desconto = (float) ($request->input('desconto') ?? 0);
            $tipoDoc = $validated['tipo_documento'] ?? 'factura';

            $situacao = 'Emitida';
            if ($tipoDoc === 'proforma') {
                $situacao = 'Proforma';
            }

            $fatura = FaturacaoFatura::create([
                'codigo_fatura' => $codigo,
                'tipo_documento' => $validated['tipo_documento'] ?? 'factura',
                'fatura_origem_id' => $validated['fatura_origem_id'] ?? null,
                'motivo_nota_credito' => $validated['motivo_nota_credito'] ?? null,
                'cliente_id' => $validated['cliente_id'],
                'episodio_id' => $validated['episodio_id'] ?? null,
                'paciente_id' => null, // preenchido via episódio quando aplicável
                'farmacia_dispensacao_id' => $validated['farmacia_dispensacao_id'] ?? null,
                'data_vencimento' => $validated['data_vencimento'] ?? null,
                'moeda' => $validated['moeda'] ?? null,
                'subtotal' => $subtotal,
                'desconto' => $desconto,
                // Nota de crédito será impressa como crédito; mantemos 'total' positivo e aplicamos sinal na impressão.
                'total' => max(0, $subtotal - $desconto),
                'total_pago' => 0,
                'situacao' => $situacao,
                'status' => 'activo',
                'user_id_criacao' => auth()->id(),
                'observacoes' => $request->input('observacoes'),
            ]);

            if (!empty($validated['episodio_id'])) {
                $episodio = Episodio::with('paciente')->find($validated['episodio_id']);
                $fatura->update([
                    'paciente_id' => $episodio->paciente ? $episodio->paciente->id : null,
                ]);
            }

            foreach ($validated['itens'] as $it) {
                $quantidade = (float) $it['quantidade'];
                $preco = (float) $it['preco_unitario'];
                $totalItem = $quantidade * $preco;

                FaturacaoFaturaItem::create([
                    'fatura_id' => $fatura->id,
                    'tipo_item' => $it['tipo_item'],
                    'produto_id' => $it['produto_id'] ?? null,
                    'farmacia_dispensacao_item_id' => $it['farmacia_dispensacao_item_id'] ?? null,
                    'descricao' => $it['descricao'],
                    'quantidade' => $quantidade,
                    'preco_unitario' => $preco,
                    'total_item' => $totalItem,
                    'status' => 'activo',
                ]);
            }

            return $fatura->load(['itens', 'cliente', 'episodio.paciente']);
        });

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Fatura criada com sucesso!',
                'data' => $result,
                'redirect' => route('faturacao_faturas.index'),
            ], 201);
        }

        return redirect()->route('faturacao_faturas.index')->with('success', 'Fatura criada com sucesso!');
    }

    public function show($id)
    {
        $fatura = FaturacaoFatura::with([
            'cliente',
            'episodio.paciente',
            'paciente',
            'itens',
            'pagamentos',
            'farmaciaDispensacao',
            'faturaOrigem',
        ])->findOrFail($id);

        return view('faturacao.faturas.show', compact('fatura'));
    }

    public function edit($id)
    {
        $fatura = FaturacaoFatura::with(['itens', 'cliente', 'episodio.paciente'])->findOrFail($id);

        $clientes = FaturacaoCliente::where('status', 'activo')->orderBy('nome')->get();
        $episodios = Episodio::with('paciente')->orderBy('data_abertura', 'desc')->take(50)->get();
        $faturasOrigem = FaturacaoFatura::where('status', 'activo')
            ->where('tipo_documento', 'factura')
            ->with('cliente')
            ->orderByDesc('created_at')
            ->take(50)
            ->get();

        return view('faturacao.faturas.editar', compact('fatura', 'clientes', 'episodios', 'faturasOrigem'));
    }

    public function update(Request $request, $id)
    {
        $fatura = FaturacaoFatura::findOrFail($id);

        $validated = $request->validate([
            'cliente_id' => ['required', 'exists:faturacao_clientes,id'],
            'episodio_id' => ['nullable', 'exists:episodios,id'],
            'farmacia_dispensacao_id' => ['nullable', 'exists:farmacia_dispensacoes,id'],
            'tipo_documento' => ['nullable', 'string', 'in:factura,recibo,factura_recibo,proforma,nota_credito'],
            'fatura_origem_id' => ['nullable', 'exists:faturacao_faturas,id'],
            'motivo_nota_credito' => ['nullable', 'string', 'max:10000'],
            'data_vencimento' => ['nullable', 'date'],
            'moeda' => ['nullable', 'string', 'max:10'],

            'itens' => ['required', 'array', 'min:1'],
            'itens.*.tipo_item' => ['required', 'string', 'in:servico,produto'],
            'itens.*.descricao' => ['required', 'string', 'max:255'],
            'itens.*.quantidade' => ['required', 'numeric', 'min:0.0001'],
            'itens.*.preco_unitario' => ['required', 'numeric', 'min:0'],
            'itens.*.produto_id' => ['nullable', 'exists:estoque_produtos,id'],
            'itens.*.farmacia_dispensacao_item_id' => ['nullable', 'exists:farmacia_dispensacao_itens,id'],
        ]);

        $result = DB::transaction(function () use ($request, $validated, $fatura) {
            $subtotal = 0.0;

            foreach ($validated['itens'] as $it) {
                $subtotal += (float) $it['quantidade'] * (float) $it['preco_unitario'];
            }

            $desconto = (float) ($request->input('desconto') ?? 0);
            $tipoDoc = $validated['tipo_documento'] ?? 'factura';

            $situacao = 'Emitida';
            if ($tipoDoc === 'proforma') {
                $situacao = 'Proforma';
            }

            $fatura->update([
                'tipo_documento' => $tipoDoc,
                'fatura_origem_id' => $validated['fatura_origem_id'] ?? null,
                'motivo_nota_credito' => $validated['motivo_nota_credito'] ?? null,
                'cliente_id' => $validated['cliente_id'],
                'episodio_id' => $validated['episodio_id'] ?? null,
                'farmacia_dispensacao_id' => $validated['farmacia_dispensacao_id'] ?? null,
                'data_vencimento' => $validated['data_vencimento'] ?? null,
                'moeda' => $validated['moeda'] ?? null,
                'subtotal' => $subtotal,
                'desconto' => $desconto,
                'total' => max(0, $subtotal - $desconto),
                'situacao' => $situacao,
                'observacoes' => $request->input('observacoes'),
                'user_id_atualizacao' => auth()->id(),
            ]);

            $fatura->itens()->delete();

            foreach ($validated['itens'] as $it) {
                $quantidade = (float) $it['quantidade'];
                $preco = (float) $it['preco_unitario'];
                $totalItem = $quantidade * $preco;

                FaturacaoFaturaItem::create([
                    'fatura_id' => $fatura->id,
                    'tipo_item' => $it['tipo_item'],
                    'produto_id' => $it['produto_id'] ?? null,
                    'farmacia_dispensacao_item_id' => $it['farmacia_dispensacao_item_id'] ?? null,
                    'descricao' => $it['descricao'],
                    'quantidade' => $quantidade,
                    'preco_unitario' => $preco,
                    'total_item' => $totalItem,
                    'status' => 'activo',
                ]);
            }

            return $fatura->load(['itens', 'cliente', 'episodio.paciente']);
        });

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Fatura atualizada com sucesso!',
                'data' => $result,
                'redirect' => route('faturacao_faturas.index'),
            ], 200);
        }

        return redirect()->route('faturacao_faturas.index')->with('success', 'Fatura atualizada com sucesso!');
    }

    public function destroy(Request $request, $id)
    {
        $validated = $request->validate([
            'motivo' => ['required', 'string', 'min:10'],
        ]);

        $fatura = FaturacaoFatura::findOrFail(decodificar($id));

        // Documento fiscal com pagamentos não se elimina: deve ser anulado por nota de crédito
        if ((float) $fatura->pagamentos()->sum('valor') > 0 || in_array($fatura->situacao, ['Paga', 'Parcial'], true)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Esta fatura possui pagamentos e não pode ser eliminada. Emita uma nota de crédito para a anular.',
            ], 422);
        }

        $fatura->update([
            'motivo_exclusao' => $validated['motivo'],
            'status' => 'eliminado',
            'user_id_delete' => auth()->id(),
        ]);

        $fatura->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Fatura removida com sucesso.',
        ]);
    }

    public function imprimir($id)
    {
        $fatura = FaturacaoFatura::with([
            'cliente',
            'episodio.paciente',
            'paciente',
            'itens',
            'pagamentos',
            'farmaciaDispensacao',
            'faturaOrigem',
        ])->findOrFail(decodificar($id));

        $empresa = Empresa::where('status', 'activo')->first();

        // Preferimos paciente ligado ao episódio, pois o cliente pode ser externo.
        $paciente = $fatura->paciente ?? ($fatura->episodio ? $fatura->episodio->paciente : null);

        $data = [
            'fatura' => $fatura,
            'cliente' => $fatura->cliente,
            'paciente' => $paciente,
            'empresa' => $empresa,
            'pagamentos' => $fatura->pagamentos,
        ];

        $tipo = $fatura->tipo_documento ?? 'factura';

        if ($tipo === 'proforma') {
            $view = 'docs.pdf.faturacao_proforma_pdf';
        } elseif ($tipo === 'nota_credito') {
            $view = 'docs.pdf.faturacao_nota_credito_pdf';
        } elseif ($tipo === 'factura_recibo') {
            $view = 'docs.pdf.faturacao_factura_recibo_pdf';
        } elseif ($tipo === 'recibo') {
            $view = 'docs.pdf.faturacao_recibo_pdf';
        } else {
            $view = 'docs.pdf.faturacao_factura_pdf';
        }

        $pdf = Pdf::loadView($view, $data);

        return $pdf->setPaper('a4', 'portrait')->stream("fatura-{$fatura->codigo_fatura}.pdf");
    }
}

