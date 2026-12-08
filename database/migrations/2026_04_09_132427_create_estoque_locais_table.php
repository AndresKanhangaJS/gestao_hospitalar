<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('estoque_locais', function (Blueprint $table) {
            $table->id();

            $table->string('codigo', 50)->unique();
            $table->string('nome', 150);
            $table->string('tipo', 50); // armazem_central, farmacia, enfermaria, sala, laboratorio, etc.
            $table->text('descricao')->nullable();

            $table->boolean('permite_dispensacao')->default(false);
            $table->boolean('ativo')->default(true);

            $table->foreignId('local_pai_id')->nullable()->constrained('estoque_locais')->nullOnDelete();

            $table->foreignId('user_id_criacao')->constrained('users');
            $table->foreignId('user_id_atualizacao')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('user_id_delete')->nullable()->constrained('users')->nullOnDelete();
            $table->text('motivo_exclusao')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['tipo', 'ativo']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('estoque_locais');
    }
};
