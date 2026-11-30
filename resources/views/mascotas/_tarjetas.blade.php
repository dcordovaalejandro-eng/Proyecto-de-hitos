{{-- Tarjetas con las mascotas del dueño. Recibe $mascotas. --}}
@if ($mascotas->isEmpty())
    <div class="alert alert-info">
        Aún no tiene mascotas registradas. Acérquese a la clínica para registrarlas.
    </div>
@else
    <div class="row g-3">
        @foreach ($mascotas as $mascota)
            <div class="col-md-4">
                <div class="card shadow-sm h-100">
                    <div class="card-body">
                        <h2 class="h5 card-title">{{ $mascota->nombre }}</h2>
                        <p class="card-text text-muted mb-2">
                            {{ $mascota->nombreEspecie() }} · {{ $mascota->raza ?: 'Sin raza' }} · {{ $mascota->nombreSexo() }}
                        </p>
                        <p class="card-text mb-0">Edad: {{ $mascota->edad() }}</p>
                        <a href="{{ route('mis-mascotas.show', $mascota) }}" class="stretched-link">Ver datos</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
