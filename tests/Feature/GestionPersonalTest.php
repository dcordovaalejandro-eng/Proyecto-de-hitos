<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas de la gestión de cuentas del personal (RF-03).
 */
class GestionPersonalTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['rol' => User::ROL_ADMIN]);
    }

    public function test_admin_crea_un_veterinario(): void
    {
        $respuesta = $this->actingAs($this->admin)->post('/usuarios', [
            'name' => 'Dr. Pedro Ruiz',
            'email' => 'pruiz@clinica.test',
            'rol' => User::ROL_VETERINARIO,
            'password' => 'clave1234',
            'password_confirmation' => 'clave1234',
        ]);

        $respuesta->assertRedirect(route('usuarios.index'))->assertSessionHas('exito');
        $this->assertDatabaseHas('users', ['email' => 'pruiz@clinica.test', 'rol' => User::ROL_VETERINARIO]);
    }

    public function test_no_se_puede_repetir_un_correo(): void
    {
        User::factory()->create(['email' => 'repetido@clinica.test']);

        $this->actingAs($this->admin)->post('/usuarios', [
            'name' => 'Otro',
            'email' => 'repetido@clinica.test',
            'rol' => User::ROL_VETERINARIO,
            'password' => 'clave1234',
            'password_confirmation' => 'clave1234',
        ])->assertSessionHasErrors('email');
    }

    public function test_el_rol_debe_ser_de_personal(): void
    {
        $this->actingAs($this->admin)->post('/usuarios', [
            'name' => 'Intruso',
            'email' => 'intruso@clinica.test',
            'rol' => User::ROL_DUENO,
            'password' => 'clave1234',
            'password_confirmation' => 'clave1234',
        ])->assertSessionHasErrors('rol');
    }

    public function test_admin_desactiva_un_usuario(): void
    {
        $vet = User::factory()->create(['rol' => User::ROL_VETERINARIO]);

        $this->actingAs($this->admin)->patch("/usuarios/{$vet->id}/estado")->assertSessionHas('exito');

        $this->assertFalse($vet->fresh()->activo);
    }

    public function test_admin_no_puede_desactivarse_a_si_mismo(): void
    {
        $this->actingAs($this->admin)->patch("/usuarios/{$this->admin->id}/estado")->assertSessionHas('error');

        $this->assertTrue($this->admin->fresh()->activo);
    }

    public function test_editar_sin_contrasena_conserva_la_anterior(): void
    {
        $vet = User::factory()->create(['rol' => User::ROL_VETERINARIO]);
        $claveAnterior = $vet->password;

        $this->actingAs($this->admin)->put("/usuarios/{$vet->id}", [
            'name' => 'Nombre Nuevo',
            'email' => $vet->email,
            'rol' => User::ROL_VETERINARIO,
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('usuarios.index'));

        $this->assertSame('Nombre Nuevo', $vet->fresh()->name);
        $this->assertSame($claveAnterior, $vet->fresh()->password);
    }

    public function test_veterinario_y_dueno_no_acceden_a_la_gestion_de_personal(): void
    {
        foreach ([User::ROL_VETERINARIO, User::ROL_DUENO] as $rol) {
            $this->actingAs(User::factory()->create(['rol' => $rol]))
                ->get('/usuarios')
                ->assertForbidden();
        }
    }
}
