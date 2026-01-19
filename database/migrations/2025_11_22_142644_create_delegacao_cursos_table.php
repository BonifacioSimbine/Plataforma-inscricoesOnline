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
        Schema::create('delegacao_cursos', function (Blueprint $table) {
            $table->id();
                $table->foreignId('deleg')->constrained('delegacaos')->onDelete('cascade');
            $table->string('ordem', 50)->nullable();
            $table->foreignId('curso')->constrained('cursos')->onDelete('cascade');
            $table->string('local', 290)->nullable();
            $table->string('regime', 10)->nullable();
            $table->integer('totalVagas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('delegacao_cursos');
    }
};
