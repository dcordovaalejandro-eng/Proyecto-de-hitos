<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Consulta;
use App\Models\Mascota;
use App\Models\Propietario;
use App\Models\User;
use App\Models\Vacuna;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Panel de inicio: cada tipo de usuario ve su propio resumen (RF-20).
 */
class PanelController extends Controller
{
    public function index(Request $request): View
    {
        $usuario = $request->user();

        return match ($usuario->rol) {
            User::ROL_ADMIN => view('panel.admin', [
                'totalPersonal' => User::whereIn('rol', User::ROLES_PERSONAL)->count(),
                'totalPropietarios' => Propietario::count(),
                'totalMascotas' => Mascota::count(),
                'citasHoy' => Cita::whereDate('inicio', today())->whereIn('estado', [Cita::CONFIRMADA, Cita::ATENDIDA])->count(),
                'solicitudesPendientes' => Cita::where('estado', Cita::PENDIENTE)->count(),
                'totalRecordatorios' => Vacuna::recordatorios()->count(),
            ]),
            User::ROL_VETERINARIO => view('panel.veterinario', [
                // Agenda de hoy (RF-15)
                'citas' => Cita::with('mascota.propietario', 'consulta')
                    ->where('veterinario_id', $usuario->id)
                    ->whereIn('estado', [Cita::CONFIRMADA, Cita::ATENDIDA])
                    ->whereDate('inicio', today())
                    ->orderBy('inicio')
                    ->get(),
                'ultimasConsultas' => Consulta::with('mascota')
                    ->where('veterinario_id', $usuario->id)
                    ->orderByDesc('fecha')
                    ->limit(5)
                    ->get(),
            ]),
            // El dueño ve solo sus mascotas (RN-10)
            default => $this->panelDueno($usuario),
        };
    }

    /** Panel del dueño: sus mascotas, sus próximas citas y sus recordatorios (solo los suyos, RN-10). */
    private function panelDueno(User $usuario): View
    {
        $mascotas = $usuario->propietario?->mascotas ?? collect();

        $proximasCitas = Cita::with('mascota', 'veterinario')
            ->whereIn('mascota_id', $mascotas->pluck('id'))
            ->whereIn('estado', [Cita::PENDIENTE, Cita::CONFIRMADA])
            ->where('inicio', '>=', now())
            ->orderBy('inicio')
            ->get();

        // Recordatorios de vacunas y desparasitaciones de sus mascotas (RF-18)
        $recordatorios = Vacuna::recordatorios()
            ->with('mascota')
            ->whereIn('mascota_id', $mascotas->pluck('id'))
            ->get();

        return view('panel.dueno', compact('mascotas', 'proximasCitas', 'recordatorios'));
    }
}
