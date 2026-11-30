@extends('layouts.app')

@section('titulo', 'Consulta')

@section('contenido')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 mb-0">Consulta de {{ $consulta->mascota->nombre }}</h1>
    <a href="{{ route('pacientes.show', $consulta->mascota) }}" class="btn btn-secondary">Volver al historial</a>
</div>

{{-- Datos de la consulta --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row mb-2">
            <div class="col-md-4"><span class="text-muted">Fecha:</span> {{ $consulta->fecha->format('d/m/Y H:i') }}</div>
            <div class="col-md-4"><span class="text-muted">Veterinario:</span> {{ $consulta->veterinario->name }}</div>
            <div class="col-md-4"><span class="text-muted">Peso:</span> {{ $consulta->peso ? $consulta->peso.' kg' : '—' }}</div>
        </div>
        <p class="mb-1"><span class="text-muted">Motivo:</span> {{ $consulta->motivo }}</p>
        <p class="mb-1"><span class="text-muted">Diagnóstico:</span> {{ $consulta->diagnostico }}</p>
        <p class="mb-0"><span class="text-muted">Observaciones:</span> {{ $consulta->observaciones ?: '—' }}</p>
    </div>
</div>

<div class="row g-4">
    {{-- Tratamientos (RF-09) --}}
    <div class="col-lg-7">
        <h2 class="h5">Tratamientos administrados</h2>
        <div class="card shadow-sm table-responsive mb-3">
            <table class="table mb-0 align-middle">
                <thead class="table-light">
                    <tr><th>Fecha</th><th>Descripción</th><th>Dosis</th></tr>
                </thead>
                <tbody>
                    @forelse ($consulta->tratamientos as $tratamiento)
                        <tr>
                            <td>{{ $tratamiento->fecha->format('d/m/Y') }}</td>
                            <td>{{ $tratamiento->descripcion }}</td>
                            <td>{{ $tratamiento->dosis ?: '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="text-center text-muted py-3">Sin tratamientos registrados.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="h6">Agregar tratamiento</h3>
                <form method="POST" action="{{ route('tratamientos.store', $consulta) }}" novalidate>
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <input type="text" id="descripcion" name="descripcion" value="{{ old('descripcion') }}"
                                   class="form-control @error('descripcion') is-invalid @enderror">
                            @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label for="dosis" class="form-label">Dosis</label>
                            <input type="text" id="dosis" name="dosis" value="{{ old('dosis') }}"
                                   class="form-control @error('dosis') is-invalid @enderror">
                            @error('dosis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-3">
                            <label for="fecha" class="form-label">Fecha</label>
                            <input type="date" id="fecha" name="fecha" value="{{ old('fecha', now()->toDateString()) }}"
                                   class="form-control @error('fecha') is-invalid @enderror">
                            @error('fecha') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <button class="btn btn-success btn-sm mt-3">Agregar tratamiento</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Vacunas y desparasitaciones (RF-17); order-lg-last la muestra debajo de tratamientos y recetas --}}
    <div class="col-lg-7 order-lg-last">
        <h2 class="h5">Vacunas y desparasitaciones</h2>
        <div class="card shadow-sm table-responsive mb-3">
            <table class="table mb-0 align-middle">
                <thead class="table-light">
                    <tr><th>Tipo</th><th>Producto</th><th>Aplicación</th><th>Próxima dosis</th></tr>
                </thead>
                <tbody>
                    @forelse ($consulta->vacunas as $vacuna)
                        <tr>
                            <td>{{ $vacuna->nombreTipo() }}</td>
                            <td>{{ $vacuna->producto }}</td>
                            <td>{{ $vacuna->fecha_aplicacion->format('d/m/Y') }}</td>
                            <td>{{ $vacuna->proxima_dosis?->format('d/m/Y') ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-3">Sin vacunas ni desparasitaciones en esta consulta.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <h3 class="h6">Registrar vacuna o desparasitación</h3>
                <form method="POST" action="{{ route('vacunas.store', $consulta) }}" novalidate>
                    @csrf
                    <div class="row g-2">
                        <div class="col-md-4">
                            <label for="tipo" class="form-label">Tipo</label>
                            <select id="tipo" name="tipo" class="form-select @error('tipo') is-invalid @enderror">
                                @foreach (\App\Models\Vacuna::TIPOS as $valor => $texto)
                                    <option value="{{ $valor }}" @selected(old('tipo') === $valor)>{{ $texto }}</option>
                                @endforeach
                            </select>
                            @error('tipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-8">
                            <label for="producto" class="form-label">Producto</label>
                            <input type="text" id="producto" name="producto" value="{{ old('producto') }}"
                                   placeholder="Ej. Antirrábica, Séxtuple, Drontal Plus"
                                   class="form-control @error('producto') is-invalid @enderror">
                            @error('producto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="fecha_aplicacion" class="form-label">Fecha de aplicación</label>
                            <input type="date" id="fecha_aplicacion" name="fecha_aplicacion"
                                   value="{{ old('fecha_aplicacion', now()->toDateString()) }}"
                                   class="form-control @error('fecha_aplicacion') is-invalid @enderror">
                            @error('fecha_aplicacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="proxima_dosis" class="form-label">Próxima dosis <span class="text-muted">(opcional)</span></label>
                            <input type="date" id="proxima_dosis" name="proxima_dosis" value="{{ old('proxima_dosis') }}"
                                   class="form-control @error('proxima_dosis') is-invalid @enderror">
                            @error('proxima_dosis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <button class="btn btn-success btn-sm mt-3">Registrar</button>
                </form>
            </div>
        </div>
    </div>

    {{-- Recetas (RF-10) --}}
    <div class="col-lg-5">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="h5 mb-0">Recetas</h2>
            <a href="{{ route('recetas.create', $consulta) }}" class="btn btn-success btn-sm">+ Emitir receta</a>
        </div>
        <div class="list-group shadow-sm">
            @forelse ($consulta->recetas as $receta)
                <a href="{{ route('recetas.show', $receta) }}" class="list-group-item list-group-item-action">
                    Receta N.º {{ $receta->numero() }}
                    <span class="text-muted small">· {{ $receta->created_at->format('d/m/Y H:i') }}
                        · {{ $receta->medicamentos->pluck('medicamento')->join(', ') }}</span>
                </a>
            @empty
                <div class="list-group-item text-muted">Sin recetas emitidas.</div>
            @endforelse
        </div>
        <p class="form-text">Una receta emitida no se modifica; si hay un error, emita una nueva.</p>
    </div>
</div>
@endsection
