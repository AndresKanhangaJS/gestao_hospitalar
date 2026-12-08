@extends('layouts.app')

@section('title', 'Facturação - Faturas')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between shadow-sm p-3 mb-4 bg-white rounded">
            <h4 class="mb-sm-0 text-uppercase fw-bold text-primary">
                <i class="ri-money-dollar-circle-line me-1"></i> Faturas
            </h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sistema</a></li>
                    <li class="breadcrumb-item active">Faturas</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header border-0 align-items-center d-flex">
        <h5 class="card-title mb-0 flex-grow-1 fw-bold text-muted">Lista de Faturas</h5>
        <div class="flex-shrink-0">
            @can('faturacao_faturas.registar')
                <a href="{{ route('faturacao_faturas.create') }}" class="btn btn-success btn-label">
                    <i class="ri-add-line label-icon align-middle fs-16 me-2"></i> Nova Fatura
                </a>
            @endcan
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive table-card mb-1">
            <table class="table table-hover align-middle table-nowrap" id="faturasTable">
                <thead class="table-light text-muted">
                <tr>
                    <th scope="col" class="ps-4">Código</th>
                    <th scope="col">Cliente</th>
                    <th scope="col">Episódio/Paciente</th>
                    <th scope="col">Situação</th>
                    <th scope="col">Total</th>
                    <th scope="col">Total Pago</th>
                    <th scope="col" class="text-center">Ações</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($faturas as $fat)
                    <tr>
                        <td class="ps-4">
                            <span class="badge bg-light text-body border-light">#{{ $fat->codigo_fatura }}</span>
                        </td>
                        <td>
                            <div class="fw-medium text-dark">{{ $fat->cliente->nome ?? '---' }}</div>
                            <small class="text-muted">{{ $fat->cliente->tipo_cliente ?? '' }}</small>
                        </td>
                        <td>
                            @if($fat->episodio && $fat->episodio->paciente)
                                <div class="text-dark fw-medium">{{ $fat->episodio->paciente->nome_completo }}</div>
                                <small class="text-muted">#{{ $fat->episodio->codigo_atendimento }}</small>
                            @elseif($fat->paciente)
                                <div class="text-dark fw-medium">{{ $fat->paciente->nome_completo }}</div>
                            @else
                                <span class="text-muted">---</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $fat->situacao === 'Paga' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                                {{ $fat->situacao }}
                            </span>
                        </td>
                        <td class="fw-medium">
                            {{ number_format((float) $fat->total, 2, ',', '.') }}
                        </td>
                        <td class="text-muted">
                            {{ number_format((float) $fat->total_pago, 2, ',', '.') }}
                        </td>
                        <td class="text-center">
                            <a href="{{ route('faturacao_faturas.imprimir', $fat) }}" target="_blank" class="btn btn-sm btn-soft-info" title="Imprimir documento">
                                <i class="ri-printer-fill"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#405189,secondary:#0ab39c" style="width:75px;height:75px"></lord-icon>
                            <h5 class="mt-2 text-muted">Nenhuma fatura encontrada.</h5>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 p-3">
            <p class="text-muted mb-0">Mostrando {{ $faturas->count() }} de {{ $faturas->total() }} registos</p>
            <div>{{ $faturas->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>
@endsection

