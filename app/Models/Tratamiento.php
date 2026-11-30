<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Tratamiento administrado a la mascota durante una consulta (RF-09).
 */
#[Fillable(['consulta_id', 'descripcion', 'dosis', 'fecha'])]
class Tratamiento extends Model
{
    protected function casts(): array
    {
        return ['fecha' => 'date'];
    }

    /** Consulta en la que se administró. */
    public function consulta(): BelongsTo
    {
        return $this->belongsTo(Consulta::class);
    }
}
