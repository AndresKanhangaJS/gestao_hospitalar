@extends('layouts.app')

@section('title', 'Stock - Registar Lote')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between shadow-sm p-3 mb-4 bg-white rounded">
            <h4 class="mb-sm-0 text-primary fw-bold">
                <i class="ri-truck-line me-2"></i> Registar Lote - {{ $produto->nome }}
            </h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sistema</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('estoque_produtos.index') }}">Produtos</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('estoque_lotes.index', $produto->id) }}">Lotes</a></li>
                    <li class="breadcrumb-item active">Registar Lote</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<div class="row justify-content-center">
    <div class="col-lg-10">
        <div class="card shadow-lg border-0">
            <div class="card-header border-0 bg-primary-subtle py-3">
                <h5 class="card-title mb-0 fw-bold text-primary">
                    <i class="ri-add-circle-line me-2"></i> Entrada de Stock
                </h5>
            </div>

            {{-- <form id="formRegistarLote" action="{{ route('estoque_lotes.store', $produto->id) }}" method="POST">
                @csrf
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Código do Lote <span class="text-danger">*</span></label>
                            <input type="text" name="lote_codigo" class="form-control border-light bg-light" required placeholder="Ex: L2026-01">
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Local de Entrada <span class="text-danger">*</span></label>
                            <select name="local_destino_id" class="form-select border-light bg-light" required>
                                <option value="">Selecione...</option>
                                @foreach($locais as $local)
                                    <option value="{{ $local->id }}">{{ $local->nome }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Data de Fabrico</label>
                            <input type="date" name="data_fabricacao" class="form-control border-light bg-light">
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Data de Validade</label>
                            <input type="date" name="data_validade" class="form-control border-light bg-light">
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Quantidade Inicial <span class="text-danger">*</span></label>
                            <input type="number" step="0.0001" name="quantidade_inicial" class="form-control border-light bg-light" required>
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Custo Unitário</label>
                            <input type="number" step="0.0001" name="custo_unitario" class="form-control border-light bg-light">
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Fornecedor</label>
                            <input type="text" name="fornecedor_nome" class="form-control border-light bg-light" placeholder="Nome do fornecedor">
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Documento de Entrada</label>
                            <input type="text" name="documento_entrada" class="form-control border-light bg-light" placeholder="Ex: FT/GRN/NC">
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Número de Registo</label>
                            <input type="text" name="numero_registo" class="form-control border-light bg-light" placeholder="Opcional">
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Observações</label>
                            <textarea name="observacoes" rows="2" class="form-control border-light bg-light" placeholder="Opcional"></textarea>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light-subtle hstack gap-2 justify-content-end p-4 border-top">
                    <a href="{{ route('estoque_lotes.index', $produto->id) }}" class="btn btn-ghost-secondary px-4">
                        <i class="ri-arrow-left-line align-bottom me-1"></i> Voltar
                    </a>
                    <button type="submit" id="btnSalvar" class="btn btn-success px-5 shadow-sm">
                        <i class="ri-save-line align-bottom me-1"></i> Registar Lote
                    </button>
                </div>
            </form> --}}
            <form id="formRegistarLote" action="{{ route('estoque_lotes.store', $produto->id) }}" method="POST">
                @csrf
                <div class="card-body p-4">

                    <div class="mb-4">
                        <h5 class="fw-bold text-primary mb-3"><i class="ri-barcode-line me-1"></i> Identificação do Lote</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Código do Lote <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light border-light"><i class="ri-hashtag"></i></span>
                                    <input type="text" name="lote_codigo" class="form-control border-light bg-light" required placeholder="Ex: L2026-001">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Local de Entrada <span class="text-danger">*</span></label>
                                <select name="local_destino_id" class="form-select border-light bg-light select2" required>
                                    <option value="">Selecione o armazém...</option>
                                    @foreach($locais as $local)
                                        <option value="{{ $local->id }}">{{ $local->nome }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Documento de Origem</label>
                                <input type="text" name="documento_entrada" class="form-control border-light bg-light" placeholder="Ex: Fatura 123">
                            </div>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25">

                    <div class="mb-4">
                        <h5 class="fw-bold text-primary mb-3"><i class="ri-calendar-event-line me-1"></i> Prazos e Quantidades</h5>
                        <div class="row g-3">
                            <div class="col-md-3">
                                <label class="form-label fw-semibold">Data de Fabrico</label>
                                <input type="date" name="data_fabricacao" id="data_fabricacao" class="form-control border-light bg-light">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-danger">Data de Validade</label>
                                <input type="date" name="data_validade" id="data_validade" class="form-control border-light bg-light">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-success">Quantidade <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" name="quantidade_inicial" id="qtd" class="form-control border-light bg-light" required placeholder="0.00">
                            </div>
                            <div class="col-md-3">
                                <label class="form-label fw-semibold text-warning">Custo Unitário (kz)</label>
                                <input type="number" step="0.01" name="custo_unitario" id="custo" class="form-control border-light bg-light" placeholder="0.00">
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info border-0 shadow-sm d-flex align-items-center mb-4">
                        <i class="ri-information-line fs-4 me-2"></i>
                        <div>
                            <strong>Resumo da Entrada:</strong> O valor total investido neste lote será de <span id="total_lote" class="fw-bold text-dark">0.00</span> Kz.
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Fornecedor</label>
                            <input type="text" name="fornecedor_nome" class="form-control border-light bg-light" placeholder="Nome da empresa fornecedora">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Observações Internas</label>
                            <textarea name="observacoes" rows="1" class="form-control border-light bg-light" placeholder="Alguma nota importante sobre este lote?"></textarea>
                        </div>
                    </div>

                </div>

                <div class="card-footer bg-white hstack gap-2 justify-content-end p-4 border-top">
                    <a href="{{ route('estoque_lotes.index', $produto->id) }}" class="btn btn-link text-muted fw-medium px-4">
                        Cancelar
                    </a>
                    <button type="submit" id="btnSalvar" class="btn btn-primary px-5 shadow-md">
                        <i class="ri-check-double-line align-bottom me-1"></i> Confirmar Entrada
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

{{-- @section('script')
<script>
$(document).ready(function() {
    $('#formRegistarLote').on('submit', function(e) {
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
                Swal.fire({
                    icon: 'success',
                    title: 'Sucesso',
                    text: res.message,
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => window.location.href = res.redirect);
            },
            error: function(xhr) {
                btn.prop('disabled', false).html(originalText);

                if (xhr.status === 422) {
                    let erros = Object.values(xhr.responseJSON.errors).flat().map(err => `<li>${err}</li>`).join('');
                    Swal.fire({
                        icon: 'warning',
                        title: 'Validação',
                        html: `<ul class="text-start mb-0">${erros}</ul>`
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
@endsection --}}
@section('script')
<script>
$(document).ready(function() {
    // 1. Cálculo Automático de Custo Total
    function calcularTotal() {
        let qtd = parseFloat($('#qtd').val()) || 0;
        let custo = parseFloat($('#custo').val()) || 0;
        let total = qtd * custo;
        $('#total_lote').text(total.toLocaleString('pt-PT', { minimumFractionDigits: 2 }));
    }

    $('#qtd, #custo').on('input', calcularTotal);

    // 2. Validação de Datas (Não permitir validade anterior ao fabrico)
    $('#data_validade').on('change', function() {
        let fabrico = $('#data_fabricacao').val();
        let validade = $(this).val();

        if (fabrico && validade && validade < fabrico) {
            Swal.fire('Atenção', 'A data de validade não pode ser anterior à data de fabrico.', 'warning');
            $(this).val('');
        }
    });

    // 3. Submissão AJAX
    $('#formRegistarLote').on('submit', function(e) {
        e.preventDefault();
        const btn = $('#btnSalvar');
        const originalText = btn.html();

        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span> Registando...');

        $.ajax({
            url: $(this).attr('action'),
            method: 'POST',
            data: new FormData(this),
            processData: false,
            contentType: false,
            success: function(res) {
                Swal.fire({
                    icon: 'success',
                    title: 'Lote Registado!',
                    text: res.message,
                    timer: 2000,
                    showConfirmButton: false
                }).then(() => window.location.href = res.redirect);
            },
            error: function(xhr) {
                btn.prop('disabled', false).html(originalText);
                if (xhr.status === 422) {
                    let erros = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                    Swal.fire({ icon: 'warning', title: 'Verifique os dados', html: erros });
                } else {
                    Swal.fire({ icon: 'error', title: 'Erro', text: 'Falha ao comunicar com o servidor.' });
                }
            }
        });
    });
});
</script>
@endsection
