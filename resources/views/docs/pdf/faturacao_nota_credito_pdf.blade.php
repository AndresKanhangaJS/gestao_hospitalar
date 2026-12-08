<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nota de Crédito - {{ $fatura->codigo_fatura }}</title>
    <style>
        @page { margin: 1.4cm; }
        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }

        .header { border-bottom: 2px solid #004687; padding-bottom: 10px; margin-bottom: 15px; }
        .clinic-name { font-size: 20px; font-weight: bold; color: #004687; }
        .logo-placeholder { text-align: right; color: #004687; font-weight: bold; }

        .doc-title {
            margin: 8px 0 15px;
            text-align: center;
            text-transform: uppercase;
            font-size: 16px;
            font-weight: bold;
            text-decoration: underline;
        }

        .meta { text-align: right; font-size: 9px; color: #666; margin-bottom: 10px; }

        .info-box { background: #f8f9fa; padding: 10px; border: 1px solid #ddd; border-radius: 4px; margin-bottom: 15px; }
        .label { font-weight: bold; color: #004687; font-size: 9px; text-transform: uppercase; display: block; margin-bottom: 2px; }
        .value { font-size: 12px; font-weight: bold; color: #000; }
        .muted { color: #666; }

        .items-table { width: 100%; border-collapse: collapse; table-layout: fixed; }
        .items-table th {
            background: #f0f4f8;
            color: #004687;
            padding: 7px 6px;
            text-align: left;
            font-size: 10px;
            border-bottom: 2px solid #004687;
        }
        .items-table td { padding: 8px 6px; border-bottom: 1px solid #eee; vertical-align: top; word-wrap: break-word; }

        .footer {
            position: fixed;
            bottom: 25px;
            left: 0;
            right: 0;
            text-align: center;
        }

        .data-emissao { margin-bottom: 12px; font-size: 10px; text-transform: capitalize; color: #333; }
        .signature-line { width: 280px; margin: 0 auto; border-top: 1px solid #333; padding-top: 6px; }
        .signature-title { font-size: 11px; font-weight: bold; color: #000; }

        .amount { text-align: right; white-space: nowrap; }
        .right { text-align: right; }
        .credit { font-weight: bold; color: #b00020; }
    </style>
</head>
<body>
    <div class="header">
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td width="70%" class="clinic-name">{{ $empresa->nome ?? 'Clínica Hospitalar' }}</td>
                <td width="30%" class="logo-placeholder">
                    @if($empresa && $empresa->logo)
                        <img src="{{ public_path('storage/logos_empresas/' . $empresa->logo) }}" alt="Logo" style="max-height: 50px;">
                    @else
                        LOGO
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="meta">
        <strong>#</strong>{{ $fatura->codigo_fatura }} |
        <strong>EMISSÃO:</strong> {{ $fatura->created_at ? $fatura->created_at->format('d/m/Y H:i') : ($fatura->data_emissao ? $fatura->data_emissao->format('d/m/Y H:i') : '') }}
    </div>

    <div class="doc-title">Nota de Crédito</div>

    @php
        $totalCredito = -1 * (float) ($fatura->total ?? 0);
        $subtotalCredito = -1 * (float) ($fatura->subtotal ?? 0);
        $descontoCredito = -1 * (float) ($fatura->desconto ?? 0);
    @endphp

    <div class="info-box">
        <table width="100%" cellpadding="0" cellspacing="0">
            <tr>
                <td width="60%">
                    <span class="label">Cliente</span>
                    <span class="value">{{ $cliente->nome ?? '---' }}</span>
                    <div class="muted">
                        {{ $cliente->tipo_documento ? $cliente->tipo_documento . ' - ' : '' }}{{ $cliente->numero_documento ?? '' }}
                    </div>
                </td>
                <td width="40%">
                    <span class="label">Referência</span>
                    <div class="value" style="font-size:11px;">
                        @if(!empty($fatura->faturaOrigem) && !empty($fatura->faturaOrigem->codigo_fatura))
                            Nota baseada na fatura #{{ $fatura->faturaOrigem->codigo_fatura }}
                        @else
                            --- 
                        @endif
                    </div>
                    @if(!empty($fatura->motivo_nota_credito))
                        <div class="muted">{{ $fatura->motivo_nota_credito }}</div>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <table class="items-table">
        <thead>
        <tr>
            <th width="56%">Descrição</th>
            <th width="14%" class="right">Qtd</th>
            <th width="15%" class="right">Preço</th>
            <th width="15%" class="right">Total</th>
        </tr>
        </thead>
        <tbody>
        @foreach($fatura->itens as $item)
            @php
                $signedTotalItem = -1 * (float) ($item->total_item ?? 0);
            @endphp
            <tr>
                <td>{{ $item->descricao }}</td>
                <td class="amount">{{ number_format((float) $item->quantidade, 4, ',', '.') }}</td>
                <td class="amount">{{ number_format((float) $item->preco_unitario, 2, ',', '.') }}</td>
                <td class="amount credit">{{ number_format($signedTotalItem, 2, ',', '.') }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>

    <div style="margin-top: 10px;">
        <table width="100%">
            <tr>
                <td width="60%"></td>
                <td width="20%" class="right muted">Subtotal (Crédito)</td>
                <td width="20%" class="right credit" style="font-weight:bold;">
                    {{ number_format($subtotalCredito, 2, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td width="60%"></td>
                <td class="right muted">Desconto (Crédito)</td>
                <td class="right credit" style="font-weight:bold;">
                    {{ number_format($descontoCredito, 2, ',', '.') }}
                </td>
            </tr>
            <tr>
                <td width="60%"></td>
                <td class="right" style="font-weight:bold; color:#004687; border-top: 2px solid #004687; padding-top: 6px;">
                    Total Crédito
                </td>
                <td class="right" style="font-weight:bold; color:#004687; border-top: 2px solid #004687; padding-top: 6px;">
                    {{ number_format($totalCredito, 2, ',', '.') }}
                </td>
            </tr>
        </table>
    </div>

    <div class="footer">
        <div class="data-emissao">
            {{ date('d') }} de {{ \Carbon\Carbon::now()->locale('pt')->translatedFormat('F') }} de {{ date('Y') }}
        </div>
        <div class="signature-line">
            <div class="signature-title">Assinatura / Carimbo</div>
        </div>
    </div>
</body>
</html>

