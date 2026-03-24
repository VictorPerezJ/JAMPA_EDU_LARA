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
        Schema::create('cursos', function (Blueprint $table) {
    $table->id('id_curso');
    $table->string('nombre_curso', 150);
    $table->text('descripcion')->nullable();
    $table->enum('nivel', ['Primaria', 'Secundaria', 'General'])->default('General');
    $table->unique(['nombre_curso', 'nivel']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cursos');
    }
};
