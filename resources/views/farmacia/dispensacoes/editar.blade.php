@extends('layouts.app')

@section('title', 'Farmácia - Editar Dispensação')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between shadow-sm p-3 mb-4 bg-white rounded">
            <h4 class="mb-sm-0 text-primary fw-bold">
                <i class="ri-drop-line me-2"></i> Editar Dispensação
            </h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sistema</a></li>
                    <li class="breadcrumb-item active">Editar Dispensação</li>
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
                    <i class="ri-file-list-line me-2"></i> Dados da Dispensação
                </h5>
            </div>

            <form id="formDispensacao" action="{{ route('farmacia_dispensacoes.update', $dispensacao->id) }}" method="POST" data-ajax="true">
                @csrf
                @method('PUT')

                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Episódio (opcional)</label>
                            <select class="form-select border-light bg-light" name="episodio_id">
                                <option value="" {{ empty($dispensacao->episodio_id) ? 'selected' : '' }}>-- Sem episódio --</option>
                                @foreach($episodios as $ep)
                                    <option value="{{ $ep->id }}" {{ $dispensacao->episodio_id == $ep->id ? 'selected' : '' }}>
                                        #{{ $ep->codigo_atendimento }} - {{ $ep->paciente->nome_completo ?? 'Paciente' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Cliente (opcional)</label>
                            <select class="form-select border-light bg-light" name="cliente_id">
                                <option value="" {{ empty($dispensacao->cliente_id) ? 'selected' : '' }}>-- Criar automaticamente / Externo --</option>
                                @foreach($clientes as $cli)
                                    <option value="{{ $cli->id }}" {{ $dispensacao->cliente_id == $cli->id ? 'selected' : '' }}>
                                        {{ $cli->nome }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Criar Fatura?</label>
                            <div class="form-check form-switch form-switch-lg mt-3">
                                <input class="form-check-input" type="checkbox" id="criar_fatura" name="criar_fatura" value="1" {{ old('criar_fatura', 1) ? 'checked' : '' }}>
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
                                        @foreach($dispensacao->itens as $index => $item)
                                            <tr data-index="{{ $index }}">
                                                <td>
                                                    <select class="form-select border-light bg-light" name="itens[{{ $index }}][produto_id]" required>
                                                        @foreach($produtos as $prod)
                                                            <option value="{{ $prod->id }}" {{ $item->produto_id == $prod->id ? 'selected' : '' }}>
                                                                {{ $prod->nome }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-select border-light bg-light" name="itens[{{ $index }}][lote_id]" required>
                                                        @foreach($lotes as $lote)
                                                            <option value="{{ $lote->id }}" {{ $item->lote_id == $lote->id ? 'selected' : '' }}>
                                                                {{ $lote->produto->nome }} - {{ $lote->lote_codigo }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.0001" name="itens[{{ $index }}][quantidade]" class="form-control border-light bg-light" value="{{ $item->quantidade_dispensada }}" required>
                                                </td>
                                                <td>
                                                    <input type="number" step="0.01" name="itens[{{ $index }}][preco_unitario]" class="form-control border-light bg-light" value="{{ $item->preco_unitario }}" required>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" class="btn btn-sm btn-danger btn-remove-item-farmacia">
                                                        <i class="ri-delete-bin-2-line"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        @endforeach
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
                                    <input type="text" id="total-dispensacao" class="form-control border-light bg-light" readonly value="{{ number_format($dispensacao->total, 2, '.', '') }}">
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
                        <i class="ri-save-line align-bottom me-1"></i> Atualizar Dispensação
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
