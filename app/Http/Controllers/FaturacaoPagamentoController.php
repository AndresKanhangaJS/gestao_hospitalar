<?php

namespace App\Http\Controllers;

use App\Models\FaturacaoFatura;
use App\Models\FaturacaoPagamento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Empresa;
use Barryvdh\DomPDF\Facade\Pdf;

class FaturacaoPagamentoController extends Controller
{
    public function store(Request $request, $id)
    {
        $fatura = FaturacaoFatura::findOrFail(decodificar($id));

        $validated = $request->validate([
            'forma_pagamento' => ['required', 'string', 'max:30'],
            'valor' => ['required', 'numeric', 'min:0.01'],
            'data_pagamento' => ['nullable', 'date'],
            'referencia' => ['nullable', 'string', 'max:120'],
        ]);

        try {
        $pagamento = DB::transaction(function () use ($validated, $fatura, $request) {
            // Bloqueia a fatura: dois caixas não podem receber o mesmo valor em simultâneo
            $fatura = FaturacaoFatura::whereKey($fatura->id)->lockForUpdate()->firstOrFail();

            if ($fatura->status === 'eliminado' || $fatura->situacao === 'Anulada') {
                throw new \DomainException('Não é possível registar pagamentos numa fatura anulada.');
            }

            $emDivida = round((float) $fatura->total - (float) $fatura->pagamentos()->sum('valor'), 2);
            if ($emDivida <= 0) {
                throw new \DomainException('Esta fatura já se encontra totalmente paga.');
            }
            if (round((float) $validated['valor'], 2) > $emDivida) {
                throw new \DomainException('O valor excede o montante em dívida (' . number_format($emDivida, 2, ',', '.') . ').');
            }

            $pag = FaturacaoPagamento::create([
                'fatura_id' => $fatura->id,
                'forma_pagamento' => $validated['forma_pagamento'],
                'valor' => $validated['valor'],
                'data_pagamento' => $validated['data_pagamento'] ?? now(),
                'referencia' => $validated['referencia'] ?? null,
                'user_id_criacao' => auth()->id(),
                'status' => 'activo',
            ]);

            $totalPago = (float) $fatura->pagamentos()->sum('valor');
            $novoSituacao = $totalPago >= (float) $fatura->total ? 'Paga' : 'Parcial';

            $fatura->update([
                'total_pago' => $totalPago,
                'situacao' => $novoSituacao,
                'user_id_atualizacao' => auth()->id(),
            ]);

            return $pag;
        });
        } catch (\DomainException $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pagamento registado com sucesso!',
            'data' => $pagamento,
        ]);
    }

    public function imprimir($id)
    {
        $pagamento = FaturacaoPagamento::with(['fatura.cliente', 'fatura.episodio.paciente', 'fatura.paciente'])
            ->findOrFail(decodificar($id));

        $empresa = Empresa::where('status', 'activo')->first();

        $fatura = $pagamento->fatura;
        $paciente = $fatura->paciente ?? ($fatura->episodio ? $fatura->episodio->paciente : null);

        $data = [
            'pagamento' => $pagamento,
            'fatura' => $fatura,
            'cliente' => $fatura->cliente,
            'paciente' => $paciente,
            'empresa' => $empresa,
            'pagamentos' => collect([$pagamento]),
        ];

        $pdf = Pdf::loadView('docs.pdf.faturacao_recibo_pdf', $data);

        return $pdf->setPaper('a4', 'portrait')->stream("recibo-{$fatura->codigo_fatura}-{$pagamento->id}.pdf");
    }
}

