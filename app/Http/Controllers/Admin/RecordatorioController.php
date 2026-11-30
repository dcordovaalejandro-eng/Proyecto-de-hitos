<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Vacuna;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Lista de recordatorios próximos y vencidos de todos los pacientes (RF-19),
 * para que la recepción llame a los dueños.
 */
class RecordatorioController extends Controller
{
    public function index(Request $request): View
    {
        $estado = $request->query('estado');

        $recordatorios = Vacuna::recordatorios()
            ->with('mascota.propietario')
            // Filtro opcional: solo vencidos (fecha pasada) o solo próximos (desde hoy)
            ->when($estado === Vacuna::VENCIDO, fn ($q) => $q->whereDate('proxima_dosis', '<', today()))
            ->when($estado === Vacuna::PROXIMO, fn ($q) => $q->whereDate('proxima_dosis', '>=', today()))
            ->paginate(10)
            ->withQueryString();

        return view('admin.recordatorios.index', compact('recordatorios', 'estado'));
    }
}
