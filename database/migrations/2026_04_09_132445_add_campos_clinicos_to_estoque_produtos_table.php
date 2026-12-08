<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('estoque_produtos', function (Blueprint $table) {
            $table->string('codigo_barras', 100)->nullable()->after('codigo_produto');
            $table->string('codigo_interno_hospitalar', 100)->nullable()->after('codigo_barras');

            $table->boolean('controlado')->default(false)->after('requer_lote');
            $table->boolean('requer_receita')->default(false)->after('controlado');
            $table->boolean('temperatura_controlada')->default(false)->after('requer_receita');
            $table->boolean('permite_fracionamento')->default(false)->after('temperatura_controlada');

            $table->decimal('estoque_minimo', 14, 4)->default(0)->after('preco_custo_padrao');
            $table->decimal('estoque_maximo', 14, 4)->nullable()->after('estoque_minimo');
            $table->decimal('ponto_reposicao', 14, 4)->nullable()->after('estoque_maximo');

            $table->string('classe_terapeutica', 150)->nullable()->after('ponto_reposicao');
            $table->string('via_administracao', 100)->nullable()->after('classe_terapeutica');
            $table->string('forma_farmaceutica', 100)->nullable()->after('via_administracao');

            $table->index(['controlado', 'status']);
            $table->index(['codigo_barras']);
        });
    }

    public function down(): void
    {
        Schema::table('estoque_produtos', function (Blueprint $table) {
            $table->dropIndex(['controlado', 'status']);
            $table->dropIndex(['codigo_barras']);

            $table->dropColumn([
                'codigo_barras',
                'codigo_interno_hospitalar',
                'controlado',
                'requer_receita',
                'temperatura_controlada',
                'permite_fracionamento',
                'estoque_minimo',
                'estoque_maximo',
                'ponto_reposicao',
                'classe_terapeutica',
                'via_administracao',
                'forma_farmaceutica',
            ]);
        });
    }
};
