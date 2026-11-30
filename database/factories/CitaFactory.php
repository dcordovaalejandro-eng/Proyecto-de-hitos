<?php

namespace Database\Factories;

use App\Models\Cita;
use App\Models\Mascota;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Genera citas de prueba: una consulta confirmada el próximo martes a las 10:00.
 *
 * @extends Factory<Cita>
 */
class CitaFactory extends Factory
{
    public function definition(): array
    {
        $inicio = now()->next('Tuesday')->setTime(10, 0);

        return [
            'mascota_id' => Mascota::factory(),
            'veterinario_id' => User::factory()->state(['rol' => User::ROL_VETERINARIO]),
            'tipo' => Cita::TIPO_CONSULTA,
            'inicio' => $inicio,
            'fin' => Cita::calcularFin($inicio, Cita::TIPO_CONSULTA),
            'motivo' => 'Control',
            'estado' => Cita::CONFIRMADA,
        ];
    }
}
