@extends('layouts.app')

@section('titulo', 'Nueva mascota')

@section('contenido')
<h1 class="h3 mb-1">Nueva mascota</h1>
<p class="text-muted mb-3">Propietario: {{ $propietario->nombreCompleto() }} (DNI {{ $propietario->dni }})</p>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('mascotas.store', $propietario) }}" novalidate>
            @include('admin.mascotas._formulario')
        </form>
    </div>
</div>
@endsection
