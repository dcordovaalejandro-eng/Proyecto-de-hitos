{{--
    Tabla de vacunas y desparasitaciones de una mascota, con el estado de cada próxima dosis.
    La usan el veterinario y el dueño. Recibe $mascota (con "vacunas" y "recordatorios" cargados).
--}}
<div class="card shadow-sm table-responsive mb-4">
    <table class="table mb-0 align-middle">
        <thead class="table-light">
            <tr>
                <th>Aplicación</th>
                <th>Tipo</th>
                <th>Producto</th>
                <th>Próxima dosis</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mascota->vacunas as $vacuna)
                <tr>
                    <td>{{ $vacuna->fecha_aplicacion->format('d/m/Y') }}</td>
                    <td>{{ $vacuna->nombreTipo() }}</td>
                    <td>{{ $vacuna->producto }}</td>
                    <td>{{ $vacuna->proxima_dosis?->format('d/m/Y') ?? '—' }}</td>
                    <td>
                        {{-- Solo la última dosis de cada producto puede generar un recordatorio (RN-09) --}}
                        @if ($mascota->recordatorios->contains('id', $vacuna->id))
                            @include('recordatorios._estado', ['vacuna' => $vacuna])
                        @elseif ($vacuna->proxima_dosis)
                            <span class="text-muted small">Al día</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-3">Sin vacunas ni desparasitaciones registradas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
