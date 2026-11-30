<?php

namespace Database\Seeders;

use App\Models\Cita;
use App\Models\Mascota;
use Carbon\Carbon;
use App\Models\Propietario;
use App\Models\User;
use App\Models\Vacuna;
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
        $carlos = User::factory()->create([
            'name' => 'Dr. Carlos Ramírez',
            'email' => 'veterinario@clinica.test',
            'rol' => User::ROL_VETERINARIO,
        ]);
        $lucia = User::factory()->create([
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
        [$firulais, $misha] = $maria->mascotas()->createMany([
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
        $rocky = $jorge->mascotas()->create([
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

        // Historial clínico de ejemplo
        $this->crearHistorial($firulais, $carlos, $rocky, $lucia);

        // Agenda de ejemplo
        $this->crearCitas($firulais, $misha, $rocky, $carlos, $lucia);

        // Vacunas y desparasitaciones con recordatorios próximos y vencidos
        $this->crearVacunas($firulais, $misha, $rocky, $carlos, $lucia);
    }

    /**
     * Vacunas de ejemplo para ver los recordatorios (RN-09):
     * Firulais tiene una antirrábica «próxima», Rocky una desparasitación «vencida»
     * y Misha una vacuna vencida que ya se volvió a aplicar (no genera recordatorio).
     */
    private function crearVacunas(Mascota $firulais, Mascota $misha, Mascota $rocky, User $carlos, User $lucia): void
    {
        $control = $firulais->consultas()->where('motivo', 'Control anual')->first();

        $vacunas = [
            // [mascota, veterinario, consulta, tipo, producto, aplicada, próxima dosis]
            [$firulais, $carlos, $control, Vacuna::TIPO_VACUNA, 'Antirrábica', $control->fecha, today()->addDays(20)],
            [$firulais, $carlos, null, Vacuna::TIPO_DESPARASITACION, 'Drontal Plus', today()->subMonth(), today()->addMonths(2)],
            [$rocky, $lucia, null, Vacuna::TIPO_DESPARASITACION, 'Bravecto', today()->subMonths(4), today()->subMonth()],
            [$misha, $lucia, null, Vacuna::TIPO_VACUNA, 'Triple felina', today()->subMonths(13), today()->subMonth()],
            [$misha, $lucia, null, Vacuna::TIPO_VACUNA, 'Triple felina', today()->subWeeks(2), today()->addYear()],
        ];

        foreach ($vacunas as [$mascota, $veterinario, $consulta, $tipo, $producto, $aplicada, $proxima]) {
            Vacuna::create([
                'mascota_id' => $mascota->id,
                'veterinario_id' => $veterinario->id,
                'consulta_id' => $consulta?->id,
                'tipo' => $tipo,
                'producto' => $producto,
                'fecha_aplicacion' => $aplicada->toDateString(),
                'proxima_dosis' => $proxima->toDateString(),
            ]);
        }
    }

    /** Citas en distintos estados, en días hábiles a partir de hoy. */
    private function crearCitas(Mascota $firulais, Mascota $misha, Mascota $rocky, User $carlos, User $lucia): void
    {
        $hoy = $this->diaHabil(today());
        $manana = $this->diaHabil($hoy->copy()->addDay());
        $pasado = $this->diaHabil($manana->copy()->addDay());

        $citas = [
            // Agenda del Dr. Ramírez: dos consultas hoy y una cirugía mañana (confirmadas)
            [$firulais, $carlos, Cita::TIPO_CONSULTA, $hoy->copy()->setTime(18, 0), 'Control de otitis', Cita::CONFIRMADA],
            [$rocky, $carlos, Cita::TIPO_CONSULTA, $hoy->copy()->setTime(18, 30), 'Control de gastritis', Cita::CONFIRMADA],
            [$rocky, $carlos, Cita::TIPO_CIRUGIA, $manana->copy()->setTime(10, 0), 'Extracción de quiste en el lomo', Cita::CONFIRMADA],
            // Solicitud de la dueña María, pendiente de confirmar
            [$misha, $lucia, Cita::TIPO_CONSULTA, $pasado->copy()->setTime(11, 0), 'Vacuna triple felina', Cita::PENDIENTE],
        ];

        foreach ($citas as [$mascota, $veterinario, $tipo, $inicio, $motivo, $estado]) {
            Cita::create([
                'mascota_id' => $mascota->id,
                'veterinario_id' => $veterinario->id,
                'tipo' => $tipo,
                'inicio' => $inicio,
                'fin' => Cita::calcularFin($inicio, $tipo),
                'motivo' => $motivo,
                'estado' => $estado,
            ]);
        }
    }

    /** Si la fecha cae domingo, la pasa al lunes (la clínica atiende de lunes a sábado). */
    private function diaHabil(Carbon $fecha): Carbon
    {
        return $fecha->isSunday() ? $fecha->copy()->addDay() : $fecha->copy();
    }

    /** Consultas con tratamientos y recetas para mostrar el historial clínico. */
    private function crearHistorial(Mascota $firulais, User $carlos, Mascota $rocky, User $lucia): void
    {
        // Firulais: control con vacuna aplicada
        $control = $firulais->consultas()->create([
            'veterinario_id' => $carlos->id,
            'fecha' => now()->subMonths(4)->setTime(10, 0),
            'motivo' => 'Control anual',
            'peso' => 27.8,
            'diagnostico' => 'Paciente sano, buena condición corporal.',
            'observaciones' => 'Se recomienda control en 6 meses.',
        ]);
        $control->tratamientos()->create([
            'descripcion' => 'Limpieza de oídos', 'dosis' => null, 'fecha' => $control->fecha->toDateString(),
        ]);

        // Firulais: otitis con tratamiento y receta
        $otitis = $firulais->consultas()->create([
            'veterinario_id' => $carlos->id,
            'fecha' => now()->subDays(10)->setTime(16, 30),
            'motivo' => 'Se rasca la oreja derecha',
            'peso' => 28.5,
            'diagnostico' => 'Otitis externa bacteriana en oído derecho.',
            'observaciones' => null,
        ]);
        $otitis->tratamientos()->create([
            'descripcion' => 'Limpieza ótica con solución antiséptica', 'dosis' => '5 ml', 'fecha' => $otitis->fecha->toDateString(),
        ]);
        $receta = $otitis->recetas()->create([
            'indicaciones' => 'Limpiar el oído antes de aplicar las gotas. Volver a control en 10 días.',
        ]);
        $receta->medicamentos()->createMany([
            ['medicamento' => 'Otomax gotas óticas', 'dosis' => '4 gotas', 'frecuencia' => 'cada 12 horas', 'duracion' => '7 días'],
            ['medicamento' => 'Meloxicam 1,5 mg/ml', 'dosis' => '1,5 ml', 'frecuencia' => 'cada 24 horas', 'duracion' => '3 días'],
        ]);

        // Rocky: consulta por vómitos
        $rocky->consultas()->create([
            'veterinario_id' => $lucia->id,
            'fecha' => now()->subDays(3)->setTime(9, 15),
            'motivo' => 'Vómitos desde ayer',
            'peso' => 22.0,
            'diagnostico' => 'Gastritis leve por cambio de alimento.',
            'observaciones' => 'Dieta blanda por 3 días.',
        ]);
    }
}
