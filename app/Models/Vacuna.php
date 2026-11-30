<?php

namespace App\Models;

use Database\Factories\VacunaFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Vacuna o desparasitación aplicada a una mascota (RF-17).
 * También calcula los recordatorios según RN-09:
 *  - «próximo»: faltan 30 días o menos para la próxima dosis;
 *  - «vencido»: la fecha de la próxima dosis ya pasó;
 * en ambos casos, solo si no se registró una dosis posterior del mismo tipo y producto.
 */
#[Fillable(['mascota_id', 'veterinario_id', 'consulta_id', 'tipo', 'producto', 'fecha_aplicacion', 'proxima_dosis'])]
class Vacuna extends Model
{
    /** @use HasFactory<VacunaFactory> */
    use HasFactory;

    public const TIPO_VACUNA = 'vacuna';
    public const TIPO_DESPARASITACION = 'desparasitacion';

    public const TIPOS = [
        self::TIPO_VACUNA => 'Vacuna',
        self::TIPO_DESPARASITACION => 'Desparasitación',
    ];

    // Días de anticipación con que se avisa una dosis (RN-09)
    public const DIAS_AVISO = 30;

    public const PROXIMO = 'proximo';
    public const VENCIDO = 'vencido';

    protected function casts(): array
    {
        return [
            'fecha_aplicacion' => 'date',
            'proxima_dosis' => 'date',
        ];
    }

    /** Mascota a la que se aplicó. */
    public function mascota(): BelongsTo
    {
        return $this->belongsTo(Mascota::class);
    }

    /** Veterinario que la aplicó. */
    public function veterinario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'veterinario_id');
    }

    /** Consulta en la que se aplicó (opcional). */
    public function consulta(): BelongsTo
    {
        return $this->belongsTo(Consulta::class);
    }

    /**
     * Recordatorios pendientes (RN-09): última dosis de cada tipo y producto
     * cuya próxima dosis ya venció o vence dentro de los próximos 30 días.
     */
    public function scopeRecordatorios(Builder $consulta): void
    {
        $consulta->whereNotNull('proxima_dosis')
            ->whereDate('proxima_dosis', '<=', today()->addDays(self::DIAS_AVISO))
            // Se descarta si existe una dosis posterior del mismo tipo y producto para la misma mascota
            ->whereNotExists(function ($posterior) {
                $posterior->selectRaw('1')
                    ->from('vacunas as posterior')
                    ->whereColumn('posterior.mascota_id', 'vacunas.mascota_id')
                    ->whereColumn('posterior.tipo', 'vacunas.tipo')
                    ->whereColumn('posterior.producto', 'vacunas.producto')
                    ->whereColumn('posterior.fecha_aplicacion', '>', 'vacunas.fecha_aplicacion');
            })
            ->orderBy('proxima_dosis');
    }

    /** Estado del recordatorio: «vencido» si la fecha ya pasó, si no «próximo». */
    public function estadoRecordatorio(): string
    {
        return $this->proxima_dosis->lessThan(today()) ? self::VENCIDO : self::PROXIMO;
    }

    /** Texto para mostrar, por ejemplo "Vence en 12 días" o "Venció hace 5 días". */
    public function textoRecordatorio(): string
    {
        $dias = (int) today()->diffInDays($this->proxima_dosis, false);

        return match (true) {
            $dias < 0 => 'Venció hace '.abs($dias).' día(s)',
            $dias === 0 => 'Vence hoy',
            default => "Vence en {$dias} día(s)",
        };
    }

    /** Nombre legible del tipo. */
    public function nombreTipo(): string
    {
        return self::TIPOS[$this->tipo] ?? $this->tipo;
    }
}
