@extends('layouts.app')

@section('title', 'Stock - Lotes')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between shadow-sm p-3 mb-4 bg-white rounded">
            <h4 class="mb-sm-0 text-primary fw-bold">
                <i class="ri-box-2-line me-2"></i> Lotes - {{ $produto->nome }}
            </h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sistema</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('estoque_produtos.index') }}">Produtos</a></li>
                    <li class="breadcrumb-item active">Lotes</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header border-0 align-items-center d-flex">
        <h5 class="card-title mb-0 flex-grow-1 fw-bold text-muted">Lista de Lotes</h5>
        <div class="flex-shrink-0">
            <a href="{{ route('estoque_lotes.create', $produto) }}" class="btn btn-success btn-label">
                <i class="ri-add-line label-icon align-middle fs-16 me-2"></i> Novo Lote
            </a>
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive table-card mb-1">
            <table class="table table-hover align-middle table-nowrap" id="estoqueLotesTable">
                <thead class="table-light text-muted">
                <tr>
                    <th scope="col" class="ps-4">Lote</th>
                    <th scope="col">Local</th>
                    <th scope="col">Validade</th>
                    <th scope="col">Qtd. Inicial</th>
                    <th scope="col">Saldo Atual</th>
                    <th scope="col">Bloqueio</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-center">Acções</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($lotes as $lote)
                    @php
                        $saldoTotal = (float) ($lote->saldos_sum_quantidade_disponivel ?? $lote->saldos->sum('quantidade_disponivel') ?? 0);
                        $vencido = $lote->data_validade ? \Carbon\Carbon::parse($lote->data_validade)->isPast() : false;
                    @endphp
                    <tr>
                        <td class="ps-4">
                            <div class="fw-medium text-dark">{{ $lote->lote_codigo }}</div>
                            <small class="text-muted">#{{ $lote->id }}</small>
                            @if(!empty($lote->fornecedor_nome))
                                <div><small class="text-muted">Fornecedor: {{ $lote->fornecedor_nome }}</small></div>
                            @endif
                        </td>

                        <td>
                            @if($lote->saldos->count())
                                @foreach($lote->saldos as $saldo)
                                    <div class="small text-muted">
                                        {{ $saldo->local->nome ?? '---' }}:
                                        <span class="fw-semibold">{{ number_format((float) $saldo->quantidade_disponivel, 4, ',', '.') }}</span>
                                    </div>
                                @endforeach
                            @else
                                <span class="text-muted">---</span>
                            @endif
                        </td>

                        <td>
                            @if($lote->data_validade)
                                <div class="{{ $vencido ? 'text-danger fw-semibold' : 'text-muted' }}">
                                    {{ \Carbon\Carbon::parse($lote->data_validade)->format('d/m/Y') }}
                                </div>
                                @if($vencido)
                                    <small class="badge bg-danger-subtle text-danger">Vencido</small>
                                @endif
                            @else
                                <span class="text-muted">---</span>
                            @endif
                        </td>

                        <td>
                            <span class="fw-medium">{{ number_format((float) $lote->quantidade_inicial, 4, ',', '.') }}</span>
                        </td>

                        <td>
                            <span class="fw-semibold {{ $saldoTotal > 0 ? 'text-success' : 'text-danger' }}">
                                {{ number_format($saldoTotal, 4, ',', '.') }}
                            </span>
                        </td>

                        <td>
                            @if($lote->bloqueado)
                                <span class="badge bg-danger-subtle text-danger">Bloqueado</span>
                                @if($lote->motivo_bloqueio)
                                    <div><small class="text-muted">{{ $lote->motivo_bloqueio }}</small></div>
                                @endif
                            @else
                                <span class="badge bg-success-subtle text-success">Livre</span>
                            @endif
                        </td>

                        <td>
                            <span class="badge {{ $lote->status === 'activo' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                {{ $lote->status }}
                            </span>
                        </td>

                        <td class="text-center">
                            <div class="hstack gap-2 justify-content-center">
                                <a href="{{ route('estoque_lotes.edit', codificar($lote->id)) }}" class="btn btn-sm btn-soft-primary" title="Editar">
                                    <i class="ri-pencil-fill"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5">
                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#405189,secondary:#0ab39c" style="width:75px;height:75px"></lord-icon>
                            <h5 class="mt-2 text-muted">Nenhum lote encontrado.</h5>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
