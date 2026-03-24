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
        Schema::create('alumnos', function (Blueprint $table) {
    $table->id('id_alumno');
    $table->unsignedBigInteger('id_colegio');
    $table->string('nombre_completo', 150);
    $table->string('grado_grupo', 50)->nullable();
    $table->date('fecha_inscripcion')->nullable();

    $table->foreign('id_colegio')->references('id_colegio')->on('colegios')->cascadeOnDelete();
    $table->unique(['id_colegio', 'nombre_completo']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alumnos');
    }
};
