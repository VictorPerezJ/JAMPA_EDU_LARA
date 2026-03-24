@extends('layouts.app')

@section('content')

<h2>Editar curso</h2>

<form method="POST" action="{{ route('cursos.update', $curso->id_curso) }}">
    @csrf
    @method('PUT')

    <input
        name="nombre_curso"
        class="form-control mb-3"
        placeholder="Nombre del curso"
        value="{{ old('nombre_curso', $curso->nombre_curso) }}"
        required
    >

    <select name="nivel" class="form-control mb-3" required>
        <option value="">Selecciona nivel</option>
        <option value="Primaria" {{ old('nivel', $curso->nivel) == 'Primaria' ? 'selected' : '' }}>Primaria</option>
        <option value="Secundaria" {{ old('nivel', $curso->nivel) == 'Secundaria' ? 'selected' : '' }}>Secundaria</option>
        <option value="General" {{ old('nivel', $curso->nivel) == 'General' ? 'selected' : '' }}>General</option>
    </select>

    <textarea
        name="descripcion"
        class="form-control mb-3"
        placeholder="Descripción (opcional)"
    >{{ old('descripcion', $curso->descripcion) }}</textarea>

    <div class="form-check mb-3">
        <input
            class="form-check-input"
            type="checkbox"
            name="activo"
            value="1"
            id="activo"
            {{ old('activo', $curso->activo) ? 'checked' : '' }}
        >
        <label class="form-check-label" for="activo">
            Curso activo
        </label>
    </div>

    <button class="btn btn-dark">Actualizar</button>
    <a href="{{ route('cursos.index') }}" class="btn btn-outline-secondary">Cancelar</a>
</form>

@endsection