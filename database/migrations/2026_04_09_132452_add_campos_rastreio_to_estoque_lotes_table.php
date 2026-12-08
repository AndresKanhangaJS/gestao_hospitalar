<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('estoque_lotes', function (Blueprint $table) {
            $table->date('data_fabricacao')->nullable()->after('lote_codigo');
            $table->string('fornecedor_nome', 150)->nullable()->after('data_fabricacao');
            $table->string('documento_entrada', 100)->nullable()->after('fornecedor_nome');
            $table->string('numero_registo', 100)->nullable()->after('documento_entrada');
            $table->decimal('custo_unitario_entrada', 14, 4)->nullable()->after('quantidade_inicial');

            $table->boolean('bloqueado')->default(false)->after('status');
            $table->text('motivo_bloqueio')->nullable()->after('bloqueado');

            $table->index(['data_validade', 'status']);
            $table->index(['bloqueado']);
        });
    }

    public function down(): void
    {
        Schema::table('estoque_lotes', function (Blueprint $table) {
            $table->dropIndex(['data_validade', 'status']);
            $table->dropIndex(['bloqueado']);

            $table->dropColumn([
                'data_fabricacao',
                'fornecedor_nome',
                'documento_entrada',
                'numero_registo',
                'custo_unitario_entrada',
                'bloqueado',
                'motivo_bloqueio',
            ]);
        });
    }
};
