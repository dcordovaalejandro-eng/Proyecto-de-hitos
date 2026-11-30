{{-- Plantilla base: barra de navegación según el rol, mensajes y contenido de cada página --}}
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Inicio') · {{ config('app.name') }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark bg-success mb-4">
    <div class="container">
        <a class="navbar-brand" href="{{ route('panel') }}">🐾 {{ config('app.name') }}</a>

        @auth
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="menu">
                {{-- Opciones del menú según el rol del usuario --}}
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('panel') }}">Inicio</a></li>

                    @if (auth()->user()->tieneRol('admin'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('citas.index') }}">Agenda</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('propietarios.index') }}">Propietarios</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('recordatorios.index') }}">Recordatorios</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('usuarios.index') }}">Personal</a></li>
                    @endif

                    @if (auth()->user()->tieneRol('veterinario'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('agenda.index') }}">Mi agenda</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('pacientes.index') }}">Pacientes</a></li>
                    @endif

                    @if (auth()->user()->tieneRol('dueno'))
                        <li class="nav-item"><a class="nav-link" href="{{ route('mis-mascotas.index') }}">Mis mascotas</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('mis-citas.index') }}">Mis citas</a></li>
                    @endif
                </ul>

                <span class="navbar-text text-white me-3">
                    {{ auth()->user()->name }} ({{ auth()->user()->nombreRol() }})
                </span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-outline-light btn-sm">Cerrar sesión</button>
                </form>
            </div>
        @endauth
    </div>
</nav>

<main class="container">
    {{-- Mensajes de éxito y de error enviados por los controladores --}}
    @if (session('exito'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('exito') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('contenido')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
