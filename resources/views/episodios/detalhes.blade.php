@extends('layouts.app')

@section('title', 'Atendimento: ' . $episodio->codigo_atendimento)

@section('content')
@php
    $isMedicoResponsavel = (auth()->user()->hasRole('Médico') && auth()->user()->medico && auth()->user()->medico->id == $episodio->medico_id);
    $podeEditar = ($episodio->situacao == 'Aguardando Atendimento' && $isMedicoResponsavel);
@endphp

<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between shadow-sm p-3 bg-white rounded border-start border-primary border-3">
            <h4 class="mb-sm-0 text-uppercase fw-bold text-primary d-flex align-items-center">
                <i class="ri-hospital-line me-1"></i> Episódio: {{ $episodio->codigo_atendimento }}

                @php
                    $corPrioridade = [
                        'Emergente'      => 'danger',
                        'Muito Urgente'  => 'warning',
                        'Urgente'        => 'info',
                        'Pouco Urgente'  => 'success',
                        'Não Urgente'    => 'primary'
                    ];
                    $classePrioridade = $corPrioridade[$episodio->prioridade] ?? 'secondary';
                @endphp
                <span class="badge bg-{{ $classePrioridade }} ms-3 fs-12 shadow-sm pulse-{{ $classePrioridade }}">
                    <i class="ri-alert-fill me-1"></i> PRIORIDADE: {{ strtoupper($episodio->prioridade ?? 'Não Definida') }}
                </span>
            </h4>
            <div class="page-title-right d-flex gap-2">
                <a href="{{ route('episodios.index') }}" class="btn btn-light btn-label shadow-sm">
                    <i class="ri-arrow-left-line label-icon align-middle fs-16 me-2"></i> Voltar
                </a>

                @if($podeEditar)
                    <div class="btn-group">
                        <button type="button" class="btn btn-secondary btn-label shadow-sm dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="ri-file-paper-2-line label-icon align-middle fs-16 me-2"></i> Documentos
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="javascript:void(0);" onclick="abrirModalDocumento('Atestado Médico')">Atestado Médico</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0);" onclick="abrirModalDocumento('Guia de Transferência')">Guia de Transferência</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0);" onclick="abrirModalDocumento('Solicitação de Especialidade')">Consulta de Especialidade</a></li>
                            <li><a class="dropdown-item" href="javascript:void(0);" onclick="abrirModalDocumento('Relatório Médico')">Relatório Médico</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="javascript:void(0);" onclick="abrirModalDocumento('Documento Livre')">Outros Documentos</a></li>
                        </ul>
                    </div>
                    <button type="button" class="btn btn-primary btn-label shadow-sm" data-bs-toggle="modal" data-bs-target="#modalRequisitarExame">
                        <i class="ri-flask-line label-icon align-middle fs-16 me-2"></i> Requisitar Exames
                    </button>
                    <button type="button" class="btn btn-info btn-label shadow-sm" data-bs-toggle="modal" data-bs-target="#modalReceita">
                        <i class="ri-file-list-3-line label-icon align-middle fs-16 me-2"></i> Emitir Receita
                    </button>
                    <button type="button" class="btn btn-danger btn-label shadow-sm" onclick="finalizarAtendimento()">
                        <i class="ri-door-lock-line label-icon align-middle fs-16 me-2"></i> Finalizar Atendimento
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

