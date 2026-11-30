<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Datos de prueba. Se cargan con: php artisan migrate --seed
 * Todas las cuentas de prueba usan la contraseña "password".
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Administrador/recepcionista
        User::factory()->create([
            'name' => 'Ana Torres',
            'email' => 'admin@clinica.test',
            'rol' => User::ROL_ADMIN,
        ]);

        // Veterinarios
        User::factory()->create([
            'name' => 'Dr. Carlos Ramírez',
            'email' => 'veterinario@clinica.test',
            'rol' => User::ROL_VETERINARIO,
        ]);
        User::factory()->create([
            'name' => 'Dra. Lucía Paredes',
            'email' => 'lparedes@clinica.test',
            'rol' => User::ROL_VETERINARIO,
        ]);

        // Dueño de mascota
        User::factory()->create([
            'name' => 'María López',
            'email' => 'dueno@clinica.test',
            'rol' => User::ROL_DUENO,
        ]);
    }
}
