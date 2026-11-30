@extends('layouts.app')

@section('titulo', 'Panel')

@section('contenido')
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

<p class="text-muted mt-4">Próximamente verá aquí los recordatorios de vacunación.</p>
@endsection
