<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Un medicamento dentro de una receta, con su dosis, frecuencia y duración.
 */
#[Fillable(['receta_id', 'medicamento', 'dosis', 'frecuencia', 'duracion'])]
class RecetaMedicamento extends Model
{
    // La tabla no tiene columnas created_at / updated_at
    public $timestamps = false;

    /** Receta a la que pertenece. */
    public function receta(): BelongsTo
    {
        return $this->belongsTo(Receta::class);
    }
}
