@extends('layouts.app')

@section('title', 'Farmácia - Dispensações')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between shadow-sm p-3 mb-4 bg-white rounded">
            <h4 class="mb-sm-0 text-uppercase fw-bold text-primary">
                <i class="ri-drop-line me-1"></i> Dispensações (Farmácia)
            </h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sistema</a></li>
                    <li class="breadcrumb-item active">Dispensações</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header border-0 align-items-center d-flex">
        <h5 class="card-title mb-0 flex-grow-1 fw-bold text-muted">Registos</h5>
        <div class="flex-shrink-0">
            @can('farmacia_dispensacoes.registar')
                <a href="{{ route('farmacia_dispensacoes.create') }}" class="btn btn-success btn-label">
                    <i class="ri-add-line label-icon align-middle fs-16 me-2"></i> Nova Dispensa
                </a>
            @endcan
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive table-card mb-1">
            <table class="table table-hover align-middle table-nowrap" id="dispensacoesTable">
                <thead class="table-light text-muted">
                <tr>
                    <th scope="col" class="ps-4">Código</th>
                    <th scope="col">Paciente / Cliente</th>
                    <th scope="col">Situação</th>
                    <th scope="col">Total</th>
                    <th scope="col">Data</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($dispensacoes as $disp)
                    <tr>
                        <td class="ps-4">
                            <span class="badge bg-light text-body border-light">#{{ $disp->codigo_dispensacao }}</span>
                        </td>
                        <td>
                        @if($disp->episodio && $disp->episodio->paciente)
                                <div class="fw-medium text-dark">{{ $disp->episodio->paciente->nome_completo }}</div>
                                <small class="text-muted">#{{ $disp->episodio->paciente->codigo_paciente }}</small>
                            @elseif($disp->cliente)
                                <div class="fw-medium text-dark">{{ $disp->cliente->nome }}</div>
                            @else
                                <span class="text-muted">---</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge {{ $disp->situacao === 'Entregue' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }} text-uppercase">
                                {{ $disp->situacao }}
                            </span>
                        </td>
                        <td class="fw-medium">
                            {{ number_format((float) $disp->total, 2, ',', '.') }}
                        </td>
                        <td class="text-muted">
                            {{ $disp->data_dispensacao ? \Carbon\Carbon::parse($disp->data_dispensacao)->format('d/m/Y H:i') : '---' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5">
                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#405189,secondary:#0ab39c" style="width:75px;height:75px"></lord-icon>
                            <h5 class="mt-2 text-muted">Nenhuma dispensa encontrada.</h5>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-3 p-3">
            <p class="text-muted mb-0">Mostrando {{ $dispensacoes->count() }} de {{ $dispensacoes->total() }} registos</p>
            <div>{{ $dispensacoes->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>
@endsection

