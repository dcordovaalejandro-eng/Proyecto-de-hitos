<?php

namespace Database\Factories;

use App\Models\Mascota;
use App\Models\Propietario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Genera mascotas de prueba, cada una con su propietario.
 *
 * @extends Factory<Mascota>
 */
class MascotaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'propietario_id' => Propietario::factory(),
            'nombre' => fake()->firstName(),
            'especie' => fake()->randomElement(array_keys(Mascota::ESPECIES)),
            'raza' => 'Mestizo',
            'sexo' => fake()->randomElement(array_keys(Mascota::SEXOS)),
            'fecha_nacimiento' => fake()->dateTimeBetween('-10 years', '-2 months'),
            'peso' => fake()->randomFloat(2, 1, 40),
            'color' => fake()->safeColorName(),
        ];
    }
}
