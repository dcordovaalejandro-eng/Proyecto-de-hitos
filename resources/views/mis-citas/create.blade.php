@extends('layouts.app')

@section('titulo', 'Solicitar turno')

@section('contenido')
<h1 class="h3 mb-1">Solicitar turno</h1>
<p class="text-muted mb-3">Su solicitud quedará pendiente hasta que la clínica la confirme.</p>

@if ($mascotas->isEmpty())
    <div class="alert alert-info">Aún no tiene mascotas registradas. Acérquese a la clínica para registrarlas.</div>
@else
    <div class="card shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('mis-citas.store') }}" novalidate>
                @include('citas._campos', ['tipos' => [\App\Models\Cita::TIPO_CONSULTA]])

                <button class="btn btn-success">Enviar solicitud</button>
                <a href="{{ route('mis-citas.index') }}" class="btn btn-secondary">Cancelar</a>
            </form>
        </div>
    </div>
@endif
@endsection
