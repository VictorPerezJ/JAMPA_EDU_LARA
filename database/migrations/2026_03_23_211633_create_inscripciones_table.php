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
        Schema::create('inscripciones', function (Blueprint $table) {
    $table->id('id_inscripcion');
    $table->unsignedBigInteger('id_relacion');
    $table->unsignedBigInteger('id_alumno');
    $table->date('fecha_inscripcion')->nullable();

    $table->foreign('id_relacion')->references('id_relacion')->on('colegio_cursos')->cascadeOnDelete();
    $table->foreign('id_alumno')->references('id_alumno')->on('alumnos')->cascadeOnDelete();
    $table->unique(['id_relacion', 'id_alumno']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inscripciones');
    }
};
