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
        Schema::create('sesiones_asistencia', function (Blueprint $table) {
    $table->id('id_sesion');
    $table->unsignedBigInteger('id_relacion');
    $table->date('fecha');
    $table->timestamp('created_at')->useCurrent();

    $table->foreign('id_relacion')->references('id_relacion')->on('colegio_cursos')->cascadeOnDelete();
    $table->unique(['id_relacion', 'fecha']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sesiones_asistencia');
    }
};