<div class="row mt-4">
    {{-- Lado Esquerdo: Informações do Paciente e Atendimento --}}
    <div class="col-xxl-3 col-lg-4">
        <div class="card shadow-sm border-0 overflow-hidden mb-4">
            <div class="bg-primary-subtle" style="height: 60px;"></div>
            <div class="card-body text-center" style="margin-top: -30px;">
                <div class="avatar-md mx-auto mb-3 position-relative">
                    <div class="avatar-title bg-white text-primary rounded-circle fs-24 shadow-sm border border-2 border-{{ $classePrioridade }}">
                        {{ strtoupper(substr($episodio->paciente->nome_completo, 0, 1)) }}
                    </div>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-{{ $classePrioridade }} border border-white">
                        <i class="ri-error-warning-line"></i>
                    </span>
                </div>
                <h6 class="mb-1 fw-bold text-dark">{{ $episodio->paciente->nome_completo }}</h6>
                <div class="d-flex justify-content-center gap-2 mb-3">
                    <span class="badge bg-light text-muted border border-light-subtle fw-medium">
                        <i class="ri-fingerprint-line me-1"></i> {{ $episodio->paciente->numero_documento }}
                    </span>
                    <span class="badge {{ $episodio->paciente->genero == 'Masculino' ? 'bg-soft-info text-info' : 'bg-soft-danger text-danger' }}">
                        <i class="ri-{{ $episodio->paciente->genero == 'Masculino' ? 'men' : 'women' }}-line"></i>
                    </span>
                </div>
                <a href="{{ route('pacientes.show', $episodio->paciente) }}" class="btn btn-primary btn-sm w-100 shadow-sm">
                    <i class="ri-folder-user-line me-1"></i> Ver Histórico Clínico
                </a>
            </div>
            <div class="card-footer py-3 bg-light-subtle border-top-0">
                <div class="row justify-content-center text-center">
                    <div class="col-6 border-end">
                        <p class="text-muted mb-1 fs-11 text-uppercase fw-bold">Idade Atual</p>
                        @if($episodio->paciente->data_nascimento)
                            <h6 class="mb-0 fw-bold text-dark">{{ $episodio->paciente->data_nascimento->age }} Anos</h6>
                        @else
                            <span class="text-warning">Não informado</span>
                        @endif
                    </div>
                    @can('pacientes.informacoes_medicas')
                    <div class="col-6">
                        <p class="text-muted mb-1 fs-11 text-uppercase fw-bold">G. Sanguíneo</p>
                        <h6 class="mb-0 fw-bold text-danger">
                            <i class="ri-drop-fill me-1"></i>{{ $episodio->paciente->grupo_sanguineo ?? 'Não informado' }}
                        </h6>
                    </div>
                    @endcan
                </div>
            </div>
        </div>

        @can('pacientes.triagem')
        <div class="card shadow-sm border-0 border-start border-4 border-{{ $classePrioridade }} mt-4">
            <div class="card-header bg-light-subtle d-flex align-items-center justify-content-between">
                <h6 class="card-title mb-0 fw-bold"><i class="ri-pulse-line me-2 text-danger"></i>Sinais Vitais</h6>
                <span class="badge bg-{{ $classePrioridade }} text-uppercase">{{ $episodio->prioridade }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-6 border-bottom pb-2">
                        <label class="text-muted fs-11 text-uppercase fw-bold mb-1 d-block">P. Arterial</label>
                        <span class="fw-bold text-dark">{{ $episodio->pa_sistolica ?? '--' }}/{{ $episodio->pa_diastolica ?? '--' }} <small class="text-muted">mmHg</small></span>
                    </div>
                    <div class="col-6 border-bottom pb-2">
                        <label class="text-muted fs-11 text-uppercase fw-bold mb-1 d-block">Frequência</label>
                        <span class="fw-bold text-dark">{{ $episodio->frequencia_cardiaca ?? '--' }} <small class="text-muted">BPM</small></span>
                    </div>

                    <div class="col-6 border-end">
                        <label class="text-muted fs-11 text-uppercase fw-bold mb-1 d-block">Temperatura</label>
                        <span class="fw-bold text-dark">{{ $episodio->temperatura ?? '--' }}°C</span>
                    </div>
                    <div class="col-6">
                        <label class="text-muted fs-11 text-uppercase fw-bold mb-1 d-block">Saturação</label>
                        <span class="badge {{ ($episodio->saturacao < 95 && $episodio->saturacao != null) ? 'bg-danger' : 'bg-info' }}">
                            {{ $episodio->saturacao ?? '--' }}%
                        </span>
                    </div>

                    <div class="col-6 border-top pt-2 border-end">
                        <label class="text-muted fs-11 text-uppercase fw-bold mb-1 d-block">Peso / Altura</label>
                        <span class="text-dark fw-medium">{{ $episodio->peso ?? '--' }}kg | {{ $episodio->altura ?? '--' }}m</span>
                    </div>
                    <div class="col-6 border-top pt-2">
                        <label class="text-muted fs-11 text-uppercase fw-bold mb-1 d-block">IMC</label>
                        @if($episodio->peso && $episodio->altura)
                            @php
                                $imc = $episodio->peso / ($episodio->altura * $episodio->altura);
                                $corImc = $imc > 25 ? 'text-danger' : ($imc < 18.5 ? 'text-warning' : 'text-success');
                            @endphp
                            <span class="fw-bold {{ $corImc }}">{{ number_format($imc, 1) }}</span>
                        @else
                            <span class="text-muted">--</span>
                        @endif
                    </div>
                </div>
            </div>
            <div class="card-header bg-light-subtle">
                <h6 class="card-title mb-0 fw-bold"><i class="ri-user-voice-line me-2 text-primary"></i>Registo da Triagem</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted fs-11 text-uppercase fw-bold mb-1 d-block">Realizada por</label>
                    <div class="d-flex align-items-center">
                        <span class="fw-medium text-dark">{{ $episodio->profissionalTriagem->name ?? 'Não identificado' }}</span>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-muted fs-11 text-uppercase fw-bold mb-1 d-block">Data e Hora</label>
                    <div class="d-flex align-items-center text-muted">
                        <i class="ri-calendar-event-line me-2"></i>
                        <span>{{ $episodio->data_triagem ? \Carbon\Carbon::parse($episodio->data_triagem)->format('d/m/Y H:i') : '--/--/--' }}</span>
                    </div>
                </div>

                <div class="p-2 bg-light rounded border-start border-3">
                    <label class="text-muted fs-10 text-uppercase fw-bold mb-1 d-block">Observações da Triagem</label>
                    <p class="mb-0 fs-12 text-dark italic" style="line-height: 1.3;">
                        "{{ $episodio->observacoes_triagem ?? 'Nenhuma observação registada.' }}"
                    </p>
                </div>
            </div>
        </div>
        @endcan
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light-subtle">
                <h6 class="card-title mb-0 fw-bold"><i class="ri-information-line me-2"></i>Info do Atendimento</h6>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="text-muted fs-11 text-uppercase fw-bold mb-1 d-block">Médico Responsável</label>
                    <div class="d-flex align-items-center">
                        <i class="ri-user-star-fill text-warning me-2 fs-16"></i>
                        <span class="fw-medium text-dark">{{ $episodio->medico->genero == 'Masculino' ? 'Dr.' : 'Dra.' }} {{ $episodio->medico->nome_completo }}</span>
                    </div>
                </div>
                <div class="mb-0">
                    <label class="text-muted fs-11 text-uppercase fw-bold mb-1 d-block">Estado | Situação</label>
                    <div class="d-flex align-items-center justify-content-between">
                        <span class="badge {{ $episodio->status == 'activo' ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }} px-2 py-1">
                            {{ strtoupper($episodio->status) }}
                        </span>
                        <span class="badge {{ $episodio->situacao == 'Aguardando Atendimento' ? 'bg-success' : 'bg-secondary' }} px-2 py-1">
                            {{ strtoupper($episodio->situacao) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Lado Direito: Evoluções e Alertas --}}
    <div class="col-xxl-9 col-lg-8">

        {{-- Alerta de Alergias --}}
        @if($episodio->paciente->alergias)
        <div class="alert alert-danger border-0 border-start border-4 border-danger shadow-sm d-flex align-items-center mb-4">
            <i class="ri-error-warning-fill fs-24 me-3"></i>
            <div>
                <strong class="text-uppercase text-danger">Atenção - Alergias:</strong>
                <span class="ms-1 fw-medium text-dark">{{ $episodio->paciente->alergias }}</span>
            </div>
        </div>
        @endif

        {{-- ALERTA DE FECHAMENTO --}}
        @if($episodio->situacao == 'Fechado')
        <div class="alert alert-info border-0 border-start border-4 border-info shadow-sm mb-4">
            <div class="d-flex align-items-center">
                <i class="ri-lock-2-fill fs-24 me-3 text-info"></i>
                <div>
                    <h6 class="alert-heading fw-bold mb-1 text-info text-uppercase fs-13">Atendimento Encerrado</h6>
                    <p class="mb-0 fs-12 text-dark">
                        Finalizado em: <b>{{ $episodio->data_fecho ? $episodio->data_fecho->format('d/m/Y H:i') : 'Data não registrada' }}</b>
                        por <b>{{ $episodio->usuarioFechamento->name ?? 'Sistema' }}</b>.
                    </p>
                    @if($episodio->observacoes_fechamento)
                        <hr class="my-2 opacity-25">
                        <p class="mb-0 fs-12 text-muted italic">Obs.: "{{ $episodio->observacoes_fechamento }}"</p>
                    @endif
                </div>
            </div>
        </div>
        @endif

        {{-- Card da Linha do Tempo de Evoluções --}}
        @can('pacientes.informacoes_medicas')
        <div class="card shadow-sm border-0">
            <div class="card-header bg-light d-flex align-items-center py-2 px-3">
                <div class="flex-grow-1">
                    <span class="badge bg-primary-subtle text-primary text-uppercase">Linha do Tempo de Evolução</span>
                </div>
                <div class="flex-shrink-0">
                    @if($podeEditar)
                        <button type="button" class="btn btn-primary btn-sm btn-label shadow-sm" data-bs-toggle="modal" data-bs-target="#modalNotaClinica">
                            <i class="ri-add-line label-icon align-middle fs-16 me-2"></i> Nova Evolução
                        </button>
                    @endif
                </div>
            </div>

            <div class="card-body p-4">
                <div class="timeline-2">
                    @forelse($episodio->notasClinicas->sortByDesc('created_at') as $nota)
                    <div class="timeline-continue">
                        <div class="row timeline-right">
                            <div class="col-12">
                                <div class="timeline-icon" style="z-index: 2;">
                                    <i class="ri-heart-pulse-line text-primary"></i>
                                </div>

                                <div class="card shadow-none border border-light-subtle mb-4 overflow-hidden" style="margin-left: 20px;">
                                    <div class="card-header bg-light d-flex align-items-center py-2 px-3 border-bottom-0">
                                        <div class="flex-grow-1">
                                            <span class="badge bg-primary-subtle text-primary text-uppercase">Nota Médica</span>
                                        </div>
                                        <div class="flex-shrink-0 d-flex align-items-center gap-2">
                                            @if($podeEditar && $nota->user_id_criacao == auth()->id())
                                                <button type="button" class="btn btn-sm btn-soft-info" onclick="abrirModalEdicao({{ json_encode($nota) }})">
                                                    <i class="ri-edit-2-line"></i>
                                                </button>
                                            @endif
                                            @if(($nota->versao ?? 1) > 1)
                                                <button type="button" class="btn btn-sm btn-soft-secondary" onclick="verHistoricoNota({{ $nota->id }})" title="Ver versões anteriores desta nota">
                                                    <i class="ri-history-line me-1"></i>v{{ $nota->versao }} · Histórico
                                                </button>
                                            @endif
                                            <small class="text-muted fw-bold">
                                                <i class="ri-calendar-event-line me-1"></i>{{ $nota->created_at->format('d/m/Y H:i') }}
                                            </small>
                                        </div>
                                    </div>

                                    <div class="card-body p-4">
                                        <div class="row g-4 mb-4">
                                            <div class="col-md-6 border-end border-light">
                                                <h6 class="text-primary fs-12 text-uppercase fw-bold mb-2">Queixa & História</h6>
                                                <p class="mb-1 text-dark fw-medium">{{ $nota->queixa_principal }}</p>
                                                <p class="text-muted fs-13 mb-0" style="white-space: pre-wrap;">{{ $nota->historia_doenca }}</p>
                                            </div>
                                            <div class="col-md-6">
                                                <h6 class="text-primary fs-12 text-uppercase fw-bold mb-2">Exame Físico</h6>
                                                <p class="text-muted fs-13 mb-0">{{ $nota->exame_fisico ?? 'Nenhum achado registrado.' }}</p>
                                            </div>
                                        </div>

                                        <div class="row g-0 rounded-3 border border-primary-subtle overflow-hidden shadow-sm">
                                            <div class="col-md-5 bg-primary p-3 text-white">
                                                <label class="fs-11 text-uppercase fw-bold opacity-75 d-block mb-1">Hipótese Diagnóstica</label>
                                                <h5 class="text-white mb-0 fw-bold">{{ $nota->diagnostico_hipotese }}</h5>
                                            </div>
                                            <div class="col-md-7 bg-white p-3 border-start border-primary-subtle">
                                                <label class="fs-11 text-uppercase fw-bold text-primary d-block mb-1">Conduta / Plano</label>
                                                <p class="text-dark fs-13 mb-0 fw-medium">{{ $nota->plano_tratamento ?? 'Nenhuma conduta registrada.' }}</p>
                                            </div>
                                        </div>

                                        <div class="mt-3 text-end">
                                            <small class="text-muted">Registado por: <b>{{ $nota->autor->name }}</b></small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @empty
                    {{-- MENSAGEM QUANDO NÃO HÁ NOTAS --}}
                    <div class="text-center py-5">
                        <h5 class="mt-4 fw-bold text-muted">Ainda não existem evoluções médicas para este episódio.</h5>
                        @if($podeEditar)
                            <button type="button" class="btn btn-primary btn-sm mt-3" data-bs-toggle="modal" data-bs-target="#modalNotaClinica">
                                <i class="ri-add-line align-middle me-1"></i> Adicionar Nota Inicial
                            </button>
                        @endif
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
        @endcan

        {{-- Card de Exames Requisitados --}}
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-light d-flex align-items-center py-2 px-3">
                <h6 class="card-title mb-0 flex-grow-1 fw-bold text-primary">
                    <i class="ri-flask-line me-2"></i>Exames Requisitados neste Episódio
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive pb-5">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-muted">
                            <tr class="fs-12 text-uppercase">
                                <th class="ps-3">Código e Data</th>
                                <th>Prioridade</th>
                                <th>Status</th>
                                <th>Exames Selecionados</th>
                                <th class="text-end pe-3">Acções</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($episodio->requisicoesExames->sortByDesc('created_at') as $requisicao)
                            <tr>
                                <td class="ps-3">
                                    <div class="fw-bold text-dark">#{{ $requisicao->codigo_requisicao }}</div>
                                    <div class="text-muted fs-11">
                                        <i class="ri-calendar-line"></i> {{ $requisicao->created_at->format('d/m/Y H:i') }}
                                    </div>
                                </td>
                                <td>
                                    @if($requisicao->prioridade == 'urgente')
                                        <span class="badge bg-danger-subtle text-danger">🔴 URGENTE</span>
                                    @else
                                        <span class="badge bg-info-subtle text-info">ROTINA</span>
                                    @endif
                                </td>
                                <td>
                                    @php
                                        $statusClass = [
                                            'pendente' => 'bg-warning-subtle text-warning',
                                            'em_coleta' => 'bg-info-subtle text-info',
                                            'laboratorio' => 'bg-primary-subtle text-primary',
                                            'concluido' => 'bg-success-subtle text-success',
                                            'cancelado' => 'bg-danger-subtle text-danger'
                                        ][$requisicao->status] ?? 'bg-light text-muted';
                                    @endphp
                                    <span class="badge {{ $statusClass }} text-uppercase">
                                        {{ str_replace('_', ' ', $requisicao->status) }}
                                    </span>
                                </td>
                                <td>
                                    <div class="d-flex flex-wrap gap-1">
                                        @foreach($requisicao->itens as $item)
                                            <span class="badge border border-light-subtle text-muted fw-normal bg-white">
                                                {{ $item->exame->nome }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="text-end pe-3">
                                    <div class="d-flex justify-content-end gap-2">
                                        <a href=""
                                        target="_blank"
                                        class="btn btn-soft-primary btn-sm"
                                        data-bs-toggle="tooltip"
                                        data-bs-placement="top"
                                        title="Imprimir Guia">
                                            <i class="ri-printer-line align-middle"></i>
                                        </a>

                                        @if($requisicao->status == 'concluido')
                                            <a href="{{ route('laboratorio.imprimir', codificar($requisicao->id)) }}"
                                            target="_blank"
                                            class="btn btn-soft-success btn-sm"
                                            data-bs-toggle="tooltip"
                                            data-bs-placement="top"
                                            title="Ver Resultados">
                                                <i class="ri-file-list-3-line align-middle"></i>
                                            </a>
                                        @endif

                                        @if($requisicao->status == 'pendente')
                                            <button type="button"
                                                    class="btn btn-soft-danger btn-sm"
                                                    data-bs-toggle="tooltip"
                                                    data-bs-placement="top"
                                                    title="Cancelar Requisição">
                                                <i class="ri-delete-bin-line align-middle"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    <i class="ri-information-line fs-20"></i><br>
                                    Nenhuma requisição de exame enviada para este episódio.
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Card de Receitas Emitidas --}}
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-light d-flex align-items-center py-2 px-3">
                <h6 class="card-title mb-0 flex-grow-1 fw-bold text-info">
                    <i class="ri-file-paper-2-line me-2"></i>Receitas Emitidas neste Episódio
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-muted">
                            <tr class="fs-12 text-uppercase">
                                <th class="ps-3">Código</th>
                                <th>Data/Hora</th>
                                <th>Conteúdo</th>
                                <th class="text-end pe-3">Acções</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($episodio->receitas->sortByDesc('created_at') as $receita)
                            <tr>
                                <td class="ps-3">
                                    <span class="fw-bold text-dark">{{ $receita->codigo_receita }}</span>
                                    @if($receita->alerta_alergia)
                                        <span class="badge bg-danger ms-1" title="{{ $receita->justificativa_alergia }}">Alerta de alergia</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-muted fs-11">
                                        <i class="ri-calendar-line"></i> {{ $receita->created_at->format('d/m/Y') }}
                                        <br>
                                        <i class="ri-time-line"></i> {{ $receita->created_at->format('H:i') }}
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info-subtle text-info px-2">
                                        <i class="ri-capsule-line me-1"></i>{{ $receita->itens->count() }} Medicamento(s)
                                    </span>
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('receitas.imprimir', codificar($receita->id)) }}"
                                    target="_blank"
                                    class="btn btn-soft-primary btn-sm"
                                    data-bs-toggle="tooltip"
                                    title="Imprimir Receita">
                                        <i class="ri-printer-line align-middle"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Nenhuma receita emitida.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Card de Documentos Médicos Emitidos (Atestados, Relatórios, etc) --}}
        <div class="card shadow-sm border-0 mt-4">
            <div class="card-header bg-light d-flex align-items-center py-2 px-3">
                <h6 class="card-title mb-0 flex-grow-1 fw-bold text-dark">
                    <i class="ri-file-list-3-line me-2 text-primary"></i>Documentos Médicos neste Episódio
                </h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light text-muted">
                            <tr class="fs-12 text-uppercase">
                                <th class="ps-3">Tipo de Documento</th>
                                <th>Título / Descrição</th>
                                <th>Emissão</th>
                                <th class="text-end pe-3">Acções</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($episodio->documentosMedicos->sortByDesc('created_at') as $doc)
                            <tr>
                                <td class="ps-3">
                                    <span class="badge bg-primary-subtle text-primary px-2 text-uppercase">
                                        <i class="ri-file-text-line me-1"></i>{{ $doc->tipo }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-medium text-dark">{{ $doc->titulo }}</div>
                                </td>
                                <td class="text-muted fs-11">
                                    {{ $doc->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="text-end pe-3">
                                    <a href="{{ route('documentos.imprimir', codificar($doc->id)) }}"
                                    target="_blank"
                                    class="btn btn-sm btn-soft-primary"
                                    data-bs-toggle="tooltip"
                                    title="Imprimir Documento">
                                        <i class="ri-printer-line"></i>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">Nenhum documento médico emitido.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAIS --}}
@if ($podeEditar)
{{-- Modal Novo Registro --}}
<div class="modal fade" id="modalNotaClinica" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary py-3">
                <h5 class="modal-title text-white fw-bold">Registar Nota Clínica</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-nota">
                @csrf
                <input type="hidden" name="episodio_id" value="{{ $episodio->id }}">
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold">Queixa Principal *</label>
                            <input type="text" class="form-control bg-light" name="queixa_principal" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">História da Doença Atual *</label>
                            <textarea class="form-control bg-light" rows="3" name="historia_doenca" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Exame Físico</label>
                            <textarea class="form-control bg-light" rows="3" name="exame_fisico"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Hipótese de Diagnóstico *</label>
                            <textarea class="form-control bg-light" rows="3" name="diagnostico_hipotese" required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Plano de Tratamento</label>
                            <textarea class="form-control bg-light" rows="2" name="plano_tratamento"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-ghost-danger shadow-none" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary px-4 shadow-sm">Registar Evolução</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Edição --}}
<div class="modal fade" id="modalEditarNota" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-info py-3 text-white">
                <h5 class="modal-title fw-bold">Editar Nota Clínica</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-editar-nota">
                @csrf
                @method('PUT')
                <input type="hidden" name="nota_id" id="edit_nota_id">
                <div class="modal-body p-4">
                    <div class="row g-3" id="edit-fields">
                        <div class="col-12">
                            <label class="form-label fw-bold">Queixa Principal *</label>
                            <input type="text" class="form-control" name="queixa_principal" id="edit_queixa_principal" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">História da Doença *</label>
                            <textarea class="form-control" rows="3" name="historia_doenca" id="edit_historia_doenca" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Exame Físico</label>
                            <textarea class="form-control" rows="3" name="exame_fisico" id="edit_exame_fisico"></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold">Hipótese Diagnóstica *</label>
                            <textarea class="form-control" rows="3" name="diagnostico_hipotese" id="edit_diagnostico_hipotese" required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold">Conduta</label>
                            <textarea class="form-control" rows="2" name="plano_tratamento" id="edit_plano_tratamento"></textarea>
                        </div>
                        <div class="col-12">
                            <div class="alert alert-warning border-0 mb-2 py-2 fs-13">
                                <i class="ri-information-line me-1"></i>
                                A versão actual ficará guardada no histórico do prontuário. Não é possível apagá-la.
                            </div>
                            <label class="form-label fw-bold">Motivo da alteração *</label>
                            <textarea class="form-control" rows="2" name="motivo_edicao" id="edit_motivo_edicao" minlength="5" maxlength="500" required placeholder="Ex.: Correcção de dose, informação adicional do paciente..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-ghost-danger shadow-none" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-info px-4">Atualizar Evolução</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Finalizar Atendimento --}}
<div class="modal fade flip" id="finalizarModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning-subtle p-3">
                <h5 class="modal-title text-warning fw-bold"><i class="ri-error-warning-line me-1"></i> Confirmar Encerramento</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="finalizarForm">
                @csrf
                @method('PUT')
                <div class="modal-body p-4 text-center">
                    <lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop" colors="primary:#405189,secondary:#f7b84b" style="width:80px;height:80px"></lord-icon>
                    <div class="mt-4">
                        <h4 class="fw-bold">Deseja fechar este atendimento?</h4>
                        <p class="text-muted">A situação será mudada para <b>Fechado</b> e a data de encerramento será registrada agora.</p>
                        <div class="mb-3 text-start mt-4">
                            <label class="form-label fw-bold text-dark">Observações de Alta</label>
                            <textarea class="form-control bg-light" name="nota_final" rows="3" placeholder="Opcional..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success btn-label shadow-sm">
                        <i class="ri-check-double-line label-icon align-middle fs-16 me-2"></i> Confirmar e Fechar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Receita --}}
