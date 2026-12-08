@extends('layouts.app')

@section('title', 'Facturação - Editar Cliente')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between shadow-sm p-3 mb-4 bg-white rounded">
            <h4 class="mb-sm-0 text-primary fw-bold">
                <i class="ri-pencil-line me-2"></i> Editar Cliente
            </h4>
            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="javascript: void(0);">Sistema</a></li>
                    <li class="breadcrumb-item active">Editar Cliente</li>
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
                    <i class="ri-file-user-line me-2"></i> Dados do Cliente
                </h5>
            </div>

            <form action="{{ route('faturacao_clientes.update', $cliente) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Tipo <span class="text-danger">*</span></label>
                            <select class="form-select border-light bg-light" name="tipo_cliente" required>
                                <option value="paciente" {{ $cliente->tipo_cliente === 'paciente' ? 'selected' : '' }}>Paciente (do sistema)</option>
                                <option value="externo" {{ $cliente->tipo_cliente === 'externo' ? 'selected' : '' }}>Externo</option>
                            </select>
                        </div>
                        <div class="col-lg-8">
                            <label class="form-label fw-semibold text-muted small">Paciente (quando tipo = paciente)</label>
                            <select class="form-select border-light bg-light" name="paciente_id">
                                <option value="" selected>-- Selecionar --</option>
                                @foreach($pacientes as $p)
                                    <option value="{{ $p->id }}" {{ $cliente->paciente_id === $p->id ? 'selected' : '' }}>{{ $p->nome_completo }}{{ $p->seguradora ? ' - '.$p->seguradora->nome : '' }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-lg-12">
                            <h5 class="text-primary border-bottom pb-3 mb-3 d-flex align-items-center">
                                <i class="ri-id-card-line me-2"></i> Identificação (externo ou complemento)
                            </h5>
                        </div>

                        <div class="col-lg-6">
                            <label class="form-label fw-semibold text-muted small">Nome</label>
                            <input type="text" name="nome" class="form-control border-light bg-light" value="{{ $cliente->nome }}">
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label fw-semibold text-muted small">Tipo Doc.</label>
                            <input type="text" name="tipo_documento" class="form-control border-light bg-light" value="{{ $cliente->tipo_documento }}">
                        </div>
                        <div class="col-lg-3">
                            <label class="form-label fw-semibold text-muted small">Nº Doc.</label>
                            <input type="text" name="numero_documento" class="form-control border-light bg-light" value="{{ $cliente->numero_documento }}">
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Telefone</label>
                            <input type="text" name="telefone" class="form-control border-light bg-light" value="{{ $cliente->telefone }}">
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">E-mail</label>
                            <input type="email" name="email" class="form-control border-light bg-light" value="{{ $cliente->email }}">
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Seguradora (opcional)</label>
                            <select class="form-select border-light bg-light" name="seguradora_id">
                                <option value="" selected>-- Nenhuma --</option>
                                @foreach($seguradoras as $seg)
                                    <option value="{{ $seg->id }}" {{ $cliente->seguradora_id === $seg->id ? 'selected' : '' }}>{{ $seg->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-4">
                            <label class="form-label fw-semibold text-muted small">Status</label>
                            <select class="form-select border-light bg-light" name="status">
                                <option value="activo" {{ $cliente->status === 'activo' ? 'selected' : '' }}>Activo</option>
                                <option value="inactivo" {{ $cliente->status === 'inactivo' ? 'selected' : '' }}>Inactivo</option>
                            </select>
                        </div>
                        <div class="col-lg-12">
                            <label class="form-label fw-semibold text-muted small">Morada</label>
                            <textarea name="morada" class="form-control border-light bg-light" rows="2">{{ $cliente->morada }}</textarea>
                        </div>
                    </div>
                </div>

                <div class="card-footer bg-light-subtle hstack gap-2 justify-content-end p-4 border-top">
                    <a href="{{ route('faturacao_clientes.index') }}" class="btn btn-ghost-secondary px-4">
                        <i class="ri-arrow-left-line align-bottom me-1"></i> Voltar
                    </a>
                    <button type="submit" class="btn btn-success px-5 shadow-sm">
                        <i class="ri-save-line align-bottom me-1"></i> Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

