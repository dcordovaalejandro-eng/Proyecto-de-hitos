{{-- Etiqueta del recordatorio: roja si está vencido, amarilla si está próximo. Recibe $vacuna. --}}
@if ($vacuna->estadoRecordatorio() === \App\Models\Vacuna::VENCIDO)
    <span class="badge bg-danger">Vencido</span>
@else
    <span class="badge bg-warning text-dark">Próximo</span>
@endif
<span class="small text-muted">{{ $vacuna->textoRecordatorio() }}</span>
