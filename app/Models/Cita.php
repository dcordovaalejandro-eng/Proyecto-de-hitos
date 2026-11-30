<?php

namespace App\Models;

use Carbon\Carbon;
use Database\Factories\CitaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * Cita de una mascota con un veterinario (RF-12 a RF-16).
 * Aquí están las reglas de la agenda: horario de atención (RN-03),
 * duración y cruces (RN-04), estados (RN-05) y cancelación del dueño (RN-06).
 */
#[Fillable(['mascota_id', 'veterinario_id', 'tipo', 'inicio', 'fin', 'motivo', 'estado'])]
class Cita extends Model
{
    /** @use HasFactory<CitaFactory> */
    use HasFactory;

    // Tipos de cita y su duración en minutos (RN-04)
    public const TIPO_CONSULTA = 'consulta';
    public const TIPO_CIRUGIA = 'cirugia';

    public const TIPOS = [
        self::TIPO_CONSULTA => 'Consulta',
        self::TIPO_CIRUGIA => 'Cirugía',
    ];

    public const DURACION_MINUTOS = [
        self::TIPO_CONSULTA => 30,
        self::TIPO_CIRUGIA => 120,
    ];

    // Estados de la cita (RN-05)
    public const PENDIENTE = 'pendiente';
    public const CONFIRMADA = 'confirmada';
    public const ATENDIDA = 'atendida';
    public const RECHAZADA = 'rechazada';
    public const CANCELADA = 'cancelada';

    public const ESTADOS = [
        self::PENDIENTE => 'Pendiente',
        self::CONFIRMADA => 'Confirmada',
        self::ATENDIDA => 'Atendida',
        self::RECHAZADA => 'Rechazada',
        self::CANCELADA => 'Cancelada',
    ];

    // Horario de atención (RN-03): lunes a sábado de 08:00 a 20:00
    public const HORA_APERTURA = '08:00';
    public const HORA_CIERRE = '20:00';

    protected function casts(): array
    {
        return [
            'inicio' => 'datetime',
            'fin' => 'datetime',
        ];
    }

    /** Mascota de la cita. */
    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class);
    }

    /** Veterinario que atiende la cita. */
    public function veterinario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'veterinario_id');
    }

    /** Consulta registrada al atender la cita (RF-16). */
    public function consulta(): HasOne
    {
        return $this->hasOne(Consulta::class);
    }

    /** Citas que ocupan el horario del veterinario: pendientes y confirmadas. */
    public function scopeActivas(Builder $consulta): void
    {
        $consulta->whereIn('estado', [self::PENDIENTE, self::CONFIRMADA]);
    }

    /** Calcula la hora de fin según el tipo de cita (30 min o 2 horas). */
    public static function calcularFin(Carbon $inicio, string $tipo): Carbon
    {
        return $inicio->copy()->addMinutes(self::DURACION_MINUTOS[$tipo] ?? 30);
    }

    /** Horas que se pueden elegir al agendar: cada 30 minutos, de 08:00 a 19:30. */
    public static function horasDisponibles(): array
    {
        $horas = [];
        $hora = Carbon::createFromTimeString(self::HORA_APERTURA);
        $cierre = Carbon::createFromTimeString(self::HORA_CIERRE);

        while ($hora < $cierre) {
            $horas[] = $hora->format('H:i');
            $hora->addMinutes(30);
        }

        return $horas;
    }

    /**
     * RN-03: revisa que la cita sea futura, de lunes a sábado y que termine dentro del horario.
     * Devuelve el mensaje de error, o null si la fecha y hora son válidas.
     */
    public static function errorDeHorario(Carbon $inicio, string $tipo): ?string
    {
        if ($inicio->lessThanOrEqualTo(now())) {
            return 'La cita debe ser en una fecha y hora futuras.';
        }

        if ($inicio->isSunday()) {
            return 'La clínica atiende de lunes a sábado.';
        }

        $apertura = $inicio->copy()->setTimeFromTimeString(self::HORA_APERTURA);
        $cierre = $inicio->copy()->setTimeFromTimeString(self::HORA_CIERRE);
        if ($inicio->lessThan($apertura) || self::calcularFin($inicio, $tipo)->greaterThan($cierre)) {
            return 'La cita debe empezar y terminar entre las 08:00 y las 20:00.';
        }

        return null;
    }

    /**
     * RN-04: indica si el veterinario ya tiene otra cita (pendiente o confirmada) que se cruce
     * con el horario indicado. Dos citas se cruzan si una empieza antes de que la otra termine.
     */
    public static function hayCruce(int $veterinarioId, Carbon $inicio, Carbon $fin, ?int $ignorarId = null): bool
    {
        return self::activas()
            ->where('veterinario_id', $veterinarioId)
            ->where('inicio', '<', $fin)
            ->where('fin', '>', $inicio)
            ->when($ignorarId, fn ($q) => $q->where('id', '!=', $ignorarId))
            ->exists();
    }

    /**
     * RN-06: el dueño puede cancelar una cita pendiente,
     * o una confirmada si faltan al menos 24 horas.
     */
    public function puedeCancelarDueno(): bool
    {
        return match ($this->estado) {
            self::PENDIENTE => true,
            self::CONFIRMADA => now()->addHours(24)->lessThanOrEqualTo($this->inicio),
            default => false,
        };
    }

    /** Nombre legible del tipo. */
    public function nombreTipo(): string
    {
        return self::TIPOS[$this->tipo] ?? $this->tipo;
    }

    /** Nombre legible del estado. */
    public function nombreEstado(): string
    {
        return self::ESTADOS[$this->estado] ?? $this->estado;
    }

    /** Color de Bootstrap para mostrar el estado. */
    public function colorEstado(): string
    {
        return match ($this->estado) {
            self::PENDIENTE => 'warning',
            self::CONFIRMADA => 'primary',
            self::ATENDIDA => 'success',
            default => 'secondary',
        };
    }
}
