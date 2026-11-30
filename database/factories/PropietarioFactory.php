<?php

namespace Database\Factories;

use App\Models\Propietario;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Genera propietarios de prueba (sin cuenta de usuario).
 *
 * @extends Factory<Propietario>
 */
class PropietarioFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => null,
            'dni' => fake()->unique()->numerify('########'),
            'nombres' => fake()->firstName(),
            'apellidos' => fake()->lastName(),
            'telefono' => fake()->numerify('9########'),
            'direccion' => fake()->streetAddress(),
        ];
    }
}
