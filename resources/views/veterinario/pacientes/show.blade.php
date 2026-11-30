@extends('layouts.app')

@section('titulo', 'Historial de '.$mascota->nombre)

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Historial clínico: {{ $mascota->nombre }}</h1>
    <div>
        <a href="{{ route('consultas.create', $mascota) }}" class="btn btn-success">+ Nueva consulta</a>
        <a href="{{ route('pacientes.index') }}" class="btn btn-secondary">Volver</a>
    </div>
</div>

@include('veterinario.pacientes._ficha')

<h2 class="h5 mb-3">Vacunas y desparasitaciones</h2>
@include('historial._vacunas')

<h2 class="h5 mb-3">Consultas</h2>
@include('historial._consultas', ['consultas' => $mascota->consultas, 'esVeterinario' => true])
@endsection
