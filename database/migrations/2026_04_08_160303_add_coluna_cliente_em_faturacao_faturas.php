<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('faturacao_faturas', function (Blueprint $table) {
            // Se ainda não existe, adicionar
            if (!Schema::hasColumn('faturacao_faturas', 'cliente_id')) {
                $table->foreignId('cliente_id')->after('codigo_fatura')->constrained('faturacao_clientes');
            }
        });
    }

    public function down(): void
    {
        Schema::table('faturacao_faturas', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['cliente_id']);
            $table->dropColumn('cliente_id');
        });
    }
};
