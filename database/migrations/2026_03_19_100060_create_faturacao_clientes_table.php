<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('faturacao_clientes', function (Blueprint $table) {
            $table->id();

            // cliente do sistema de faturação (pode ser paciente ou externo)
            $table->string('tipo_cliente', 30); // paciente, externo

            $table->foreignId('paciente_id')->nullable()->constrained('pacientes')->onDelete('set null');

            $table->string('nome', 255);
            $table->string('tipo_documento', 50)->nullable();
            $table->string('numero_documento', 30)->nullable();
            $table->string('telefone', 20)->nullable();
            $table->string('email', 255)->nullable();
            $table->text('morada')->nullable();

            $table->foreignId('seguradora_id')->nullable()->constrained('seguradoras')->onDelete('set null');

            $table->foreignId('user_id_criacao')->constrained('users');
            $table->foreignId('user_id_atualizacao')->nullable()->constrained('users');
            $table->foreignId('user_id_delete')->nullable()->constrained('users')->onDelete('set null');
            $table->text('motivo_exclusao')->nullable();

            $table->string('status', 20)->default('activo');

            $table->timestamps();
            $table->softDeletes();

            $table->index(['tipo_documento', 'numero_documento']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('faturacao_clientes');
    }
};

