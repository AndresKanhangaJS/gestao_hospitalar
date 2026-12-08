<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('receitas', function (Blueprint $table) {
            if (!Schema::hasColumn('receitas', 'alerta_alergia')) {
                $table->boolean('alerta_alergia')->default(false)->after('observacoes_gerais');
            }
            if (!Schema::hasColumn('receitas', 'justificativa_alergia')) {
                $table->text('justificativa_alergia')->nullable()->after('alerta_alergia');
            }
        });
    }

    public function down(): void
    {
        Schema::table('receitas', function (Blueprint $table) {
            $table->dropColumn(['alerta_alergia', 'justificativa_alergia']);
        });
    }
};
