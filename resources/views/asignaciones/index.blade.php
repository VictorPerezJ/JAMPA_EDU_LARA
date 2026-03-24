@extends('layouts.app')

@section('content')

<h2 class="mb-4">Asignaciones</h2>

<div class="card p-4 mb-4">

<form method="POST">
@csrf

<div class="row">

<div class="col-md-3">
<select name="id_colegio" class="form-control" required>
<option value="">Colegio</option>
@foreach($colegios as $c)
<option value="{{ $c->id_colegio }}">{{ $c->nombre_colegio }}</option>
@endforeach
</select>
</div>

<div class="col-md-3">
<select name="id_curso" class="form-control" required>
<option value="">Curso</option>
@foreach($cursos as $c)
<option value="{{ $c->id_curso }}">{{ $c->nombre_curso }}</option>
@endforeach
</select>
</div>

<div class="col-md-2">
<input name="instructor" class="form-control" placeholder="Instructor">
</div>

<div class="col-md-2">
<input name="periodo" class="form-control" placeholder="Periodo">
</div>

<div class="col-md-2">
<button class="btn btn-dark w-100">Asignar</button>
</div>

</div>

</form>

</div>

<div class="card p-4">

<table class="table">
<thead>
<tr>
<th>Colegio</th>
<th>Curso</th>
<th>Instructor</th>
<th>Periodo</th>
<th></th>
</tr>
</thead>

<tbody>

@foreach($asignaciones as $a)
<tr>
<td>{{ $a->colegio->nombre_colegio }}</td>
<td>{{ $a->curso->nombre_curso }}</td>
<td>{{ $a->instructor }}</td>
<td>{{ $a->periodo }}</td>

<td class="text-end">
<form method="POST" action="{{ route('asignaciones.destroy', $a->id_relacion) }}">
@csrf
@method('DELETE')
<button 
    class="btn btn-sm btn-danger"
    onclick="return confirm('¿Seguro que deseas eliminar esta asignación?')"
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

@endsection