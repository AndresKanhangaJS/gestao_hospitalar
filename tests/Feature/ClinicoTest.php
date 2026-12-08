<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\NotaClinica;
use App\Models\NotaClinicaVersao;
use App\Models\Receita;

class ClinicoTest extends HospitalTestCase
{
    private function dadosNota(array $extra = []): array
    {
        return $extra + [
            'queixa_principal' => 'Dor de cabeça intensa',
            'historia_doenca' => 'Inicio há três dias, sem febre.',
            'diagnostico_hipotese' => 'Cefaleia tensional',
            'exame_fisico' => 'Sem alterações',
            'plano_tratamento' => 'Repouso',
        ];
    }

    // ---------- Alergias na prescrição ----------

    public function test_receita_com_conflito_de_alergia_exige_confirmacao(): void
    {
        $paciente = $this->paciente(['alergias' => 'Penicilina']);
        [$user, , $episodio] = $this->episodioComMedico($paciente);

        $resposta = $this->actingAs($user)->postJson(route('receitas.store'), [
            'episodio_id' => $episodio->id,
            'itens' => [['medicamento' => 'Amoxicilina 500mg', 'dosagem' => '500mg', 'frequencia' => '8/8h', 'duracao' => '7 dias', 'quantidade' => '21']],
        ]);

        $resposta->assertStatus(409)->assertJson(['requires_confirmation' => true]);
        $this->assertSame(0, Receita::count(), 'Não pode gravar a receita antes da confirmação');
    }

    public function test_confirmar_alergia_exige_justificativa_e_fica_registada(): void
    {
        $paciente = $this->paciente(['alergias' => 'Penicilina']);
        [$user, , $episodio] = $this->episodioComMedico($paciente);
        $itens = [['medicamento' => 'Amoxicilina', 'dosagem' => '500mg', 'frequencia' => '8/8h', 'duracao' => '7 dias', 'quantidade' => '21']];

        $this->actingAs($user)->postJson(route('receitas.store'), [
            'episodio_id' => $episodio->id, 'itens' => $itens, 'confirmar_alergia' => 1, 'justificativa_alergia' => 'curto',
        ])->assertStatus(422);

        $this->actingAs($user)->postJson(route('receitas.store'), [
            'episodio_id' => $episodio->id, 'itens' => $itens, 'confirmar_alergia' => 1,
            'justificativa_alergia' => 'Sem alternativa; reacção prévia leve, monitorizado.',
        ])->assertStatus(201);

        $receita = Receita::firstOrFail();
        $this->assertTrue($receita->alerta_alergia);
        $this->assertStringContainsString('Sem alternativa', $receita->justificativa_alergia);
    }

    public function test_receita_sem_conflito_grava_normalmente(): void
    {
        $paciente = $this->paciente(['alergias' => 'Camarão']);
        [$user, , $episodio] = $this->episodioComMedico($paciente);

        $this->actingAs($user)->postJson(route('receitas.store'), [
            'episodio_id' => $episodio->id,
            'itens' => [['medicamento' => 'Paracetamol', 'dosagem' => '1g', 'frequencia' => '8/8h', 'duracao' => '3 dias', 'quantidade' => '9']],
        ])->assertStatus(201);

        $this->assertFalse(Receita::firstOrFail()->alerta_alergia);
    }

    // ---------- Notas clínicas versionadas ----------

    public function test_editar_nota_guarda_a_versao_anterior(): void
    {
        [$user, , $episodio] = $this->episodioComMedico($this->paciente());

        $this->actingAs($user)->postJson(route('notas_clinicas.store'), $this->dadosNota(['episodio_id' => $episodio->id]))->assertStatus(201);
        $nota = NotaClinica::firstOrFail();

        $this->actingAs($user)->putJson(route('notas_clinicas.update', $nota->id), $this->dadosNota([
            'queixa_principal' => 'Dor de cabeça com náuseas',
            'motivo_edicao' => 'Paciente referiu náuseas depois',
        ]))->assertOk();

        $nota->refresh();
        $this->assertSame(2, $nota->versao);
        $this->assertSame('Dor de cabeça com náuseas', $nota->queixa_principal);

        $versao = NotaClinicaVersao::firstOrFail();
        $this->assertSame(1, $versao->versao);
        $this->assertSame('Dor de cabeça intensa', $versao->queixa_principal, 'A versão anterior tem de manter o texto original');
        $this->assertSame('Paciente referiu náuseas depois', $versao->motivo_alteracao);
        $this->assertSame($user->id, $versao->substituida_por_id);
    }