<div class="modal fade" id="modalReceita" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-info py-3">
                <h5 class="modal-title text-white fw-bold"><i class="ri-capsule-line me-2"></i>Prescrever Medicamentos</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-receita">
                @csrf
                <input type="hidden" name="episodio_id" value="{{ $episodio->id }}">

                <div class="modal-body p-4">
                    <div class="table-responsive">
                        <table class="table table-nowrap align-middle" id="tabela-itens-receita">
                            <thead class="table-light">
                                <tr class="text-uppercase fs-11">
                                    <th style="width: 35%;">Medicamento *</th>
                                    <th style="width: 15%;">Dosagem *</th>
                                    <th style="width: 20%;">Frequência *</th>
                                    <th style="width: 15%;">Duração</th>
                                    <th style="width: 10%;">Qtd *</th>
                                    <th style="width: 5%;"></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><input type="text" name="itens[0][medicamento]" class="form-control form-control-sm" required placeholder="Medicamento"></td>
                                    <td><input type="text" name="itens[0][dosagem]" class="form-control form-control-sm" required placeholder="Ex: 500mg"></td>
                                    <td><input type="text" name="itens[0][frequencia]" class="form-control form-control-sm" required placeholder="Ex: 8/8h"></td>
                                    <td><input type="text" name="itens[0][duracao]" class="form-control form-control-sm" placeholder="Ex: 7 dias"></td>
                                    <td><input type="text" name="itens[0][quantidade]" class="form-control form-control-sm" required placeholder="Ex: 10 Compridos"></td>
                                    <td></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-start mt-2">
                        <button type="button" class="btn btn-soft-secondary btn-sm" onclick="addLinhaMedicamento()">
                            <i class="ri-add-line me-1"></i> Adicionar outro medicamento
                        </button>
                    </div>

                    <div class="mt-4">
                        <label class="form-label fw-bold">Observações Gerais (Instruções Adicionais)</label>
                        <textarea class="form-control bg-light" name="observacoes_gerais" rows="3" placeholder="Ex: Tomar em jejum, evitar bebidas alcoólicas, etc..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-info btn-label shadow-sm">
                        <i class="ri-save-3-line label-icon align-middle fs-16 me-2"></i> Guardar Receita
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Requisitar Exame --}}
<div class="modal fade" id="modalRequisitarExame" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary py-3">
                <h5 class="modal-title text-white fw-bold"><i class="ri-flask-line me-2"></i>Nova Requisição de Exames</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-requisicao-exame">
                @csrf
                <input type="hidden" name="episodio_id" value="{{ $episodio->id }}">

                <div class="modal-body p-0">
                    <div class="row g-0">
                        <div class="col-md-4 bg-light border-end">
                            <div class="p-3">
                                <h6 class="text-uppercase fw-bold text-muted mb-3" style="font-size: 11px; letter-spacing: 1px;">Categorias</h6>
                                <div class="nav flex-column nav-pills" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                                    @foreach($categoriasExames as $index => $categoria)
                                        <button class="nav-link {{ $index == 0 ? 'active' : '' }} d-flex justify-content-between align-items-center py-2 px-3 mb-2 shadow-sm"
                                                id="tab-{{ $categoria->id }}" data-bs-toggle="pill" data-bs-target="#content-{{ $categoria->id }}" type="button" role="tab">
                                            <span><i class="ri-flask-line me-2"></i> {{ $categoria->nome }}</span>
                                            <span class="badge rounded-pill bg-primary-subtle text-primary">{{ $categoria->exames->count() }}</span>
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="p-4">
                                <div class="tab-content" id="v-pills-tabContent" style="min-height: 300px; max-height: 400px; overflow-y: auto;">
                                    @foreach($categoriasExames as $index => $categoria)
                                        <div class="tab-pane fade {{ $index == 0 ? 'show active' : '' }}" id="content-{{ $categoria->id }}" role="tabpanel">
                                            <div class="d-flex align-items-center mb-3">
                                                <div class="flex-grow-1 border-top"></div>
                                                <span class="mx-3 text-muted fw-semibold small text-uppercase">{{ $categoria->nome }}</span>
                                                <div class="flex-grow-1 border-top"></div>
                                            </div>

                                            <div class="row g-2">
                                                @foreach($categoria->exames as $exame)
                                                    <div class="col-sm-6">
                                                        <div class="exame-card">
                                                            <input class="form-check-input d-none" type="checkbox" name="exames_ids[]"
                                                                value="{{ $exame->id }}" id="exame_{{ $exame->id }}">
                                                            <label class="exame-label" for="exame_{{ $exame->id }}">
                                                                <div class="d-flex align-items-start">
                                                                    <div class="avatar-xs flex-shrink-0 me-2">
                                                                        <div class="avatar-title bg-light rounded text-primary">
                                                                            {{ substr($exame->codigo, 0, 2) }}
                                                                        </div>
                                                                    </div>
                                                                    <div class="flex-grow-1 overflow-hidden">
                                                                        <h6 class="text-truncate mb-1 fs-13">{{ $exame->nome }}</h6>
                                                                        <p class="text-muted text-truncate mb-0 small">{{ $exame->codigo }}</p>
                                                                    </div>
                                                                    @if($exame->requer_jejum)
                                                                        <i class="ri-rest-time-line text-warning" title="Requer Jejum"></i>
                                                                    @endif
                                                                </div>
                                                            </label>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="border-top p-4 bg-light-subtle">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label fw-bold"><i class="ri-alarm-warning-line me-1 text-danger"></i> Prioridade</label>
                                <select class="form-select border-primary-subtle" name="prioridade">
                                    <option value="normal">Normal (Rotina)</option>
                                    <option value="urgente">Urgente (STAT)</option>
                                </select>
                            </div>
                            <div class="col-md-8">
                                <label class="form-label fw-bold"><i class="ri-chat-quote-line me-1 text-primary"></i> Justificação Clínica</label>
                                <textarea class="form-control" name="observacoes_clinicas" rows="2" placeholder="Ex: Paciente com febre há 3 dias..."></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-white shadow-lg">
                    <div class="me-auto text-muted small">
                        <span id="contador-selecionados">0</span> exames selecionados
                    </div>
                    <button type="button" class="btn btn-link link-danger fw-medium" data-bs-dismiss="modal">Descartar</button>
                    <button type="submit" class="btn btn-primary btn-label shadow-sm">
                        <i class="ri-send-plane-2-fill label-icon align-middle fs-16 me-2"></i> Solicitar Agora
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Documentos Médicos --}}
<div class="modal fade" id="modalDocumento" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary py-3">
                <h5 class="modal-title text-white fw-bold">
                    <i class="ri-file-paper-2-line me-2"></i>
                    <span id="doc-modal-title">Documento Médico</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="form-documento-medico" action="{{ route('documentos.store') }}" method="POST">
                @csrf
                <input type="hidden" name="episodio_id" value="{{ $episodio->id }}">
                <input type="hidden" name="paciente_id" value="{{ $episodio->paciente_id }}">
                <input type="hidden" name="tipo" id="doc-tipo-input">

                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold">Título do Documento</label>
                        <input type="text" name="titulo" id="doc-titulo-input" class="form-control" placeholder="Ex: Atestado de Comparecimento, Relatório de Alta...">
                    </div>

                    <div class="mt-3">
                        <label class="form-label fw-bold">Conteúdo do Documento</label>
                        <div id="editor-container" style="height: 300px;"></div>
                        <input type="hidden" name="conteudo" id="quill-html">
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-ghost-danger" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary btn-label shadow-sm">
                        <i class="ri-printer-line label-icon align-middle fs-16 me-2"></i> Gerar e Guardar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // 1. REGISTAR NOVA NOTA
    $('#form-nota').on('submit', function(e) {
        e.preventDefault();
        enviarAjax($(this), "{{ route('notas_clinicas.store') }}", "Registro salvo!");
    });

    // 2. ATUALIZAR NOTA
    $('#form-editar-nota').on('submit', function(e) {
        e.preventDefault();
        const id = $('#edit_nota_id').val();
        enviarAjax($(this), `/notas-clinicas/${id}/actualizar`, "Nota atualizada!");
    });

    // 3. FINALIZAR ATENDIMENTO
    $('#finalizarForm').on('submit', function(e) {
        e.preventDefault();
        enviarAjax($(this), "{{ route('episodios.finalizar', $episodio->id) }}", "Atendimento Encerrado!");
    });
});

