@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Alumnos</h2>
        <p class="text-muted mb-0">Administra el padrón de alumnos por colegio.</p>
    </div>
    <a href="{{ route('alumnos.create') }}" class="btn btn-dark rounded-4 px-4">
        Nuevo alumno
    </a>
</div>

<div class="card card-soft p-4">
    <form method="GET" action="{{ route('alumnos.index') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                class="form-control rounded-4"
                placeholder="Buscar por nombre o grupo"
            >
        </div>

        <div class="col-md-4">
            <select name="colegio_id" class="form-control rounded-4">
                <option value="">Todos los colegios</option>
                @foreach($colegios as $colegio)
                    <option value="{{ $colegio->id_colegio }}" {{ (string)$colegio_id === (string)$colegio->id_colegio ? 'selected' : '' }}>
                        {{ $colegio->nombre_colegio }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <button class="btn btn-success w-100 rounded-4">Filtrar</button>
        </div>

        <div class="col-md-2">
            <a href="{{ route('alumnos.index') }}" class="btn btn-outline-secondary w-100 rounded-4">Limpiar</a>
        </div>
    </form>

    @if($alumnos->count() === 0)
        <div class="text-center py-5 text-muted">
            No hay alumnos registrados.
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted">
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Colegio</th>
                        <th>Grado / Grupo</th>
                        <th>Fecha inscripción</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alumnos as $alumno)
                        <tr>
                            <td>#{{ $alumno->id_alumno }}</td>
                            <td class="fw-semibold">{{ $alumno->nombre_completo }}</td>
                            <td>{{ $alumno->colegio?->nombre_colegio }}</td>
                            <td>{{ $alumno->grado_grupo ?: '-' }}</td>
                            <td>{{ $alumno->fecha_inscripcion ? \Carbon\Carbon::parse($alumno->fecha_inscripcion)->format('d/m/Y') : '-' }}</td>
                            <td class="text-end">
                                <a href="{{ route('alumnos.edit', $alumno->id_alumno) }}" class="btn btn-sm btn-outline-primary rounded-3">
                                    Editar
                                </a>

                                <form action="{{ route('alumnos.destroy', $alumno->id_alumno) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger rounded-3"
                                        onclick="return confirm('¿Seguro que deseas eliminar este alumno?')"
                                    >
                                        Eliminar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $alumnos->links() }}
        </div>
    @endif
</div>
@endsection