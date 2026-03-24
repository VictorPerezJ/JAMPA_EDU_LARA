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
        Schema::create('colegios', function (Blueprint $table) {
    $table->id('id_colegio');
    $table->string('nombre_colegio', 150)->unique();
    $table->string('ubicacion', 255)->nullable();
    $table->string('contacto_director', 100)->nullable();
    $table->timestamp('fecha_registro')->useCurrent();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('colegios');
    }
};
