<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Paciente;
use App\Models\Seguradora;
use App\Models\Episodio;
use App\Models\Medico;
use App\Models\NotaClinica;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Se for Médico
        if ($user->hasRole('Médico')) {
            return view('dashboard.medico', $this->getMedicoData($user));
        }
        // Laboratorista
        if ($user->hasRole('Laboratorista')) {
            return view('dashboard.laboratorio', $this->getLaboratorioData());
        }

        // Se for Paciente
        if ($user->hasRole('Paciente') && view()->exists('dashboard.paciente') && method_exists($this, 'getPacienteData')) {
            return view('dashboard.paciente', $this->getPacienteData($user));
        }

        // Dashboard Geral (Admin, Recepção, Enfermeiro, Laboratório ...)
        // Estatísticas de gestão em cache por 60s: evita várias contagens a cada carregamento
        $dados = \Illuminate\Support\Facades\Cache::remember('dashboard.geral', 60, function () {
            $stats = [
                'total'        => Paciente::count(),
                'ativos'       => Paciente::where('status', 'activo')->count(),
                'particulares' => Paciente::whereNull('seguradora_id')->count(),
                'assegurados'  => Paciente::whereNotNull('seguradora_id')->count(),
            ];

            $generos = Paciente::select('genero', DB::raw('count(*) as total'))
                ->groupBy('genero')
                ->pluck('total', 'genero');

            $porSeguradora = Seguradora::withCount(['pacientes' => function ($q) {
                    $q->where('status', 'activo');
                }])
                ->get()
                ->where('pacientes_count', '>', 0)
                ->values();

            return compact('stats', 'generos', 'porSeguradora');
        });

        ['stats' => $stats, 'generos' => $generos, 'porSeguradora' => $porSeguradora] = $dados;

        return view('dashboard.index', compact('stats', 'generos', 'porSeguradora'));
    }

    private function getMedicoData($user)
    {
        // Carrega o médico vinculado ao usuário
        $medico = Medico::where('user_id', $user->id)->first();

        if (!$medico) {
            return [
                'stats' => ['meus_pacientes' => 0, 'atendimentos_abertos' => 0, 'notas_hoje' => 0],
                'agenda_hoje' => collect([])
            ];
        }

        return [
            'stats' => [
                'meus_pacientes' => Episodio::where('medico_id', $medico->id)->distinct('paciente_id')->count(),
                'atendimentos_abertos' => Episodio::where('medico_id', $medico->id)->where('situacao', 'Aguardando Atendimento')->count(),
                'notas_hoje' => NotaClinica::whereHas('episodio', function($q) use ($medico) {
                    $q->where('medico_id', $medico->id);
                })->whereDate('created_at', now())->count(),
            ],
            'agenda_hoje' => Episodio::with(['paciente:id,nome_completo,numero_documento', 'tipoAtendimento:id,nome'])
                ->where('medico_id', $medico->id)
                ->where('situacao', 'Aguardando Atendimento')
                ->whereDate('created_at', now())
                // 1. Ordena pela prioridade (Emergente > Muito Urgente > Urgente...)
                ->orderByRaw("FIELD(prioridade, 'Emergente', 'Muito Urgente', 'Urgente', 'Pouco Urgente', 'Não Urgente') ASC")
                // 2. Em caso de mesma prioridade, o mais antigo (quem chegou primeiro) aparece antes, ou latest() se preferir os novos
                ->orderBy('created_at', 'asc')
                ->get()
        ];
    }

    private function getLaboratorioData()
    {
        return [
            'stats' => [
                'requisicoes_pendentes' => \App\Models\RequisicaoExame::where('status', 'pendente')->count(),
                'em_processamento'     => \App\Models\RequisicaoExame::whereIn('status', ['em_coleta', 'laboratorio'])->count(),
                'concluidos_hoje'      => \App\Models\RequisicaoExame::where('status', 'concluido')
                                            ->whereDate('updated_at', now())->count(),
            ],
            'fila_trabalho' => \App\Models\RequisicaoExame::with(['episodio.paciente', 'medico'])
                ->whereIn('status', ['pendente', 'em_coleta', 'laboratorio'])
                ->orderByRaw("FIELD(prioridade, 'urgente', 'normal') ASC")
                ->orderBy('created_at', 'asc')
                ->get()
        ];
    }
}
