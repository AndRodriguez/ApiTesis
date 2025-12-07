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
        Schema::create('tesis', function (Blueprint $table) {
            $table->increments('id_tesis');
            $table->string('titulo', 255);
            $table->text('resumen')->nullable();
            $table->enum('estado', ['en desarrollo','en revisión','aprobado','sustentado'])->default('en desarrollo');
            $table->date('fecha_registro');
            $table->integer('id_estudiante')->unsigned();
            $table->integer('id_asesor')->unsigned()->nullable();

            $table->foreign('id_estudiante')->references('id_estudiante')->on('estudiantes');
            $table->foreign('id_asesor')->references('id_docente')->on('docentes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tesis');
    }
};
