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
        Schema::create('estudiantes', function (Blueprint $table) {
            $table->integer('id_estudiante')->unsigned()->primary();
            $table->string('codigo_alumno', 50)->unique();
            $table->string('carrera', 100)->nullable();
            $table->string('ciclo_academico', 50)->nullable();

            $table->foreign('id_estudiante')->references('id_usuario')->on('usuarios');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('estudiantes');
    }
};
