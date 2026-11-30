@extends('layouts.app')

@section('titulo', 'Nuevo propietario')

@section('contenido')
<h1 class="h3 mb-3">Nuevo propietario</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('propietarios.store') }}" novalidate>
            @include('admin.propietarios._formulario')
        </form>
    </div>
</div>
@endsection
