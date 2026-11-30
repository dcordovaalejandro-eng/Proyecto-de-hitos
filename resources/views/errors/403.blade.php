{{-- Página que se muestra cuando un usuario intenta entrar donde no tiene permiso --}}
@extends('layouts.app')

@section('titulo', 'Acceso denegado')

@section('contenido')
<div class="text-center py-5">
    <h1 class="display-4">403</h1>
    <p class="lead">{{ $exception->getMessage() ?: 'No tiene permiso para acceder a esta página.' }}</p>
    <a href="{{ route('panel') }}" class="btn btn-success">Volver al inicio</a>
</div>
@endsection