// FUNÇÃO AJAX REUTILIZÁVEL
function enviarAjax(form, url, successTitle) {
    const btn = form.find('button[type="submit"]');
    const oldHtml = btn.html();

    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>');

    $.ajax({
        url: url,
        method: 'POST',
        data: new FormData(form[0]),
        processData: false,
        contentType: false,
        success: function(res) {
            Swal.fire({ icon: 'success', title: successTitle, text: res.message, confirmButtonColor: '#0ab39c' })
                .then(() => location.reload());
        },
        error: function(xhr) {
            btn.prop('disabled', false).html(oldHtml);
            Swal.fire({ icon: 'error', title: 'Erro!', text: xhr.responseJSON?.message || 'Falha na operação.' });
        }
    });
}

function abrirModalEdicao(nota) {
    $('#edit_nota_id').val(nota.id);
    $('#edit_queixa_principal').val(nota.queixa_principal);
    $('#edit_historia_doenca').val(nota.historia_doenca);
    $('#edit_exame_fisico').val(nota.exame_fisico);
    $('#edit_diagnostico_hipotese').val(nota.diagnostico_hipotese);
    $('#edit_plano_tratamento').val(nota.plano_tratamento);
    $('#edit_motivo_edicao').val('');
    $('#modalEditarNota').modal('show');
}

