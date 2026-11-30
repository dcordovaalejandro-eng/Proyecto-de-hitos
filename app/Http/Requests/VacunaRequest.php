<?php

namespace App\Http\Requests;

use App\Models\Vacuna;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * Validación del registro de una vacuna o desparasitación (RF-17).
 */
class VacunaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // el acceso ya lo controla el middleware "rol:veterinario"
    }

    public function rules(): array
    {
        // Se aplica desde el día de la consulta hasta hoy
        $fechaConsulta = $this->route('consulta')->fecha->toDateString();

        return [
            'tipo' => ['required', Rule::in(array_keys(Vacuna::TIPOS))],
            'producto' => ['required', 'string', 'max:100'],
            'fecha_aplicacion' => ['required', 'date', "after_or_equal:{$fechaConsulta}", 'before_or_equal:today'],
            'proxima_dosis' => ['nullable', 'date', 'after:fecha_aplicacion'],
        ];
    }

    public function messages(): array
    {
        return [
            'fecha_aplicacion.after_or_equal' => 'La fecha de aplicación no puede ser anterior a la consulta.',
            'fecha_aplicacion.before_or_equal' => 'La fecha de aplicación no puede ser futura.',
            'proxima_dosis.after' => 'La próxima dosis debe ser posterior a la fecha de aplicación.',
        ];
    }
}
