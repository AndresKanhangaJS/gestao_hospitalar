<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Contadores sequenciais sem buracos (faturas, requisições, dispensações)
        Schema::create('sequencias', function (Blueprint $table) {
            $table->id();
            $table->string('chave', 40)->unique();
            $table->unsignedBigInteger('valor')->default(0);
            $table->timestamps();
        });

        // Trilha de auditoria: quem fez o quê, quando e de onde
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('evento', 30);                 // created, updated, deleted, viewed
            $table->string('auditable_type', 120);
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->json('antes')->nullable();
            $table->json('depois')->nullable();
            $table->string('ip', 45)->nullable();
            $table->string('user_agent', 255)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();

            $table->index(['auditable_type', 'auditable_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('sequencias');
    }
};