// HISTÓRICO DE VERSÕES DE UMA NOTA
function verHistoricoNota(id) {
    $.getJSON(`/notas-clinicas/${id}/historico`)
        .done(function(r) {
            const esc = (t) => $('<div>').text(t ?? '').html();
            const campo = (rotulo, valor) => valor
                ? `<div class="mb-1"><span class="text-muted fs-12 text-uppercase fw-bold">${rotulo}</span><div style="white-space:pre-wrap">${esc(valor)}</div></div>`
                : '';

            const blocos = (r.versoes || []).map(v => `
                <div class="border rounded p-3 mb-3 text-start">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="badge bg-secondary">Versão ${v.versao}</span>
                        <small class="text-muted">Escrita por <strong>${esc(v.autor)}</strong> em ${esc(v.escrita_em)}</small>
                    </div>
                    ${campo('Queixa principal', v.queixa_principal)}
                    ${campo('História da doença', v.historia_doenca)}
                    ${campo('Exame físico', v.exame_fisico)}
                    ${campo('Hipótese diagnóstica', v.diagnostico_hipotese)}
                    ${campo('Conduta', v.plano_tratamento)}
                    <div class="alert alert-warning py-2 mt-2 mb-0 fs-13">
                        Substituída por <strong>${esc(v.substituida_por)}</strong> em ${esc(v.substituida_em)}.<br>
                        <strong>Motivo:</strong> ${esc(v.motivo)}
                    </div>
                </div>`).join('');

            Swal.fire({
                title: `Histórico da nota (actual: versão ${r.versao_atual})`,
                html: `<div style="max-height:60vh;overflow:auto">${blocos || '<p class="text-muted">Sem versões anteriores.</p>'}</div>`,
                width: 760,
                confirmButtonText: 'Fechar',
            });
        })
        .fail(function(xhr) {
            Swal.fire({ icon: 'error', title: 'Erro!', text: xhr.responseJSON?.message || 'Não foi possível carregar o histórico.' });
        });
}

