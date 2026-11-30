<?php

namespace App\Http\Requests;

use App\Models\Cita;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Validación de una cita, tanto la que agenda el administrador (RF-12)
 * como la que solicita el dueño (RF-13).
 * Además de los campos, revisa el horario de atención (RN-03) y los cruces (RN-04).
 */
class CitaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // el acceso ya lo controla el middleware de rol
    }

    public function rules(): array
    {
        $usuario = $this->user();

        // El dueño solo puede elegir sus propias mascotas (RN-10) y solo pide consultas;
        // las cirugías las agenda la clínica.
        $mascotas = $usuario->tieneRol(User::ROL_DUENO)
            ? Rule::in($usuario->propietario?->mascotas->pluck('id')->all() ?? [])
            : Rule::exists('mascotas', 'id');
        $tipos = $usuario->tieneRol(User::ROL_DUENO) ? [Cita::TIPO_CONSULTA] : array_keys(Cita::TIPOS);

        return [
            'mascota_id' => ['required', 'integer', $mascotas],
            'veterinario_id' => ['required', 'integer',
                Rule::exists('users', 'id')->where('rol', User::ROL_VETERINARIO)->where('activo', true)],
            'tipo' => ['required', Rule::in($tipos)],
            'fecha' => ['required', 'date_format:Y-m-d'],
            'hora' => ['required', Rule::in(Cita::horasDisponibles())],
            'motivo' => ['required', 'string', 'max:200'],
        ];
    }

    public function messages(): array
    {
        return [
            'mascota_id.in' => 'Seleccione una de sus mascotas.',
            'veterinario_id.exists' => 'Seleccione un veterinario activo.',
            'hora.in' => 'Seleccione una hora de la lista.',
        ];
    }

    /** Reglas de la agenda que se revisan cuando los campos ya son válidos. */
    public function after(): array
    {
        return [
            function (Validator $validator) {
                if ($validator->errors()->isNotEmpty()) {
                    return;
                }

                $inicio = $this->inicio();
                $tipo = $this->input('tipo');

                // RN-03: fecha futura, lunes a sábado, de 08:00 a 20:00
                if ($error = Cita::errorDeHorario($inicio, $tipo)) {
                    $validator->errors()->add('hora', $error);

                    return;
                }

                // RN-04: el veterinario no puede tener dos citas que se superpongan
                $fin = Cita::calcularFin($inicio, $tipo);
                if (Cita::hayCruce((int) $this->input('veterinario_id'), $inicio, $fin)) {
                    $validator->errors()->add('hora', 'El veterinario ya tiene una cita en ese horario. Elija otra hora.');
                }
            },
        ];
    }

    /** Fecha y hora de inicio armadas con los campos "fecha" y "hora". */
    public function inicio(): Carbon
    {
        return Carbon::createFromFormat('Y-m-d H:i', $this->input('fecha').' '.$this->input('hora'))->startOfMinute();
    }

    /** Datos listos para guardar la cita (sin el estado, que lo pone el controlador). */
    public function datosCita(): array
    {
        $inicio = $this->inicio();

        return [
            'mascota_id' => $this->input('mascota_id'),
            'veterinario_id' => $this->input('veterinario_id'),
            'tipo' => $this->input('tipo'),
            'inicio' => $inicio,
            'fin' => Cita::calcularFin($inicio, $this->input('tipo')),
            'motivo' => $this->input('motivo'),
        ];
    }
}
