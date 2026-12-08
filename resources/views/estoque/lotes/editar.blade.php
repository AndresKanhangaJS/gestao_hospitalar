@extends('layouts.app')

@section('title', 'Stock - Editar Lote')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between shadow-sm p-3 mb-4 bg-white rounded">
            <h4 class="mb-sm-0 text-primary fw-bold">
                <i class="ri-pencil-line me-2"></i> Editar Lote - {{ $lote->produto->nome }}
            </h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sistema</a></li>
                    <li class="breadcrumb-item active">Editar Lote</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-lg border-0">
            <div class="card-header border-0 bg-primary-subtle py-3">
                <h5 class="card-title mb-0 fw-bold text-primary">
                    <i class="ri-settings-3-line me-2"></i> Dados do Lote
                </h5>
            </div>

            <form id="formEditarLote" action="{{ route('estoque_lotes.update', $lote->id) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Código do Lote <span class="text-danger">*</span></label>
                            <input type="text" name="lote_codigo" class="form-control border-light bg-light" required value="{{ $lote->lote_codigo }}">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Data de Validade</label>
                            <input type="date" name="data_validade" class="form-control border-light bg-light" value="{{ optional($lote->data_validade)->format('Y-m-d') }}">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Quantidade Inicial <span class="text-danger">*</span></label>
                            <input type="number" step="0.0001" name="quantidade_inicial" class="form-control border-light bg-light" required value="{{ $lote->quantidade_inicial }}">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Custo Unitário (opcional)</label>
                            <input type="number" step="0.0001" name="custo_unitario" class="form-control border-light bg-light" value="{{ $lote->custo_unitario }}">
                        </div>
                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Status</label>
                            <select class="form-select border-light bg-light" name="status">
                                <option value="activo" {{ $lote->status === 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="inactivo" {{ $lote->status === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light-subtle hstack gap-2 justify-content-end p-4 border-top">
                    <a href="{{ route('estoque_lotes.index', $lote->produto_id) }}" class="btn btn-ghost-secondary px-4">
                        <i class="ri-arrow-left-line align-bottom me-1"></i> Voltar
                    </a>
                    <button type="submit" id="btnActualizar" class="btn btn-primary px-5 shadow-sm">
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
    $('#formEditarLote').on('submit', function(e) {
        e.preventDefault();
        const btn = $('#btnActualizar');
        const originalText = btn.html();

        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Processando...');

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function(res) {
                Swal.fire({
                    icon: 'success',
                    title: 'Actualizado',
                    text: res.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => window.location.href = res.redirect);
            },
            error: function(xhr) {
                btn.prop('disabled', false).html(originalText);
                if(xhr.status === 422) {
                    let erros = Object.values(xhr.responseJSON.errors).map(err => `<li>${err}</li>`).join('');
                    Swal.fire({
                        icon: 'warning',
                        title: 'Validação',
                        html: `<ul class="text-start">${erros}</ul>`
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Erro',
                        text: xhr.responseJSON?.message || 'Erro ao processar.'
                    });
                }
            }
        });
    });
});
</script>
@endsection
