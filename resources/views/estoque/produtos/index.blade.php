@extends('layouts.app')

@section('title', 'Stock - Produtos')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between shadow-sm p-3 mb-4 bg-white rounded">
            <h4 class="mb-sm-0 text-uppercase fw-bold text-primary">
                <i class="ri-box-3-line me-1"></i> Produtos (Stock)
            </h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sistema</a></li>
                    <li class="breadcrumb-item active">Produtos (Stock)</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header border-0 align-items-center d-flex">
        <h5 class="card-title mb-0 flex-grow-1 fw-bold text-muted">Lista de Produtos</h5>
        <div class="flex-shrink-0">
            @can('estoque_produtos.registar')
                <a href="{{ route('estoque_produtos.create') }}" class="btn btn-success btn-label">
                    <i class="ri-add-line label-icon align-middle fs-16 me-2"></i> Novo Produto
                </a>
            @endcan
        </div>
    </div>

    <div class="card-body border border-dashed border-end-0 border-start-0 bg-light-subtle">
        <form action="{{ route('estoque_produtos.index') }}" method="GET">
            <div class="row g-2">
                <div class="col-xxl-4 col-sm-6">
                    <div class="search-box">
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-control search bg-white border-light"
                            placeholder="Nome ou código...">
                        <i class="ri-search-line search-icon"></i>
                    </div>
                </div>
                <div class="col-xxl-3 col-sm-6">
                    <select class="form-select bg-white border-light" name="tipo">
                        <option value="">Tipo (Todos)</option>
                        <option value="medicamento" {{ request('tipo') === 'medicamento' ? 'selected' : '' }}>Medicamento</option>
                        <option value="consumivel" {{ request('tipo') === 'consumivel' ? 'selected' : '' }}>Consumo</option>
                        <option value="servico" {{ request('tipo') === 'servico' ? 'selected' : '' }}>Serviço</option>
                    </select>
                </div>
                <div class="col-xxl-2 col-sm-6">
                    <select class="form-select bg-white border-light" name="status">
                        <option value="">Status (Todos)</option>
                        <option value="activo" {{ request('status') === 'activo' ? 'selected' : '' }}>Activo</option>
                        <option value="inactivo" {{ request('status') === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                    </select>
                </div>
                <div class="col-xxl-3 col-sm-12 d-flex gap-2 align-items-end">
                    <button type="submit" class="btn btn-primary w-100 shadow-sm">
                        <i class="ri-equalizer-fill me-1"></i> Filtrar
                    </button>
                    <a href="{{ route('estoque_produtos.index') }}" class="btn btn-soft-danger w-50 shadow-sm" title="Limpar Filtros">
                        <i class="ri-refresh-line"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="card-body">
        <div class="table-responsive table-card mb-1">
            <table class="table table-hover align-middle table-nowrap" id="estoqueProdutosTable">
                <thead class="table-light text-muted">
                <tr>
                    <th scope="col" class="ps-4">Produto</th>
                    <th scope="col">Categoria</th>
                    <th scope="col">Tipo</th>
                    <th scope="col">Unidade</th>
                    <th scope="col">Preço Venda</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-center">Acções</th>
                </tr>
                </thead>
                <tbody>
                @forelse ($produtos as $produto)
                    <tr>
                        <td class="ps-4">
                            <div class="fw-medium text-dark">{{ $produto->nome }}</div>
                            <small class="text-muted">#{{ $produto->codigo_produto }}</small>
                        </td>
                        <td>
                            <span class="text-muted">{{ $produto->categoria->nome ?? '---' }}</span>
                        </td>
                        <td>
                            <span class="badge bg-light text-muted text-uppercase">{{ $produto->tipo }}</span>
                        </td>
                        <td>
                            <span class="text-muted">{{ $produto->unidade }}</span>
                        </td>
                        <td>
                            <span class="fw-medium">{{ number_format((float) $produto->preco_venda_padrao, 2, ',', '.') }}</span>
                        </td>
                        <td>
                            <span class="badge {{ $produto->status === 'activo' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}">
                                {{ $produto->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="hstack gap-2 justify-content-center">
                                @can('estoque_produtos.editar')
                                    <a href="{{ route('estoque_produtos.edit', $produto) }}" class="btn btn-sm btn-soft-primary" title="Editar">
                                        <i class="ri-pencil-fill"></i>
                                    </a>
                                @endcan
                                <a href="{{ route('estoque_lotes.index', $produto) }}" class="btn btn-sm btn-soft-info" title="Gerir Lotes">
                                    <i class="ri-box-2-line"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#405189,secondary:#0ab39c" style="width:75px;height:75px"></lord-icon>
                            <h5 class="mt-2 text-muted">Nenhum produto encontrado.</h5>
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-3 p-3">
            <p class="text-muted mb-0">Mostrando {{ $produtos->count() }} de {{ $produtos->total() }} registos</p>
            <div>{{ $produtos->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
</div>
@endsection

