@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-4 text-center">Iniciar sesión</h1>

                <form method="POST" action="{{ route('login') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">Correo</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" autofocus>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" id="password" name="password"
                               class="form-control @error('password') is-invalid @enderror">
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" id="recordar" name="recordar" class="form-check-input">
                        <label for="recordar" class="form-check-label">Recordarme</label>
                    </div>

                    <button class="btn btn-success w-100">Entrar</button>
                </form>

                <p class="text-center mt-3 mb-0">
                    ¿Es dueño de una mascota y no tiene cuenta? <a href="{{ route('registro') }}">Crear cuenta</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
