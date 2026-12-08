<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('faturacao_faturas', function (Blueprint $table) {
            $table->id();

            $table->string('codigo_fatura', 80)->unique();

            // $table->foreignId('cliente_id')->constrained('faturacao_clientes');

            $table->foreignId('episodio_id')->nullable()->constrained('episodios')->onDelete('set null');
            $table->foreignId('paciente_id')->nullable()->constrained('pacientes')->onDelete('set null');

            $table->foreignId('farmacia_dispensacao_id')->nullable()
                ->constrained('farmacia_dispensacoes')->onDelete('set null');

            $table->timestamp('data_emissao')->useCurrent();
            $table->date('data_vencimento')->nullable();

            $table->string('moeda', 10)->nullable();

            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('desconto', 14, 2)->default(0);
            $table->decimal('total', 14, 2)->default(0);
            $table->decimal('total_pago', 14, 2)->default(0);

            $table->string('situacao', 50)->default('Rascunho');

            $table->string('status', 20)->default('activo');

            $table->foreignId('user_id_criacao')->constrained('users');
            $table->foreignId('user_id_atualizacao')->nullable()->constrained('users');
            $table->foreignId('user_id_delete')->nullable()->constrained('users')->onDelete('set null');
            $table->text('motivo_exclusao')->nullable();

            $table->text('observacoes')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faturacao_faturas');
    }
};

