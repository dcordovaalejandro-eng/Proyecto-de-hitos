@extends('layouts.app')

@section('titulo', 'Mis mascotas')

@section('contenido')
<h1 class="h3 mb-4">Mis mascotas</h1>

@include('mascotas._tarjetas')
@endsection
