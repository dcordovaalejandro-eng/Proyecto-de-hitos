<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CitaRequest;
use App\Models\Cita;
use App\Models\Mascota;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Agenda de la clínica para el administrador: agendar citas (RF-12) y
 * confirmar, rechazar o cancelar (RF-14).
 */
class CitaController extends Controller
{
    /** Lista las citas, filtrando por día y por estado. */
    public function index(Request $request): View
    {
        $fecha = $request->query('fecha');
        $estado = $request->query('estado');

        $citas = Cita::with('mascota.propietario', 'veterinario')
            ->when($fecha, fn ($q) => $q->whereDate('inicio', $fecha))
            ->when($estado, fn ($q) => $q->where('estado', $estado))
            // Sin filtro de día se muestran desde hoy en adelante
            ->when(! $fecha, fn ($q) => $q->where('inicio', '>=', today()))
            ->orderBy('inicio')
            ->paginate(10)
            ->withQueryString();

        $pendientes = Cita::where('estado', Cita::PENDIENTE)->count();

        return view('admin.citas.index', compact('citas', 'fecha', 'estado', 'pendientes'));
    }

    /** Formulario para agendar una cita. Puede venir con la mascota ya elegida. */
    public function create(Request $request): View
    {
        return view('admin.citas.create', [
            'mascotas' => Mascota::with('propietario')->orderBy('nombre')->get(),
            'veterinarios' => User::where('rol', User::ROL_VETERINARIO)->where('activo', true)->orderBy('name')->get(),
            'mascotaElegida' => $request->query('mascota'),
        ]);
    }

    /** Guarda la cita. Las que agenda el administrador nacen confirmadas (RN-05). */
    public function store(CitaRequest $request): RedirectResponse
    {
        Cita::create($request->datosCita() + ['estado' => Cita::CONFIRMADA]);

        return redirect()->route('citas.index')->with('exito', 'Cita agendada y confirmada correctamente.');
    }

    /** Confirma una solicitud pendiente del dueño. */
    public function confirmar(Cita $cita): RedirectResponse
    {
        if ($cita->estado !== Cita::PENDIENTE) {
            return back()->with('error', 'Solo se pueden confirmar citas pendientes.');
        }
        if ($cita->inicio->isPast()) {
            return back()->with('error', 'La fecha de la cita ya pasó; recházela.');
        }

        $cita->update(['estado' => Cita::CONFIRMADA]);

        return back()->with('exito', 'Cita confirmada.');
    }

    /** Rechaza una solicitud pendiente del dueño. */
    public function rechazar(Cita $cita): RedirectResponse
    {
        if ($cita->estado !== Cita::PENDIENTE) {
            return back()->with('error', 'Solo se pueden rechazar citas pendientes.');
        }

        $cita->update(['estado' => Cita::RECHAZADA]);

        return back()->with('exito', 'Solicitud rechazada.');
    }

    /** Cancela una cita pendiente o confirmada. */
    public function cancelar(Cita $cita): RedirectResponse
    {
        if (! in_array($cita->estado, [Cita::PENDIENTE, Cita::CONFIRMADA], true)) {
            return back()->with('error', 'Esta cita ya no se puede cancelar.');
        }

        $cita->update(['estado' => Cita::CANCELADA]);

        return back()->with('exito', 'Cita cancelada.');
    }
}
