@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between mb-4">
    <h2>Cursos</h2>
    <a href="{{ route('cursos.create') }}" class="btn btn-dark">Nuevo</a>
</div>

<form class="row mb-3">
    <div class="col-md-4">
        <input name="search" value="{{ $search }}" class="form-control" placeholder="Buscar">
    </div>
    <div class="col-md-3">
        <select name="nivel" class="form-control">
            <option value="">Todos</option>
            <option value="Primaria">Primaria</option>
            <option value="Secundaria">Secundaria</option>
            <option value="General">General</option>
        </select>
    </div>
    <div class="col-md-2">
        <button class="btn btn-success w-100">Filtrar</button>
    </div>
</form>

<table class="table">
    <thead>
        <tr>
            <th>Curso</th>
            <th>Nivel</th>
            <th>Estado</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach($cursos as $c)
        <tr>
            <td>{{ $c->nombre_curso }}</td>
            <td>{{ $c->nivel }}</td>
            <td>
                @if($c->activo)
                    <span class="badge bg-success">Activo</span>
                @else
                    <span class="badge bg-danger">Inactivo</span>
                @endif
            </td>
            <td class="text-end">
                <a href="{{ route('cursos.edit', $c->id_curso) }}" class="btn btn-sm btn-primary">Editar</a>

                <form method="POST" action="{{ route('cursos.toggle', $c->id_curso) }}" class="d-inline">
                    @csrf
                    <button class="btn btn-sm btn-warning">Estado</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $cursos->links() }}

@endsection

