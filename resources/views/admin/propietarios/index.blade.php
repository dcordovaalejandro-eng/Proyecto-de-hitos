@extends('layouts.app')

@section('titulo', 'Propietarios')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Propietarios</h1>
    <a href="{{ route('propietarios.create') }}" class="btn btn-success">+ Nuevo propietario</a>
</div>

{{-- Búsqueda por DNI o nombre --}}
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="buscar" value="{{ $buscar }}" class="form-control" placeholder="Buscar por DNI, nombres o apellidos">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-success">Buscar</button>
    </div>
</form>

<div class="card shadow-sm table-responsive">
    <table class="table table-hover mb-0 align-middle">
        <thead class="table-light">
            <tr>
                <th>DNI</th>
                <th>Apellidos y nombres</th>
                <th>Teléfono</th>
                <th>Mascotas</th>
                <th>Cuenta</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($propietarios as $propietario)
                <tr>
                    <td>{{ $propietario->dni }}</td>
                    <td>{{ $propietario->apellidos }}, {{ $propietario->nombres }}</td>
                    <td>{{ $propietario->telefono }}</td>
                    <td>{{ $propietario->mascotas_count }}</td>
                    <td>
                        <span class="badge {{ $propietario->user_id ? 'bg-success' : 'bg-secondary' }}">
                            {{ $propietario->user_id ? 'Con cuenta' : 'Sin cuenta' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('propietarios.show', $propietario) }}" class="btn btn-sm btn-outline-success">Ver</a>
                        <a href="{{ route('propietarios.edit', $propietario) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No se encontraron propietarios.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $propietarios->links() }}</div>
@endsection
