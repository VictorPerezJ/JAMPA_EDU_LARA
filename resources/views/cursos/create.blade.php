@extends('layouts.app')

@section('content')

<h2>Nuevo curso</h2>

<form method="POST" action="{{ route('cursos.store') }}">
@csrf

<input 
    name="nombre_curso" 
    class="form-control mb-3" 
    placeholder="Nombre del curso"
    required
>

<select name="nivel" class="form-control mb-3" required>
    <option value="">Selecciona nivel</option>
    <option value="Primaria">Primaria</option>
    <option value="Secundaria">Secundaria</option>
    <option value="General">General</option>
</select>

<textarea 
    name="descripcion" 
    class="form-control mb-3"
    placeholder="Descripción (opcional)"
></textarea>

<button class="btn btn-dark">Guardar</button>

</form>

@endsection