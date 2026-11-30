@extends('layouts.app')

@section('titulo', 'Panel')

@section('contenido')
<h1 class="h3 mb-4">Panel de administración</h1>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted">Personal registrado</div>
                <div class="display-6">{{ $totalPersonal }}</div>
                <a href="{{ route('usuarios.index') }}" class="stretched-link">Gestionar personal</a>
            </div>
        </div>
    </div>
</div>
@endsection
