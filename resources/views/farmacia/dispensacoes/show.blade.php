@extends('layouts.app')

@section('title', 'Farmácia - Dispensa #'.$dispensacao->codigo_dispensacao)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box ...">
            <h4 class="mb-sm-0">Dispensa #{{ $dispensacao->codigo_dispensacao }}</h4>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <p><strong>Cliente:</strong> {{ $dispensacao->cliente->nome ?? '---' }}</p>
        <p><strong>Paciente:</strong> {{ $dispensacao->episodio->paciente->nome_completo ?? '---' }}</p>
        <p><strong>Total:</strong> {{ number_format($dispensacao->total, 2, ',', '.') }}</p>
        <p><strong>Data:</strong> {{ $dispensacao->data_dispensacao }}</p>

        <h5 class="mt-4">Itens</h5>
        <table class="table">
            <thead>
                <tr>
                    <th>Produto</th>
                    <th>Lote</th>
                    <th>Quantidade</th>
                    <th>Preço Unit.</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dispensacao->itens as $item)
                    <tr>
                        <td>{{ $item->produto->nome ?? '---' }}</td>
                        <td>{{ $item->lote->lote_codigo ?? '---' }}</td>
                        <td>{{ $item->quantidade_dispensada }}</td>
                        <td>{{ number_format($item->preco_unitario, 2, ',', '.') }}</td>
                        <td>{{ number_format($item->valor_total, 2, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
