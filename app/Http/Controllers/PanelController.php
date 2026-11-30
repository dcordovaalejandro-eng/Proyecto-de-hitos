<?php

namespace App\Http\Controllers;

use App\Models\Consulta;
use App\Models\Mascota;
use App\Models\Propietario;
use App\Models\User;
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
            ]),
            User::ROL_VETERINARIO => view('panel.veterinario', [
                'ultimasConsultas' => Consulta::with('mascota')
                    ->where('veterinario_id', $usuario->id)
                    ->orderByDesc('fecha')
                    ->limit(5)
                    ->get(),
            ]),
            // El dueño ve solo sus mascotas (RN-10)
            default => view('panel.dueno', [
                'mascotas' => $usuario->propietario?->mascotas ?? collect(),
            ]),
        };
    }
}
