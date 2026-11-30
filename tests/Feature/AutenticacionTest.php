<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas del inicio y cierre de sesión (RF-01) y del control de acceso por rol (RNF-02).
 */
class AutenticacionTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_inicia_sesion_con_datos_correctos(): void
    {
        $usuario = User::factory()->create(['email' => 'ana@clinica.test']);

        $respuesta = $this->post('/login', ['email' => 'ana@clinica.test', 'password' => 'password']);

        $respuesta->assertRedirect(route('panel'));
        $this->assertAuthenticatedAs($usuario);
    }

    public function test_login_con_contrasena_incorrecta_muestra_error(): void
    {
        User::factory()->create(['email' => 'ana@clinica.test']);

        $respuesta = $this->from('/login')
            ->post('/login', ['email' => 'ana@clinica.test', 'password' => 'otra-clave']);

        $respuesta->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_con_campos_vacios_muestra_errores_de_validacion(): void
    {
        $respuesta = $this->from('/login')->post('/login', ['email' => '', 'password' => '']);

        $respuesta->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest();
    }

    public function test_usuario_desactivado_no_puede_iniciar_sesion(): void
    {
        User::factory()->create(['email' => 'ana@clinica.test', 'activo' => false]);

        $this->post('/login', ['email' => 'ana@clinica.test', 'password' => 'password'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_usuario_cierra_sesion(): void
    {
        $this->actingAs(User::factory()->create())
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_visitante_sin_sesion_es_enviado_al_login(): void
    {
        $this->get('/panel')->assertRedirect('/login');
    }

    public function test_la_contrasena_se_guarda_cifrada(): void
    {
        $usuario = User::factory()->create(['password' => 'secreta123']);

        $this->assertNotSame('secreta123', $usuario->getRawOriginal('password'));
        $this->assertTrue(password_verify('secreta123', $usuario->getRawOriginal('password')));
    }

    public function test_cada_rol_ve_su_panel(): void
    {
        $paneles = [
            User::ROL_ADMIN => 'Panel de administración',
            User::ROL_VETERINARIO => 'Panel del veterinario',
            User::ROL_DUENO => 'Mis mascotas',
        ];

        foreach ($paneles as $rol => $titulo) {
            $this->actingAs(User::factory()->create(['rol' => $rol]))
                ->get('/panel')
                ->assertOk()
                ->assertSee($titulo);
        }
    }
}
