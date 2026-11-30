<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Reglas de validación del registro público de un dueño de mascota (RF-02).
 */
class RegistroRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // formulario público
    }

    public function rules(): array
    {
        return [
            // El DNI puede existir si la recepción ya registró al propietario sin cuenta;
            // solo se rechaza si ese DNI ya tiene una cuenta.
            'dni' => ['required', 'digits:8', Rule::unique('propietarios', 'dni')->whereNotNull('user_id')],
            'nombres' => ['required', 'string', 'max:100'],
            'apellidos' => ['required', 'string', 'max:100'],
            'telefono' => ['required', 'regex:/^[0-9]{6,15}$/'],
            'direccion' => ['nullable', 'string', 'max:200'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'dni.unique' => 'Ya existe una cuenta registrada con ese DNI.',
            'telefono.regex' => 'El teléfono debe tener solo números (entre 6 y 15 dígitos).',
        ];
    }
}
