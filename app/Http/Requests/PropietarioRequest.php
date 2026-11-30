<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Reglas de validación del formulario de propietario (crear y editar).
 */
class PropietarioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // el acceso ya lo controla el middleware "rol:admin"
    }

    public function rules(): array
    {
        // Al editar, el propietario actual se excluye de la regla de DNI único
        $propietario = $this->route('propietario');

        return [
            'dni' => ['required', 'digits:8', Rule::unique('propietarios', 'dni')->ignore($propietario)],
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'telefono' => ['required', 'regex:/^[0-9]{6,15}$/'],
            'direccion' => ['nullable', 'string', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'dni.unique' => 'Ya existe un propietario registrado con ese DNI.',
            'telefono.regex' => 'El teléfono debe tener solo números (entre 6 y 15 dígitos).',
        ];
    }
}
