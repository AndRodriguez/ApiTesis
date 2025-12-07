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
        Schema::create('doc_tesis', function (Blueprint $table) {
            $table->increments('id_documento');
            $table->integer('id_tesis')->unsigned();
            $table->integer('version');
            $table->dateTime('fecha_entrega');
            $table->string('archivo', 255);
            $table->enum('estado_revision', ['pendiente','en análisis','revisado'])->default('pendiente');

            $table->foreign('id_tesis')->references('id_tesis')->on('tesis');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doc_tesis');
    }
};
