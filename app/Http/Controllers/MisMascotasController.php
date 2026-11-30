<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * El dueño consulta sus mascotas (RF-06).
 * RN-10: un dueño solo ve la información de sus propias mascotas.
 */
class MisMascotasController extends Controller
{
    /** Lista las mascotas del dueño que inició sesión. */
    public function index(Request $request): View
    {
        $propietario = $request->user()->propietario;
        $mascotas = $propietario ? $propietario->mascotas : collect();

        return view('mascotas.index', compact('mascotas'));
    }

    /** Muestra los datos de una mascota, solo si es del dueño. */
    public function show(Request $request, Mascota $mascota): View
    {
        $propietario = $request->user()->propietario;

        // Si la mascota es de otro propietario se responde 403 (acceso denegado)
        abort_unless($propietario && $mascota->propietario_id === $propietario->id, 403);

        return view('mascotas.show', compact('mascota'));
    }
}
