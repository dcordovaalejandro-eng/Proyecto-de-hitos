{{-- Tabla con las citas de un día del veterinario. Recibe $citas. --}}
<div class="card shadow-sm table-responsive">
    <table class="table table-hover mb-0 align-middle">
        <thead class="table-light">
            <tr>
                <th>Hora</th>
                <th>Tipo</th>
                <th>Paciente</th>
                <th>Propietario</th>
                <th>Motivo</th>
                <th>Estado</th>
                <th class="text-end"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($citas as $cita)
                <tr>
                    <td>{{ $cita->inicio->format('H:i') }} – {{ $cita->fin->format('H:i') }}</td>
                    <td>{{ $cita->nombreTipo() }}</td>
                    <td>{{ $cita->mascota->nombre }} <span class="text-muted small">({{ $cita->mascota->nombreEspecie() }})</span></td>
                    <td>{{ $cita->mascota->propietario->nombreCompleto() }}</td>
                    <td>{{ $cita->motivo }}</td>
                    <td><span class="badge bg-{{ $cita->colorEstado() }}">{{ $cita->nombreEstado() }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('pacientes.show', $cita->mascota) }}" class="btn btn-sm btn-outline-success">Historial</a>
                        {{-- RF-16: al registrar la consulta, la cita pasa a "atendida" --}}
                        @if ($cita->estado === \App\Models\Cita::CONFIRMADA)
                            <a href="{{ route('consultas.create', ['mascota' => $cita->mascota, 'cita' => $cita->id]) }}"
                               class="btn btn-sm btn-success">Atender</a>
                        @elseif ($cita->consulta)
                            <a href="{{ route('consultas.show', $cita->consulta) }}" class="btn btn-sm btn-outline-primary">Ver consulta</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No tiene citas para este día.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
