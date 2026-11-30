@extends('layouts.app')

@section('titulo', 'Editar mascota')

@section('contenido')
<h1 class="h3 mb-1">Editar mascota: {{ $mascota->nombre }}</h1>
<p class="text-muted mb-3">Propietario: {{ $propietario->nombreCompleto() }} (DNI {{ $propietario->dni }})</p>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('mascotas.update', $mascota) }}" novalidate>
            @method('PUT')
            @include('admin.mascotas._formulario')
        </form>
    </div>
</div>
@endsection
