@extends('layouts.app')

@section('title', 'Stock - Editar Produto')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between shadow-sm p-3 mb-4 bg-white rounded">
            <h4 class="mb-sm-0 text-primary fw-bold">
                <i class="ri-pencil-line me-2"></i> Editar Produto
            </h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sistema</a></li>
                    <li class="breadcrumb-item active">Editar Produto</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card shadow-lg border-0">
            <div class="card-header border-0 bg-primary-subtle py-3">
                <h5 class="card-title mb-0 fw-bold text-primary">
                    <i class="ri-settings-3-line me-2"></i> Dados do Produto
                </h5>
            </div>
            <form id="formEditarProduto" action="{{ route('estoque_produtos.update', codificar($produto->id)) }}" method="POST">
                @csrf
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Categoria <span class="text-danger">*</span></label>
                            <select class="form-select border-light bg-light" name="categoria_id" required>
                                @foreach($categorias as $cat)
                                    <option value="{{ $cat->id }}" {{ $produto->categoria_id == $cat->id ? 'selected' : '' }}>{{ $cat->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Código <span class="text-danger">*</span></label>
                            <input type="text" name="codigo_produto" class="form-control border-light bg-light" required value="{{ $produto->codigo_produto }}">
                        </div>
                        <div class="col-lg-12">
                            <label class="form-label fw-semibold text-muted small">Nome <span class="text-danger">*</span></label>
                            <input type="text" name="nome" class="form-control border-light bg-light" required value="{{ $produto->nome }}">
                        </div>
                        <div class="col-lg-12">
                            <label class="form-label fw-semibold text-muted small">Descrição</label>
                            <textarea name="descricao" class="form-control border-light bg-light" rows="2">{{ $produto->descricao }}</textarea>
                        </div>

                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Tipo</label>
                            <select class="form-select border-light bg-light" name="tipo">
                                <option value="medicamento" {{ $produto->tipo === 'medicamento' ? 'selected' : '' }}>Medicamento</option>
                                <option value="consumivel" {{ $produto->tipo === 'consumivel' ? 'selected' : '' }}>Consumível</option>
                                <option value="servico" {{ $produto->tipo === 'servico' ? 'selected' : '' }}>Serviço</option>
                            </select>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Unidade</label>
                            <input type="text" name="unidade" class="form-control border-light bg-light" value="{{ $produto->unidade }}">
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Requer Lote</label>
                            <div class="form-check form-switch form-switch-lg mt-3">
                                <input class="form-check-input" type="checkbox" id="requer_lote" name="requer_lote" value="1" {{ $produto->requer_lote ? 'checked' : '' }}>
                                <label class="form-check-label" for="requer_lote">Sim</label>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Preço Venda Padrão</label>
                            <input type="number" step="0.01" name="preco_venda_padrao" class="form-control border-light bg-light" value="{{ $produto->preco_venda_padrao }}">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Preço Custo Padrão</label>
                            <input type="number" step="0.01" name="preco_custo_padrao" class="form-control border-light bg-light" value="{{ $produto->preco_custo_padrao }}">
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Status</label>
                            <select class="form-select border-light bg-light" name="status">
                                <option value="activo" {{ $produto->status === 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="inactivo" {{ $produto->status === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light-subtle hstack gap-2 justify-content-end p-4">
                    <button type="submit" id="btnActualizar" class="btn btn-primary px-5">
                        <i class="ri-save-3-line align-bottom me-1"></i> Guardar Alterações
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
@section('script')
<script>
$(document).ready(function() {
    $('#formEditarProduto').on('submit', function(e) {
        e.preventDefault();
        const btn = $('#btnActualizar');

        btn.prop('disabled', true).text('Aguarde...');

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST', // O Laravel intercepta o _method PUT no FormData
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function(res) {
                Swal.fire({ icon: 'success', title: 'Actualizado', text: res.message, timer: 1500, showConfirmButton: false })
                    .then(() => window.location.href = res.redirect);
            },
            error: function(xhr) {
                btn.prop('disabled', false).html('<i class="ri-save-3-line align-bottom me-1"></i> Guardar Alterações');
                // Tratamento de erro 422 idêntico ao anterior
            }
        });
    });
});
</script>
@endsection
