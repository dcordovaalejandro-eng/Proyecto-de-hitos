{{-- Campos compartidos por los formularios de crear y editar usuario --}}
@csrf

<div class="mb-3">
    <label for="name" class="form-label">Nombre completo</label>
    <input type="text" id="name" name="name" value="{{ old('name', $usuario->name) }}"
           class="form-control @error('name') is-invalid @enderror">
    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="email" class="form-label">Correo</label>
    <input type="email" id="email" name="email" value="{{ old('email', $usuario->email) }}"
           class="form-control @error('email') is-invalid @enderror">
    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="mb-3">
    <label for="rol" class="form-label">Rol</label>
    <select id="rol" name="rol" class="form-select @error('rol') is-invalid @enderror">
        <option value="">Seleccione…</option>
        @foreach (\App\Models\User::ROLES_PERSONAL as $rol)
            <option value="{{ $rol }}" @selected(old('rol', $usuario->rol) === $rol)>
                {{ \App\Models\User::ROLES[$rol] }}
            </option>
        @endforeach
    </select>
    @error('rol') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="password" class="form-label">Contraseña</label>
        <input type="password" id="password" name="password"
               class="form-control @error('password') is-invalid @enderror">
        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
        @if ($usuario->exists)
            <div class="form-text">Déjela vacía para no cambiarla.</div>
        @endif
    </div>
    <div class="col-md-6 mb-3">
        <label for="password_confirmation" class="form-label">Repetir contraseña</label>
        <input type="password" id="password_confirmation" name="password_confirmation" class="form-control">
    </div>
</div>

<button class="btn btn-success">Guardar</button>
<a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
