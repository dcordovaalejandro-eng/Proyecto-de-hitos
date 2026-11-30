@extends('layouts.app')

@section('titulo', 'Nuevo usuario')

@section('contenido')
<h1 class="h3 mb-3">Nuevo usuario del personal</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('usuarios.store') }}" novalidate>
            @include('admin.usuarios._formulario')
        </form>
    </div>
</div>
@endsection
