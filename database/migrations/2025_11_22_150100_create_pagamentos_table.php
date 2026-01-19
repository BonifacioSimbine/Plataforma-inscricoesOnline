<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pagamentos', function (Blueprint $table) {
           $table->id();
            $table->foreignId('user_id')->constrained('usuarios')->onDelete('cascade');
            $table->string('referencia')->unique();
            $table->decimal('valor', 10, 2);
            $table->enum('metodo', ['numerario', 'transferencia']);
            $table->enum('status', ['pendente', 'aprovado', 'rejeitado'])->default('pendente');
            $table->string('comprovativo_path')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamp('processado_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('referencia');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagamentos');
    }
};
