@extends('layouts.app')

@section('titulo', 'Receta N.º '.$receta->numero())

@section('contenido')
{{-- Estilos de impresión: al imprimir se ocultan el menú y los botones --}}
<style>
    @media print {
        nav, .no-imprimir, .alert { display: none !important; }
        body { background: #fff !important; }
        .card { border: none !important; box-shadow: none !important; }
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-3 no-imprimir">
    <h1 class="h3 mb-0">Receta digital</h1>
    <div>
        <button type="button" class="btn btn-success" onclick="window.print()">Imprimir</button>
        {{-- El veterinario vuelve a la consulta; el dueño, a los datos de su mascota --}}
        <a href="{{ auth()->user()->tieneRol('veterinario')
                    ? route('consultas.show', $receta->consulta)
                    : route('mis-mascotas.show', $receta->consulta->mascota) }}"
           class="btn btn-secondary">Volver</a>
    </div>
</div>

@php($consulta = $receta->consulta)

<div class="card shadow-sm">
    <div class="card-body p-4">
        {{-- Encabezado de la receta --}}
        <div class="d-flex justify-content-between border-bottom pb-3 mb-3">
            <div>
                <div class="h4 mb-0">🐾 {{ config('app.name') }}</div>
                <div class="text-muted">Receta médica veterinaria</div>
            </div>
            <div class="text-end">
                <div><strong>N.º {{ $receta->numero() }}</strong></div>
                <div>Fecha: {{ $receta->created_at->format('d/m/Y') }}</div>
            </div>
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <div><span class="text-muted">Paciente:</span> {{ $consulta->mascota->nombre }}
                    ({{ $consulta->mascota->nombreEspecie() }}, {{ $consulta->mascota->edad() }})</div>
                <div><span class="text-muted">Propietario:</span> {{ $consulta->mascota->propietario->nombreCompleto() }}
                    (DNI {{ $consulta->mascota->propietario->dni }})</div>
            </div>
            <div class="col-md-6">
                <div><span class="text-muted">Veterinario:</span> {{ $consulta->veterinario->name }}</div>
                <div><span class="text-muted">Diagnóstico:</span> {{ $consulta->diagnostico }}</div>
            </div>
        </div>

        {{-- Medicamentos --}}
        <div class="table-responsive">
        <table class="table table-bordered">
            <thead class="table-light">
                <tr><th>Medicamento</th><th>Dosis</th><th>Frecuencia</th><th>Duración</th></tr>
            </thead>
            <tbody>
                @foreach ($receta->medicamentos as $medicamento)
                    <tr>
                        <td>{{ $medicamento->medicamento }}</td>
                        <td>{{ $medicamento->dosis }}</td>
                        <td>{{ $medicamento->frecuencia }}</td>
                        <td>{{ $medicamento->duracion }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>

        @if ($receta->indicaciones)
            <p class="mb-0"><strong>Indicaciones:</strong> {{ $receta->indicaciones }}</p>
        @endif

        <div class="text-end mt-5">
            <div class="d-inline-block border-top pt-1 px-5">{{ $consulta->veterinario->name }}</div>
        </div>
    </div>
</div>
@endsection
