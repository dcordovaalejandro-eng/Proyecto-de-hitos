<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Receta digital emitida en una consulta (RF-10).
 * RN-08: una receta emitida no se modifica; si hay un error se emite una nueva.
 * Por eso no existen rutas ni métodos para editarla.
 */
#[Fillable(['consulta_id', 'indicaciones'])]
class Receta extends Model
{
    /** Consulta en la que se emitió. */
    public function consulta(): BelongsTo
    {
        return $this->belongsTo(Consulta::class);
    }

    /** Medicamentos indicados en la receta. */
    public function medicamentos(): HasMany
    {
        return $this->hasMany(RecetaMedicamento::class);
    }

    /** Número de receta con ceros a la izquierda, por ejemplo "000012". */
    public function numero(): string
    {
        return str_pad((string) $this->id, 6, '0', STR_PAD_LEFT);
    }
}
