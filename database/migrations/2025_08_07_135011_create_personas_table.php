<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
        {
           Schema::create('personas', function (Blueprint $table) {
    $table->id();
    $table->string('cedula')->unique();
    $table->string('primer_nombre');
    $table->string('segundo_nombre')->nullable();
    $table->string('apellidos');
    $table->string('direccion');
    $table->string('telefono');
    $table->string('ciudad');
   $table->enum('tipo_persona', ['propietario', 'conductor']);
    $table->boolean('estado')->default(true);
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
