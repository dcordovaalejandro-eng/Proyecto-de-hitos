@extends('layouts.app')

@section('titulo', 'Panel')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0">Panel del veterinario</h1>
    <a href="{{ route('pacientes.index') }}" class="btn btn-success">Buscar paciente</a>
</div>

{{-- Agenda de hoy (RF-15) --}}
<div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="h5 mb-0">Mi agenda de hoy</h2>
    <a href="{{ route('agenda.index') }}">Ver otros días</a>
</div>
<div class="mb-4">
    @include('veterinario._citas-del-dia')
</div>

{{-- Últimas consultas atendidas por el veterinario --}}
<h2 class="h5">Mis últimas consultas</h2>
<div class="card shadow-sm table-responsive">
    <table class="table table-hover mb-0 align-middle">
        <thead class="table-light">
            <tr><th>Fecha</th><th>Paciente</th><th>Motivo</th><th class="text-end"></th></tr>
        </thead>
        <tbody>
            @forelse ($ultimasConsultas as $consulta)
                <tr>
                    <td>{{ $consulta->fecha->format('d/m/Y H:i') }}</td>
                    <td>{{ $consulta->mascota->nombre }}</td>
                    <td>{{ $consulta->motivo }}</td>
                    <td class="text-end">
                        <a href="{{ route('consultas.show', $consulta) }}" class="btn btn-sm btn-outline-success">Abrir</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="text-center text-muted py-4">Aún no ha registrado consultas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
