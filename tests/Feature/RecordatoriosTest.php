<?php

namespace Tests\Feature;

use App\Models\Consulta;
use App\Models\Mascota;
use App\Models\Propietario;
use App\Models\User;
use App\Models\Vacuna;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas de vacunas, desparasitaciones y recordatorios (RF-17 a RF-19, RN-09).
 * La fecha actual se fija en el 07/12/2026.
 */
class RecordatoriosTest extends TestCase
{
    use RefreshDatabase;

    private User $veterinario;
    private Mascota $mascota;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 7, 9, 0));

        $this->veterinario = User::factory()->create(['rol' => User::ROL_VETERINARIO]);
        $this->mascota = Mascota::factory()->create(['nombre' => 'Toby']);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /** Crea una vacuna de la mascota de la prueba. */
    private function vacuna(string $producto, string $aplicada, ?string $proxima, string $tipo = Vacuna::TIPO_VACUNA): Vacuna
    {
        return Vacuna::factory()->create([
            'mascota_id' => $this->mascota->id,
            'tipo' => $tipo,
            'producto' => $producto,
            'fecha_aplicacion' => $aplicada,
            'proxima_dosis' => $proxima,
        ]);
    }

    public function test_veterinario_registra_una_vacuna_en_la_consulta(): void
    {
        $consulta = Consulta::factory()->create(['mascota_id' => $this->mascota->id, 'fecha' => now()]);

        $this->actingAs($this->veterinario)->post("/consultas/{$consulta->id}/vacunas", [
            'tipo' => Vacuna::TIPO_VACUNA,
            'producto' => 'Antirrábica',
            'fecha_aplicacion' => '2026-12-07',
            'proxima_dosis' => '2027-12-07',
        ])->assertSessionHas('exito');

        $this->assertDatabaseHas('vacunas', [
            'mascota_id' => $this->mascota->id,
            'consulta_id' => $consulta->id,
            'veterinario_id' => $this->veterinario->id,
            'producto' => 'Antirrábica',
        ]);
    }

    public function test_la_proxima_dosis_debe_ser_posterior_a_la_aplicacion(): void
    {
        $consulta = Consulta::factory()->create(['fecha' => now()]);

        $this->actingAs($this->veterinario)->post("/consultas/{$consulta->id}/vacunas", [
            'tipo' => 'jarabe',
            'producto' => '',
            'fecha_aplicacion' => '2026-12-07',
            'proxima_dosis' => '2026-12-01',
        ])->assertSessionHasErrors(['tipo', 'producto', 'proxima_dosis']);

        $this->assertSame(0, Vacuna::count());
    }

    public function test_recordatorio_proximo_y_vencido_segun_la_fecha(): void
    {
        $proxima = $this->vacuna('Antirrábica', '2025-12-20', '2026-12-30');  // faltan 23 días
        $vencida = $this->vacuna('Séxtuple', '2025-11-01', '2026-11-30');     // pasó hace 7 días
        $this->vacuna('Leptospirosis', '2026-11-01', '2027-02-01');            // faltan más de 30 días
        $this->vacuna('Parvovirus', '2026-11-01', null);                       // no requiere refuerzo

        $recordatorios = Vacuna::recordatorios()->get();

        $this->assertEqualsCanonicalizing([$proxima->id, $vencida->id], $recordatorios->pluck('id')->all());
        $this->assertSame(Vacuna::PROXIMO, $proxima->estadoRecordatorio());
        $this->assertSame(Vacuna::VENCIDO, $vencida->estadoRecordatorio());
    }

    public function test_una_dosis_posterior_del_mismo_producto_quita_el_recordatorio(): void
    {
        $this->vacuna('Triple felina', '2025-11-01', '2026-11-30');    // vencida...
        $this->vacuna('Triple felina', '2026-12-01', '2027-12-01');    // ...pero ya se volvió a aplicar
        // Otro producto del mismo tipo no cuenta como dosis posterior
        $otra = $this->vacuna('Antirrábica', '2025-11-01', '2026-11-30');

        $this->assertSame([$otra->id], Vacuna::recordatorios()->pluck('id')->all());
    }

    public function test_dueno_ve_en_su_panel_solo_los_recordatorios_de_sus_mascotas(): void
    {
        $dueno = User::factory()->create(['rol' => User::ROL_DUENO]);
        $propietario = Propietario::factory()->create(['user_id' => $dueno->id]);
        $suya = Mascota::factory()->create(['propietario_id' => $propietario->id, 'nombre' => 'Luna']);

        Vacuna::factory()->create(['mascota_id' => $suya->id, 'producto' => 'Bravecto',
            'fecha_aplicacion' => '2026-09-01', 'proxima_dosis' => '2026-12-01']);
        $this->vacuna('Rabivac', '2025-12-10', '2026-12-10'); // de otra mascota (Toby)

        $this->actingAs($dueno)->get('/panel')
            ->assertSee('Bravecto')->assertSee('Vencido')
            ->assertDontSee('Rabivac');
    }

    public function test_admin_ve_y_filtra_los_recordatorios_de_todos(): void
    {
        $admin = User::factory()->create(['rol' => User::ROL_ADMIN]);
        $this->vacuna('Antirrábica', '2025-12-20', '2026-12-30'); // próxima
        $this->vacuna('Séxtuple', '2025-11-01', '2026-11-30');    // vencida

        $this->actingAs($admin)->get('/recordatorios')->assertSee('Antirrábica')->assertSee('Séxtuple');
        $this->actingAs($admin)->get('/recordatorios?estado=vencido')->assertSee('Séxtuple')->assertDontSee('Antirrábica');
        $this->actingAs($admin)->get('/recordatorios?estado=proximo')->assertSee('Antirrábica')->assertDontSee('Séxtuple');
    }

    public function test_solo_el_veterinario_registra_vacunas_y_solo_el_admin_ve_todos_los_recordatorios(): void
    {
        $consulta = Consulta::factory()->create(['fecha' => now()]);
        $admin = User::factory()->create(['rol' => User::ROL_ADMIN]);
        $dueno = User::factory()->create(['rol' => User::ROL_DUENO]);

        foreach ([$admin, $dueno] as $usuario) {
            $this->actingAs($usuario)->post("/consultas/{$consulta->id}/vacunas", [
                'tipo' => Vacuna::TIPO_VACUNA, 'producto' => 'X', 'fecha_aplicacion' => '2026-12-07',
            ])->assertForbidden();
        }
        foreach ([$this->veterinario, $dueno] as $usuario) {
            $this->actingAs($usuario)->get('/recordatorios')->assertForbidden();
        }

        $this->assertSame(0, Vacuna::count());
    }
}
