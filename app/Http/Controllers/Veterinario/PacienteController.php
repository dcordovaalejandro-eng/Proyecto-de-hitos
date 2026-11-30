<?php

namespace App\Http\Controllers\Veterinario;

use App\Http\Controllers\Controller;
use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * El veterinario busca pacientes y consulta su historial clínico (RF-08).
 */
class PacienteController extends Controller
{
    /** Lista las mascotas, con búsqueda por nombre de la mascota o por DNI/nombre del propietario. */
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar'));

        $mascotas = Mascota::with('propietario')
            ->when($buscar !== '', function ($consulta) use ($buscar) {
                $consulta->where(function ($q) use ($buscar) {
                    $q->where('nombre', 'like', "%{$buscar}%")
                      ->orWhereHas('propietario', fn ($p) => $p->buscar($buscar));
                });
            })
            ->orderBy('nombre')
            ->paginate(10)
            ->withQueryString();

        return view('veterinario.pacientes.index', compact('mascotas', 'buscar'));
    }

    /** Historial clínico completo de la mascota, ordenado por fecha (lo más reciente primero). */
    public function show(Mascota $mascota): View
    {
        $mascota->load([
            'propietario',
            'consultas.veterinario',
            'consultas.tratamientos',
            'consultas.recetas.medicamentos',
            'consultas.vacunas',
            'vacunas',
            'recordatorios',
        ]);

        return view('veterinario.pacientes.show', compact('mascota'));
    }
}
