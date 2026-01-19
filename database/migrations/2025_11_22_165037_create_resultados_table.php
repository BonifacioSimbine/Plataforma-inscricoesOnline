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
        Schema::create('resultados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidato_id')->constrained('candidatos')->onDelete('cascade');
            $table->foreignId('exame_id')->constrained('exames')->onDelete('cascade');
            $table->decimal('nota_final', 4, 2)->nullable();
            $table->string('classificacao')->nullable();
            $table->text('observacoes')->nullable();
            $table->string('arquivo_path')->nullable();
            $table->timestamp('publicado_em')->nullable();
            $table->timestamps();

            $table->index(['candidato_id', 'exame_id']);
            $table->index('publicado_em');
            $table->index('nota_final');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('resultados');
    }
};
