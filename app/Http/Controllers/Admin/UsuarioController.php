<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UsuarioRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Gestión de las cuentas del personal: administradores y veterinarios (RF-03).
 * Solo accede el administrador.
 */
class UsuarioController extends Controller
{
    /** Lista el personal, con búsqueda por nombre o correo. */
    public function index(Request $request): View
    {
        $buscar = trim((string) $request->query('buscar'));

        $usuarios = User::whereIn('rol', User::ROLES_PERSONAL)
            ->when($buscar !== '', function ($consulta) use ($buscar) {
                $consulta->where(function ($q) use ($buscar) {
                    $q->where('name', 'like', "%{$buscar}%")
                      ->orWhere('email', 'like', "%{$buscar}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.usuarios.index', compact('usuarios', 'buscar'));
    }

    /** Formulario para crear un usuario del personal. */
    public function create(): View
    {
        return view('admin.usuarios.create', ['usuario' => new User()]);
    }

    /** Guarda el nuevo usuario. La contraseña se cifra en el modelo. */
    public function store(UsuarioRequest $request): RedirectResponse
    {
        User::create($request->validated());

        return redirect()->route('usuarios.index')->with('exito', 'Usuario creado correctamente.');
    }

    /** Formulario para editar un usuario del personal. */
    public function edit(User $usuario): View
    {
        $this->asegurarQueEsPersonal($usuario);

        return view('admin.usuarios.edit', compact('usuario'));
    }

    /** Actualiza los datos; la contraseña solo cambia si se escribió una nueva. */
    public function update(UsuarioRequest $request, User $usuario): RedirectResponse
    {
        $this->asegurarQueEsPersonal($usuario);

        $datos = $request->validated();
        if (empty($datos['password'])) {
            unset($datos['password']);
        }

        // Un administrador no puede quitarse a sí mismo el rol de administrador
        if ($usuario->is($request->user()) && $datos['rol'] !== User::ROL_ADMIN) {
            return back()->withInput()->with('error', 'No puede quitarse su propio rol de administrador.');
        }

        $usuario->update($datos);

        return redirect()->route('usuarios.index')->with('exito', 'Usuario actualizado correctamente.');
    }

    /** Activa o desactiva la cuenta. Un usuario desactivado no puede iniciar sesión. */
    public function cambiarEstado(Request $request, User $usuario): RedirectResponse
    {
        $this->asegurarQueEsPersonal($usuario);

        if ($usuario->is($request->user())) {
            return back()->with('error', 'No puede desactivar su propia cuenta.');
        }

        $usuario->update(['activo' => ! $usuario->activo]);

        $estado = $usuario->activo ? 'activado' : 'desactivado';

        return back()->with('exito', "Usuario {$estado} correctamente.");
    }

    /** Evita que desde aquí se modifiquen cuentas de dueños de mascota. */
    private function asegurarQueEsPersonal(User $usuario): void
    {
        abort_unless($usuario->tieneRol(...User::ROLES_PERSONAL), 404);
    }
}
