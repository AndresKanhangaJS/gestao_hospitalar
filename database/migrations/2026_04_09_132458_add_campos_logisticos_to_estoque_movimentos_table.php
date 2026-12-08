<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('estoque_movimentos', function (Blueprint $table) {
            $table->foreignId('local_origem_id')->nullable()->after('lote_id')->constrained('estoque_locais')->nullOnDelete();
            $table->foreignId('local_destino_id')->nullable()->after('local_origem_id')->constrained('estoque_locais')->nullOnDelete();

            $table->string('natureza_movimento', 20)->default('entrada')->after('tipo_movimento');
            // entrada, saida, transferencia, ajuste

            $table->timestamp('data_movimento')->nullable()->after('status');

            $table->foreignId('reserva_id')->nullable()->after('referencia_id')->constrained('estoque_reservas')->nullOnDelete();

            $table->boolean('afeta_saldo')->default(true)->after('data_movimento');
            $table->boolean('gerado_automaticamente')->default(false)->after('afeta_saldo');

            $table->index(['produto_id', 'data_movimento']);
            $table->index(['local_origem_id', 'local_destino_id']);
            $table->index(['natureza_movimento', 'tipo_movimento']);
        });
    }

    public function down(): void
    {
        Schema::table('estoque_movimentos', function (Blueprint $table) {
            $table->dropIndex(['produto_id', 'data_movimento']);
            $table->dropIndex(['local_origem_id', 'local_destino_id']);
            $table->dropIndex(['natureza_movimento', 'tipo_movimento']);

            $table->dropConstrainedForeignId('local_origem_id');
            $table->dropConstrainedForeignId('local_destino_id');
            $table->dropConstrainedForeignId('reserva_id');

            $table->dropColumn([
                'natureza_movimento',
                'data_movimento',
                'afeta_saldo',
                'gerado_automaticamente',
            ]);
        });
    }
};
