<?php

namespace App\Models;

use Database\Factories\ConsultaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Consulta veterinaria de una mascota (RF-07). Es la base del historial clínico:
 * de ella dependen los tratamientos y las recetas.
 */
#[Fillable(['mascota_id', 'veterinario_id', 'cita_id', 'fecha', 'motivo', 'peso', 'diagnostico', 'observaciones'])]
class Consulta extends Model
{
    /** @use HasFactory<ConsultaFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
            'peso' => 'decimal:2',
        ];
    }

    /** Mascota atendida. */
    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class);
    }

    /** Veterinario que atendió la consulta. */
    public function veterinario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'veterinario_id');
    }

    /** Cita de la que viene la consulta, si la hubo (RF-16). */
    public function cita(): BelongsTo
    {
        return $this->belongsTo(Cita::class);
    }

    /** Tratamientos administrados, del más antiguo al más reciente. */
    public function tratamientos(): HasMany
    {
        return $this->hasMany(Tratamiento::class)->orderBy('fecha');
    }

    /** Vacunas y desparasitaciones aplicadas en la consulta (RF-17). */
    public function vacunas(): HasMany
    {
        return $this->hasMany(Vacuna::class)->orderBy('id');
    }

    /** Recetas emitidas en la consulta. */
    public function recetas(): HasMany
    {
        return $this->hasMany(Receta::class)->orderBy('created_at');
    }
}
