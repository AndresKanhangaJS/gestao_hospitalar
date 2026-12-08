<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('farmacia_dispensacoes', function (Blueprint $table) {
            // Se ainda não existe, adicionar
            if (!Schema::hasColumn('farmacia_dispensacoes', 'cliente_id')) {
                $table->foreignId('cliente_id')->nullable()->after('paciente_id')->constrained('faturacao_clientes')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('farmacia_dispensacoes', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['cliente_id']);
            $table->dropColumn('cliente_id');
        });
    }
};
