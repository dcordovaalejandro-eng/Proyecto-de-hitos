<?php

namespace Database\Seeders;

use App\Models\Propietario;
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

        // Dueño de mascota con cuenta, su ficha de propietario y dos mascotas
        $dueno = User::factory()->create([
            'name' => 'María López',
            'email' => 'dueno@clinica.test',
            'rol' => User::ROL_DUENO,
        ]);
        $maria = Propietario::create([
            'user_id' => $dueno->id,
            'dni' => '45678912',
            'nombres' => 'María',
            'apellidos' => 'López',
            'telefono' => '987654321',
            'direccion' => 'Av. Los Olivos 123, Lima',
        ]);
        $maria->mascotas()->createMany([
            ['nombre' => 'Firulais', 'especie' => 'perro', 'raza' => 'Labrador', 'sexo' => 'macho',
             'fecha_nacimiento' => '2021-03-15', 'peso' => 28.5, 'color' => 'Dorado'],
            ['nombre' => 'Misha', 'especie' => 'gato', 'raza' => 'Siamés', 'sexo' => 'hembra',
             'fecha_nacimiento' => '2023-07-02', 'peso' => 4.2, 'color' => 'Crema'],
        ]);

        // Propietarios registrados por la recepción, sin cuenta en el sistema
        $jorge = Propietario::create([
            'dni' => '41236587',
            'nombres' => 'Jorge',
            'apellidos' => 'Quispe Mamani',
            'telefono' => '956321478',
            'direccion' => 'Jr. Huancavelica 456, Lima',
        ]);
        $jorge->mascotas()->create([
            'nombre' => 'Rocky', 'especie' => 'perro', 'raza' => 'Bulldog', 'sexo' => 'macho',
            'fecha_nacimiento' => '2019-11-20', 'peso' => 22.0, 'color' => 'Blanco con manchas',
        ]);

        $rosa = Propietario::create([
            'dni' => '70125489',
            'nombres' => 'Rosa',
            'apellidos' => 'Fernández Vega',
            'telefono' => '912457836',
        ]);
        $rosa->mascotas()->create([
            'nombre' => 'Kiwi', 'especie' => 'ave', 'raza' => 'Periquito', 'sexo' => 'hembra',
            'fecha_nacimiento' => '2024-01-10', 'peso' => 0.05, 'color' => 'Verde',
        ]);
    }
}
