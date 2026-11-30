<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Reglas de validación del registro de una consulta (RF-07).
 */
class ConsultaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // el acceso ya lo controla el middleware "rol:veterinario"
    }

    public function rules(): array
    {
        return [
            'motivo' => ['required', 'string', 'max:200'],
            'peso' => ['nullable', 'numeric', 'min:0.01', 'max:999'],
            'diagnostico' => ['required', 'string', 'max:2000'],
            'observaciones' => ['nullable', 'string', 'max:2000'],
            // Cita de la agenda que se está atendiendo (opcional, RF-16)
            'cita_id' => ['nullable', 'integer'],
        ];
    }
}
