<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('farmacia_dispensacao_itens', function (Blueprint $table) {
            $table->id();

            $table->foreignId('dispensacao_id')->constrained('farmacia_dispensacoes')->onDelete('cascade');

            $table->foreignId('produto_id')->constrained('estoque_produtos');
            $table->foreignId('lote_id')->nullable()->constrained('estoque_lotes')->onDelete('set null');

            $table->decimal('quantidade_solicitada', 14, 4);
            $table->decimal('quantidade_dispensada', 14, 4);

            // Snapshot de preço para faturar
            $table->decimal('preco_unitario', 14, 2)->nullable();
            $table->decimal('valor_total', 14, 2)->nullable();

            $table->text('observacoes')->nullable();

            $table->string('status', 20)->default('activo');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('farmacia_dispensacao_itens');
    }
};

