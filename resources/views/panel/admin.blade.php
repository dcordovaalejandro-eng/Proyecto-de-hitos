@extends('layouts.app')

@section('titulo', 'Panel')

@section('contenido')
<h1 class="h3 mb-4">Panel de administración</h1>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted">Citas de hoy</div>
                <div class="display-6">{{ $citasHoy }}</div>
                <a href="{{ route('citas.index', ['fecha' => today()->toDateString()]) }}" class="stretched-link">Ver agenda de hoy</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm {{ $solicitudesPendientes ? 'border-warning' : '' }}">
            <div class="card-body">
                <div class="text-muted">Solicitudes de turno pendientes</div>
                <div class="display-6">{{ $solicitudesPendientes }}</div>
                <a href="{{ route('citas.index', ['estado' => 'pendiente']) }}" class="stretched-link">Revisar solicitudes</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm {{ $totalRecordatorios ? 'border-danger' : '' }}">
            <div class="card-body">
                <div class="text-muted">Recordatorios de vacunación</div>
                <div class="display-6">{{ $totalRecordatorios }}</div>
                <a href="{{ route('recordatorios.index') }}" class="stretched-link">Ver recordatorios</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted">Propietarios</div>
                <div class="display-6">{{ $totalPropietarios }}</div>
                <a href="{{ route('propietarios.index') }}" class="stretched-link">Gestionar propietarios</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm">
            <div class="card-body">
                <div class="text-muted">Mascotas registradas</div>
                <div class="display-6">{{ $totalMascotas }}</div>
            </div>
        </div>
    </div>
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
