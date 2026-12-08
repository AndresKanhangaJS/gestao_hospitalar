<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Índices para os filtros e filas mais usados (listas, triagem, laboratório,
     * faturação). Cada um só é criado se a tabela/colunas existirem e o índice não existir.
     */
    private array $indices = [
        'pacientes'              => [['status'], ['genero'], ['created_at'], ['nome_completo']],
        'episodios'              => [['situacao', 'prioridade', 'created_at'], ['status'], ['medico_id', 'situacao']],
        'requisicao_exames'      => [['status', 'prioridade'], ['episodio_id']],
        'faturacao_faturas'      => [['situacao'], ['created_at']],
        'farmacia_dispensacoes'  => [['created_at']],
        'estoque_lotes'          => [['data_validade']],
        'estoque_movimentos'     => [['produto_id', 'data_movimento']],
        'users'                  => [['status']],
    ];

    private function nome(string $tabela, array $colunas): string
    {
        return substr('idx_' . $tabela . '_' . implode('_', $colunas), 0, 64);
    }

    public function up(): void
    {
        foreach ($this->indices as $tabela => $lista) {
            if (!Schema::hasTable($tabela)) {
                continue;
            }
            foreach ($lista as $colunas) {
                $nome = $this->nome($tabela, $colunas);
                if (!Schema::hasColumns($tabela, $colunas) || Schema::hasIndex($tabela, $nome)) {
                    continue;
                }
                Schema::table($tabela, fn (Blueprint $t) => $t->index($colunas, $nome));
            }
        }
    }

    public function down(): void
    {
        foreach ($this->indices as $tabela => $lista) {
            if (!Schema::hasTable($tabela)) {
                continue;
            }
            foreach ($lista as $colunas) {
                $nome = $this->nome($tabela, $colunas);
                if (Schema::hasIndex($tabela, $nome)) {
                    Schema::table($tabela, fn (Blueprint $t) => $t->dropIndex($nome));
                }
            }
        }
    }
};
