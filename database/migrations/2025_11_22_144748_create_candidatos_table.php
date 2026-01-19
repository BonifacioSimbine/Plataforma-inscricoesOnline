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
        Schema::create('candidatos', function (Blueprint $table) {
                $table->id();
                $table->string('nome', 200);
                $table->string('apelido', 200);
                $table->string('tipoDocument', 200);
                $table->string('documentID', 200);
                $table->date('dataNasc');
                $table->string('sexo', 10);
                $table->string('estdCivil', 30);
                $table->string('nacionalidade', 200);
                $table->foreignId('provNasc')->nullable()->constrained('provincias')->onDelete('set null');
                $table->foreignId('provResi')->nullable()->constrained('provincias')->onDelete('set null');
                $table->foreignId('provCandi')->nullable()->constrained('local_candidaturas')->onDelete('set null');
                $table->foreignId('escolaPu')->nullable()->constrained('escola_pres')->onDelete('set null');
                $table->string('secao', 100);
                $table->foreignId('regime')->nullable()->constrained('regimes')->onDelete('restrict');
                $table->foreignId('opcao1')->nullable()->constrained('cursos')->onDelete('set null');
                $table->foreignId('opcao2')->nullable()->constrained('cursos')->onDelete('set null');
                $table->foreignId('deleg')->nullable()->constrained('delegacao_cursos')->onDelete('set null');
                $table->timestamp('data_candidatura')->useCurrent();
                $table->timestamps();

                $table->unique('documentID');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidatos');
    }
};
