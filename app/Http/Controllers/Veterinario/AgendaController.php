<?php

namespace App\Http\Controllers\Veterinario;

use App\Http\Controllers\Controller;
use App\Models\Cita;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Agenda del veterinario filtrada por día (RF-15).
 */
class AgendaController extends Controller
{
    public function index(Request $request): View
    {
        // Día elegido; si no se elige o no es válido, hoy
        try {
            $dia = Carbon::createFromFormat('Y-m-d', (string) $request->query('fecha'))->startOfDay();
        } catch (\Throwable) {
            $dia = today();
        }

        // Solo sus citas confirmadas y atendidas de ese día
        $citas = Cita::with('mascota.propietario', 'consulta')
            ->where('veterinario_id', $request->user()->id)
            ->whereIn('estado', [Cita::CONFIRMADA, Cita::ATENDIDA])
            ->whereDate('inicio', $dia)
            ->orderBy('inicio')
            ->get();

        return view('veterinario.agenda', compact('citas', 'dia'));
    }
}
