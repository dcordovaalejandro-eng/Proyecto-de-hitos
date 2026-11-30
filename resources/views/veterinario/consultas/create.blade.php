@extends('layouts.app')

@section('titulo', 'Nueva consulta')

@section('contenido')
<h1 class="h3 mb-3">Nueva consulta: {{ $mascota->nombre }}</h1>

@include('veterinario.pacientes._ficha')

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('consultas.store', $mascota) }}" novalidate>
            @csrf

            {{-- Si se atiende una cita de la agenda, se envía su id (RF-16) --}}
            @if ($cita)
                <input type="hidden" name="cita_id" value="{{ $cita->id }}">
                <div class="alert alert-info">
                    Atendiendo la cita de las {{ $cita->inicio->format('H:i') }} ({{ $cita->nombreTipo() }}).
                    Al registrar la consulta, la cita quedará como «atendida».
                </div>
            @endif

            <div class="row">
                <div class="col-md-9 mb-3">
                    <label for="motivo" class="form-label">Motivo de la consulta</label>
                    <input type="text" id="motivo" name="motivo" value="{{ old('motivo', $cita?->motivo) }}"
                           class="form-control @error('motivo') is-invalid @enderror" autofocus>
                    @error('motivo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-3 mb-3">
                    <label for="peso" class="form-label">Peso actual (kg)</label>
                    <input type="number" step="0.01" min="0" id="peso" name="peso" value="{{ old('peso') }}"
                           class="form-control @error('peso') is-invalid @enderror">
                    @error('peso') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="mb-3">
                <label for="diagnostico" class="form-label">Diagnóstico</label>
                <textarea id="diagnostico" name="diagnostico" rows="3"
                          class="form-control @error('diagnostico') is-invalid @enderror">{{ old('diagnostico') }}</textarea>
                @error('diagnostico') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label for="observaciones" class="form-label">Observaciones <span class="text-muted">(opcional)</span></label>
                <textarea id="observaciones" name="observaciones" rows="2"
                          class="form-control @error('observaciones') is-invalid @enderror">{{ old('observaciones') }}</textarea>
                @error('observaciones') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <p class="form-text">La consulta se registra con la fecha y hora actuales y a su nombre.</p>

            <button class="btn btn-success">Registrar consulta</button>
            <a href="{{ route('pacientes.show', $mascota) }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
