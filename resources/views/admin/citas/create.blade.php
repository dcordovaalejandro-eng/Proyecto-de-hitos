@extends('layouts.app')

@section('titulo', 'Agendar cita')

@section('contenido')
<h1 class="h3 mb-3">Agendar cita</h1>

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('citas.store') }}" novalidate>
            @include('citas._campos', ['tipos' => array_keys(\App\Models\Cita::TIPOS)])

            <button class="btn btn-success">Agendar</button>
            <a href="{{ route('citas.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
