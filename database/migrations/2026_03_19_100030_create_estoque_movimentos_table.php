<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('estoque_movimentos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produto_id')->constrained('estoque_produtos');
            $table->foreignId('lote_id')->nullable()->constrained('estoque_lotes')->onDelete('set null');

            // entradas/saídas para fechar o balanço diário
            $table->string('tipo_movimento', 50); // entrada, ajuste_positivo, dispensacao, venda, ajuste_negativo, etc

            $table->decimal('quantidade', 14, 4);
            $table->decimal('custo_unitario', 14, 4)->nullable();

            // Para rastreabilidade entre módulos (farmacia/faturacao)
            $table->string('referencia_tipo', 80)->nullable(); // ex: farmacia_dispensacao_item, faturacao_fatura_item
            $table->unsignedBigInteger('referencia_id')->nullable();

            $table->text('observacoes')->nullable();

            $table->foreignId('user_id_criacao')->constrained('users');

            $table->string('status', 20)->default('activo');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estoque_movimentos');
    }
};

