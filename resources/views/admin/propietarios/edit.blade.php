@extends('layouts.app')

@section('titulo', 'Editar propietario')

@section('contenido')
<h1 class="h3 mb-3">Editar propietario: {{ $propietario->nombreCompleto() }}</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('propietarios.update', $propietario) }}" novalidate>
            @method('PUT')
            @include('admin.propietarios._formulario')
        </form>
    </div>
</div>
@endsection