function finalizarAtendimento() {
    $('#finalizarModal').modal('show');
}

// 4. REGISTAR RECEITA
function enviarReceita(form, extra) {
    const btn = $(form).find('button[type="submit"]');
    const oldHtml = btn.html();
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>');

    const dados = new FormData(form);
    Object.entries(extra || {}).forEach(([k, v]) => dados.set(k, v));

    $.ajax({
        url: "{{ route('receitas.store') }}",
        method: 'POST',
        data: dados,
        processData: false,
        contentType: false,
        success: function(res) {
            $('#modalReceita').modal('hide');

            Swal.fire({
                icon: 'success',
                title: 'Receita Gerada!',
                text: 'Deseja imprimir a receita agora?',
                showCancelButton: true,
                confirmButtonText: '<i class="ri-printer-line me-1"></i> Sim, Imprimir',
                cancelButtonText: 'Não, fechar',
                confirmButtonColor: '#0ab39c',
            }).then((result) => {
                if (result.isConfirmed) {
                    window.open(`/receitas/${res.id_receita}/imprimir`, '_blank');
                }
                location.reload();
            });
        },
        error: function(xhr) {
            btn.prop('disabled', false).html(oldHtml);
            const r = xhr.responseJSON || {};

            // ALERTA DE ALERGIA: exige decisão e justificativa explícitas do médico
            if (xhr.status === 409 && r.requires_confirmation) {
                const esc = (t) => $('<div>').text(t ?? '').html();
                const lista = (r.conflitos || []).map(c =>
                    `<li><strong>${esc(c.medicamento)}</strong> <span class="text-muted">(${esc(c.motivo)}: ${esc(c.alergia)})</span></li>`
                ).join('');

                Swal.fire({
                    icon: 'warning',
                    title: 'Alerta de alergia',
                    html: `<div class="text-start">
                        <p class="mb-1">Alergias registadas: <strong class="text-danger">${esc(r.alergias_paciente)}</strong></p>
                        <ul class="mb-3">${lista}</ul>
                        <label class="form-label fw-semibold">Justificativa clínica para prescrever mesmo assim:</label>
                        <textarea id="just-alergia" class="form-control" rows="3" placeholder="Mínimo 10 caracteres"></textarea>
                    </div>`,
                    showCancelButton: true,
                    confirmButtonText: 'Prescrever mesmo assim',
                    cancelButtonText: 'Voltar e corrigir',
                    confirmButtonColor: '#dc3545',
                    focusCancel: true,
                    preConfirm: () => {
                        const txt = document.getElementById('just-alergia').value.trim();
                        if (txt.length < 10) {
                            Swal.showValidationMessage('Indique a justificativa (mínimo 10 caracteres).');
                            return false;
                        }
                        return txt;
                    }
                }).then((res) => {
                    if (res.isConfirmed) {
                        enviarReceita(form, { confirmar_alergia: 1, justificativa_alergia: res.value });
                    }
                });
                return;
            }

            const erroMsg = r.message || 'Falha ao salvar receita.';
            Swal.fire({ icon: 'error', title: 'Erro!', text: erroMsg });
        }
    });
}

