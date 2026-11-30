<?php

namespace Database\Factories;

use App\Models\Mascota;
use App\Models\User;
use App\Models\Vacuna;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Genera vacunas de prueba: antirrábica aplicada hace un mes, refuerzo en 11 meses.
 *
 * @extends Factory<Vacuna>
 */
class VacunaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'mascota_id' => Mascota::factory(),
            'veterinario_id' => User::factory()->state(['rol' => User::ROL_VETERINARIO]),
            'consulta_id' => null,
            'tipo' => Vacuna::TIPO_VACUNA,
            'producto' => 'Antirrábica',
            'fecha_aplicacion' => today()->subMonth(),
            'proxima_dosis' => today()->addMonths(11),
        ];
    }
}
