@extends('layouts.app')

@section('titulo', 'Mi agenda')

@section('contenido')
<h1 class="h3 mb-3">Mi agenda</h1>

{{-- Cambiar de día: anterior, elegir fecha o siguiente --}}
<form method="GET" class="row g-2 align-items-center mb-3">
    <div class="col-auto">
        <a href="{{ route('agenda.index', ['fecha' => $dia->copy()->subDay()->toDateString()]) }}" class="btn btn-outline-secondary">&laquo; Anterior</a>
    </div>
    <div class="col-auto">
        <input type="date" name="fecha" value="{{ $dia->toDateString() }}" class="form-control" onchange="this.form.submit()">
    </div>
    <div class="col-auto">
        <a href="{{ route('agenda.index', ['fecha' => $dia->copy()->addDay()->toDateString()]) }}" class="btn btn-outline-secondary">Siguiente &raquo;</a>
    </div>
    <div class="col-auto">
        <a href="{{ route('agenda.index') }}" class="btn btn-outline-success">Hoy</a>
    </div>
</form>

<h2 class="h5 mb-3">{{ ucfirst($dia->translatedFormat('l d \d\e F \d\e Y')) }}</h2>

@include('veterinario._citas-del-dia')
@endsection
