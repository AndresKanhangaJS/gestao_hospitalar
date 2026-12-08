<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('faturacao_pagamentos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fatura_id')->constrained('faturacao_faturas')->onDelete('cascade');

            $table->string('forma_pagamento', 30)->default('dinheiro'); // dinheiro, cartao, transferencia, etc
            $table->decimal('valor', 14, 2);
            $table->timestamp('data_pagamento')->useCurrent();
            $table->string('referencia', 120)->nullable();

            $table->foreignId('user_id_criacao')->nullable()->constrained('users')->onDelete('set null');

            $table->string('status', 20)->default('activo');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faturacao_pagamentos');
    }
};

