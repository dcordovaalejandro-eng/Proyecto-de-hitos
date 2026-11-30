@extends('layouts.app')

@section('titulo', 'Emitir receta')

@section('contenido')
<h1 class="h3 mb-1">Emitir receta</h1>
<p class="text-muted mb-3">
    Paciente: {{ $consulta->mascota->nombre }} · Propietario: {{ $consulta->mascota->propietario->nombreCompleto() }}
    · Consulta del {{ $consulta->fecha->format('d/m/Y') }}
</p>

@error('medicamentos')
    <div class="alert alert-danger">{{ $message }}</div>
@enderror

<div class="card shadow-sm">
    <div class="card-body">
        <form method="POST" action="{{ route('recetas.store', $consulta) }}" novalidate>
            @csrf

            {{-- Filas de medicamentos: se llenan las necesarias y las vacías se ignoran --}}
            <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr><th>Medicamento</th><th>Dosis</th><th>Frecuencia</th><th>Duración</th></tr>
                </thead>
                <tbody>
                    @for ($i = 0; $i < 5; $i++)
                        <tr>
                            @foreach (['medicamento' => 'Ej. Amoxicilina 250 mg', 'dosis' => 'Ej. 1 tableta',
                                       'frecuencia' => 'Ej. cada 12 horas', 'duracion' => 'Ej. 7 días'] as $campo => $ejemplo)
                                <td>
                                    <input type="text" name="medicamentos[{{ $i }}][{{ $campo }}]"
                                           value="{{ old("medicamentos.$i.$campo") }}" placeholder="{{ $i === 0 ? $ejemplo : '' }}"
                                           class="form-control form-control-sm @error("medicamentos.$i.$campo") is-invalid @enderror">
                                    @error("medicamentos.$i.$campo") <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </td>
                            @endforeach
                        </tr>
                    @endfor
                </tbody>
            </table>
            </div>

            <div class="mb-3">
                <label for="indicaciones" class="form-label">Indicaciones <span class="text-muted">(opcional)</span></label>
                <textarea id="indicaciones" name="indicaciones" rows="3"
                          class="form-control @error('indicaciones') is-invalid @enderror">{{ old('indicaciones') }}</textarea>
                @error('indicaciones') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <p class="form-text">Revise los datos: una receta emitida no se puede modificar.</p>

            <button class="btn btn-success">Emitir receta</button>
            <a href="{{ route('consultas.show', $consulta) }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@endsection
