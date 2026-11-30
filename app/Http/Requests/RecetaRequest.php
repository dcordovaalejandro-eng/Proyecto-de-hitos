<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

/**
 * Reglas de validación de una receta digital (RF-10).
 * El formulario trae varias filas de medicamentos; las filas vacías se ignoran.
 */
class RecetaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // el acceso ya lo controla el middleware "rol:veterinario"
    }

    /** Antes de validar, quita las filas de medicamentos que se dejaron en blanco. */
    protected function prepareForValidation(): void
    {
        $filas = collect($this->input('medicamentos', []))
            ->filter(fn ($fila) => is_array($fila) && collect($fila)->filter(fn ($v) => trim((string) $v) !== '')->isNotEmpty())
            ->all(); // se conservan los números de fila para mostrar cada error en su fila

        $this->merge(['medicamentos' => $filas]);
    }

    public function rules(): array
    {
        return [
            'medicamentos' => ['required', 'array', 'min:1'],
            'medicamentos.*.medicamento' => ['required', 'string', 'max:100'],
            'medicamentos.*.dosis' => ['required', 'string', 'max:60'],
            'medicamentos.*.frecuencia' => ['required', 'string', 'max:60'],
            'medicamentos.*.duracion' => ['required', 'string', 'max:60'],
            'indicaciones' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'medicamentos.required' => 'Debe indicar al menos un medicamento.',
            'medicamentos.*.medicamento.required' => 'Indique el nombre del medicamento.',
            'medicamentos.*.dosis.required' => 'Indique la dosis.',
            'medicamentos.*.frecuencia.required' => 'Indique la frecuencia.',
            'medicamentos.*.duracion.required' => 'Indique la duración.',
        ];
    }
}
