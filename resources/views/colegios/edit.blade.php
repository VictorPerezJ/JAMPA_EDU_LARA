@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="mb-1">Editar colegio</h2>
    <p class="text-muted mb-0">Actualiza la información del colegio.</p>
</div>

<div class="card card-soft p-4">
    <form action="{{ route('colegios.update', $colegio->id_colegio) }}" method="POST" class="row g-3">
        @csrf
        @method('PUT')

        <div class="col-md-12">
            <label class="form-label">Nombre del colegio</label>
            <input
                type="text"
                name="nombre_colegio"
                value="{{ old('nombre_colegio', $colegio->nombre_colegio) }}"
                class="form-control rounded-4"
                required
            >
        </div>

        <div class="col-md-6">
            <label class="form-label">Ubicación</label>
            <input
                type="text"
                name="ubicacion"
                value="{{ old('ubicacion', $colegio->ubicacion) }}"
                class="form-control rounded-4"
            >
        </div>

        <div class="col-md-6">
            <label class="form-label">Contacto director</label>
            <input
                type="text"
                name="contacto_director"
                value="{{ old('contacto_director', $colegio->contacto_director) }}"
                class="form-control rounded-4"
            >
        </div>

        <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-dark rounded-4 px-4">Actualizar</button>
            <a href="{{ route('colegios.index') }}" class="btn btn-outline-secondary rounded-4 px-4">Cancelar</a>
        </div>
    </form>
</div>
@endsection