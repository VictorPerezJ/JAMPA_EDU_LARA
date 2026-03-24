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
        Schema::create('colegio_cursos', function (Blueprint $table) {
    $table->id('id_relacion');
    $table->unsignedBigInteger('id_colegio');
    $table->unsignedBigInteger('id_curso');
    $table->string('instructor', 100)->nullable();
    $table->string('periodo', 50)->nullable();

    $table->foreign('id_colegio')->references('id_colegio')->on('colegios')->cascadeOnDelete();
    $table->foreign('id_curso')->references('id_curso')->on('cursos')->cascadeOnDelete();
    $table->unique(['id_colegio', 'id_curso']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colegio_cursos');
    }
};
