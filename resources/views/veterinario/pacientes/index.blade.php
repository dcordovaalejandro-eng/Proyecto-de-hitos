@extends('layouts.app')

@section('titulo', 'Pacientes')

@section('contenido')
<h1 class="h3 mb-3">Pacientes</h1>

{{-- Búsqueda por nombre de la mascota o por DNI/nombre del propietario --}}
<form method="GET" class="row g-2 mb-3">
    <div class="col-md-6">
        <input type="text" name="buscar" value="{{ $buscar }}" class="form-control"
               placeholder="Buscar por mascota, DNI o nombre del propietario">
    </div>
    <div class="col-auto">
        <button class="btn btn-outline-success">Buscar</button>
    </div>
</form>

<div class="card shadow-sm table-responsive">
    <table class="table table-hover mb-0 align-middle">
        <thead class="table-light">
            <tr>
                <th>Mascota</th>
                <th>Especie</th>
                <th>Edad</th>
                <th>Propietario</th>
                <th>DNI</th>
                <th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mascotas as $mascota)
                <tr>
                    <td>{{ $mascota->nombre }}</td>
                    <td>{{ $mascota->nombreEspecie() }}</td>
                    <td>{{ $mascota->edad() }}</td>
                    <td>{{ $mascota->propietario->nombreCompleto() }}</td>
                    <td>{{ $mascota->propietario->dni }}</td>
                    <td class="text-end">
                        <a href="{{ route('pacientes.show', $mascota) }}" class="btn btn-sm btn-outline-success">Historial</a>
                        <a href="{{ route('consultas.create', $mascota) }}" class="btn btn-sm btn-success">Nueva consulta</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">No se encontraron pacientes.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $mascotas->links() }}</div>
@endsection
