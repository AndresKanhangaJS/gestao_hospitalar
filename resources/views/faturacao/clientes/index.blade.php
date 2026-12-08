@extends('layouts.app')

@section('title', 'Facturação - Clientes')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between shadow-sm p-3 mb-4 bg-white rounded">
            <h4 class="mb-sm-0 text-uppercase fw-bold text-primary">
                <i class="ri-user-line me-1"></i> Clientes (Facturação)
            </h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sistema</a></li>
                    <li class="breadcrumb-item active">Clientes</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header border-0 align-items-center d-flex">
        <h5 class="card-title mb-0 flex-grow-1 fw-bold text-muted">Lista de Clientes</h5>
        <div class="flex-shrink-0">
            @can('faturacao_clientes.registar')
                <a href="{{ route('faturacao_clientes.create') }}" class="btn btn-success btn-label">
                    <i class="ri-add-line label-icon align-middle fs-16 me-2"></i> Novo Cliente
                </a>
            @endcan
        </div>
    </div>

    <div class="card-body">
        <div class="table-responsive table-card mb-1">
            <table class="table table-hover align-middle table-nowrap" id="clientesFaturacaoTable">
                <thead class="table-light text-muted">
                <tr>
                    <th scope="col" class="ps-4">Cliente</th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Documento</th>
                    <th scope="col">Contacto</th>
                    <th scope="col">Seguradora</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-center">Acções</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($clientes as $cli)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-medium text-dark">{{ $cli->nome }}</div>
                        </td>
                        <td>
                            <span class="badge bg-light text-muted text-uppercase">{{ $cli->tipo_cliente }}</span>
                        </td>
                        <td>
                            <span class="badge bg-light text-body border-light">{{ $cli->tipo_documento ?? '---' }}</span>
                            <span class="text-muted ms-1">{{ $cli->numero_documento ?? '' }}</span>
                        </td>
                        <td>
                            <div class="text-muted">{{ $cli->telefone ?? '---' }}</div>
                            <small class="text-muted">{{ $cli->email ?? '' }}</small>
                        </td>
                        <td>
                            <span class="text-muted">{{ $cli->seguradora->nome ?? '---' }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $cli->status === 'activo' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                {{ $cli->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="hstack gap-2 justify-content-center">
                                @can('faturacao_clientes.editar')
                                    <a href="{{ route('faturacao_clientes.edit', $cli) }}" class="btn btn-sm btn-soft-primary" title="Editar">
                                        <i class="ri-pencil-fill"></i>
                                    </a>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#405189,secondary:#0ab39c" style="width:75px;height:75px"></lord-icon>
                            <h5 class="mt-2 text-muted">Nenhum cliente encontrado.</h5>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 p-3">
            <p class="text-muted mb-0">Mostrando {{ $clientes->count() }} de {{ $clientes->total() }} registos</p>
            <div>{{ $clientes->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>
@endsection

