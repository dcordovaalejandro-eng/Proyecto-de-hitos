<?php

namespace App\Models;

use Database\Factories\PropietarioFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Propietario (dueño) de una o varias mascotas.
 * Puede estar ligado a una cuenta de usuario con rol "dueno".
 */
#[Fillable(['user_id', 'dni', 'nombres', 'apellidos', 'telefono', 'direccion'])]
class Propietario extends Model
{
    /** @use HasFactory<PropietarioFactory> */
    use HasFactory;

    /** Cuenta de usuario del propietario (puede no tener). */
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /** Mascotas del propietario, ordenadas por nombre. */
    public function mascotas(): HasMany
    {
        return $this->hasMany(Mascota::class)->orderBy('nombre');
    }

    /** Nombre completo, por ejemplo "María López Díaz". */
    public function nombreCompleto(): string
    {
        return "{$this->nombres} {$this->apellidos}";
    }

    /** Filtra por DNI o por nombres/apellidos (búsqueda de RF-04). */
    public function scopeBuscar(Builder $consulta, string $texto): void
    {
        $consulta->where(function ($q) use ($texto) {
            $q->where('dni', 'like', "{$texto}%")
              ->orWhere('nombres', 'like', "%{$texto}%")
              ->orWhere('apellidos', 'like', "%{$texto}%");
        });
    }
}
