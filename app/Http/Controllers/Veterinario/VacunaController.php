<?php

namespace App\Http\Controllers\Veterinario;

use App\Http\Controllers\Controller;
use App\Http\Requests\VacunaRequest;
use App\Models\Consulta;
use Illuminate\Http\RedirectResponse;

/**
 * Registro de vacunas y desparasitaciones aplicadas en una consulta (RF-17).
 */
class VacunaController extends Controller
{
    /** Guarda la vacuna o desparasitación para la mascota de la consulta. */
    public function store(VacunaRequest $request, Consulta $consulta): RedirectResponse
    {
        $consulta->vacunas()->create($request->validated() + [
            'mascota_id' => $consulta->mascota_id,
            'veterinario_id' => $request->user()->id,
        ]);

        return redirect()->route('consultas.show', $consulta)
            ->with('exito', 'Vacuna o desparasitación registrada correctamente.');
    }
}