$('#form-receita').on('submit', function(e) {
    e.preventDefault();
    enviarReceita(this);
});

// Contador para índices únicos nos nomes dos inputs (ex: itens[1][medicamento])
let itemIndex = 1;

function addLinhaMedicamento() {
    const html = `
        <tr>
            <td>
                <input type="text" name="itens[${itemIndex}][medicamento]" class="form-control form-control-sm" required placeholder="Medicamento">
            </td>
            <td>
                <input type="text" name="itens[${itemIndex}][dosagem]" class="form-control form-control-sm" required placeholder="Ex: 500mg">
            </td>
            <td>
                <input type="text" name="itens[${itemIndex}][frequencia]" class="form-control form-control-sm" required placeholder="Ex: 8/8h">
            </td>
            <td>
                <input type="text" name="itens[${itemIndex}][duracao]" class="form-control form-control-sm" placeholder="Ex: 7 dias">
            </td>
            <td>
                <input type="text" name="itens[${itemIndex}][quantidade]" class="form-control form-control-sm" required placeholder="Ex: 10 Compridos">
            </td>
            <td class="text-center">
                <button type="button" class="btn btn-sm btn-soft-danger" onclick="$(this).closest('tr').remove()">
                    <i class="ri-delete-bin-line"></i>
                </button>
            </td>
        </tr>
    `;
    $('#tabela-itens-receita tbody').append(html);
    itemIndex++;
}

$(document).ready(function() {
    // Atualiza o contador de exames selecionados
    $(document).on('change', 'input[name="exames_ids[]"]', function() {
        let count = $('input[name="exames_ids[]"]:checked').length;
        $('#contador-selecionados').text(count).addClass('text-primary fw-bold');
        if(count > 0) {
            $('#contador-selecionados').parent().removeClass('text-muted').addClass('text-primary');
        } else {
            $('#contador-selecionados').parent().addClass('text-muted').removeClass('text-primary');
        }
    });

    // Submissão do Formulário
    $('#form-requisicao-exame').on('submit', function(e) {
        e.preventDefault();

        if ($('input[name="exames_ids[]"]:checked').length === 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Nenhum exame selecionado',
                text: 'Por favor, escolha ao menos um exame para prosseguir.',
                confirmButtonColor: '#405189'
            });
            return;
        }

        enviarAjax($(this), "{{ route('requisicoes_exames.store') }}", "A requisição foi enviada ao laboratório!");
    });
});

