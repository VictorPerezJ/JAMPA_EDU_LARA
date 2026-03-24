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
        Schema::create('certificados', function (Blueprint $table) {
    $table->id('id_certificado');
    $table->unsignedBigInteger('id_alumno');
    $table->unsignedBigInteger('id_curso');
    $table->uuid('uuid_validacion')->unique();
    $table->date('fecha_emision');
    $table->tinyInteger('status')->default(1);

    $table->foreign('id_alumno')->references('id_alumno')->on('alumnos')->cascadeOnDelete();
    $table->foreign('id_curso')->references('id_curso')->on('cursos')->cascadeOnDelete();
    $table->unique(['id_alumno', 'id_curso']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificados');
    }
};
