<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Tabla de propietarios (dueños de mascotas).
 * Un propietario puede tener cuenta en el sistema (user_id) o no tenerla
 * si solo lo registró la recepción.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('propietarios', function (Blueprint $table) {
            $table->id();
            // Cuenta del dueño (opcional); una cuenta tiene como máximo una ficha
            $table->foreignId('user_id')->nullable()->unique()->constrained('users')->nullOnDelete();
            $table->char('dni', 8)->unique(); // RN-02: DNI único de 8 dígitos
            $table->string('nombres', 100);
            $table->string('apellidos', 100);
            $table->string('telefono', 15);
            $table->string('direccion', 200)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('propietarios');
    }
};
