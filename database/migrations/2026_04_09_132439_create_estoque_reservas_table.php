<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('estoque_reservas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produto_id')->constrained('estoque_produtos')->cascadeOnDelete();
            $table->foreignId('lote_id')->nullable()->constrained('estoque_lotes')->nullOnDelete();
            $table->foreignId('local_id')->constrained('estoque_locais')->cascadeOnDelete();

            $table->decimal('quantidade', 14, 4);

            $table->string('status', 30)->default('activa');
            // activa, consumida, cancelada, expirada

            $table->string('referencia_tipo', 80)->nullable();
            // ex: prescricao_item, requisicao_interna, cirurgia_item

            $table->unsignedBigInteger('referencia_id')->nullable();

            $table->timestamp('reservado_em')->useCurrent();
            $table->timestamp('expira_em')->nullable();
            $table->text('observacoes')->nullable();

            $table->foreignId('user_id_criacao')->constrained('users');
            $table->foreignId('user_id_atualizacao')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['produto_id', 'local_id', 'status']);
            $table->index(['referencia_tipo', 'referencia_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estoque_reservas');
    }
};
