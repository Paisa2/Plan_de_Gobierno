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
        Schema::create('personas', function (Blueprint $table) {
    $table->id();

    // Datos personales
    $table->string('ci', 20)->unique();
    $table->string('nombre_completo');
    $table->string('celular', 15)->nullable();
    $table->string('ocupacion', 50)->nullable();
    $table->unsignedTinyInteger('edad');

    // Ubicación administrativa
    $table->string('distrito');
    $table->string('otb')->nullable();
    $table->string('recinto')->nullable();

    // Domicilio (coordenadas)
    $table->decimal('latitud', 10, 7)->nullable();
    $table->decimal('longitud', 10, 7)->nullable();

    // Referencia del domicilio
    $table->text('referencia')->nullable();

    // Información del hogar
    $table->unsignedTinyInteger('personas_en_casa');


    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('personas');
    }
};
