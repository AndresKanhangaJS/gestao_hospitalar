<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {
            // Pesquisa por nome (palavras e prefixos) sem varrer a tabela inteira
            if (!Schema::hasIndex('pacientes', 'ft_pacientes_nome')) {
                $table->fullText('nome_completo', 'ft_pacientes_nome');
            }
            // Pesquisa por começo de código, documento, telefone e e-mail
            foreach (['codigo_paciente', 'numero_documento', 'telefone', 'email'] as $coluna) {
                $nome = "idx_pacientes_{$coluna}";
                if (Schema::hasColumn('pacientes', $coluna) && !Schema::hasIndex('pacientes', $nome)) {
                    $table->index($coluna, $nome);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('pacientes', function (Blueprint $table) {
            if (Schema::hasIndex('pacientes', 'ft_pacientes_nome')) {
                $table->dropFullText('ft_pacientes_nome');
            }
            foreach (['codigo_paciente', 'numero_documento', 'telefone', 'email'] as $coluna) {
                if (Schema::hasIndex('pacientes', "idx_pacientes_{$coluna}")) {
                    $table->dropIndex("idx_pacientes_{$coluna}");
                }
            }
        });
    }
};
