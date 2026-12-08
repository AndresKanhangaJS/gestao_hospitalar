<?php

namespace Tests\Feature;

use Spatie\Permission\Models\Permission;

class AutorizacaoTest extends HospitalTestCase
{
    public function test_todas_as_permissoes_usadas_nas_rotas_existem(): void
    {
        $existentes = Permission::pluck('name')->all();
        $faltam = [];

        foreach (app('router')->getRoutes() as $rota) {
            foreach ($rota->gatherMiddleware() as $mw) {
                if (is_string($mw) && str_starts_with($mw, 'permission:')) {
                    $perm = substr($mw, 11);
                    if (!in_array($perm, $existentes, true)) {
                        $faltam[$perm] = $rota->getName() ?? $rota->uri();
                    }
                }
            }
        }

        $this->assertSame([], $faltam, 'Rotas a exigir permissões que não existem: ' . json_encode($faltam));
    }

    public function test_rotas_de_negocio_nao_ficam_sem_permissao(): void
    {
        $livres = ['login', 'logout', 'dashboard', 'perfil', 'perfil.password.update', 'password.force_change', 'password.force_update'];
        $semPermissao = [];

        foreach (app('router')->getRoutes() as $rota) {
            $nome = $rota->getName();
            if ($nome === null || in_array($nome, $livres, true) || str_starts_with($rota->uri(), 'up') || str_starts_with($nome, 'storage.')) {
                continue;
            }
            $temPermissao = collect($rota->gatherMiddleware())->contains(fn ($m) => is_string($m) && str_starts_with($m, 'permission:'));
            if (!$temPermissao) {
                $semPermissao[] = $nome;
            }
        }

        $this->assertSame([], $semPermissao, 'Rotas sem verificação de permissão: ' . implode(', ', $semPermissao));
    }

    public function test_visitante_e_redirecionado_para_o_login(): void
    {
        $this->get('/pacientes')->assertRedirect('/login');
        $this->get('/usuarios')->assertRedirect('/login');
    }

    public function test_recepcionista_nao_acede_a_gestao_de_utilizadores_nem_papeis(): void
    {
        $rececao = $this->utilizador('Recepcionista');

        $this->actingAs($rececao)->get('/usuarios')->assertStatus(403);
        $this->actingAs($rececao)->get('/papeis')->assertStatus(403);
        $this->actingAs($rececao)->get('/permissoes')->assertStatus(403);
        $this->actingAs($rececao)->get('/auditoria')->assertStatus(403);
        $this->actingAs($rececao)->postJson('/usuarios', ['name' => 'X', 'email' => 'x@x.com', 'roles' => ['Administrador']])->assertStatus(403);
    }

    public function test_recepcionista_nao_elimina_nem_cria_faturas_sem_permissao(): void
    {
        $rececao = $this->utilizador('Recepcionista');

        // Recepcionista não tem 'faturacao_faturas.eliminar'
        $this->actingAs($rececao)->deleteJson('/faturacao/faturas/abc123', ['motivo' => 'teste de eliminação'])->assertStatus(403);
        // nem 'estoque_produtos.registar'
        $this->actingAs($rececao)->get('/estoque/produtos/registar')->assertStatus(403);
    }

    public function test_recepcionista_acede_ao_seu_fluxo(): void
    {
        $rececao = $this->utilizador('Recepcionista');

        $this->actingAs($rececao)->get('/pacientes')->assertOk();
        $this->actingAs($rececao)->get('/pacientes/registar')->assertOk();
    }

    public function test_super_administrador_acede_a_tudo_o_que_tem_menu(): void
    {
        $super = $this->utilizador('Super Administrador');

        foreach (['/', '/usuarios', '/papeis', '/permissoes', '/auditoria', '/pacientes', '/episodios', '/profissionais', '/estoque/produtos', '/farmacia/dispensacoes', '/faturacao/faturas', '/laboratorio', '/empresas', '/convenios', '/exames', '/tipos-atendimentos'] as $url) {
            $this->actingAs($super)->get($url)->assertOk();
        }
    }

    public function test_enfermeiro_abre_o_episodio_para_fazer_triagem(): void
    {
        $paciente = $this->paciente();
        [, , $episodio] = $this->episodioComMedico($paciente, 'Aguardando Triagem');
        $enfermeiro = $this->utilizador('Enfermeiro');

        $this->actingAs($enfermeiro)->get(route('episodios.show', $episodio))->assertOk();
    }

    public function test_administrador_nao_pode_atribuir_papel_de_super_administrador(): void
    {
        $admin = $this->utilizador('Administrador');
        $alvo = $this->utilizador('Recepcionista');

        $this->actingAs($admin)->put(route('users.update', $alvo), [
            'name' => $alvo->name, 'email' => $alvo->email, 'status' => 'activo',
            'roles' => ['Super Administrador'],
        ])->assertStatus(403);

        $this->assertFalse($alvo->fresh()->hasRole('Super Administrador'));
    }

    public function test_utilizador_inactivo_nao_consegue_entrar(): void
    {
        $user = $this->utilizador('Recepcionista', ['status' => 'inactivo', 'email' => 'inactivo@teste.local']);

        $this->postJson('/login', ['email' => 'inactivo@teste.local', 'password' => 'Senha@12345'])->assertStatus(401);
        $this->assertGuest();
    }

    public function test_utilizador_activo_entra(): void
    {
        $this->utilizador('Recepcionista', ['email' => 'activo@teste.local']);

        $this->postJson('/login', ['email' => 'activo@teste.local', 'password' => 'Senha@12345'])
            ->assertOk()->assertJson(['status' => 'success']);
    }

    public function test_conta_desactivada_durante_a_sessao_perde_o_acesso(): void
    {
        $user = $this->utilizador('Recepcionista');
        $this->actingAs($user)->get('/pacientes')->assertOk();

        $user->update(['status' => 'inactivo']);

        $this->actingAs($user->fresh())->get('/pacientes')->assertRedirect(route('login'));
    }

    public function test_login_tem_limite_de_tentativas(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $this->postJson('/login', ['email' => 'nao@existe.com', 'password' => 'errada']);
        }

        $this->postJson('/login', ['email' => 'nao@existe.com', 'password' => 'errada'])->assertStatus(429);
    }

    public function test_novo_utilizador_recebe_senha_temporaria_aleatoria_e_deve_troca_la(): void
    {
        $admin = $this->utilizador('Administrador');

        $this->actingAs($admin)->post('/usuarios', [
            'name' => 'Novo', 'email' => 'novo@teste.local', 'roles' => ['Recepcionista'],
        ])->assertRedirect(route('users.index'));

        $novo = \App\Models\User::where('email', 'novo@teste.local')->firstOrFail();
        $this->assertTrue((bool) $novo->must_change_password);
        $this->assertFalse(\Illuminate\Support\Facades\Hash::check('LGP25', $novo->password), 'A senha padrão antiga não pode ser usada');
    }
}
