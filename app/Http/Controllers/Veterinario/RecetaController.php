<?php

namespace App\Http\Controllers\Veterinario;

use App\Http\Controllers\Controller;
use App\Http\Requests\RecetaRequest;
use App\Models\Consulta;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Emisión de recetas digitales (RF-10).
 * RN-08: no hay edición; si hay un error se emite una receta nueva.
 */
class RecetaController extends Controller
{
    /** Formulario para emitir una receta en la consulta. */
    public function create(Consulta $consulta): View
    {
        $consulta->load('mascota.propietario');

        return view('veterinario.recetas.create', compact('consulta'));
    }

    /** Guarda la receta y sus medicamentos juntos (si algo falla no se guarda nada). */
    public function store(RecetaRequest $request, Consulta $consulta): RedirectResponse
    {
        $datos = $request->validated();

        $receta = DB::transaction(function () use ($datos, $consulta) {
            $receta = $consulta->recetas()->create(['indicaciones' => $datos['indicaciones'] ?? null]);
            $receta->medicamentos()->createMany($datos['medicamentos']);

            return $receta;
        });

        return redirect()->route('recetas.show', $receta)->with('exito', 'Receta emitida correctamente.');
    }
}
