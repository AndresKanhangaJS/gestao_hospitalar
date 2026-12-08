<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('faturacao_faturas', function (Blueprint $table) {
            // Tipo de documento
            if (!Schema::hasColumn('faturacao_faturas', 'tipo_documento')) {
                $table->string('tipo_documento', 50)->default('factura')->after('codigo_fatura');
                // factura, proforma, factura_recibo, recibo, nota_credito
            }

            // Fatura de origem (para notas de crédito)
            if (!Schema::hasColumn('faturacao_faturas', 'fatura_origem_id')) {
                $table->foreignId('fatura_origem_id')->nullable()->after('cliente_id')->constrained('faturacao_faturas')->onDelete('set null');
            }

            // Motivo da nota de crédito
            if (!Schema::hasColumn('faturacao_faturas', 'motivo_nota_credito')) {
                $table->text('motivo_nota_credito')->nullable()->after('tipo_documento');
            }
        });
    }

    public function down(): void
    {
        Schema::table('faturacao_faturas', function (Blueprint $table) {
            $table->dropForeignKeyIfExists(['fatura_origem_id']);
            $table->dropColumn('fatura_origem_id');
            $table->dropColumn('motivo_nota_credito');
            $table->dropColumn('tipo_documento');
        });
    }
};
