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
        Schema::create('escola_candidato_apurados', function (Blueprint $table) {
             $table->id();
            $table->string('designacao', 200)->nullable();
            $table->boolean('apurado')->default(false);
            $table->foreignId('prov')->constrained('provincias')->onDelete('cascade');
            $table->string('localidade', 200)->nullable();
            $table->string('telefone', 200)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('escola_candidato_apurados');
    }
};
