<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegistroRequest;
use App\Models\Propietario;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Registro público de un dueño de mascota (RF-02).
 * Crea la cuenta de usuario con rol "dueno" y su ficha de propietario.
 */
class RegistroController extends Controller
{
    /** Muestra el formulario de registro. */
    public function mostrarFormulario(): View
    {
        return view('auth.registro');
    }

    /** Crea la cuenta y la ficha de propietario, e inicia la sesión. */
    public function registrar(RegistroRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        // Las dos tablas se guardan juntas: si una falla, no se guarda ninguna
        $usuario = DB::transaction(function () use ($datos) {
            $usuario = User::create([
                'name' => "{$datos['nombres']} {$datos['apellidos']}",
                'email' => $datos['email'],
                'password' => $datos['password'], // se cifra en el modelo
                'rol' => User::ROL_DUENO,
            ]);

            // Si la recepción ya había registrado este DNI, se liga la ficha existente
            // (con sus mascotas) a la nueva cuenta; si no, se crea una ficha nueva.
            Propietario::updateOrCreate(
                ['dni' => $datos['dni']],
                [
                    'user_id' => $usuario->id,
                    'nombres' => $datos['nombres'],
                    'apellidos' => $datos['apellidos'],
                    'telefono' => $datos['telefono'],
                    'direccion' => $datos['direccion'] ?? null,
                ]
            );

            return $usuario;
        });

        Auth::login($usuario);
        $request->session()->regenerate();

        return redirect()->route('panel')->with('exito', 'Cuenta creada correctamente. ¡Bienvenido!');
    }
}
