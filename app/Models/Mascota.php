<?php

namespace App\Models;

use Database\Factories\MascotaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Mascota (paciente) de la clínica. Pertenece a un único propietario (RN-01).
 */
#[Fillable(['propietario_id', 'nombre', 'especie', 'raza', 'sexo', 'fecha_nacimiento', 'peso', 'color'])]
class Mascota extends Model
{
    /** @use HasFactory<MascotaFactory> */
    use HasFactory;

    // Especies que atiende la clínica
    public const ESPECIES = [
        'perro' => 'Perro',
        'gato' => 'Gato',
        'ave' => 'Ave',
        'conejo' => 'Conejo',
        'roedor' => 'Roedor',
        'otro' => 'Otro',
    ];

    public const SEXOS = [
        'macho' => 'Macho',
        'hembra' => 'Hembra',
    ];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'peso' => 'decimal:2',
        ];
    }

    /** Propietario de la mascota. */
    public function propietario(): BelongsTo
    {
        return $this->belongsTo(Propietario::class);
    }

    /** Consultas de la mascota, de la más reciente a la más antigua (historial clínico). */
    public function consultas(): HasMany
    {
        return $this->hasMany(Consulta::class)->orderByDesc('fecha');
    }

    /** Vacunas y desparasitaciones, de la más reciente a la más antigua. */
    public function vacunas(): HasMany
    {
        return $this->hasMany(Vacuna::class)->orderByDesc('fecha_aplicacion');
    }

    /** Recordatorios de vacunas y desparasitaciones próximas o vencidas (RN-09). */
    public function recordatorios(): HasMany
    {
        return $this->hasMany(Vacuna::class)->recordatorios();
    }

    /** Citas de la mascota. */
    public function citas(): HasMany
    {
        return $this->hasMany(Cita::class);
    }

    /** Nombre legible de la especie, por ejemplo "Perro". */
    public function nombreEspecie(): string
    {
        return self::ESPECIES[$this->especie] ?? $this->especie;
    }

    /** Nombre legible del sexo. */
    public function nombreSexo(): string
    {
        return self::SEXOS[$this->sexo] ?? $this->sexo;
    }

    /** Edad calculada con la fecha de nacimiento, por ejemplo "3 años" o "5 meses". */
    public function edad(): string
    {
        if (! $this->fecha_nacimiento) {
            return 'Sin dato';
        }

        $anios = (int) $this->fecha_nacimiento->diffInYears(now());
        if ($anios >= 1) {
            return $anios === 1 ? '1 año' : "{$anios} años";
        }

        $meses = (int) $this->fecha_nacimiento->diffInMonths(now());

        return $meses === 1 ? '1 mes' : "{$meses} meses";
    }
}
