<?php

namespace Tests\Feature;

use App\Models\Consulta;
use App\Models\Mascota;
use App\Models\Propietario;
use App\Models\Receta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas del historial clínico: consultas, tratamientos y recetas
 * (RF-07 a RF-11, RN-07, RN-08 y RN-10).
 */
class HistorialClinicoTest extends TestCase
{
    use RefreshDatabase;

    private User $veterinario;

    protected function setUp(): void
    {
        parent::setUp();
        $this->veterinario = User::factory()->create(['rol' => User::ROL_VETERINARIO]);
    }

    /** Crea una receta con un medicamento para la consulta indicada. */
    private function crearReceta(Consulta $consulta): Receta
    {
        $receta = $consulta->recetas()->create(['indicaciones' => 'Reposo']);
        $receta->medicamentos()->create([
            'medicamento' => 'Amoxicilina', 'dosis' => '1 tableta', 'frecuencia' => 'cada 12 h', 'duracion' => '7 días',
        ]);

        return $receta;
    }

    public function test_veterinario_registra_una_consulta_y_actualiza_el_peso(): void
    {
        $mascota = Mascota::factory()->create(['peso' => 10]);

        $this->actingAs($this->veterinario)->post("/pacientes/{$mascota->id}/consultas", [
            'motivo' => 'Control',
            'peso' => '11.5',
            'diagnostico' => 'Sano',
        ])->assertSessionHas('exito');

        $consulta = Consulta::first();
        $this->assertSame($this->veterinario->id, $consulta->veterinario_id);
        $this->assertSame($mascota->id, $consulta->mascota_id);
        $this->assertEquals(11.5, (float) $mascota->fresh()->peso);
    }

    public function test_consulta_sin_motivo_ni_diagnostico_muestra_errores(): void
    {
        $mascota = Mascota::factory()->create();

        $this->actingAs($this->veterinario)->post("/pacientes/{$mascota->id}/consultas", [])
            ->assertSessionHasErrors(['motivo', 'diagnostico']);

        $this->assertSame(0, Consulta::count());
    }

    public function test_veterinario_registra_un_tratamiento(): void
    {
        $consulta = Consulta::factory()->create(['fecha' => now()->subDay()]);

        $this->actingAs($this->veterinario)->post("/consultas/{$consulta->id}/tratamientos", [
            'descripcion' => 'Vacuna antirrábica',
            'dosis' => '1 ml',
            'fecha' => now()->toDateString(),
        ])->assertSessionHas('exito');

        $this->assertDatabaseHas('tratamientos', ['consulta_id' => $consulta->id, 'descripcion' => 'Vacuna antirrábica']);
    }

    public function test_tratamiento_no_puede_ser_anterior_a_la_consulta(): void
    {
        $consulta = Consulta::factory()->create(['fecha' => now()]);

        $this->actingAs($this->veterinario)->post("/consultas/{$consulta->id}/tratamientos", [
            'descripcion' => 'Vacuna',
            'fecha' => now()->subWeek()->toDateString(),
        ])->assertSessionHasErrors('fecha');
    }

    public function test_veterinario_emite_receta_con_varios_medicamentos_ignorando_filas_vacias(): void
    {
        $consulta = Consulta::factory()->create();

        $this->actingAs($this->veterinario)->post("/consultas/{$consulta->id}/recetas", [
            'medicamentos' => [
                ['medicamento' => 'Amoxicilina', 'dosis' => '1 tableta', 'frecuencia' => 'cada 12 h', 'duracion' => '7 días'],
                ['medicamento' => 'Meloxicam', 'dosis' => '1 ml', 'frecuencia' => 'cada 24 h', 'duracion' => '3 días'],
                ['medicamento' => '', 'dosis' => '', 'frecuencia' => '', 'duracion' => ''],
            ],
            'indicaciones' => 'Dar con comida',
        ])->assertSessionHas('exito');

        $receta = Receta::first();
        $this->assertSame(2, $receta->medicamentos()->count());
    }

    public function test_receta_sin_medicamentos_o_incompleta_se_rechaza(): void
    {
        $consulta = Consulta::factory()->create();

        $this->actingAs($this->veterinario)->post("/consultas/{$consulta->id}/recetas", [
            'medicamentos' => [['medicamento' => '', 'dosis' => '', 'frecuencia' => '', 'duracion' => '']],
        ])->assertSessionHasErrors('medicamentos');

        // Fila 0 vacía y fila 1 incompleta: el error se marca en la fila 1
        $this->actingAs($this->veterinario)->post("/consultas/{$consulta->id}/recetas", [
            'medicamentos' => [
                ['medicamento' => '', 'dosis' => '', 'frecuencia' => '', 'duracion' => ''],
                ['medicamento' => 'Amoxicilina', 'dosis' => '', 'frecuencia' => 'cada 8 h', 'duracion' => '5 días'],
            ],
        ])->assertSessionHasErrors('medicamentos.1.dosis');

        $this->assertSame(0, Receta::count());
    }

    public function test_historial_muestra_las_consultas_de_la_mas_reciente_a_la_mas_antigua(): void
    {
        $mascota = Mascota::factory()->create();
        Consulta::factory()->create(['mascota_id' => $mascota->id, 'fecha' => now()->subMonth(), 'motivo' => 'Consulta antigua']);
        Consulta::factory()->create(['mascota_id' => $mascota->id, 'fecha' => now(), 'motivo' => 'Consulta reciente']);

        $this->actingAs($this->veterinario)->get("/pacientes/{$mascota->id}")
            ->assertOk()
            ->assertSeeInOrder(['Consulta reciente', 'Consulta antigua']);
    }

    public function test_solo_el_veterinario_registra_informacion_clinica(): void
    {
        $mascota = Mascota::factory()->create();

        foreach ([User::ROL_ADMIN, User::ROL_DUENO] as $rol) {
            $this->actingAs(User::factory()->create(['rol' => $rol]))
                ->post("/pacientes/{$mascota->id}/consultas", ['motivo' => 'X', 'diagnostico' => 'Y'])
                ->assertForbidden();
        }

        $this->assertSame(0, Consulta::count());
    }

    public function test_las_recetas_no_tienen_ruta_de_edicion(): void
    {
        $receta = $this->crearReceta(Consulta::factory()->create());

        $this->actingAs($this->veterinario)->put("/recetas/{$receta->id}", [])->assertStatus(405);
    }

    public function test_dueno_ve_el_historial_y_las_recetas_solo_de_sus_mascotas(): void
    {
        $dueno = User::factory()->create(['rol' => User::ROL_DUENO]);
        $propio = Propietario::factory()->create(['user_id' => $dueno->id]);
        $suya = Mascota::factory()->create(['propietario_id' => $propio->id]);

        $consultaSuya = Consulta::factory()->create(['mascota_id' => $suya->id, 'motivo' => 'Vacunación anual']);
        $recetaSuya = $this->crearReceta($consultaSuya);
        $recetaAjena = $this->crearReceta(Consulta::factory()->create());

        $this->actingAs($dueno)->get("/mis-mascotas/{$suya->id}")->assertSee('Vacunación anual');
        $this->actingAs($dueno)->get("/recetas/{$recetaSuya->id}")->assertOk()->assertSee('Amoxicilina');
        $this->actingAs($dueno)->get("/recetas/{$recetaAjena->id}")->assertForbidden();
    }
}
