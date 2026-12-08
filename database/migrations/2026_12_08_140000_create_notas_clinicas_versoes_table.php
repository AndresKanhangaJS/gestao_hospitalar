<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notas_clinicas', function (Blueprint $table) {
            if (!Schema::hasColumn('notas_clinicas', 'versao')) {
                $table->unsignedInteger('versao')->default(1)->after('situacao');
            }
            if (!Schema::hasColumn('notas_clinicas', 'motivo_ultima_edicao')) {
                $table->text('motivo_ultima_edicao')->nullable()->after('versao');
            }
        });

        // Cada linha é o estado ANTERIOR de uma nota, guardado quando é substituído.
        // Nunca se edita nem se apaga: é o histórico legal do prontuário.
        Schema::create('notas_clinicas_versoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('nota_clinica_id')->constrained('notas_clinicas')->restrictOnDelete();
            $table->unsignedInteger('versao');

            $table->mediumText('queixa_principal');
            $table->mediumText('historia_doenca');
            $table->mediumText('exame_fisico')->nullable();
            $table->mediumText('diagnostico_hipotese');
            $table->mediumText('plano_tratamento')->nullable();

            $table->unsignedBigInteger('autor_versao_id')->nullable();   // quem escreveu esta versão
            $table->timestamp('versao_criada_em')->nullable();           // quando foi escrita
            $table->unsignedBigInteger('substituida_por_id')->nullable();// quem a substituiu
            $table->text('motivo_alteracao');                            // porquê
            $table->timestamp('created_at')->useCurrent();               // quando foi substituída

            $table->unique(['nota_clinica_id', 'versao']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notas_clinicas_versoes');
        Schema::table('notas_clinicas', function (Blueprint $table) {
            $table->dropColumn(['versao', 'motivo_ultima_edicao']);
        });
    }
};
