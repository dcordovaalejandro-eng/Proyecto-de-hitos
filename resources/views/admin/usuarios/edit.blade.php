@extends('layouts.app')

@section('titulo', 'Editar usuario')

@section('contenido')
<h1 class="h3 mb-3">Editar usuario: {{ $usuario->name }}</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('usuarios.update', $usuario) }}" novalidate>
            @method('PUT')
            @include('admin.usuarios._formulario')
        </form>
    </div>
</div>
@endsection