    public function test_editar_nota_sem_motivo_ou_sem_alteracao_e_recusado(): void
    {
        [$user, , $episodio] = $this->episodioComMedico($this->paciente());
        $this->actingAs($user)->postJson(route('notas_clinicas.store'), $this->dadosNota(['episodio_id' => $episodio->id]));
        $nota = NotaClinica::firstOrFail();

        // sem motivo
        $this->actingAs($user)->putJson(route('notas_clinicas.update', $nota->id), $this->dadosNota(['queixa_principal' => 'Outra queixa válida']))->assertStatus(422);
        // com motivo, mas nada mudou
        $this->actingAs($user)->putJson(route('notas_clinicas.update', $nota->id), $this->dadosNota(['motivo_edicao' => 'Sem mudanças reais']))->assertStatus(422);

        $this->assertSame(1, $nota->fresh()->versao);
        $this->assertSame(0, NotaClinicaVersao::count());
    }

    public function test_so_o_autor_edita_a_nota(): void
    {
        [$autor, , $episodio] = $this->episodioComMedico($this->paciente());
        $this->actingAs($autor)->postJson(route('notas_clinicas.store'), $this->dadosNota(['episodio_id' => $episodio->id]));
        $nota = NotaClinica::firstOrFail();

        $outroMedico = $this->utilizador('Médico');

        $this->actingAs($outroMedico)->putJson(route('notas_clinicas.update', $nota->id), $this->dadosNota([
            'queixa_principal' => 'Adulterada por outro', 'motivo_edicao' => 'tentativa indevida',
        ]))->assertStatus(403);

        $this->assertSame('Dor de cabeça intensa', $nota->fresh()->queixa_principal);
    }

    public function test_versoes_sao_imutaveis_e_o_historico_e_consultavel(): void
    {
        [$user, , $episodio] = $this->episodioComMedico($this->paciente());
        $this->actingAs($user)->postJson(route('notas_clinicas.store'), $this->dadosNota(['episodio_id' => $episodio->id]));
        $nota = NotaClinica::firstOrFail();
        $this->actingAs($user)->putJson(route('notas_clinicas.update', $nota->id), $this->dadosNota([
            'plano_tratamento' => 'Repouso e hidratação', 'motivo_edicao' => 'Acrescentada hidratação',
        ]))->assertOk();

        $versao = NotaClinicaVersao::firstOrFail();
        $versao->delete();
        $versao->queixa_principal = 'Adulterado';
        $versao->save();
        $this->assertSame(1, NotaClinicaVersao::count(), 'Versões não podem ser apagadas');
        $this->assertSame('Dor de cabeça intensa', $versao->fresh()->queixa_principal, 'Versões não podem ser alteradas');

        $this->actingAs($user)->getJson(route('notas_clinicas.historico', $nota->id))
            ->assertOk()->assertJsonPath('versao_atual', 2)->assertJsonCount(1, 'versoes');
    }

    public function test_episodio_fechado_e_so_de_leitura(): void
    {
        [$user, , $episodio] = $this->episodioComMedico($this->paciente(), 'Fechado');

        $this->actingAs($user)->postJson(route('notas_clinicas.store'), $this->dadosNota(['episodio_id' => $episodio->id]))->assertStatus(422);
        $this->actingAs($user)->postJson(route('receitas.store'), [
            'episodio_id' => $episodio->id,
            'itens' => [['medicamento' => 'Paracetamol', 'dosagem' => '1g', 'frequencia' => '8/8h', 'duracao' => '3 dias', 'quantidade' => '9']],
        ])->assertStatus(422);

        $this->assertSame(0, NotaClinica::count());
        $this->assertSame(0, Receita::count());
    }

