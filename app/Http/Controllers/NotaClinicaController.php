<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\NotaClinica;
use Illuminate\Validation\Rule;
use Illuminate\Http\JsonResponse;
use DB;

class NotaClinicaController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        try {
            $validado = $request->validate([
                'episodio_id'          => 'required|exists:episodios,id',
                'queixa_principal'     => 'required|string|min:5',
                'historia_doenca'      => 'required|string|min:10',
                'diagnostico_hipotese' => 'required|string',
                'exame_fisico'         => 'nullable|string',
                'plano_tratamento'     => 'nullable|string',
            ], [
                'required' => 'O campo :attribute é indispensável para o registro clínico.',
                'min'      => 'O campo :attribute está muito curto.',
            ]);

            if ($bloqueio = $this->bloquearSeEpisodioFechado($validado['episodio_id'])) {
                return $bloqueio;
            }

            DB::beginTransaction();

            $nota = NotaClinica::create([
                'episodio_id'          => $validado['episodio_id'],
                'queixa_principal'     => $validado['queixa_principal'],
                'historia_doenca'      => $validado['historia_doenca'],
                'exame_fisico'         => $validado['exame_fisico'],
                'diagnostico_hipotese' => $validado['diagnostico_hipotese'],
                'plano_tratamento'     => $validado['plano_tratamento'],
                'user_id_criacao'      => auth()->id(),
                'status'               => 'activo',
                'situacao'             => 'Finalizado'
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Nota clínica registrada e anexada ao prontuário!',
                'data'    => $nota
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'errors'  => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            report($e);
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Erro ao salvar nota. Tente novamente ou contacte o suporte.'
            ], 500);
        }
    }

    /** Dados de uma nota (para o formulário de edição). */
    public function edit($id): JsonResponse
    {
        $nota = NotaClinica::findOrFail($id);

        return response()->json(['success' => true, 'data' => $nota]);
    }

    /**
     * Edição com versionamento: o estado anterior é guardado, nunca perdido,
     * e é obrigatório indicar o motivo da alteração.
     */
    public function update(Request $request, $id): JsonResponse
    {
        try {
            $validado = $request->validate([
                'queixa_principal'     => 'required|string|min:5',
                'historia_doenca'      => 'required|string|min:10',
                'diagnostico_hipotese' => 'required|string',
                'exame_fisico'         => 'nullable|string',
                'plano_tratamento'     => 'nullable|string',
                'motivo_edicao'        => 'required|string|min:5|max:500',
            ], [
                'required'                 => 'O campo :attribute é indispensável para a atualização clínica.',
                'min'                      => 'O campo :attribute está muito curto.',
                'motivo_edicao.required'   => 'Indique o motivo da alteração.',
                'motivo_edicao.min'        => 'O motivo da alteração deve ter pelo menos 5 caracteres.',
            ]);

            $nota = DB::transaction(function () use ($validado, $id) {
                // Bloqueia a nota: duas edições simultâneas não podem saltar uma versão
                $nota = NotaClinica::lockForUpdate()->findOrFail($id);

                if ($this->bloquearSeEpisodioFechado($nota->episodio_id)) {
                    throw new \DomainException('Este atendimento está encerrado e encontra-se em modo de leitura.');
                }

                // Só o autor da nota (ou Super Administrador) pode editá-la
                if ($nota->user_id_criacao !== auth()->id() && !auth()->user()->hasRole('Super Administrador')) {
                    throw new \DomainException('Apenas o autor desta nota clínica pode editá-la.', 403);
                }

                $campos = ['queixa_principal', 'historia_doenca', 'exame_fisico', 'diagnostico_hipotese', 'plano_tratamento'];
                $novos = [];
                foreach ($campos as $c) {
                    $novos[$c] = isset($validado[$c]) && $validado[$c] !== '' ? $validado[$c] : null;
                }

                $houveMudanca = false;
                foreach ($campos as $c) {
                    if ((string) $nota->{$c} !== (string) $novos[$c]) {
                        $houveMudanca = true;
                        break;
                    }
                }
                if (!$houveMudanca) {
                    throw new \DomainException('Nenhuma alteração foi detectada na nota.');
                }

                // 1. Guardar o estado anterior como versão imutável
                \App\Models\NotaClinicaVersao::create([
                    'nota_clinica_id'    => $nota->id,
                    'versao'             => $nota->versao ?? 1,
                    'queixa_principal'   => $nota->queixa_principal,
                    'historia_doenca'    => $nota->historia_doenca,
                    'exame_fisico'       => $nota->exame_fisico,
                    'diagnostico_hipotese' => $nota->diagnostico_hipotese,
                    'plano_tratamento'   => $nota->plano_tratamento,
                    'autor_versao_id'    => $nota->user_id_atualizacao ?? $nota->user_id_criacao,
                    'versao_criada_em'   => $nota->updated_at ?? $nota->created_at,
                    'substituida_por_id' => auth()->id(),
                    'motivo_alteracao'   => trim($validado['motivo_edicao']),
                    'created_at'         => now(),
                ]);

                // 2. Actualizar a nota para a nova versão
                $nota->update($novos + [
                    'versao'               => ($nota->versao ?? 1) + 1,
                    'motivo_ultima_edicao' => trim($validado['motivo_edicao']),
                    'user_id_atualizacao'  => auth()->id(),
                ]);

                return $nota;
            });

            return response()->json([
                'success' => true,
                'message' => "Evolução clínica atualizada (versão {$nota->versao}). A versão anterior ficou guardada no histórico.",
                'data'    => $nota
            ], 200);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['success' => false, 'errors' => $e->errors(), 'message' => collect($e->errors())->flatten()->first()], 422);
        } catch (\DomainException $e) {
            $codigo = $e->getCode() === 403 ? 403 : 422;
            return response()->json(['success' => false, 'message' => $e->getMessage()], $codigo);
        } catch (\Exception $e) {
            report($e);
            return response()->json([
                'success' => false,
                'message' => 'Erro ao atualizar nota. Tente novamente ou contacte o suporte.'
            ], 500);
        }
    }

    /** Histórico completo de versões de uma nota. */
    public function historico($id): JsonResponse
    {
        $nota = NotaClinica::with(['versoes.autor:id,name', 'versoes.substituidaPor:id,name'])->findOrFail($id);

        \App\Models\AuditLog::registar('viewed', $nota);

        return response()->json([
            'success' => true,
            'versao_atual' => $nota->versao ?? 1,
            'versoes' => $nota->versoes->map(fn ($v) => [
                'versao'      => $v->versao,
                'autor'       => $v->autor->name ?? '—',
                'escrita_em'  => optional($v->versao_criada_em)->format('d/m/Y H:i'),
                'substituida_por' => $v->substituidaPor->name ?? '—',
                'substituida_em'  => $v->created_at->format('d/m/Y H:i'),
                'motivo'      => $v->motivo_alteracao,
                'queixa_principal'     => $v->queixa_principal,
                'historia_doenca'      => $v->historia_doenca,
                'exame_fisico'         => $v->exame_fisico,
                'diagnostico_hipotese' => $v->diagnostico_hipotese,
                'plano_tratamento'     => $v->plano_tratamento,
            ])->values(),
        ]);
    }
}
