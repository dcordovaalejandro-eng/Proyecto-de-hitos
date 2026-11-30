@extends('layouts.app')

@section('titulo', 'Propietario')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ $propietario->nombreCompleto() }}</h1>
    <div>
        <a href="{{ route('propietarios.edit', $propietario) }}" class="btn btn-outline-primary">Editar datos</a>
        <a href="{{ route('propietarios.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>

{{-- Datos del propietario --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3"><span class="text-muted">DNI:</span> {{ $propietario->dni }}</div>
            <div class="col-md-3"><span class="text-muted">Teléfono:</span> {{ $propietario->telefono }}</div>
            <div class="col-md-6"><span class="text-muted">Dirección:</span> {{ $propietario->direccion ?: '—' }}</div>
        </div>
        <div class="mt-2">
            <span class="text-muted">Cuenta en el sistema:</span>
            {{ $propietario->usuario?->email ?? 'Sin cuenta (puede crearla desde «Crear cuenta» con su DNI)' }}
        </div>
    </div>
</div>

{{-- Mascotas del propietario --}}
<div class="d-flex justify-content-between align-items-center mb-2">
    <h2 class="h5 mb-0">Mascotas</h2>
    <a href="{{ route('mascotas.create', $propietario) }}" class="btn btn-success btn-sm">+ Agregar mascota</a>
</div>

<div class="card shadow-sm table-responsive">
    <table class="table table-hover mb-0 align-middle">
        <thead class="table-light">
            <tr>
                <th>Nombre</th>
                <th>Especie</th>
                <th>Raza</th>
                <th>Sexo</th>
                <th>Edad</th>
                <th>Peso</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($propietario->mascotas as $mascota)
                <tr>
                    <td>{{ $mascota->nombre }}</td>
                    <td>{{ $mascota->nombreEspecie() }}</td>
                    <td>{{ $mascota->raza ?: '—' }}</td>
                    <td>{{ $mascota->nombreSexo() }}</td>
                    <td>{{ $mascota->edad() }}</td>
                    <td>{{ $mascota->peso ? $mascota->peso.' kg' : '—' }}</td>
                    <td class="text-end">
                        <a href="{{ route('citas.create', ['mascota' => $mascota->id]) }}" class="btn btn-sm btn-outline-success">Agendar cita</a>
                        <a href="{{ route('mascotas.edit', $mascota) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Este propietario aún no tiene mascotas registradas.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
