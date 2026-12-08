@extends('layouts.app')

@section('title', 'Facturação - Editar Fatura')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between shadow-sm p-3 mb-4 bg-white rounded">
            <h4 class="mb-sm-0 text-primary fw-bold">
                <i class="ri-file-list-line me-2"></i> Editar Fatura
            </h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sistema</a></li>
                    <li class="breadcrumb-item active">Editar Fatura</li>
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
                    <i class="ri-money-check-line me-2"></i> Dados da Fatura
                </h5>
            </div>

            <form id="formFatura" action="{{ route('faturacao_faturas.update', $fatura->id) }}" method="POST" data-ajax="true">
                @csrf
                @method('PUT')

                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Cliente <span class="text-danger">*</span></label>
                            <select class="form-select border-light bg-light" name="cliente_id" required>
                                <option value="" disabled>Selecione...</option>
                                @foreach($clientes as $cli)
                                    <option value="{{ $cli->id }}" {{ $fatura->cliente_id == $cli->id ? 'selected' : '' }}>
                                        {{ $cli->nome }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Episódio (opcional)</label>
                            <select class="form-select border-light bg-light" name="episodio_id">
                                <option value="" {{ empty($fatura->episodio_id) ? 'selected' : '' }}>-- Sem episódio --</option>
                                @foreach($episodios as $ep)
                                    <option value="{{ $ep->id }}" {{ $fatura->episodio_id == $ep->id ? 'selected' : '' }}>
                                        #{{ $ep->codigo_atendimento }} - {{ $ep->paciente->nome_completo ?? 'Paciente' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Tipo de Documento</label>
                            <select class="form-select border-light bg-light" name="tipo_documento">
                                <option value="factura" {{ $fatura->tipo_documento === 'factura' ? 'selected' : '' }}>Factura</option>
                                <option value="proforma" {{ $fatura->tipo_documento === 'proforma' ? 'selected' : '' }}>Proforma</option>
                                <option value="factura_recibo" {{ $fatura->tipo_documento === 'factura_recibo' ? 'selected' : '' }}>Factura/Recibo</option>
                                <option value="recibo" {{ $fatura->tipo_documento === 'recibo' ? 'selected' : '' }}>Recibo</option>
                                <option value="nota_credito" {{ $fatura->tipo_documento === 'nota_credito' ? 'selected' : '' }}>Nota de Crédito</option>
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Fatura de Origem</label>
                            <select class="form-select border-light bg-light" name="fatura_origem_id">
                                <option value="" {{ empty($fatura->fatura_origem_id) ? 'selected' : '' }}>-- Nenhuma --</option>
                                @foreach($faturasOrigem as $fat)
                                    <option value="{{ $fat->id }}" {{ $fatura->fatura_origem_id == $fat->id ? 'selected' : '' }}>
                                        #{{ $fat->codigo_fatura }} - {{ $fat->cliente->nome ?? 'Cliente' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Motivo (Nota de Crédito)</label>
                            <input type="text" name="motivo_nota_credito" class="form-control border-light bg-light" value="{{ $fatura->motivo_nota_credito }}">
                        </div>

                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Data Vencimento</label>
                            <input type="date" name="data_vencimento" class="form-control border-light bg-light" value="{{ optional($fatura->data_vencimento)->format('Y-m-d') }}">
                        </div>

                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Moeda</label>
                            <input type="text" name="moeda" class="form-control border-light bg-light" value="{{ $fatura->moeda }}">
                        </div>

                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Desconto</label>
                            <input type="number" step="0.01" id="desconto" name="desconto" class="form-control border-light bg-light" value="{{ $fatura->desconto }}">
                        </div>

                        <div class="col-lg-12">
                            <h5 class="text-primary border-bottom pb-3 mb-3 d-flex align-items-center">
                                <i class="ri-shopping-basket-line me-2"></i> Itens da Fatura
                            </h5>
                        </div>

                        <div class="col-lg-12">
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0" id="faturacao-items-container">
                                    <thead class="table-light text-muted">
                                        <tr>
                                            <th>Tipo</th>
                                            <th>Descrição</th>
                                            <th>Qtd</th>
                                            <th>Preço</th>
                                            <th>Produto ID</th>
                                            <th>Dispensação Item ID</th>
                                            <th class="text-center">Ação</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($fatura->itens as $index => $item)
                                            <tr data-index="{{ $index }}">
                                                <td>
                                                    <select class="form-select border-light bg-light" name="itens[{{ $index }}][tipo_item]" required>
                                                        <option value="servico" {{ $item->tipo_item === 'servico' ? 'selected' : '' }}>Serviço</option>
                                                        <option value="produto" {{ $item->tipo_item === 'produto' ? 'selected' : '' }}>Produto</option>
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="text" name="itens[{{ $index }}][descricao]" class="form-control border-light bg-light" required value="{{ $item->descricao }}">
                                                </td>
                                                <td>
                                                    <input type="number" step="0.0001" name="itens[{{ $index }}][quantidade]" class="form-control border-light bg-light" value="{{ $item->quantidade }}" required>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" name="itens[{{ $index }}][preco_unitario]" class="form-control border-light bg-light" value="{{ $item->preco_unitario }}" required>
                                                </td>
                                                <td>
                                                    <input type="text" name="itens[{{ $index }}][produto_id]" class="form-control border-light bg-light" value="{{ $item->produto_id }}">
                                                </td>
                                                <td>
                                                    <input type="text" name="itens[{{ $index }}][farmacia_dispensacao_item_id]" class="form-control border-light bg-light" value="{{ $item->farmacia_dispensacao_item_id }}">
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-danger btn-remove-item-faturacao">
                                                        <i class="ri-delete-bin-2-line"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3">
                                <button type="button" id="btn-add-item-faturacao" class="btn btn-sm btn-primary">
                                    <i class="ri-add-line me-1"></i> Adicionar item
                                </button>
                            </div>

                            <div class="row mt-4">
                                <div class="col-lg-4">
                                    <label class="form-label fw-semibold text-muted small">Subtotal</label>
                                    <input type="text" id="subtotal" class="form-control border-light bg-light" readonly value="{{ number_format($fatura->subtotal, 2, '.', '') }}">
                                </div>
                                <div class="col-lg-4">
                                    <label class="form-label fw-semibold text-muted small">Desconto</label>
                                    <input type="text" id="desconto-display" class="form-control border-light bg-light" readonly value="{{ number_format($fatura->desconto, 2, '.', '') }}">
                                </div>
                                <div class="col-lg-4">
                                    <label class="form-label fw-semibold text-muted small">Total</label>
                                    <input type="text" id="total" class="form-control border-light bg-light" readonly value="{{ number_format($fatura->total, 2, '.', '') }}">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light-subtle hstack gap-2 justify-content-end p-4 border-top">
                    <a href="{{ route('faturacao_faturas.index') }}" class="btn btn-ghost-secondary px-4">
                        <i class="ri-arrow-left-line align-bottom me-1"></i> Voltar
                    </a>
                    <button type="submit" class="btn btn-success px-5 shadow-sm">
                        <i class="ri-save-line align-bottom me-1"></i> Atualizar Fatura
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection
@section('script')
    <script type="text/html" id="faturacao-item-template">
        <tr data-index="{index}">
            <td>
                <select class="form-select border-light bg-light" name="itens[{index}][tipo_item]" required>
                    <option value="servico" selected>Serviço</option>
                    <option value="produto">Produto</option>
                </select>
            </td>
            <td>
                <input type="text" name="itens[{index}][descricao]" class="form-control border-light bg-light" required>
            </td>
            <td>
                <input type="number" step="0.0001" name="itens[{index}][quantidade]" class="form-control border-light bg-light" value="1" required>
            </td>
            <td>
                <input type="number" step="0.01" name="itens[{index}][preco_unitario]" class="form-control border-light bg-light" value="0" required>
            </td>
            <td>
                <input type="text" name="itens[{index}][produto_id]" class="form-control border-light bg-light" placeholder="opcional">
            </td>
            <td>
                <input type="text" name="itens[{index}][farmacia_dispensacao_item_id]" class="form-control border-light bg-light" placeholder="opcional">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger btn-remove-item-faturacao">
                    <i class="ri-delete-bin-2-line"></i>
                </button>
            </td>
        </tr>
    </script>
    <script src="{{ asset('js/dynamic-items.js') }}"></script>
    <script src="{{ asset('js/form-handler.js') }}"></script>
    <script src="{{ asset('js/validation-feedback.js') }}"></script>
    <script src="{{ asset('js/faturacao-items.js') }}"></script>
    <script>
        $(function() {
            new FaturacaoItemsManager();
        });
    </script>
@endsection
