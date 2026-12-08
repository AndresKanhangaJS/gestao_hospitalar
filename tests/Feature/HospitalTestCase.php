<?php

namespace Tests\Feature;

use App\Models\Episodio;
use App\Models\Medico;
use App\Models\Paciente;
use App\Models\TipoAtendimento;
use App\Models\User;
use Database\Seeders\MasterUserSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Base dos testes de integração: base de dados limpa, papéis e permissões reais.
 */
abstract class HospitalTestCase extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([MasterUserSeeder::class, RoleSeeder::class, PermissionSeeder::class, RolePermissionSeeder::class]);
    }

    protected function utilizador(string $papel, array $extra = []): User
    {
        $user = User::create($extra + [
            'name' => "Teste {$papel}",
            'email' => strtolower(str_replace(' ', '', $papel)) . uniqid() . '@teste.local',
            'password' => bcrypt('Senha@12345'),
            'status' => 'activo',
            'must_change_password' => false,
        ]);
        $user->assignRole($papel);

        return $user;
    }

    protected function paciente(array $extra = []): Paciente
    {
        static $n = 0;
        $n++;

        return Paciente::create($extra + [
            'nome_completo' => "Paciente Teste {$n}",
            'codigo_paciente' => str_pad((string) $n, 5, '0', STR_PAD_LEFT),
            'genero' => 'Masculino',
            'data_nascimento' => '1990-01-01',
            'tipo_documento' => 'BI',
            'numero_documento' => "DOC{$n}",
            'status' => 'activo',
            'user_id_criacao' => User::query()->value('id') ?? $this->utilizador('Administrador')->id,
        ]);
    }

    /** Médico (com utilizador) e episódio aberto para um paciente. */
    protected function episodioComMedico(Paciente $paciente, string $situacao = 'Aguardando Atendimento'): array
    {
        $userMedico = $this->utilizador('Médico');
        $medico = Medico::create([
            'user_id' => $userMedico->id,
            'nome_completo' => 'Dr. Teste',
            'data_nascimento' => '1980-01-01',
            'genero' => 'Masculino',
            'tipo_documento' => 'BI',
            'numero_documento' => 'MED' . uniqid(),
            'codigo_medico' => 'M' . uniqid(),
            'user_id_criacao' => $userMedico->id,
        ]);

        static $k = 0;
        $k++;
        $episodio = Episodio::create([
            'paciente_id' => $paciente->id,
            'medico_id' => $medico->id,
            'tipo_atendimento_id' => (TipoAtendimento::query()->value('id') ?? TipoAtendimento::create([
                'codigo' => 'CG', 'nome' => 'Clínica Geral', 'especialidade' => false,
                'user_id_criacao' => $userMedico->id, 'status' => 'activo',
            ])->id),
            'codigo_atendimento' => 'EP-TESTE-' . str_pad((string) $k, 4, '0', STR_PAD_LEFT),
            'data_abertura' => now(),
            'situacao' => $situacao,
            'user_id_criacao' => $userMedico->id,
        ]);

        return [$userMedico, $medico, $episodio];
    }
}
