@extends('layouts.app')

@section('content')
<div class="mb-4">
    <h2 class="mb-1">Editar alumno</h2>
    <p class="text-muted mb-0">Actualiza la información del alumno.</p>
</div>

<div class="card card-soft p-4">
    <form action="{{ route('alumnos.update', $alumno->id_alumno) }}" method="POST" class="row g-3">
        @csrf
        @method('PUT')

        <div class="col-md-6">
            <label class="form-label">Colegio</label>
            <select name="id_colegio" class="form-control rounded-4" required>
                <option value="">Selecciona un colegio</option>
                @foreach($colegios as $colegio)
                    <option value="{{ $colegio->id_colegio }}" {{ old('id_colegio', $alumno->id_colegio) == $colegio->id_colegio ? 'selected' : '' }}>
                        {{ $colegio->nombre_colegio }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Nombre completo</label>
            <input
                type="text"
                name="nombre_completo"
                value="{{ old('nombre_completo', $alumno->nombre_completo) }}"
                class="form-control rounded-4"
                required
            >
        </div>

        <div class="col-md-6">
            <label class="form-label">Grado / Grupo</label>
            <input
                type="text"
                name="grado_grupo"
                value="{{ old('grado_grupo', $alumno->grado_grupo) }}"
                class="form-control rounded-4"
            >
        </div>

        <div class="col-md-6">
            <label class="form-label">Fecha de inscripción</label>
            <input
                type="date"
                name="fecha_inscripcion"
                value="{{ old('fecha_inscripcion', $alumno->fecha_inscripcion) }}"
                class="form-control rounded-4"
            >
        </div>

        <div class="col-12 d-flex gap-2">
            <button type="submit" class="btn btn-dark rounded-4 px-4">Actualizar</button>
            <a href="{{ route('alumnos.index') }}" class="btn btn-outline-secondary rounded-4 px-4">Cancelar</a>
        </div>
    </form>
</div>
@endsection