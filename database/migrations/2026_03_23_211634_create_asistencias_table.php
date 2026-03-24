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
        Schema::create('asistencias', function (Blueprint $table) {
    $table->id('id_asistencia');
    $table->unsignedBigInteger('id_sesion');
    $table->unsignedBigInteger('id_alumno');
    $table->boolean('presente')->default(false);
    $table->timestamp('created_at')->useCurrent();

    $table->foreign('id_sesion')->references('id_sesion')->on('sesiones_asistencia')->cascadeOnDelete();
    $table->foreign('id_alumno')->references('id_alumno')->on('alumnos')->cascadeOnDelete();
    $table->unique(['id_sesion', 'id_alumno']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asistencias');
    }
};
