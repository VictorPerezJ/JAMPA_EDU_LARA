@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Colegios</h2>
        <p class="text-muted mb-0">Administra las instituciones registradas.</p>
    </div>
    <a href="{{ route('colegios.create') }}" class="btn btn-dark rounded-4 px-4">
        Nuevo colegio
    </a>
</div>

<div class="card card-soft p-4">
    <form method="GET" action="{{ route('colegios.index') }}" class="row g-3 mb-4">
        <div class="col-md-6">
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                class="form-control rounded-4"
                placeholder="Buscar por nombre, ubicación o director"
            >
        </div>
        <div class="col-md-2">
            <button class="btn btn-success w-100 rounded-4">Buscar</button>
        </div>
        <div class="col-md-2">
            <a href="{{ route('colegios.index') }}" class="btn btn-outline-secondary w-100 rounded-4">Limpiar</a>
        </div>
    </form>

    @if($colegios->count() === 0)
        <div class="text-center py-5 text-muted">
            No hay colegios registrados.
        </div>
    @else
        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted">
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Ubicación</th>
                        <th>Director</th>
                        <th>Fecha registro</th>
                        <th class="text-end">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($colegios as $colegio)
                        <tr>
                            <td>#{{ $colegio->id_colegio }}</td>
                            <td class="fw-semibold">{{ $colegio->nombre_colegio }}</td>
                            <td>{{ $colegio->ubicacion ?: '-' }}</td>
                            <td>{{ $colegio->contacto_director ?: '-' }}</td>
                            <td>{{ \Carbon\Carbon::parse($colegio->fecha_registro)->format('d/m/Y') }}</td>
                            <td class="text-end">
                                <a href="{{ route('colegios.edit', $colegio->id_colegio) }}" class="btn btn-sm btn-outline-primary rounded-3">
                                    Editar
                                </a>

                                <form action="{{ route('colegios.destroy', $colegio->id_colegio) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger rounded-3"
                                        onclick="return confirm('¿Seguro que deseas eliminar este colegio?')"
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
            {{ $colegios->links() }}
        </div>
    @endif
</div>
@endsection