<?php

namespace App\Http\Controllers\Veterinario;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConsultaRequest;
use App\Models\Consulta;
use App\Models\Mascota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Registro de consultas por el veterinario (RF-07).
 * Desde el detalle de la consulta se agregan tratamientos y recetas.
 */
class ConsultaController extends Controller
{
    /** Formulario para registrar una consulta de la mascota. */
    public function create(Mascota $mascota): View
    {
        return view('veterinario.consultas.create', compact('mascota'));
    }

    /** Guarda la consulta con la fecha y hora actuales y el veterinario que inició sesión. */
    public function store(ConsultaRequest $request, Mascota $mascota): RedirectResponse
    {
        $datos = $request->validated();

        $consulta = DB::transaction(function () use ($datos, $mascota, $request) {
            $consulta = $mascota->consultas()->create($datos + [
                'veterinario_id' => $request->user()->id,
                'fecha' => now(),
            ]);

            // Si se midió el peso, se actualiza también en la ficha de la mascota
            if (! empty($datos['peso'])) {
                $mascota->update(['peso' => $datos['peso']]);
            }

            return $consulta;
        });

        return redirect()->route('consultas.show', $consulta)
            ->with('exito', 'Consulta registrada. Puede agregar tratamientos y emitir una receta.');
    }

    /** Detalle de la consulta con sus tratamientos y recetas. */
    public function show(Consulta $consulta): View
    {
        $consulta->load('mascota.propietario', 'veterinario', 'tratamientos', 'recetas.medicamentos');

        return view('veterinario.consultas.show', compact('consulta'));
    }
}