    // ---------- Triagem ----------

    public function test_triagem_rejeita_prioridade_e_sinais_vitais_invalidos(): void
    {
        [, , $episodio] = $this->episodioComMedico($this->paciente(), 'Aguardando Triagem');
        $enfermeiro = $this->utilizador('Enfermeiro');
        $base = ['pa_sistolica' => 120, 'pa_diastolica' => 80, 'prioridade' => 'Urgente'];

        $this->actingAs($enfermeiro)->putJson(route('episodios.triagem', $episodio->id), array_merge($base, ['prioridade' => 'qualquer coisa']))->assertStatus(422);
        $this->actingAs($enfermeiro)->putJson(route('episodios.triagem', $episodio->id), array_merge($base, ['temperatura' => 80]))->assertStatus(422);
        $this->actingAs($enfermeiro)->putJson(route('episodios.triagem', $episodio->id), array_merge($base, ['saturacao' => 150]))->assertStatus(422);

        $this->actingAs($enfermeiro)->putJson(route('episodios.triagem', $episodio->id), array_merge($base, ['temperatura' => 37.2, 'saturacao' => 97]))->assertOk();
        $this->assertSame('Aguardando Atendimento', $episodio->fresh()->situacao);
    }

    // ---------- Auditoria ----------

    public function test_auditoria_regista_criacao_alteracao_e_consulta(): void
    {
        $paciente = $this->paciente();
        $this->assertTrue(AuditLog::where('auditable_type', $paciente->getMorphClass())->where('auditable_id', $paciente->id)->where('evento', 'created')->exists());

        $paciente->update(['telefone' => '923000111']);
        $log = AuditLog::where('auditable_id', $paciente->id)->where('evento', 'updated')->latest('id')->firstOrFail();
        $this->assertSame('923000111', $log->depois['telefone']);

        $super = $this->utilizador('Super Administrador');
        $this->actingAs($super)->get(route('pacientes.show', $paciente))->assertOk();
        $this->assertTrue(AuditLog::where('evento', 'viewed')->where('auditable_id', $paciente->id)->where('user_id', $super->id)->exists());
    }

    public function test_senhas_nunca_vao_para_a_auditoria(): void
    {
        $user = $this->utilizador('Recepcionista');
        $user->update(['password' => bcrypt('NovaSenha@123')]);

        $registos = AuditLog::where('auditable_type', $user->getMorphClass())->where('auditable_id', $user->id)->get();
        foreach ($registos as $r) {
            $this->assertArrayNotHasKey('password', $r->depois ?? []);
            $this->assertArrayNotHasKey('password', $r->antes ?? []);
        }
    }

    // ---------- Pesquisa de pacientes ----------

    public function test_pesquisa_de_pacientes_por_documento_e_com_operadores_maliciosos(): void
    {
        $this->paciente(['nome_completo' => 'João Silva', 'numero_documento' => '004455BA123']);
        $this->paciente(['nome_completo' => 'Maria Costa', 'numero_documento' => '009988LA456']);

        $this->assertSame(['João Silva'], \App\Models\Paciente::pesquisar('004455')->pluck('nome_completo')->all());
        // A pesquisa por nome usa FULLTEXT, que só vê linhas já confirmadas (fora da transacção dos testes);
        // essa parte é verificada à parte, com dados confirmados.
        // operadores do modo booleano não podem rebentar a consulta
        \App\Models\Paciente::pesquisar('+jo* -"x" (a) @b ~c <d>')->get();
        $this->assertTrue(true);
    }

    // ---------- Numeração sequencial ----------

    public function test_numeracao_sequencial_sem_buracos(): void
    {
        $a = proxima_sequencia('FAT');
        $b = proxima_sequencia('FAT');
        $c = proxima_sequencia('REQ');

        $ano = date('Y');
        $this->assertSame("FAT-{$ano}-000001", $a);
        $this->assertSame("FAT-{$ano}-000002", $b);
        $this->assertSame("REQ-{$ano}-000001", $c, 'Cada série tem o seu contador');
    }
}
