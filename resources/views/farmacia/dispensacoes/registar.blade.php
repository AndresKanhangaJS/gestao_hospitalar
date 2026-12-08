@extends('layouts.app')

@section('title', 'Farmácia - Nova Dispensa')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between shadow-sm p-3 mb-4 bg-white rounded">
            <h4 class="mb-sm-0 text-primary fw-bold">
                <i class="ri-drop-line me-2"></i> Nova Dispensação
            </h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sistema</a></li>
                    <li class="breadcrumb-item active">Nova Dispensa</li>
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
                    <i class="ri-file-list-line me-2"></i> Dados da Dispensa
                </h5>
            </div>

            <form id="formDispensacao" action="{{ route('farmacia_dispensacoes.store') }}" method="POST" data-ajax="true">
                @csrf

                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Episódio (opcional)</label>
                            <select class="form-select border-light bg-light" name="episodio_id">
                                <option value="" selected>-- Sem episódio --</option>
                                @foreach($episodios as $ep)
                                    <option value="{{ $ep->id }}">
                                        #{{ $ep->codigo_atendimento }} - {{ $ep->paciente->nome_completo ?? 'Paciente' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Cliente (opcional)</label>
                            <select class="form-select border-light bg-light" name="cliente_id">
                                <option value="" selected>-- Criar automaticamente / Externo --</option>
                                @foreach($clientes as $cli)
                                    <option value="{{ $cli->id }}">{{ $cli->nome }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Criar Fatura?</label>
                            <div class="form-check form-switch form-switch-lg mt-3">
                                <input class="form-check-input" type="checkbox" id="criar_fatura" name="criar_fatura" value="1" checked>
                                <label class="form-check-label" for="criar_fatura">Sim (gera fatura emitida)</label>
                            </div>
                        </div>

                        <div class="col-lg-12">
                            <h5 class="text-primary border-bottom pb-3 mb-3 d-flex align-items-center">
                                <i class="ri-shopping-basket-line me-2 text-primary"></i> Itens da Dispensa
                            </h5>
                        </div>

                        <div class="col-lg-12">
                            <div class="table-responsive">
                                <table class="table table-borderless align-middle mb-0" id="farmacia-items-container">
                                    <thead class="table-light text-muted">
                                        <tr>
                                            <th>Produto</th>
                                            <th>Lote</th>
                                            <th>Quantidade</th>
                                            <th>Preço Unit.</th>
                                            <th class="text-center">Ação</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr data-index="0">
                                            <td>
                                                <select class="form-select border-light bg-light" name="itens[0][produto_id]" required>
                                                    @foreach($produtos as $prod)
                                                        <option value="{{ $prod->id }}">{{ $prod->nome }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <select class="form-select border-light bg-light" name="itens[0][lote_id]" required>
                                                    @foreach($lotes as $lote)
                                                        <option value="{{ $lote->id }}">{{ $lote->produto->nome }} - {{ $lote->lote_codigo }}</option>
                                                    @endforeach
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" step="0.0001" name="itens[0][quantidade]" class="form-control border-light bg-light" required>
                                            </td>
                                            <td>
                                                <input type="number" step="0.01" name="itens[0][preco_unitario]" class="form-control border-light bg-light" required>
                                            </td>
                                            <td class="text-center">
                                                <button type="button" class="btn btn-sm btn-danger btn-remove-item-farmacia" style="display:none;">
                                                    <i class="ri-delete-bin-2-line"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <div class="mt-3">
                                <button type="button" id="btn-add-item-farmacia" class="btn btn-sm btn-primary">
                                    <i class="ri-add-line me-1"></i> Adicionar item
                                </button>
                            </div>

                            <div class="row mt-4">
                                <div class="col-lg-4">
                                    <label class="form-label fw-semibold text-muted small">Total</label>
                                    <input type="text" id="total-dispensacao" class="form-control border-light bg-light" readonly value="0.00">
                                </div>
                                <div class="col-lg-8">
                                    <small class="text-muted">Os totais são calculados automaticamente à medida que os itens são editados.</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light-subtle hstack gap-2 justify-content-end p-4 border-top">
                    <a href="{{ route('farmacia_dispensacoes.index') }}" class="btn btn-ghost-secondary px-4">
                        <i class="ri-arrow-left-line align-bottom me-1"></i> Voltar
                    </a>
                    <button type="submit" class="btn btn-success px-5 shadow-sm">
                        <i class="ri-save-line align-bottom me-1"></i> Dispensar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection
@section('script')
    <script type="text/html" id="farmacia-item-template">
        <tr data-index="{index}">
            <td>
                <select class="form-select border-light bg-light" name="itens[{index}][produto_id]" required>
                    @foreach($produtos as $prod)
                        <option value="{{ $prod->id }}">{{ $prod->nome }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <select class="form-select border-light bg-light" name="itens[{index}][lote_id]" required>
                    @foreach($lotes as $lote)
                        <option value="{{ $lote->id }}">{{ $lote->produto->nome }} - {{ $lote->lote_codigo }}</option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="number" step="0.0001" name="itens[{index}][quantidade]" class="form-control border-light bg-light" required>
            </td>
            <td>
                <input type="number" step="0.01" name="itens[{index}][preco_unitario]" class="form-control border-light bg-light" required>
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-danger btn-remove-item-farmacia">
                    <i class="ri-delete-bin-2-line"></i>
                </button>
            </td>
        </tr>
    </script>
    <script src="{{ asset('js/dynamic-items.js') }}"></script>
    <script src="{{ asset('js/form-handler.js') }}"></script>
    <script src="{{ asset('js/validation-feedback.js') }}"></script>
    <script src="{{ asset('js/farmacia-items.js') }}"></script>
    <script>
        $(function() {
            new FarmaciaItemsManager();
        });
    </script>
@endsection

