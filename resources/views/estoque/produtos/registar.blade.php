@extends('layouts.app')

@section('title', 'Stock - Registar Produto')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between shadow-sm p-3 mb-4 bg-white rounded">
            <h4 class="mb-sm-0 text-primary fw-bold">
                <i class="ri-box-3-line me-2"></i> Registar Novo Produto
            </h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sistema</a></li>
                    <li class="breadcrumb-item active">Registar Produto</li>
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
                    <i class="ri-add-circle-line me-2"></i> Dados do Produto
                </h5>
            </div>
            <form id="formRegistarProduto" action="{{ route('estoque_produtos.store') }}" method="POST">
                @csrf
                <div class="card-body p-4">

                    <div class="mb-4">
                        <h6 class="fw-bold text-primary mb-3 text-uppercase small tracking-wider">
                            <i class="ri-information-line me-1"></i> Identificação Geral
                        </h6>
                        <div class="row g-3">
                            <div class="col-lg-12">
                                <label class="form-label fw-semibold text-dark">Nome do Produto <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-light text-muted"><i class="ri-shopping-bag-3-line"></i></span>
                                    <input type="text" name="nome" class="form-control border-light bg-light form-control-lg" required placeholder="Ex: Paracetamol 500mg Caixa c/ 20">
                                </div>
                            </div>

                            <div class="col-lg-6">
                                <label class="form-label fw-semibold text-muted small">Categoria <span class="text-danger">*</span></label>
                                <select class="form-select border-light bg-light shadow-none" name="categoria_id" required>
                                    <option value="" selected disabled>Escolha uma categoria...</option>
                                    @foreach($categorias as $cat)
                                        <option value="{{ $cat->id }}">{{ $cat->nome }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-lg-6">
                                <label class="form-label fw-semibold text-muted small">Código Interno / SKU <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-light text-muted"><i class="ri-qr-code-line"></i></span>
                                    <input type="text" name="codigo_produto" class="form-control border-light bg-light shadow-none" required placeholder="Ex: MED-001">
                                </div>
                            </div>

                            <div class="col-lg-12">
                                <label class="form-label fw-semibold text-muted small">Descrição Detalhada</label>
                                <textarea name="descricao" class="form-control border-light bg-light shadow-none" rows="2" placeholder="Informações adicionais, dosagem ou especificações..."></textarea>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4 text-muted opacity-25">

                    <div class="mb-4">
                        <h6 class="fw-bold text-primary mb-3 text-uppercase small tracking-wider">
                            <i class="ri-settings-4-line me-1"></i> Inventário e Logística
                        </h6>
                        <div class="row g-3 align-items-end">
                            <div class="col-lg-4">
                                <label class="form-label fw-semibold text-muted small">Tipo de Item</label>
                                <select class="form-select border-light bg-light shadow-none" name="tipo">
                                    <option value="medicamento" selected>💊 Medicamento</option>
                                    <option value="consumivel">📦 Consumível</option>
                                    <option value="servico">🛠️ Serviço</option>
                                </select>
                            </div>

                            <div class="col-lg-4">
                                <label class="form-label fw-semibold text-muted small">Unidade de Medida</label>
                                <input type="text" name="unidade" class="form-control border-light bg-light shadow-none" value="un" placeholder="Ex: un, kg, cx">
                            </div>

                            <div class="col-lg-4">
                                <div class="p-2 border border-dashed rounded bg-light-subtle text-center">
                                    <label class="form-label fw-semibold text-muted small d-block">Controlo por Lote?</label>
                                    <div class="form-check form-switch form-switch-lg d-inline-block">
                                        <input class="form-check-input" type="checkbox" role="switch" id="requer_lote" name="requer_lote" checked>
                                        <label class="form-check-label fw-bold text-primary" for="requer_lote">Sim</label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4 text-muted opacity-25">

                    <div>
                        <h6 class="fw-bold text-primary mb-3 text-uppercase small tracking-wider">
                            <i class="ri-money-dollar-circle-line me-1"></i> Definições Financeiras
                        </h6>
                        <div class="row g-3">
                            <div class="col-lg-4">
                                <label class="form-label fw-semibold text-muted small">Preço de Venda Padrão</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" name="preco_venda_padrao" class="form-control border-light bg-light shadow-none" value="0.00">
                                    <span class="input-group-text bg-light border-light text-muted fw-bold">Kz</span>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <label class="form-label fw-semibold text-muted small">Preço de Custo Padrão</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" name="preco_custo_padrao" class="form-control border-light bg-light shadow-none" placeholder="0.00">
                                    <span class="input-group-text bg-light border-light text-muted fw-bold">Kz</span>
                                </div>
                            </div>

                            <div class="col-lg-4">
                                <label class="form-label fw-semibold text-muted small">Status do Produto</label>
                                <select class="form-select border-light bg-light shadow-none fw-bold" name="status">
                                    <option value="activo" class="text-success" selected>● Activo</option>
                                    <option value="inactivo" class="text-danger">● Inactivo</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light-subtle hstack gap-2 justify-content-end p-4 border-top">
                    <button type="button" class="btn btn-ghost-danger px-4" data-bs-dismiss="modal">Descartar</button>
                    <button type="submit" id="btnSalvar" class="btn btn-primary px-5 shadow-sm">
                        <i class="ri-save-3-line align-bottom me-1"></i> Finalizar Registo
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
    // Alterar o texto do switch dinamicamente
    $('#requer_lote').on('change', function() {
        $(this).next('label').text(this.checked ? 'Sim' : 'Não');
        if(this.checked) {
            $(this).next('label').addClass('text-primary').removeClass('text-muted');
        } else {
            $(this).next('label').addClass('text-muted').removeClass('text-primary');
        }
    });

    $('#formRegistarProduto').on('submit', function(e) {
        e.preventDefault();
        const btn = $('#btnSalvar');
        const originalText = btn.html();

        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Processando...');

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function(res) {
                Swal.fire({ icon: 'success', title: 'Sucesso', text: res.message, timer: 1500, showConfirmButton: false })
                    .then(() => window.location.href = res.redirect);
            },
            error: function(xhr) {
                btn.prop('disabled', false).html(originalText);
                if(xhr.status === 422) {
                    let erros = Object.values(xhr.responseJSON.errors).map(err => `<li>${err}</li>`).join('');
                    Swal.fire({ icon: 'warning', title: 'Atenção', html: `<ul class="text-start">${erros}</ul>` });
                } else {
                    Swal.fire({ icon: 'error', title: 'Erro', text: 'Falha na comunicação com o servidor.' });
                }
            }
        });
    });
});
</script>
@endsection

