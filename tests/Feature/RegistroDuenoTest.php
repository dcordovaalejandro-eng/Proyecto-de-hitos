<?php

namespace Tests\Feature;

use App\Models\Mascota;
use App\Models\Propietario;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas del registro del dueño (RF-02) y de la consulta de sus mascotas (RF-06, RN-10).
 */
class RegistroDuenoTest extends TestCase
{
    use RefreshDatabase;

    /** Datos válidos del formulario de registro. */
    private function datosRegistro(array $cambios = []): array
    {
        return array_merge([
            'dni' => '87654321',
            'nombres' => 'Carla',
            'apellidos' => 'Rojas',
            'telefono' => '999888777',
            'direccion' => '',
            'email' => 'carla@correo.test',
            'password' => 'clave1234',
            'password_confirmation' => 'clave1234',
        ], $cambios);
    }

    public function test_dueno_crea_su_cuenta_y_su_ficha(): void
    {
        $this->post('/registro', $this->datosRegistro())
            ->assertRedirect(route('panel'))->assertSessionHas('exito');

        $usuario = User::firstWhere('email', 'carla@correo.test');
        $this->assertSame(User::ROL_DUENO, $usuario->rol);
        $this->assertSame('87654321', $usuario->propietario->dni);
        $this->assertAuthenticatedAs($usuario);
    }

    public function test_registro_liga_la_ficha_creada_por_la_recepcion(): void
    {
        // La recepción ya registró al propietario con una mascota, sin cuenta
        $propietario = Propietario::factory()->create(['dni' => '87654321']);
        Mascota::factory()->create(['propietario_id' => $propietario->id, 'nombre' => 'Bobby']);

        $this->post('/registro', $this->datosRegistro())->assertRedirect(route('panel'));

        $this->assertSame(1, Propietario::count());
        $this->get('/mis-mascotas')->assertSee('Bobby');
    }

    public function test_no_se_registra_un_dni_que_ya_tiene_cuenta(): void
    {
        $usuario = User::factory()->create();
        Propietario::factory()->create(['dni' => '87654321', 'user_id' => $usuario->id]);

        $this->post('/registro', $this->datosRegistro())->assertSessionHasErrors('dni');
        $this->assertGuest();
    }

    public function test_dueno_solo_ve_sus_mascotas(): void
    {
        $usuario = User::factory()->create(['rol' => User::ROL_DUENO]);
        $propio = Propietario::factory()->create(['user_id' => $usuario->id]);
        $suya = Mascota::factory()->create(['propietario_id' => $propio->id, 'nombre' => 'Luna']);
        $ajena = Mascota::factory()->create(['nombre' => 'Max']);

        $this->actingAs($usuario)->get('/mis-mascotas')->assertSee('Luna')->assertDontSee('Max');
        $this->actingAs($usuario)->get("/mis-mascotas/{$suya->id}")->assertOk();
        $this->actingAs($usuario)->get("/mis-mascotas/{$ajena->id}")->assertForbidden();
    }
}
