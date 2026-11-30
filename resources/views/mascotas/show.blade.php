@extends('layouts.app')

@section('titulo', $mascota->nombre)

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">{{ $mascota->nombre }}</h1>
    <a href="{{ route('mis-mascotas.index') }}" class="btn btn-secondary">Volver</a>
</div>

{{-- Datos de la mascota --}}
<div class="card shadow-sm">
    <div class="card-body">
        <dl class="row mb-0">
            <dt class="col-sm-3">Especie</dt>
            <dd class="col-sm-9">{{ $mascota->nombreEspecie() }}</dd>

            <dt class="col-sm-3">Raza</dt>
            <dd class="col-sm-9">{{ $mascota->raza ?: '—' }}</dd>

            <dt class="col-sm-3">Sexo</dt>
            <dd class="col-sm-9">{{ $mascota->nombreSexo() }}</dd>

            <dt class="col-sm-3">Fecha de nacimiento</dt>
            <dd class="col-sm-9">
                {{ $mascota->fecha_nacimiento?->format('d/m/Y') ?? '—' }}
                ({{ $mascota->edad() }})
            </dd>

            <dt class="col-sm-3">Peso</dt>
            <dd class="col-sm-9">{{ $mascota->peso ? $mascota->peso.' kg' : '—' }}</dd>

            <dt class="col-sm-3">Color</dt>
            <dd class="col-sm-9">{{ $mascota->color ?: '—' }}</dd>
        </dl>
    </div>
</div>

{{-- Vacunas y desparasitaciones con su estado (RN-09) --}}
<h2 class="h5 mt-4 mb-3">Vacunas y desparasitaciones</h2>
@include('historial._vacunas')

{{-- Historial clínico y recetas (RF-11) --}}
<h2 class="h5 mt-4 mb-3">Historial clínico</h2>
@include('historial._consultas', ['consultas' => $mascota->consultas, 'esVeterinario' => false])
@endsection
