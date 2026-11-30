<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\MascotaRequest;
use App\Models\Mascota;
use App\Models\Propietario;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Registro y edición de las mascotas de un propietario (RF-05).
 * Solo accede el administrador.
 */
class MascotaController extends Controller
{
    /** Formulario para registrar una mascota del propietario indicado. */
    public function create(Propietario $propietario): View
    {
        return view('admin.mascotas.create', [
            'propietario' => $propietario,
            'mascota' => new Mascota(),
        ]);
    }

    /** Guarda la mascota ligada a su propietario (RN-01). */
    public function store(MascotaRequest $request, Propietario $propietario): RedirectResponse
    {
        $propietario->mascotas()->create($request->validated());

        return redirect()->route('propietarios.show', $propietario)
            ->with('exito', 'Mascota registrada correctamente.');
    }

    /** Formulario para editar una mascota. */
    public function edit(Mascota $mascota): View
    {
        return view('admin.mascotas.edit', [
            'propietario' => $mascota->propietario,
            'mascota' => $mascota,
        ]);
    }

    /** Actualiza los datos de la mascota. El propietario no cambia desde aquí. */
    public function update(MascotaRequest $request, Mascota $mascota): RedirectResponse
    {
        $mascota->update($request->validated());

        return redirect()->route('propietarios.show', $mascota->propietario_id)
            ->with('exito', 'Mascota actualizada correctamente.');
    }
}
