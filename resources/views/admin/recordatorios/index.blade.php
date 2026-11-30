@extends('layouts.app')

@section('titulo', 'Recordatorios')

@section('contenido')
<h1 class="h3 mb-1">Recordatorios de vacunación y desparasitación</h1>
<p class="text-muted mb-3">
    Dosis vencidas y dosis que vencen en los próximos {{ \App\Models\Vacuna::DIAS_AVISO }} días.
</p>

{{-- Filtro por estado --}}
<div class="btn-group mb-3">
    <a href="{{ route('recordatorios.index') }}" class="btn btn-outline-secondary {{ ! $estado ? 'active' : '' }}">Todos</a>
    <a href="{{ route('recordatorios.index', ['estado' => 'vencido']) }}"
       class="btn btn-outline-danger {{ $estado === 'vencido' ? 'active' : '' }}">Vencidos</a>
    <a href="{{ route('recordatorios.index', ['estado' => 'proximo']) }}"
       class="btn btn-outline-warning {{ $estado === 'proximo' ? 'active' : '' }}">Próximos</a>
</div>

<div class="card shadow-sm table-responsive">
    <table class="table table-hover mb-0 align-middle">
        <thead class="table-light">
            <tr>
                <th>Mascota</th>
                <th>Tipo</th>
                <th>Producto</th>
                <th>Próxima dosis</th>
                <th>Estado</th>
                <th>Propietario</th>
                <th>Teléfono</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($recordatorios as $vacuna)
                <tr>
                    <td>{{ $vacuna->mascota->nombre }}</td>
                    <td>{{ $vacuna->nombreTipo() }}</td>
                    <td>{{ $vacuna->producto }}</td>
                    <td>{{ $vacuna->proxima_dosis->format('d/m/Y') }}</td>
                    <td>@include('recordatorios._estado')</td>
                    <td>
                        <a href="{{ route('propietarios.show', $vacuna->mascota->propietario) }}">
                            {{ $vacuna->mascota->propietario->nombreCompleto() }}
                        </a>
                    </td>
                    <td>{{ $vacuna->mascota->propietario->telefono }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">No hay recordatorios pendientes.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-3">{{ $recordatorios->links() }}</div>
@endsection
