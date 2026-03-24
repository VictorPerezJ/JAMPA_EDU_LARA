@extends('layouts.app')

@section('content')

<h2 class="mb-4">Inscripciones</h2>

<div class="card p-4 mb-4">

<form method="GET">

<div class="row">

<div class="col-md-4">
<select name="colegio_id" class="form-control" onchange="this.form.submit()">
<option value="">Selecciona colegio</option>
@foreach($colegios as $c)
<option value="{{ $c->id_colegio }}" {{ $colegio_id == $c->id_colegio ? 'selected' : '' }}>
{{ $c->nombre_colegio }}
</option>
@endforeach
</select>
</div>

<div class="col-md-4">
<select name="relacion_id" class="form-control" onchange="this.form.submit()">
<option value="">Selecciona curso</option>
@foreach($relaciones as $r)
<option value="{{ $r->id_relacion }}" {{ $relacion_id == $r->id_relacion ? 'selected' : '' }}>
{{ $r->curso->nombre_curso }}
</option>
@endforeach
</select>
</div>

</div>

</form>

</div>

@if($relacion_id)

<div class="card p-4 mb-4">

<form method="POST">
@csrf

<div class="row">

<div class="col-md-6">
<select name="id_alumno" class="form-control">
<option value="">Selecciona alumno</option>
@foreach($alumnos as $a)
<option value="{{ $a->id_alumno }}">{{ $a->nombre_completo }}</option>
@endforeach
</select>
</div>

<input type="hidden" name="id_relacion" value="{{ $relacion_id }}">

<div class="col-md-2">
<button class="btn btn-dark w-100">Inscribir</button>
</div>

</div>

</form>

</div>

<div class="card p-4">

<h5>Alumnos inscritos</h5>

<table class="table">
<thead>
<tr>
<th>ID</th>
<th>Alumno</th>
<th></th>
</tr>
</thead>

<tbody>
@foreach($inscritos as $i)
<tr>
<td>{{ $i->id_inscripcion }}</td>
<td>{{ $i->alumno->nombre_completo }}</td>

<td class="text-end">
<form method="POST" action="{{ route('inscripciones.destroy', $i->id_inscripcion) }}">
@csrf
@method('DELETE')
<button 
class="btn btn-sm btn-danger"
onclick="return confirm('¿Eliminar inscripción?')"
>Eliminar</button>
</form>
</td>

</tr>
@endforeach
</tbody>

</table>

</div>

@endif

@endsection