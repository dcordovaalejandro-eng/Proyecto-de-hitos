{{--
    Campos del formulario de cita. Lo usan el administrador (agendar) y el dueño (solicitar).
    Recibe: $mascotas, $veterinarios, $tipos (lista de tipos permitidos) y $mascotaElegida (opcional).
--}}
@csrf

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="mascota_id" class="form-label">Mascota</label>
        <select id="mascota_id" name="mascota_id" class="form-select @error('mascota_id') is-invalid @enderror">
            <option value="">Seleccione…</option>
            @foreach ($mascotas as $mascota)
                <option value="{{ $mascota->id }}" @selected((string) old('mascota_id', $mascotaElegida ?? '') === (string) $mascota->id)>
                    {{ $mascota->nombre }} ({{ $mascota->nombreEspecie() }})
                    @if (auth()->user()->tieneRol('admin')) — {{ $mascota->propietario->nombreCompleto() }} @endif
                </option>
            @endforeach
        </select>
        @error('mascota_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="veterinario_id" class="form-label">Veterinario</label>
        <select id="veterinario_id" name="veterinario_id" class="form-select @error('veterinario_id') is-invalid @enderror">
            <option value="">Seleccione…</option>
            @foreach ($veterinarios as $veterinario)
                <option value="{{ $veterinario->id }}" @selected((string) old('veterinario_id') === (string) $veterinario->id)>
                    {{ $veterinario->name }}
                </option>
            @endforeach
        </select>
        @error('veterinario_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="tipo" class="form-label">Tipo</label>
        <select id="tipo" name="tipo" class="form-select @error('tipo') is-invalid @enderror">
            @foreach ($tipos as $tipo)
                <option value="{{ $tipo }}" @selected(old('tipo') === $tipo)>
                    {{ \App\Models\Cita::TIPOS[$tipo] }} ({{ \App\Models\Cita::DURACION_MINUTOS[$tipo] }} min)
                </option>
            @endforeach
        </select>
        @error('tipo') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="fecha" class="form-label">Fecha</label>
        <input type="date" id="fecha" name="fecha" min="{{ today()->toDateString() }}" value="{{ old('fecha') }}"
               class="form-control @error('fecha') is-invalid @enderror">
        @error('fecha') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
    <div class="col-md-4 mb-3">
        <label for="hora" class="form-label">Hora</label>
        <select id="hora" name="hora" class="form-select @error('hora') is-invalid @enderror">
            <option value="">Seleccione…</option>
            @foreach (\App\Models\Cita::horasDisponibles() as $hora)
                <option value="{{ $hora }}" @selected(old('hora') === $hora)>{{ $hora }}</option>
            @endforeach
        </select>
        @error('hora') <div class="invalid-feedback">{{ $message }}</div> @enderror
    </div>
</div>

<div class="mb-3">
    <label for="motivo" class="form-label">Motivo</label>
    <input type="text" id="motivo" name="motivo" value="{{ old('motivo') }}"
           class="form-control @error('motivo') is-invalid @enderror">
    @error('motivo') <div class="invalid-feedback">{{ $message }}</div> @enderror
</div>

<p class="form-text">
    Horario de atención: lunes a sábado de 08:00 a 20:00. Una consulta dura 30 minutos y una cirugía 2 horas.
</p>
