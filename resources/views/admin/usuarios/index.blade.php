@extends('layouts.app')

@section('titulo', 'Personal')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Personal de la clínica</h1>
    <a href="{{ route('usuarios.create') }}" class="btn btn-success">+ Nuevo usuario</a>
</div>

{{-- Búsqueda por nombre o correo --}}
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="buscar" value="{{ $buscar }}" class="form-control" placeholder="Buscar por nombre o correo">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-success">Buscar</button>
    </div>
</form>

<div class="card shadow-sm table-responsive">
    <table class="table table-hover mb-0 align-middle">
        <thead class="table-light">
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Rol</th>
                <th>Estado</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>{{ $usuario->nombreRol() }}</td>
                    <td>
                        <span class="badge {{ $usuario->activo ? 'bg-success' : 'bg-secondary' }}">
                            {{ $usuario->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                    </td>
                    <td class="text-end">
                        <a href="{{ route('usuarios.edit', $usuario) }}" class="btn btn-sm btn-outline-primary">Editar</a>
                        <form method="POST" action="{{ route('usuarios.estado', $usuario) }}" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-sm btn-outline-{{ $usuario->activo ? 'danger' : 'success' }}">
                                {{ $usuario->activo ? 'Desactivar' : 'Activar' }}
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">No se encontraron usuarios.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $usuarios->links() }}</div>
@endsection
