<?php

namespace Tests\Feature;

use App\Models\Cita;
use App\Models\Mascota;
use App\Models\Propietario;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas de la agenda: citas del administrador y del dueño, agenda del veterinario
 * (RF-12 a RF-16) y reglas RN-03 a RN-06.
 * La fecha actual se fija en el lunes 07/12/2026 a las 09:00.
 */
class AgendaTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $veterinario;
    private User $dueno;
    private Mascota $mascota;

    protected function setUp(): void
    {
        parent::setUp();
        Carbon::setTestNow(Carbon::create(2026, 12, 7, 9, 0)); // lunes

        $this->admin = User::factory()->create(['rol' => User::ROL_ADMIN]);
        $this->veterinario = User::factory()->create(['rol' => User::ROL_VETERINARIO]);
        $this->dueno = User::factory()->create(['rol' => User::ROL_DUENO]);
        $propietario = Propietario::factory()->create(['user_id' => $this->dueno->id]);
        $this->mascota = Mascota::factory()->create(['propietario_id' => $propietario->id]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    /** Datos válidos de una cita: consulta el martes 08/12 a las 10:00. */
    private function datosCita(array $cambios = []): array
    {
        return array_merge([
            'mascota_id' => $this->mascota->id,
            'veterinario_id' => $this->veterinario->id,
            'tipo' => Cita::TIPO_CONSULTA,
            'fecha' => '2026-12-08',
            'hora' => '10:00',
            'motivo' => 'Control',
        ], $cambios);
    }

    /** Crea una cita del veterinario de la prueba en la fecha y hora indicadas. */
    private function crearCita(string $inicio, string $estado = Cita::CONFIRMADA, string $tipo = Cita::TIPO_CONSULTA): Cita
    {
        $inicio = Carbon::parse($inicio);

        return Cita::factory()->create([
            'mascota_id' => $this->mascota->id,
            'veterinario_id' => $this->veterinario->id,
            'tipo' => $tipo,
            'inicio' => $inicio,
            'fin' => Cita::calcularFin($inicio, $tipo),
            'estado' => $estado,
        ]);
    }

    public function test_admin_agenda_una_cita_que_nace_confirmada(): void
    {
        $this->actingAs($this->admin)->post('/citas', $this->datosCita(['tipo' => Cita::TIPO_CIRUGIA]))
            ->assertRedirect(route('citas.index'))->assertSessionHas('exito');

        $cita = Cita::first();
        $this->assertSame(Cita::CONFIRMADA, $cita->estado);
        $this->assertSame('2026-12-08 12:00', $cita->fin->format('Y-m-d H:i')); // cirugía: 2 horas
    }

    public function test_dueno_solicita_un_turno_que_nace_pendiente(): void
    {
        $this->actingAs($this->dueno)->post('/mis-citas', $this->datosCita())
            ->assertRedirect(route('mis-citas.index'))->assertSessionHas('exito');

        $this->assertSame(Cita::PENDIENTE, Cita::first()->estado);
    }

    public function test_cita_fuera_del_horario_de_atencion_se_rechaza(): void
    {
        $casos = [
            ['fecha' => '2026-12-13'],                                     // domingo
            ['fecha' => '2026-12-07', 'hora' => '08:30'],                   // hoy, pero ya pasó
            ['tipo' => Cita::TIPO_CIRUGIA, 'hora' => '19:00'],              // terminaría a las 21:00
        ];

        foreach ($casos as $cambios) {
            $this->actingAs($this->admin)->post('/citas', $this->datosCita($cambios))->assertSessionHasErrors('hora');
        }

        $this->assertSame(0, Cita::count());
    }

    public function test_un_veterinario_no_puede_tener_citas_que_se_crucen(): void
    {
        $this->crearCita('2026-12-08 10:00'); // de 10:00 a 10:30

        // Una cirugía de 09:00 a 11:00 se cruza con la consulta de las 10:00
        $this->actingAs($this->admin)
            ->post('/citas', $this->datosCita(['tipo' => Cita::TIPO_CIRUGIA, 'hora' => '09:00']))
            ->assertSessionHasErrors('hora');

        // A las 10:30 ya no se cruza
        $this->actingAs($this->admin)->post('/citas', $this->datosCita(['hora' => '10:30']))
            ->assertSessionHasNoErrors();

        // Otro veterinario sí puede atender a las 10:00
        $otro = User::factory()->create(['rol' => User::ROL_VETERINARIO]);
        $this->actingAs($this->admin)->post('/citas', $this->datosCita(['veterinario_id' => $otro->id]))
            ->assertSessionHasNoErrors();
    }

    public function test_una_cita_cancelada_libera_el_horario(): void
    {
        $this->crearCita('2026-12-08 10:00', Cita::CANCELADA);

        $this->actingAs($this->admin)->post('/citas', $this->datosCita())->assertSessionHasNoErrors();
    }

    public function test_dueno_solo_pide_consultas_para_sus_mascotas(): void
    {
        $ajena = Mascota::factory()->create();

        $this->actingAs($this->dueno)->post('/mis-citas', $this->datosCita(['mascota_id' => $ajena->id]))
            ->assertSessionHasErrors('mascota_id');
        $this->actingAs($this->dueno)->post('/mis-citas', $this->datosCita(['tipo' => Cita::TIPO_CIRUGIA]))
            ->assertSessionHasErrors('tipo');

        $this->assertSame(0, Cita::count());
    }

    public function test_admin_confirma_y_rechaza_solicitudes_pendientes(): void
    {
        $porConfirmar = $this->crearCita('2026-12-08 10:00', Cita::PENDIENTE);
        $porRechazar = $this->crearCita('2026-12-08 11:00', Cita::PENDIENTE);

        $this->actingAs($this->admin)->patch("/citas/{$porConfirmar->id}/confirmar")->assertSessionHas('exito');
        $this->actingAs($this->admin)->patch("/citas/{$porRechazar->id}/rechazar")->assertSessionHas('exito');

        $this->assertSame(Cita::CONFIRMADA, $porConfirmar->fresh()->estado);
        $this->assertSame(Cita::RECHAZADA, $porRechazar->fresh()->estado);

        // Una cita ya confirmada no se puede rechazar
        $this->actingAs($this->admin)->patch("/citas/{$porConfirmar->id}/rechazar")->assertSessionHas('error');
    }

    public function test_dueno_cancela_segun_la_regla_de_24_horas(): void
    {
        $pendiente = $this->crearCita('2026-12-07 15:00', Cita::PENDIENTE);    // hoy, pendiente
        $lejana = $this->crearCita('2026-12-09 10:00', Cita::CONFIRMADA);      // faltan 49 horas
        $cercana = $this->crearCita('2026-12-08 08:00', Cita::CONFIRMADA);     // faltan 23 horas

        $this->actingAs($this->dueno)->patch("/mis-citas/{$pendiente->id}/cancelar")->assertSessionHas('exito');
        $this->actingAs($this->dueno)->patch("/mis-citas/{$lejana->id}/cancelar")->assertSessionHas('exito');
        $this->actingAs($this->dueno)->patch("/mis-citas/{$cercana->id}/cancelar")->assertSessionHas('error');

        $this->assertSame(Cita::CANCELADA, $pendiente->fresh()->estado);
        $this->assertSame(Cita::CANCELADA, $lejana->fresh()->estado);
        $this->assertSame(Cita::CONFIRMADA, $cercana->fresh()->estado);
    }

    public function test_dueno_no_cancela_citas_ajenas(): void
    {
        $ajena = Cita::factory()->create(['estado' => Cita::PENDIENTE]);

        $this->actingAs($this->dueno)->patch("/mis-citas/{$ajena->id}/cancelar")->assertForbidden();
        $this->assertSame(Cita::PENDIENTE, $ajena->fresh()->estado);
    }

    public function test_veterinario_ve_solo_sus_citas_del_dia_elegido(): void
    {
        $this->crearCita('2026-12-08 10:00')->update(['motivo' => 'Cita del martes']);
        $this->crearCita('2026-12-09 10:00')->update(['motivo' => 'Cita del miércoles']);
        Cita::factory()->create(['inicio' => Carbon::parse('2026-12-08 11:00'), 'motivo' => 'Cita de otro veterinario']);

        $this->actingAs($this->veterinario)->get('/agenda?fecha=2026-12-08')
            ->assertOk()
            ->assertSee('Cita del martes')
            ->assertDontSee('Cita del miércoles')
            ->assertDontSee('Cita de otro veterinario');
    }

    public function test_al_registrar_la_consulta_la_cita_pasa_a_atendida(): void
    {
        $cita = $this->crearCita('2026-12-07 10:00');

        $this->actingAs($this->veterinario)->post("/pacientes/{$this->mascota->id}/consultas", [
            'motivo' => 'Control',
            'diagnostico' => 'Sano',
            'cita_id' => $cita->id,
        ])->assertSessionHas('exito');

        $this->assertSame(Cita::ATENDIDA, $cita->fresh()->estado);
        $this->assertSame($cita->id, $cita->fresh()->consulta->cita_id);
    }

    public function test_no_se_atiende_la_cita_de_otro_veterinario(): void
    {
        $cita = Cita::factory()->create(['mascota_id' => $this->mascota->id]); // de otro veterinario

        $this->actingAs($this->veterinario)->post("/pacientes/{$this->mascota->id}/consultas", [
            'motivo' => 'Control',
            'diagnostico' => 'Sano',
            'cita_id' => $cita->id,
        ])->assertNotFound();

        $this->assertSame(Cita::CONFIRMADA, $cita->fresh()->estado);
    }

    public function test_solo_el_administrador_gestiona_la_agenda_de_la_clinica(): void
    {
        foreach ([$this->veterinario, $this->dueno] as $usuario) {
            $this->actingAs($usuario)->get('/citas')->assertForbidden();
        }
        $this->actingAs($this->admin)->get('/agenda')->assertForbidden();
    }
}
