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
        Schema::create('cursos', function (Blueprint $table) {
                $table->id();
                $table->boolean('activo')->default(true);
                $table->string('designacao', 200)->unique();
                $table->unsignedBigInteger('regime');
                $table->foreign('regime')
                    ->references('id')
                    ->on('regimes')
                    ->onDelete('restrict');
                $table->foreignId('faculdade')->constrained('faculdades')->onDelete('cascade');
                $table->foreignId('grupo')->constrained('grupos')->onDelete('cascade');
                $table->string('exame2', 100)->nullable();
                $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};
