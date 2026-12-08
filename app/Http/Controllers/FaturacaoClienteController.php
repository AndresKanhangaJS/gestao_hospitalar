<?php

namespace App\Http\Controllers;

use App\Models\FaturacaoCliente;
use App\Models\Paciente;
use App\Models\Seguradora;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FaturacaoClienteController extends Controller
{
    public function index(Request $request)
    {
        $query = FaturacaoCliente::with(['paciente', 'seguradora']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nome', 'like', "%{$search}%")
                    ->orWhere('numero_documento', 'like', "%{$search}%");
            });
        }

        if ($request->filled('tipo_cliente')) {
            $query->where('tipo_cliente', $request->tipo_cliente);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $clientes = $query->orderBy('nome')->paginate(12)->withQueryString();

        return view('faturacao.clientes.index', compact('clientes'));
    }

    public function create()
    {
        $pacientes = Paciente::with('seguradora')->where('status', 'activo')->orderBy('nome_completo')->get();
        $seguradoras = Seguradora::where('status', 'activo')->orderBy('nome')->get();

        return view('faturacao.clientes.registar', compact('pacientes', 'seguradoras'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tipo_cliente' => ['required', 'string', 'in:paciente,externo'],
            'paciente_id' => ['nullable', 'exists:pacientes,id'],
            'nome' => ['required_if:tipo_cliente,externo', 'string', 'max:255'],
            'tipo_documento' => ['nullable', 'string', 'max:50'],
            'numero_documento' => ['nullable', 'string', 'max:30'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'morada' => ['nullable', 'string'],
            'seguradora_id' => ['nullable', 'exists:seguradoras,id'],
        ]);

        $payload = [
            'tipo_cliente' => $validated['tipo_cliente'],
            'paciente_id' => $validated['paciente_id'] ?? null,
            'nome' => $validated['nome'] ?? null,
            'tipo_documento' => $validated['tipo_documento'] ?? null,
            'numero_documento' => $validated['numero_documento'] ?? null,
            'telefone' => $validated['telefone'] ?? null,
            'email' => $validated['email'] ?? null,
            'morada' => $validated['morada'] ?? null,
            'seguradora_id' => $validated['seguradora_id'] ?? null,
            'status' => 'activo',
            'user_id_criacao' => auth()->id(),
        ];

        // Se for paciente, preenche dados do paciente
        if ($validated['tipo_cliente'] === 'paciente' && !empty($validated['paciente_id'])) {
            $paciente = Paciente::with('seguradora')->findOrFail($validated['paciente_id']);
            $payload['nome'] = $paciente->nome_completo;
            $payload['tipo_documento'] = $paciente->tipo_documento;
            $payload['numero_documento'] = $paciente->numero_documento;
            $payload['telefone'] = $paciente->telefone;
            $payload['email'] = $paciente->email;
            $payload['morada'] = $paciente->morada;
            $payload['seguradora_id'] = $paciente->seguradora ? $paciente->seguradora->id : null;
        }

        $cliente = DB::transaction(function () use ($payload) {
            return FaturacaoCliente::create($payload);
        });

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Cliente registado com sucesso!',
                'data' => $cliente,
            ], 201);
        }

        return redirect()->route('faturacao_clientes.index')->with('success', 'Cliente registado com sucesso!');
    }

    public function edit($id)
    {
        $cliente = FaturacaoCliente::findOrFail(decodificar($id));
        $pacientes = Paciente::with('seguradora')->where('status', 'activo')->orderBy('nome_completo')->get();
        $seguradoras = Seguradora::where('status', 'activo')->orderBy('nome')->get();

        return view('faturacao.clientes.editar', compact('cliente', 'pacientes', 'seguradoras'));
    }

    public function update(Request $request, $id)
    {
        $cliente = FaturacaoCliente::findOrFail(decodificar($id));

        $validated = $request->validate([
            'tipo_cliente' => ['required', 'string', 'in:paciente,externo'],
            'paciente_id' => ['nullable', 'exists:pacientes,id'],
            'nome' => ['required_if:tipo_cliente,externo', 'string', 'max:255'],
            'tipo_documento' => ['nullable', 'string', 'max:50'],
            'numero_documento' => ['nullable', 'string', 'max:30'],
            'telefone' => ['nullable', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255'],
            'morada' => ['nullable', 'string'],
            'seguradora_id' => ['nullable', 'exists:seguradoras,id'],
            'status' => ['nullable', 'string', 'max:20'],
        ]);

        $payload = [
            'tipo_cliente' => $validated['tipo_cliente'],
            'paciente_id' => $validated['paciente_id'] ?? null,
            'nome' => $validated['nome'] ?? $cliente->nome,
            'tipo_documento' => $validated['tipo_documento'] ?? null,
            'numero_documento' => $validated['numero_documento'] ?? null,
            'telefone' => $validated['telefone'] ?? null,
            'email' => $validated['email'] ?? null,
            'morada' => $validated['morada'] ?? null,
            'seguradora_id' => $validated['seguradora_id'] ?? null,
            'status' => $validated['status'] ?? $cliente->status,
            'user_id_atualizacao' => auth()->id(),
        ];

        if ($validated['tipo_cliente'] === 'paciente' && !empty($validated['paciente_id'])) {
            $paciente = Paciente::with('seguradora')->findOrFail($validated['paciente_id']);
            $payload['nome'] = $paciente->nome_completo;
            $payload['tipo_documento'] = $paciente->tipo_documento;
            $payload['numero_documento'] = $paciente->numero_documento;
            $payload['telefone'] = $paciente->telefone;
            $payload['email'] = $paciente->email;
            $payload['morada'] = $paciente->morada;
            $payload['seguradora_id'] = $paciente->seguradora ? $paciente->seguradora->id : null;
        }

        $cliente->update($payload);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Cliente atualizado com sucesso!',
                'data' => $cliente,
            ], 200);
        }

        return redirect()->route('faturacao_clientes.index')->with('success', 'Cliente atualizado com sucesso!');
    }

    public function destroy(Request $request, $id)
    {
        $validated = $request->validate([
            'motivo' => ['required', 'string', 'min:10'],
        ]);

        $cliente = FaturacaoCliente::findOrFail(decodificar($id));

        $cliente->update([
            'motivo_exclusao' => $validated['motivo'],
            'status' => 'eliminado',
            'user_id_delete' => auth()->id(),
        ]);

        $cliente->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Cliente removido com sucesso.',
        ]);
    }
}

