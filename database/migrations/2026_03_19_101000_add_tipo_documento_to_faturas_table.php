<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('faturacao_faturas', function (Blueprint $table) {
            $table->enum('tipo_documento', ['factura', 'recibo', 'factura_recibo', 'proforma', 'nota_credito'])
                ->default('factura')
                ->after('codigo_fatura');

            $table->foreignId('fatura_origem_id')
                ->nullable()
                ->constrained('faturacao_faturas')
                ->onDelete('set null')
                ->after('tipo_documento');

            $table->text('motivo_nota_credito')->nullable()->after('fatura_origem_id');
            $table->index(['tipo_documento', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('faturacao_faturas', function (Blueprint $table) {
            $table->dropIndex(['tipo_documento', 'status']);
            $table->dropColumn(['tipo_documento', 'fatura_origem_id', 'motivo_nota_credito']);
        });
    }
};

