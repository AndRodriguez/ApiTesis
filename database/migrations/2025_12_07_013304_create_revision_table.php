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
        Schema::create('revision', function (Blueprint $table) {
            $table->increments('id_revision');
            $table->integer('id_documento')->unsigned();
            $table->enum('tipo_revisor', ['docente','jurado','IA']);
            $table->integer('id_docente')->unsigned()->nullable();
            $table->text('resultado_formato')->nullable();
            $table->text('resultado_estructura')->nullable();
            $table->text('resultado_contenido')->nullable();
            $table->text('comentarios')->nullable();
            $table->text('sugerencias_mejora')->nullable();
            $table->decimal('calificacion_parcial', 5, 2)->nullable();
            $table->dateTime('fecha_revision');

            $table->foreign('id_documento')->references('id_documento')->on('doc_tesis');
            $table->foreign('id_docente')->references('id_docente')->on('docentes');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('revision');
    }
};
