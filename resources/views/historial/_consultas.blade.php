{{--
    Historial clínico: lista de consultas con sus tratamientos y recetas, de la más reciente a la más antigua.
    Lo usan el veterinario (RF-08) y el dueño (RF-11). Recibe $consultas y $esVeterinario.
--}}
@forelse ($consultas as $consulta)
    <div class="card shadow-sm mb-3">
        <div class="card-header d-flex justify-content-between align-items-center">
            <div>
                <strong>{{ $consulta->fecha->format('d/m/Y H:i') }}</strong>
                · {{ $consulta->motivo }}
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted small">{{ $consulta->veterinario->name }}</span>
                @if ($esVeterinario)
                    <a href="{{ route('consultas.show', $consulta) }}" class="btn btn-sm btn-outline-success">Abrir</a>
                @endif
            </div>
        </div>
        <div class="card-body">
            <p class="mb-1"><span class="text-muted">Diagnóstico:</span> {{ $consulta->diagnostico }}</p>
            @if ($consulta->peso)
                <p class="mb-1"><span class="text-muted">Peso:</span> {{ $consulta->peso }} kg</p>
            @endif
            @if ($consulta->observaciones)
                <p class="mb-1"><span class="text-muted">Observaciones:</span> {{ $consulta->observaciones }}</p>
            @endif

            {{-- Tratamientos de la consulta --}}
            @if ($consulta->tratamientos->isNotEmpty())
                <div class="mt-2"><span class="text-muted">Tratamientos:</span></div>
                <ul class="mb-1">
                    @foreach ($consulta->tratamientos as $tratamiento)
                        <li>
                            {{ $tratamiento->fecha->format('d/m/Y') }} — {{ $tratamiento->descripcion }}
                            @if ($tratamiento->dosis) ({{ $tratamiento->dosis }}) @endif
                        </li>
                    @endforeach
                </ul>
            @endif

            {{-- Vacunas y desparasitaciones de la consulta --}}
            @if ($consulta->vacunas->isNotEmpty())
                <div class="mt-2"><span class="text-muted">Vacunas y desparasitaciones:</span></div>
                <ul class="mb-1">
                    @foreach ($consulta->vacunas as $vacuna)
                        <li>
                            {{ $vacuna->nombreTipo() }}: {{ $vacuna->producto }}
                            @if ($vacuna->proxima_dosis) (próxima dosis: {{ $vacuna->proxima_dosis->format('d/m/Y') }}) @endif
                        </li>
                    @endforeach
                </ul>
            @endif

            {{-- Recetas de la consulta --}}
            @foreach ($consulta->recetas as $receta)
                <a href="{{ route('recetas.show', $receta) }}" class="btn btn-sm btn-outline-primary mt-2">
                    Receta N.º {{ $receta->numero() }} ({{ $receta->medicamentos->count() }} medicamento(s))
                </a>
            @endforeach
        </div>
    </div>
@empty
    <div class="alert alert-info">Todavía no hay consultas registradas.</div>
@endforelse
