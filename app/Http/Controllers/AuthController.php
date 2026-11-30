<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Inicio y cierre de sesión (RF-01).
 */
class AuthController extends Controller
{
    /** Muestra el formulario de inicio de sesión. */
    public function mostrarLogin(): View
    {
        return view('auth.login');
    }

    /** Valida las credenciales e inicia la sesión. */
    public function iniciarSesion(Request $request): RedirectResponse
    {
        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Solo pueden entrar los usuarios activos
        $credenciales['activo'] = true;

        if (! Auth::attempt($credenciales, $request->boolean('recordar'))) {
            return back()
                ->withErrors(['email' => 'El correo o la contraseña son incorrectos, o la cuenta está desactivada.'])
                ->onlyInput('email');
        }

        // Nueva sesión para evitar el robo de sesión (session fixation)
        $request->session()->regenerate();

        return redirect()->intended(route('panel'))
            ->with('exito', 'Bienvenido, '.Auth::user()->name.'.');
    }

    /** Cierra la sesión y vuelve al login. */
    public function cerrarSesion(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('exito', 'Sesión cerrada correctamente.');
    }
}
