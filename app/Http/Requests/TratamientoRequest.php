<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Reglas de validación de un tratamiento administrado (RF-09).
 */
class TratamientoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // el acceso ya lo controla el middleware "rol:veterinario"
    }

    public function rules(): array
    {
        // El tratamiento se administra desde el día de la consulta hasta hoy
        $fechaConsulta = $this->route('consulta')->fecha->toDateString();

        return [
            'descripcion' => ['required', 'string', 'max:200'],
            'dosis' => ['nullable', 'string', 'max:100'],
            'fecha' => ['required', 'date', "after_or_equal:{$fechaConsulta}", 'before_or_equal:today'],
        ];
    }

    public function messages(): array
    {
        return [
            'fecha.after_or_equal' => 'La fecha no puede ser anterior a la consulta.',
            'fecha.before_or_equal' => 'La fecha no puede ser futura.',
        ];
    }
}
