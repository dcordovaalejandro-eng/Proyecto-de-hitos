{{-- Resumen de la mascota y su propietario. Recibe $mascota. --}}
<div class="card shadow-sm mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-3"><span class="text-muted">Especie:</span> {{ $mascota->nombreEspecie() }}</div>
            <div class="col-md-3"><span class="text-muted">Raza:</span> {{ $mascota->raza ?: '—' }}</div>
            <div class="col-md-3"><span class="text-muted">Sexo:</span> {{ $mascota->nombreSexo() }}</div>
            <div class="col-md-3"><span class="text-muted">Edad:</span> {{ $mascota->edad() }}</div>
        </div>
        <div class="row mt-2">
            <div class="col-md-3"><span class="text-muted">Peso:</span> {{ $mascota->peso ? $mascota->peso.' kg' : '—' }}</div>
            <div class="col-md-9">
                <span class="text-muted">Propietario:</span> {{ $mascota->propietario->nombreCompleto() }}
                (DNI {{ $mascota->propietario->dni }}, tel. {{ $mascota->propietario->telefono }})
            </div>
        </div>
    </div>
</div>
