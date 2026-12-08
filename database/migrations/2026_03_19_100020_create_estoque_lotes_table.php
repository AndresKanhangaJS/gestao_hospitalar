<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('estoque_lotes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('produto_id')->constrained('estoque_produtos');

            $table->string('lote_codigo', 100);
            $table->date('data_validade')->nullable();

            // Quantidade inicial é informativa; a disponibilidade real vem dos movimentos.
            $table->decimal('quantidade_inicial', 14, 4)->default(0);

            $table->string('status', 20)->default('activo');

            $table->foreignId('user_id_criacao')->constrained('users');
            $table->foreignId('user_id_atualizacao')->nullable()->constrained('users');
            $table->foreignId('user_id_delete')->nullable()->constrained('users')->onDelete('set null');
            $table->text('motivo_exclusao')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->unique(['produto_id', 'lote_codigo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estoque_lotes');
    }
};

