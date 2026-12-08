<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditoriaController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user:id,name,email')->latest('id');

        $query->when($request->evento, fn ($q, $v) => $q->where('evento', $v));
        $query->when($request->user_id, fn ($q, $v) => $q->where('user_id', $v));
        $query->when($request->entidade, fn ($q, $v) => $q->where('auditable_type', 'like', '%' . class_basename($v)));
        $query->when($request->data_inicio, fn ($q, $v) => $q->whereDate('created_at', '>=', $v));
        $query->when($request->data_fim, fn ($q, $v) => $q->whereDate('created_at', '<=', $v));

        $logs = $query->paginate(25)->withQueryString();

        $entidades = AuditLog::select('auditable_type')->distinct()->pluck('auditable_type')
            ->map(fn ($t) => class_basename($t))->sort()->values();

        return view('auditoria.index', compact('logs', 'entidades'));
    }
}
