@extends('layouts.app')

@section('titulo', 'Panel')

@section('contenido')
<h1 class="h3 mb-4">Mis mascotas</h1>

@include('mascotas._tarjetas')

<p class="text-muted mt-4">Próximamente verá aquí sus citas y los recordatorios de vacunación.</p>
@endsection
