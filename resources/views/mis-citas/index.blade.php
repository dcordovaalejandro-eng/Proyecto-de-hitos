@extends('layouts.app')

@section('titulo', 'Mis citas')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Mis citas</h1>
    <a href="{{ route('mis-citas.create') }}" class="btn btn-success">+ Solicitar turno</a>
</div>

<div class="card shadow-sm table-responsive">
    <table class="table table-hover mb-0 align-middle">
        <thead class="table-light">
            <tr>
                <th>Fecha y hora</th>
                <th>Mascota</th>
                <th>Tipo</th>
                <th>Veterinario</th>
                <th>Motivo</th>
                <th>Estado</th>
                <th class="text-end"></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($citas as $cita)
                <tr>
                    <td>{{ $cita->inicio->format('d/m/Y H:i') }}</td>
                    <td>{{ $cita->mascota->nombre }}</td>
                    <td>{{ $cita->nombreTipo() }}</td>
                    <td>{{ $cita->veterinario->name }}</td>
                    <td>{{ $cita->motivo }}</td>
                    <td><span class="badge bg-{{ $cita->colorEstado() }}">{{ $cita->nombreEstado() }}</span></td>
                    <td class="text-end">
                        {{-- RN-06: solo se muestra el botón si la cita se puede cancelar --}}
                        @if ($cita->puedeCancelarDueno())
                            <form method="POST" action="{{ route('mis-citas.cancelar', $cita) }}"
                                  onsubmit="return confirm('¿Cancelar esta cita?')">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-danger">Cancelar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No tiene citas registradas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $citas->links() }}</div>

<p class="form-text mt-3">
    Puede cancelar una cita pendiente en cualquier momento, y una confirmada hasta 24 horas antes.
</p>
@endsection
