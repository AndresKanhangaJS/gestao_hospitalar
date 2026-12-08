<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('faturacao_fatura_itens', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fatura_id')->constrained('faturacao_faturas')->onDelete('cascade');

            $table->string('tipo_item', 30)->default('servico'); // servico | produto
            $table->foreignId('produto_id')->nullable()->constrained('estoque_produtos')->onDelete('set null');

            $table->foreignId('farmacia_dispensacao_item_id')->nullable()
                ->constrained('farmacia_dispensacao_itens')->onDelete('set null');

            $table->string('descricao', 255);

            $table->decimal('quantidade', 14, 4)->default(1);
            $table->decimal('preco_unitario', 14, 2)->default(0);
            $table->decimal('total_item', 14, 2)->default(0);

            $table->string('status', 20)->default('activo');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faturacao_fatura_itens');
    }
};
