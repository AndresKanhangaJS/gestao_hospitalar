<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('requisicao_exames', 'arquivo_anexo')) {
            Schema::table('requisicao_exames', function (Blueprint $table) {
                $table->string('arquivo_anexo')->nullable()->after('observacoes_laboratorio');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('requisicao_exames', 'arquivo_anexo')) {
            Schema::table('requisicao_exames', function (Blueprint $table) {
                $table->dropColumn('arquivo_anexo');
            });
        }
    }
};
