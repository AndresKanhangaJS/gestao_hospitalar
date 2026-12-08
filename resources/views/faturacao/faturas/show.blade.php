@extends('layouts.app')

@section('title', 'Fatura #'.$fatura->codigo_fatura)

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box ...">
            <h4 class="mb-sm-0">Fatura #{{ $fatura->codigo_fatura }}</h4>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <p><strong>Cliente:</strong> {{ $fatura->cliente->nome ?? '---' }}</p>
        <p><strong>Tipo:</strong> {{ $fatura->tipo_documento }}</p>
        <p><strong>Situação:</strong> {{ $fatura->situacao }}</p>
        <p><strong>Total:</strong> {{ number_format($fatura->total, 2, ',', '.') }}</p>

        <h5 class="mt-4">Itens</h5>
        <table class="table">
            <thead>
            <tr>
                <th>Descrição</th>
                <th>Qtd</th>
                <th>Preço</th>
                <th>Total</th>
            </tr>
            </thead>
            <tbody>
            @foreach($fatura->itens as $item)
                <tr>
                    <td>{{ $item->descricao }}</td>
                    <td>{{ $item->quantidade }}</td>
                    <td>{{ number_format($item->preco_unitario, 2, ',', '.') }}</td>
                    <td>{{ number_format($item->total_item, 2, ',', '.') }}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
