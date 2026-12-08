<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('estoque_produtos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('categoria_id')->constrained('estoque_categorias');

            $table->string('codigo_produto', 50)->unique();
            $table->string('nome', 255);
            $table->text('descricao')->nullable();

            // Ex: medicamento, consumivel, servico
            $table->string('tipo', 50)->default('medicamento');
            $table->string('unidade', 20)->default('un');

            $table->boolean('requer_lote')->default(true);

            // Preços configurados para faturar (podem ser sobrescritos em itens)
            $table->decimal('preco_venda_padrao', 14, 2)->default(0);
            $table->decimal('preco_custo_padrao', 14, 2)->nullable();

            $table->string('status', 20)->default('activo');

            $table->foreignId('user_id_criacao')->constrained('users');
            $table->foreignId('user_id_atualizacao')->nullable()->constrained('users');
            $table->foreignId('user_id_delete')->nullable()->constrained('users')->onDelete('set null');
            $table->text('motivo_exclusao')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estoque_produtos');
    }
};

