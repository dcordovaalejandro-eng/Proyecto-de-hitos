<?php

namespace App\Http\Requests;

use App\Models\Mascota;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Reglas de validación del formulario de mascota (crear y editar).
 */
class MascotaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // el acceso ya lo controla el middleware "rol:admin"
    }

    public function rules(): array
    {
        return [
            'nombre' => ['required', 'string', 'max:60'],
            'especie' => ['required', Rule::in(array_keys(Mascota::ESPECIES))],
            'raza' => ['nullable', 'string', 'max:60'],
            'sexo' => ['required', Rule::in(array_keys(Mascota::SEXOS))],
            'fecha_nacimiento' => ['nullable', 'date', 'before_or_equal:today'],
            'peso' => ['nullable', 'numeric', 'min:0.01', 'max:999'],
            'color' => ['nullable', 'string', 'max:40'],
        ];
    }

    public function messages(): array
    {
        return [
            'fecha_nacimiento.before_or_equal' => 'La fecha de nacimiento no puede ser futura.',
        ];
    }
}
