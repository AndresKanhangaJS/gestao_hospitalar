@extends('layouts.app')

@section('title', 'Auditoria')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between shadow-sm p-3 mb-4 bg-white rounded">
            <h4 class="mb-sm-0 text-uppercase fw-bold text-primary">
                <i class="ri-shield-check-line me-1"></i> Auditoria do Sistema
            </h4>
            <ol class="breadcrumb m-0">
                <li class="breadcrumb-item"><a href="javascript: void(0);">Sistema</a></li>
                <li class="breadcrumb-item active">Auditoria</li>
            </ol>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body border border-dashed border-end-0 border-start-0 bg-light-subtle">
        <form action="{{ route('auditoria.index') }}" method="GET">
            <div class="row g-2">
                <div class="col-md-3">
                    <select name="entidade" class="form-select">
                        <option value="">Todas as entidades</option>
                        @foreach($entidades as $e)
                            <option value="{{ $e }}" @selected(request('entidade') === $e)>{{ $e }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <select name="evento" class="form-select">
                        <option value="">Todos os eventos</option>
                        @foreach(['created' => 'Criado', 'updated' => 'Alterado', 'deleted' => 'Eliminado', 'viewed' => 'Consultado'] as $k => $v)
                            <option value="{{ $k }}" @selected(request('evento') === $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2"><input type="date" name="data_inicio" value="{{ request('data_inicio') }}" class="form-control"></div>
                <div class="col-md-2"><input type="date" name="data_fim" value="{{ request('data_fim') }}" class="form-control"></div>
                <div class="col-md-3">
                    <button class="btn btn-primary"><i class="ri-search-line"></i> Filtrar</button>
                    <a href="{{ route('auditoria.index') }}" class="btn btn-light">Limpar</a>
                </div>
            </div>
        </form>
    </div>

    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Data/Hora</th><th>Utilizador</th><th>Evento</th><th>Entidade</th><th>IP</th><th>Alterações</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($logs as $log)
                    @php
                        $cores = ['created' => 'success', 'updated' => 'warning', 'deleted' => 'danger', 'viewed' => 'info'];
                        $nomes = ['created' => 'Criado', 'updated' => 'Alterado', 'deleted' => 'Eliminado', 'viewed' => 'Consultado'];
                    @endphp
                    <tr>
                        <td class="text-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td>{{ $log->user->name ?? 'Sistema' }}</td>
                        <td><span class="badge bg-{{ $cores[$log->evento] ?? 'secondary' }}">{{ $nomes[$log->evento] ?? $log->evento }}</span></td>
                        <td>{{ class_basename($log->auditable_type) }} #{{ $log->auditable_id }}</td>
                        <td>{{ $log->ip }}</td>
                        <td style="max-width:360px">
                            @if($log->evento === 'updated' && $log->depois)
                                @foreach($log->depois as $campo => $novo)
                                    <div class="small text-truncate">
                                        <strong>{{ $campo }}:</strong>
                                        <span class="text-danger">{{ \Illuminate\Support\Str::limit(is_array($log->antes[$campo] ?? null) ? json_encode($log->antes[$campo]) : ($log->antes[$campo] ?? '—'), 40) }}</span>
                                        →
                                        <span class="text-success">{{ \Illuminate\Support\Str::limit(is_array($novo) ? json_encode($novo) : $novo, 40) }}</span>
                                    </div>
                                @endforeach
                            @else
                                <span class="text-muted">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Sem registos de auditoria.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-3">{{ $logs->links() }}</div>
    </div>
</div>
@endsection
