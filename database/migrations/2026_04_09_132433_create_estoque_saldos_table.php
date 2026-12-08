<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('estoque_saldos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produto_id')->constrained('estoque_produtos')->cascadeOnDelete();
            $table->foreignId('lote_id')->nullable()->constrained('estoque_lotes')->nullOnDelete();
            $table->foreignId('local_id')->constrained('estoque_locais')->cascadeOnDelete();

            $table->decimal('quantidade_disponivel', 14, 4)->default(0);
            $table->decimal('quantidade_reservada', 14, 4)->default(0);
            $table->decimal('quantidade_avariada', 14, 4)->default(0);

            $table->timestamps();

            $table->unique(['produto_id', 'lote_id', 'local_id'], 'uq_saldo_produto_lote_local');
            $table->index(['produto_id', 'local_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estoque_saldos');
    }
};
