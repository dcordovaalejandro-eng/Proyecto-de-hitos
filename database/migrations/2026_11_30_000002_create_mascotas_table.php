<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla de mascotas (pacientes de la clínica).
 * RN-01: cada mascota pertenece a un único propietario.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mascotas', function (Blueprint $table) {
            $table->id();
            // No se puede borrar un propietario que tenga mascotas
            $table->foreignId('propietario_id')->constrained('propietarios')->restrictOnDelete();
            $table->string('nombre', 60);
            $table->string('especie', 20);
            $table->string('raza', 60)->nullable();
            $table->string('sexo', 10);
            $table->date('fecha_nacimiento')->nullable();
            $table->decimal('peso', 5, 2)->nullable(); // en kilogramos
            $table->string('color', 40)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mascotas');
    }
};
