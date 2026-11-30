<?php

namespace Tests\Feature;

use App\Models\Mascota;
use App\Models\Propietario;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Pruebas de propietarios y mascotas (RF-04, RF-05) gestionados por el administrador.
 */
class PropietariosMascotasTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->admin = User::factory()->create(['rol' => User::ROL_ADMIN]);
    }

    /** Datos válidos de un propietario; se pueden cambiar campos sueltos. */
    private function datosPropietario(array $cambios = []): array
    {
        return array_merge([
            'dni' => '12345678',
            'nombres' => 'Jorge',
            'apellidos' => 'Quispe',
            'telefono' => '987654321',
            'direccion' => 'Av. Lima 100',
        ], $cambios);
    }

    public function test_admin_registra_un_propietario(): void
    {
        $respuesta = $this->actingAs($this->admin)->post('/propietarios', $this->datosPropietario());

        $propietario = Propietario::firstWhere('dni', '12345678');
        $this->assertNotNull($propietario);
        $respuesta->assertRedirect(route('propietarios.show', $propietario))->assertSessionHas('exito');
    }

    public function test_dni_debe_tener_8_digitos_y_ser_unico(): void
    {
        Propietario::factory()->create(['dni' => '12345678']);

        $this->actingAs($this->admin)->post('/propietarios', $this->datosPropietario(['dni' => '1234']))
            ->assertSessionHasErrors('dni');
        $this->actingAs($this->admin)->post('/propietarios', $this->datosPropietario())
            ->assertSessionHasErrors('dni');

        $this->assertSame(1, Propietario::count());
    }

    public function test_busqueda_por_dni_o_nombre(): void
    {
        Propietario::factory()->create(['dni' => '11112222', 'nombres' => 'Lucía', 'apellidos' => 'Ramos']);
        Propietario::factory()->create(['dni' => '33334444', 'nombres' => 'Pedro', 'apellidos' => 'Salas']);

        $this->actingAs($this->admin)->get('/propietarios?buscar=1111')
            ->assertSee('Ramos')->assertDontSee('Salas');
        $this->actingAs($this->admin)->get('/propietarios?buscar=Pedro')
            ->assertSee('Salas')->assertDontSee('Ramos');
    }

    public function test_admin_registra_una_mascota_de_un_propietario(): void
    {
        $propietario = Propietario::factory()->create();

        $this->actingAs($this->admin)->post("/propietarios/{$propietario->id}/mascotas", [
            'nombre' => 'Toby',
            'especie' => 'perro',
            'raza' => 'Beagle',
            'sexo' => 'macho',
            'fecha_nacimiento' => '2022-05-10',
            'peso' => '12.5',
            'color' => 'Tricolor',
        ])->assertRedirect(route('propietarios.show', $propietario))->assertSessionHas('exito');

        $this->assertDatabaseHas('mascotas', ['nombre' => 'Toby', 'propietario_id' => $propietario->id]);
    }

    public function test_mascota_con_datos_invalidos_muestra_errores(): void
    {
        $propietario = Propietario::factory()->create();

        $this->actingAs($this->admin)->post("/propietarios/{$propietario->id}/mascotas", [
            'nombre' => '',
            'especie' => 'dinosaurio',
            'sexo' => 'macho',
            'fecha_nacimiento' => now()->addDay()->toDateString(),
            'peso' => '-3',
        ])->assertSessionHasErrors(['nombre', 'especie', 'fecha_nacimiento', 'peso']);

        $this->assertSame(0, Mascota::count());
    }

    public function test_admin_edita_una_mascota(): void
    {
        $mascota = Mascota::factory()->create(['peso' => 10]);

        $this->actingAs($this->admin)->put("/mascotas/{$mascota->id}", [
            'nombre' => $mascota->nombre,
            'especie' => $mascota->especie,
            'sexo' => $mascota->sexo,
            'peso' => '11.30',
        ])->assertSessionHas('exito');

        $this->assertEquals(11.30, (float) $mascota->fresh()->peso);
    }

    public function test_veterinario_y_dueno_no_gestionan_propietarios(): void
    {
        foreach ([User::ROL_VETERINARIO, User::ROL_DUENO] as $rol) {
            $this->actingAs(User::factory()->create(['rol' => $rol]))
                ->get('/propietarios')
                ->assertForbidden();
        }
    }
}
