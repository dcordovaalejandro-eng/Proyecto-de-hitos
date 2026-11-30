@extends('layouts.app')

@section('titulo', 'Panel')

@section('contenido')
{{-- Recordatorios de vacunas y desparasitaciones (RF-18) --}}
@if ($recordatorios->isNotEmpty())
    <div class="card border-warning shadow-sm mb-4">
        <div class="card-header bg-warning-subtle"><strong>Recordatorios de vacunación y desparasitación</strong></div>
        <ul class="list-group list-group-flush">
            @foreach ($recordatorios as $vacuna)
                <li class="list-group-item d-flex justify-content-between align-items-center">
                    <span>
                        <strong>{{ $vacuna->mascota->nombre }}</strong>: {{ $vacuna->nombreTipo() }} {{ $vacuna->producto }}
                        — próxima dosis {{ $vacuna->proxima_dosis->format('d/m/Y') }}
                    </span>
                    <span>@include('recordatorios._estado')</span>
                </li>
            @endforeach
        </ul>
        <div class="card-body py-2">
            <a href="{{ route('mis-citas.create') }}" class="btn btn-sm btn-success">Solicitar turno</a>
        </div>
    </div>
@endif

<h1 class="h3 mb-4">Mis mascotas</h1>

@include('mascotas._tarjetas')

{{-- Próximas citas --}}
<div class="d-flex justify-content-between align-items-center mt-4 mb-2">
    <h2 class="h5 mb-0">Próximas citas</h2>
    <a href="{{ route('mis-citas.create') }}" class="btn btn-success btn-sm">+ Solicitar turno</a>
</div>
@forelse ($proximasCitas as $cita)
    <div class="card shadow-sm mb-2">
        <div class="card-body py-2 d-flex justify-content-between align-items-center">
            <div>
                <strong>{{ $cita->inicio->format('d/m/Y H:i') }}</strong> · {{ $cita->mascota->nombre }}
                · {{ $cita->nombreTipo() }} con {{ $cita->veterinario->name }}
            </div>
            <span class="badge bg-{{ $cita->colorEstado() }}">{{ $cita->nombreEstado() }}</span>
        </div>
    </div>
@empty
    <p class="text-muted">No tiene citas próximas.</p>
@endforelse
@endsection
