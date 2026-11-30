{{-- Campos compartidos por los formularios de crear y editar mascota --}}
@csrf

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="nombre" class="form-label">Nombre</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $mascota->nombre) }}"
               class="form-control @error('nombre') is-invalid @enderror">
        @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="especie" class="form-label">Especie</label>
        <select id="especie" name="especie" class="form-select @error('especie') is-invalid @enderror">
            <option value="">Seleccione…</option>
            @foreach (\App\Models\Mascota::ESPECIES as $valor => $texto)
                <option value="{{ $valor }}" @selected(old('especie', $mascota->especie) === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
        @error('especie') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="raza" class="form-label">Raza <span class="text-muted">(opcional)</span></label>
        <input type="text" id="raza" name="raza" value="{{ old('raza', $mascota->raza) }}"
               class="form-control @error('raza') is-invalid @enderror">
        @error('raza') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-3 mb-3">
        <label for="sexo" class="form-label">Sexo</label>
        <select id="sexo" name="sexo" class="form-select @error('sexo') is-invalid @enderror">
            <option value="">Seleccione…</option>
            @foreach (\App\Models\Mascota::SEXOS as $valor => $texto)
                <option value="{{ $valor }}" @selected(old('sexo', $mascota->sexo) === $valor)>{{ $texto }}</option>
            @endforeach
        </select>
        @error('sexo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3 mb-3">
        <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
        <input type="date" id="fecha_nacimiento" name="fecha_nacimiento" max="{{ now()->toDateString() }}"
               value="{{ old('fecha_nacimiento', $mascota->fecha_nacimiento?->toDateString()) }}"
               class="form-control @error('fecha_nacimiento') is-invalid @enderror">
        @error('fecha_nacimiento') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3 mb-3">
        <label for="peso" class="form-label">Peso (kg)</label>
        <input type="number" step="0.01" min="0" id="peso" name="peso" value="{{ old('peso', $mascota->peso) }}"
               class="form-control @error('peso') is-invalid @enderror">
        @error('peso') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-3 mb-3">
        <label for="color" class="form-label">Color</label>
        <input type="text" id="color" name="color" value="{{ old('color', $mascota->color) }}"
               class="form-control @error('color') is-invalid @enderror">
        @error('color') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<button class="btn btn-success">Guardar</button>
<a href="{{ route('propietarios.show', $propietario) }}" class="btn btn-secondary">Cancelar</a>
