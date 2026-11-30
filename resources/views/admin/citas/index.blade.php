@extends('layouts.app')

@section('titulo', 'Agenda')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Agenda de citas</h1>
    <a href="{{ route('citas.create') }}" class="btn btn-success">+ Agendar cita</a>
</div>

@if ($pendientes > 0)
    <div class="alert alert-warning">
        Hay {{ $pendientes }} solicitud(es) de turno pendientes.
        <a href="{{ route('citas.index', ['estado' => 'pendiente']) }}">Ver solicitudes</a>
    </div>
@endif

{{-- Filtros por día y por estado --}}
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-3">
        <input type="date" name="fecha" value="{{ $fecha }}" class="form-control">
    </div>
    <div class="col-md-3">
        <select name="estado" class="form-select">
            <option value="">Todos los estados</option>
            @foreach (\App\Models\Cita::ESTADOS as $valor => $texto)
                <option value="{{ $valor }}" @selected($estado === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-success">Filtrar</button>
        <a href="{{ route('citas.index') }}" class="btn btn-outline-secondary">Quitar filtros</a>
    </div>
</form>
@unless ($fecha)
    <p class="text-muted small">Se muestran las citas desde hoy. Elija un día para ver también días pasados.</p>
@endunless

<div class="card shadow-sm table-responsive">
    <table class="table table-hover mb-0 align-middle">
        <thead class="table-light">
            <tr>
                <th>Fecha y hora</th>
                <th>Tipo</th>
                <th>Mascota / propietario</th>
                <th>Veterinario</th>
                <th>Motivo</th>
                <th>Estado</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($citas as $cita)
                <tr>
                    <td>{{ $cita->inicio->format('d/m/Y') }}<br>
                        <span class="text-muted small">{{ $cita->inicio->format('H:i') }} – {{ $cita->fin->format('H:i') }}</span></td>
                    <td>{{ $cita->nombreTipo() }}</td>
                    <td>{{ $cita->mascota->nombre }}<br>
                        <span class="text-muted small">{{ $cita->mascota->propietario->nombreCompleto() }}</span></td>
                    <td>{{ $cita->veterinario->name }}</td>
                    <td>{{ $cita->motivo }}</td>
                    <td><span class="badge bg-{{ $cita->colorEstado() }}">{{ $cita->nombreEstado() }}</span></td>
                    <td class="text-end text-nowrap">
                        {{-- Acciones según el estado (RF-14) --}}
                        @if ($cita->estado === \App\Models\Cita::PENDIENTE)
                            <form method="POST" action="{{ route('citas.confirmar', $cita) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-success">Confirmar</button>
                            </form>
                            <form method="POST" action="{{ route('citas.rechazar', $cita) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-danger">Rechazar</button>
                            </form>
                        @elseif ($cita->estado === \App\Models\Cita::CONFIRMADA)
                            <form method="POST" action="{{ route('citas.cancelar', $cita) }}" class="d-inline"
                                  onsubmit="return confirm('¿Cancelar esta cita?')">
                                @csrf @method('PATCH')
                                <button class="btn btn-sm btn-outline-danger">Cancelar</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No hay citas con esos filtros.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $citas->links() }}</div>
@endsection