// REGISTAR DOCUMENTO MÉDICO (Atestado, Relatório, etc)
$('#form-documento-medico').on('submit', function(e) {
    e.preventDefault();

    // 1. Sincronizar Quill antes do envio
    if (quill) {
        $('#quill-html').val(quill.root.innerHTML);
    }

    // Validação básica se o editor está vazio
    const conteudoHtml = $('#quill-html').val();
    if (conteudoHtml === '<p><br></p>' || !conteudoHtml) {
        Swal.fire({ icon: 'warning', title: 'Atenção', text: 'O conteúdo do documento não pode estar vazio!' });
        return;
    }

    const btn = $(this).find('button[type="submit"]');
    const oldHtml = btn.html();

    // Feedback de carregamento
    btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Processando...');

    $.ajax({
        url: "{{ route('documentos.store') }}",
        method: 'POST',
        data: new FormData(this),
        processData: false,
        contentType: false,
        success: function(res) {
            $('#modalDocumento').modal('hide');

            Swal.fire({
                icon: 'success',
                title: 'Sucesso!',
                text: res.message,
                showCancelButton: true,
                confirmButtonText: '<i class="ri-printer-line me-1"></i> Imprimir Documento',
                cancelButtonText: 'Fechar',
                confirmButtonColor: '#405189', // Cor primária do seu sistema
            }).then((result) => {
                if (result.isConfirmed) {
                    // Rota de impressão (deve ser criada no web.php)
                    window.open(`/documentos/${res.id_doc}/imprimir`, '_blank');
                }
                location.reload();
            });
        },
        error: function(xhr) {
            btn.prop('disabled', false).html(oldHtml);

            if (xhr.status === 422) {
                let erros = Object.values(xhr.responseJSON.errors).flat().join('<br>');
                Swal.fire({ icon: 'error', title: 'Dados Inválidos', html: erros });
            } else {
                let erroMsg = xhr.responseJSON?.message || 'Falha ao salvar documento.';
                Swal.fire({ icon: 'error', title: 'Erro!', text: erroMsg });
            }
        }
    });
});
</script>

<script>
    let quill;

    function abrirModalDocumento(tipo) {
        $('#doc-modal-title').text(tipo);
        $('#doc-tipo-input').val(tipo);
        $('#doc-titulo-input').val(tipo);

        var modalElement = document.getElementById('modalDocumento');
        var modal = bootstrap.Modal.getOrCreateInstance(modalElement);
        modal.show();

        modalElement.addEventListener('shown.bs.modal', function () {
            if (!quill) {
                quill = new Quill('#editor-container', {
                    theme: 'snow',
                    modules: {
                        toolbar: [
                            [{ 'header': [1, 2, false] }],
                            ['bold', 'italic', 'underline'],
                            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                            [{ 'align': [] }],
                            ['clean']
                        ]
                    }
                });
            }

            let template = "";
            const pacienteNome = "{{ $episodio->paciente->nome_completo }}";
            const pacienteDoc = "{{ $episodio->paciente->numero_documento }}";
            const dataHoje = "{{ date('d/m/Y') }}";

            if (tipo === 'Atestado Médico') {
                template = `<p>Atesto para os devidos fins que o(a) Sr(a) <strong>${pacienteNome}</strong>, portador(a) do documento nº ${pacienteDoc}, foi atendido(a) nesta unidade no período das ____:____ às ____:____ e deve permanecer em repouso por ____ dias por motivos de saúde.</p>
                            <p><br></p>
                            <p class="ql-align-right">${dataHoje}.</p>`;
            } else if (tipo === 'Guia de Transferência') {
                template = `<p>Solicito a transferência do paciente <strong>${pacienteNome}</strong>, portador do documento nº ${pacienteDoc}, para a unidade ________________________ devido a ________________________.</p>
                            <p><br></p>
                            <p class="ql-align-right">${dataHoje}.</p>`;
            } else if (tipo === 'Relatório Médico') {
                template = `<p><strong>RELATÓRIO MÉDICO</strong></p>
                            <p>O paciente <strong>${pacienteNome}</strong> apresenta quadro clínico de ________________________.</p>
                            <p><br></p>
                            <p class="ql-align-right">${dataHoje}.</p>`;
            } else {
                template = `<p>Inicie a redação do documento aqui...</p>
                            <p><br></p>
                            <p class="ql-align-right">${dataHoje}.</p>`;
            }

            quill.root.innerHTML = template;
        }, { once: true });
    }

    $(document).ready(function() {
        $('#form-documento-medico').on('submit', function() {
            if (quill) {
                $('#quill-html').val(quill.root.innerHTML);
            }
        });
    });
</script>
@endpush

@push('styles')
<style>
    /* Estilo dos Cards de Exame */
.exame-card {
    position: relative;
}

.exame-label {
    display: block;
    cursor: pointer;
    background-color: #fff;
    border: 1px solid #e9ebec;
    border-radius: 8px;
    padding: 12px;
    transition: all 0.2s ease;
    height: 100%;
}

.exame-label:hover {
    border-color: #405189;
    background-color: #f8f9fa;
}

/* Quando o Checkbox estiver marcado */
.exame-card input:checked + .exame-label {
    background-color: #405189;
    border-color: #405189;
}

.exame-card input:checked + .exame-label h6,
.exame-card input:checked + .exame-label p,
.exame-card input:checked + .exame-label i {
    color: #fff !important;
}

.exame-card input:checked + .exame-label .avatar-title {
    background-color: rgba(255, 255, 255, 0.2) !important;
    color: #fff !important;
}

/* Scrollbar fina para a lista */
.tab-content::-webkit-scrollbar { width: 4px; }
.tab-content::-webkit-scrollbar-thumb { background: #ced4da; border-radius: 10px; }
.pulse-danger {
    animation: pulse-red 2s infinite;
    box-shadow: 0 0 0 0 rgba(240, 101, 72, 0.7);
}

@keyframes pulse-red {
    0% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(240, 101, 72, 0.7); }
    70% { transform: scale(1); box-shadow: 0 0 0 10px rgba(240, 101, 72, 0); }
    100% { transform: scale(0.95); box-shadow: 0 0 0 0 rgba(240, 101, 72, 0); }
}
</style>
@endpush
