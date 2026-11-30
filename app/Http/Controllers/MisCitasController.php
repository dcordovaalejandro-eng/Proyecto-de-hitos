<?php

namespace App\Http\Controllers;

use App\Http\Requests\CitaRequest;
use App\Models\Cita;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Citas del dueño: ver sus citas, solicitar un turno (RF-13) y cancelar (RN-06).
 * Un dueño solo ve y cancela las citas de sus propias mascotas (RN-10).
 */
class MisCitasController extends Controller
{
    /** Lista las citas de las mascotas del dueño, las más próximas primero. */
    public function index(Request $request): View
    {
        $idsMascotas = $this->idsDeMisMascotas($request);

        $citas = Cita::with('mascota', 'veterinario')
            ->whereIn('mascota_id', $idsMascotas)
            ->orderByDesc('inicio')
            ->paginate(10);

        return view('mis-citas.index', compact('citas'));
    }

    /** Formulario para solicitar un turno. */
    public function create(Request $request): View
    {
        return view('mis-citas.create', [
            'mascotas' => $request->user()->propietario?->mascotas ?? collect(),
            'veterinarios' => User::where('rol', User::ROL_VETERINARIO)->where('activo', true)->orderBy('name')->get(),
        ]);
    }

    /** Guarda la solicitud. Las que pide el dueño nacen pendientes (RN-05). */
    public function store(CitaRequest $request): RedirectResponse
    {
        Cita::create($request->datosCita() + ['estado' => Cita::PENDIENTE]);

        return redirect()->route('mis-citas.index')
            ->with('exito', 'Solicitud enviada. La clínica la confirmará en breve.');
    }

    /** Cancela una cita del dueño, si lo permite RN-06. */
    public function cancelar(Request $request, Cita $cita): RedirectResponse
    {
        abort_unless(in_array($cita->mascota_id, $this->idsDeMisMascotas($request)), 403);

        if (! $cita->puedeCancelarDueno()) {
            return back()->with('error',
                'No se puede cancelar: las citas confirmadas se cancelan con al menos 24 horas de anticipación.');
        }

        $cita->update(['estado' => Cita::CANCELADA]);

        return back()->with('exito', 'Cita cancelada correctamente.');
    }

    /** Ids de las mascotas del dueño que inició sesión. */
    private function idsDeMisMascotas(Request $request): array
    {
        return $request->user()->propietario?->mascotas->pluck('id')->all() ?? [];
    }
}
