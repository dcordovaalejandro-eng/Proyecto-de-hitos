<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla de vacunas y desparasitaciones aplicadas (RF-17).
 * Con la fecha de la próxima dosis se calculan los recordatorios (RN-09).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vacunas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mascota_id')->constrained('mascotas')->restrictOnDelete();
            $table->foreignId('veterinario_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('consulta_id')->nullable()->constrained('consultas')->nullOnDelete();
            $table->string('tipo', 20);          // vacuna o desparasitacion
            $table->string('producto', 100);     // por ejemplo "Antirrábica" o "Drontal Plus"
            $table->date('fecha_aplicacion');
            $table->date('proxima_dosis')->nullable(); // sin fecha = no requiere refuerzo
            $table->timestamps();

            $table->index(['mascota_id', 'tipo', 'producto']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vacunas');
    }
};
