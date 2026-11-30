<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Reglas de validación del formulario de personal (crear y editar).
 */
class UsuarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // el acceso ya lo controla el middleware "rol:admin"
    }

    public function rules(): array
    {
        // Al editar, el usuario actual se excluye de la regla de correo único
        $usuario = $this->route('usuario');
        $esNuevo = $usuario === null;

        return [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($usuario)],
            'rol' => ['required', Rule::in(User::ROLES_PERSONAL)],
            // Contraseña obligatoria al crear; al editar, solo si se quiere cambiar
            'password' => [$esNuevo ? 'required' : 'nullable', 'string', 'min:8', 'confirmed'],
        ];
    }
}
