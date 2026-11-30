<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla de citas (agenda de consultas y cirugías) y enlace de la consulta con su cita.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mascota_id')->constrained('mascotas')->restrictOnDelete();
            $table->foreignId('veterinario_id')->constrained('users')->restrictOnDelete();
            $table->string('tipo', 20);       // consulta o cirugia
            $table->dateTime('inicio');
            $table->dateTime('fin');          // se calcula con la duración del tipo (RN-04)
            $table->string('motivo', 200);
            $table->string('estado', 20);     // pendiente, confirmada, atendida, rechazada o cancelada (RN-05)
            $table->timestamps();

            // Para buscar rápido las citas de un veterinario en un día
            $table->index(['veterinario_id', 'inicio']);
        });

        // Una consulta puede venir de una cita (RF-16)
        Schema::table('consultas', function (Blueprint $table) {
            $table->foreignId('cita_id')->nullable()->after('veterinario_id')->constrained('citas')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('consultas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cita_id');
        });
        Schema::dropIfExists('citas');
    }
};
