<?php

namespace App\Http\Controllers;

use App\Models\Receta;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Vista imprimible de una receta (RF-10 y RF-11).
 * La ve el veterinario y el dueño de la mascota, pero un dueño solo las de sus mascotas (RN-10).
 */
class VerRecetaController extends Controller
{
    public function show(Request $request, Receta $receta): View
    {
        $receta->load('medicamentos', 'consulta.veterinario', 'consulta.mascota.propietario');

        $usuario = $request->user();
        if ($usuario->tieneRol(User::ROL_DUENO)) {
            $esSuya = $receta->consulta->mascota->propietario->user_id === $usuario->id;
            abort_unless($esSuya, 403);
        }

        return view('recetas.show', compact('receta'));
    }
}
