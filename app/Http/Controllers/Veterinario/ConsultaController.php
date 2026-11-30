<?php

namespace App\Http\Controllers\Veterinario;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConsultaRequest;
use App\Models\Cita;
use App\Models\Consulta;
use App\Models\Mascota;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

/**
 * Registro de consultas por el veterinario (RF-07).
 * Desde el detalle de la consulta se agregan tratamientos y recetas.
 */
class ConsultaController extends Controller
{
    /** Formulario para registrar una consulta. Si viene de la agenda, trae la cita (?cita=ID). */
    public function create(Request $request, Mascota $mascota): View
    {
        $cita = $request->query('cita')
            ? $this->citaPorAtender((int) $request->query('cita'), $mascota, $request)
            : null;

        return view('veterinario.consultas.create', compact('mascota', 'cita'));
    }

    /** Guarda la consulta con la fecha y hora actuales y el veterinario que inició sesión. */
    public function store(ConsultaRequest $request, Mascota $mascota): RedirectResponse
    {
        $datos = $request->validated();
        $cita = isset($datos['cita_id']) ? $this->citaPorAtender((int) $datos['cita_id'], $mascota, $request) : null;

        $consulta = DB::transaction(function () use ($datos, $mascota, $request, $cita) {
            $consulta = $mascota->consultas()->create($datos + [
                'veterinario_id' => $request->user()->id,
                'fecha' => now(),
            ]);

            // RF-16: la cita confirmada que se atendió pasa a "atendida"
            $cita?->update(['estado' => Cita::ATENDIDA]);

            // Si se midió el peso, se actualiza también en la ficha de la mascota
            if (! empty($datos['peso'])) {
                $mascota->update(['peso' => $datos['peso']]);
            }

            return $consulta;
        });

        return redirect()->route('consultas.show', $consulta)
            ->with('exito', 'Consulta registrada. Puede agregar tratamientos y emitir una receta.');
    }

    /**
     * Busca la cita que se va a atender: debe ser de esta mascota, del veterinario
     * que inició sesión y estar confirmada. Si no cumple, se responde 404.
     */
    private function citaPorAtender(int $citaId, Mascota $mascota, Request $request): Cita
    {
        return Cita::where('id', $citaId)
            ->where('mascota_id', $mascota->id)
            ->where('veterinario_id', $request->user()->id)
            ->where('estado', Cita::CONFIRMADA)
            ->firstOrFail();
    }

    /** Detalle de la consulta con sus tratamientos y recetas. */
    public function show(Consulta $consulta): View
    {
        $consulta->load('mascota.propietario', 'veterinario', 'tratamientos', 'recetas.medicamentos', 'vacunas');

        return view('veterinario.consultas.show', compact('consulta'));
    }
}
