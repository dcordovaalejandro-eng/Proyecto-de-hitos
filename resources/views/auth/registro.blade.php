@extends('layouts.app')

@section('titulo', 'Crear cuenta')

@section('contenido')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-1 text-center">Crear cuenta de dueño de mascota</h1>
                <p class="text-muted text-center mb-4">
                    Si la clínica ya registró sus datos, use el mismo DNI y verá sus mascotas al entrar.
                </p>

                <form method="POST" action="{{ route('registro') }}" novalidate>
                    @csrf

                    {{-- Datos personales (ficha de propietario) --}}
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="dni" class="form-label">DNI</label>
                            <input type="text" id="dni" name="dni" maxlength="8" value="{{ old('dni') }}"
                                   class="form-control @error('dni') is-invalid @enderror" autofocus>
                            @error('dni') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="nombres" class="form-label">Nombres</label>
                            <input type="text" id="nombres" name="nombres" value="{{ old('nombres') }}"
                                   class="form-control @error('nombres') is-invalid @enderror">
                            @error('nombres') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="apellidos" class="form-label">Apellidos</label>
                            <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos') }}"
                                   class="form-control @error('apellidos') is-invalid @enderror">
                            @error('apellidos') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <input type="text" id="telefono" name="telefono" value="{{ old('telefono') }}"
                                   class="form-control @error('telefono') is-invalid @enderror">
                            @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8 mb-3">
                            <label for="direccion" class="form-label">Dirección <span class="text-muted">(opcional)</span></label>
                            <input type="text" id="direccion" name="direccion" value="{{ old('direccion') }}"
                                   class="form-control @error('direccion') is-invalid @enderror">
                            @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    {{-- Datos de acceso (cuenta de usuario) --}}
                    <div class="mb-3">
                        <label for="email" class="form-label">Correo</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input type="password" id="password" name="password"
                                   class="form-control @error('password') is-invalid @enderror">
                            @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Mínimo 8 caracteres.</div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">Repetir contraseña</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
                        </div>
                    </div>

                    <button class="btn btn-success w-100">Crear cuenta</button>
                </form>

                <p class="text-center mt-3 mb-0">
                    ¿Ya tiene cuenta? <a href="{{ route('login') }}">Iniciar sesión</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
