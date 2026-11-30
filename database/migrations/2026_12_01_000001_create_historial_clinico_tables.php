<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tablas del historial clínico: consultas, tratamientos y recetas.
 * Solo el veterinario registra esta información (RN-07).
 */
return new class extends Migration
{
    public function up(): void
    {
        // Consulta: cada atención de una mascota (RF-07)
        Schema::create('consultas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mascota_id')->constrained('mascotas')->restrictOnDelete();
            $table->foreignId('veterinario_id')->constrained('users')->restrictOnDelete();
            $table->dateTime('fecha');
            $table->string('motivo', 200);
            $table->decimal('peso', 5, 2)->nullable(); // peso en kg medido en la consulta
            $table->text('diagnostico');
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });

        // Tratamientos administrados en una consulta (RF-09)
        Schema::create('tratamientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consulta_id')->constrained('consultas')->cascadeOnDelete();
            $table->string('descripcion', 200);
            $table->string('dosis', 100)->nullable();
            $table->date('fecha');
            $table->timestamps();
        });

        // Receta digital emitida en una consulta (RF-10). No se modifica (RN-08).
        Schema::create('recetas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('consulta_id')->constrained('consultas')->cascadeOnDelete();
            $table->text('indicaciones')->nullable();
            $table->timestamps(); // created_at es la fecha de emisión
        });

        // Medicamentos de una receta (una receta tiene uno o más)
        Schema::create('receta_medicamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('receta_id')->constrained('recetas')->cascadeOnDelete();
            $table->string('medicamento', 100);
            $table->string('dosis', 60);
            $table->string('frecuencia', 60);
            $table->string('duracion', 60);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('receta_medicamentos');
        Schema::dropIfExists('recetas');
        Schema::dropIfExists('tratamientos');
        Schema::dropIfExists('consultas');
    }
};
