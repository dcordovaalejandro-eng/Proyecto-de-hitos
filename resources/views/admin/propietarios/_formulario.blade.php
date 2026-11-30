{{-- Campos compartidos por los formularios de crear y editar propietario --}}
@csrf

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="dni" class="form-label">DNI</label>
        <input type="text" id="dni" name="dni" maxlength="8" value="{{ old('dni', $propietario->dni) }}"
               class="form-control @error('dni') is-invalid @enderror">
        @error('dni') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="nombres" class="form-label">Nombres</label>
        <input type="text" id="nombres" name="nombres" value="{{ old('nombres', $propietario->nombres) }}"
               class="form-control @error('nombres') is-invalid @enderror">
        @error('nombres') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="apellidos" class="form-label">Apellidos</label>
        <input type="text" id="apellidos" name="apellidos" value="{{ old('apellidos', $propietario->apellidos) }}"
               class="form-control @error('apellidos') is-invalid @enderror">
        @error('apellidos') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="telefono" class="form-label">Teléfono</label>
        <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $propietario->telefono) }}"
               class="form-control @error('telefono') is-invalid @enderror">
        @error('telefono') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-8 mb-3">
        <label for="direccion" class="form-label">Dirección <span class="text-muted">(opcional)</span></label>
        <input type="text" id="direccion" name="direccion" value="{{ old('direccion', $propietario->direccion) }}"
               class="form-control @error('direccion') is-invalid @enderror">
        @error('direccion') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<button class="btn btn-success">Guardar</button>
<a href="{{ $propietario->exists ? route('propietarios.show', $propietario) : route('propietarios.index') }}"
   class="btn btn-secondary">Cancelar</a>
