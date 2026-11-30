<?php

namespace App\Http\Controllers\Veterinario;

use App\Http\Controllers\Controller;
use App\Http\Requests\TratamientoRequest;
use App\Models\Consulta;
use Illuminate\Http\RedirectResponse;

/**
 * Registro de los tratamientos administrados en una consulta (RF-09).
 */
class TratamientoController extends Controller
{
    /** Agrega un tratamiento a la consulta. */
    public function store(TratamientoRequest $request, Consulta $consulta): RedirectResponse
    {
        $consulta->tratamientos()->create($request->validated());

        return redirect()->route('consultas.show', $consulta)
            ->with('exito', 'Tratamiento registrado correctamente.');
    }
}
