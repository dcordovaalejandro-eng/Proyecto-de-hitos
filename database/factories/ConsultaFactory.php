<?php

namespace Database\Factories;

use App\Models\Consulta;
use App\Models\Mascota;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Genera consultas de prueba, con su mascota y su veterinario.
 *
 * @extends Factory<Consulta>
 */
class ConsultaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'mascota_id' => Mascota::factory(),
            'veterinario_id' => User::factory()->state(['rol' => User::ROL_VETERINARIO]),
            'fecha' => fake()->dateTimeBetween('-1 year', 'now'),
            'motivo' => 'Control general',
            'peso' => fake()->randomFloat(2, 1, 40),
            'diagnostico' => 'Paciente en buen estado general.',
            'observaciones' => null,
        ];
    }
}
