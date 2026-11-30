<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PropietarioRequest;
use App\Models\Propietario;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Registro, edición, búsqueda y listado de propietarios (RF-04).
 * Solo accede el administrador.
 */
class PropietarioController extends Controller
{
    /** Lista los propietarios, con búsqueda por DNI o nombre. */
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar'));

        $propietarios = Propietario::withCount('mascotas')
            ->when($buscar !== '', fn ($consulta) => $consulta->buscar($buscar))
            ->orderBy('apellidos')
            ->orderBy('nombres')
            ->paginate(10)
            ->withQueryString();

        return view('admin.propietarios.index', compact('propietarios', 'buscar'));
    }

    /** Formulario para registrar un propietario. */
    public function create(): View
    {
        return view('admin.propietarios.create', ['propietario' => new Propietario()]);
    }

    /** Guarda el nuevo propietario y lleva a su ficha para agregar mascotas. */
    public function store(PropietarioRequest $request): RedirectResponse
    {
        $propietario = Propietario::create($request->validated());

        return redirect()->route('propietarios.show', $propietario)
            ->with('exito', 'Propietario registrado correctamente. Ahora puede agregar sus mascotas.');
    }

    /** Ficha del propietario con la lista de sus mascotas. */
    public function show(Propietario $propietario): View
    {
        $propietario->load('mascotas', 'usuario');

        return view('admin.propietarios.show', compact('propietario'));
    }

    /** Formulario para editar un propietario. */
    public function edit(Propietario $propietario): View
    {
        return view('admin.propietarios.edit', compact('propietario'));
    }

    /** Actualiza los datos del propietario. */
    public function update(PropietarioRequest $request, Propietario $propietario): RedirectResponse
    {
        $propietario->update($request->validated());

        return redirect()->route('propietarios.show', $propietario)
            ->with('exito', 'Propietario actualizado correctamente.');
    }
}
