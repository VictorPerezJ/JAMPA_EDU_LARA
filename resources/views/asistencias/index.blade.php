@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Asistencias</h2>
        <p class="text-muted mb-0">Pase de lista por colegio, curso y fecha.</p>
    </div>
</div>

<div class="card card-soft p-4 mb-4">
    <form method="GET" action="{{ route('asistencias.index') }}" class="row g-3">
        <div class="col-md-4">
            <label class="form-label">Colegio</label>
            <select name="colegio_id" class="form-control rounded-4" onchange="this.form.submit()">
                <option value="">Selecciona colegio</option>
                @foreach($colegios as $colegio)
                <option value="{{ $colegio->id_colegio }}" {{ (string)$colegio_id === (string)$colegio->id_colegio ? 'selected' : '' }}>
                    {{ $colegio->nombre_colegio }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Curso</label>
            <select name="relacion_id" class="form-control rounded-4" onchange="this.form.submit()" {{ !$colegio_id ? 'disabled' : '' }}>
                <option value="">Selecciona curso</option>
                @foreach($relaciones as $relacion)
                <option value="{{ $relacion->id_relacion }}" {{ (string)$relacion_id === (string)$relacion->id_relacion ? 'selected' : '' }}>
                    {{ $relacion->curso?->nombre_curso }}
                </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Fecha</label>
            <input
                type="date"
                name="fecha"
                value="{{ $fecha }}"
                class="form-control rounded-4"
                onchange="this.form.submit()">
        </div>
    </form>
</div>

@if($relacion_id)
<div class="card card-soft p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0">Pase de lista</h4>
    </div>

    @if($alumnosInscritos->count() === 0)
    <div class="text-center py-4 text-muted">
        No hay alumnos inscritos en este curso.
    </div>
    @else
    <form method="POST" action="{{ route('asistencias.store') }}">
        @csrf

        <input type="hidden" name="colegio_id" value="{{ $colegio_id }}">
        <input type="hidden" name="id_relacion" value="{{ $relacion_id }}">
        <input type="hidden" name="fecha" value="{{ $fecha }}">

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr class="text-muted">
                        <th>Alumno</th>
                        <th class="text-center">Presente</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($alumnosInscritos as $alumno)
                    <tr>
                        <td class="fw-semibold">{{ $alumno->nombre_completo }}</td>
                        <td class="text-center">
                            <input
                                type="checkbox"
                                name="presentes[]"
                                value="{{ $alumno->id_alumno }}"
                                {{ $alumno->presente ? 'checked' : '' }}>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <button type="submit" class="btn btn-dark rounded-4 px-4">
            Guardar asistencia
        </button>
    </form>
    @endif
</div>

<div class="card card-soft p-4">
    <div class="mb-4">
        <h4 class="mb-1">Resumen de asistencia</h4>
        <p class="text-muted mb-0">Semáforo de elegibilidad para certificación.</p>
    </div>

    @if($resumen->count() === 0)
    <div class="text-center py-4 text-muted">
        Aún no hay información de asistencia.
    </div>
    @else
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr class="text-muted">
                    <th>Alumno</th>
                    <th>Asistencias</th>
                    <th>Total sesiones</th>
                    <th>% Asistencia</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($resumen as $fila)
                @php
                $porcentaje = min($fila->porcentaje, 100);
                $color = $fila->porcentaje >= 80 ? 'bg-success' : 'bg-danger';
                @endphp
                <tr>
                    <td class="fw-semibold">{{ $fila->nombre_completo }}</td>
                    <td>{{ $fila->asistencias }}</td>
                    <td>{{ $fila->total_sesiones }}</td>
                    <td style="min-width: 220px;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="progress w-100" style="height: 10px;">
                                <div
                                    class="progress-bar {{ $color }}"
                                    role="progressbar"
                                    style="width: {{ $porcentaje }}%;"></div>
                            </div>
                            <span class="fw-semibold">{{ number_format($fila->porcentaje, 0) }}%</span>
                        </div>
                    </td>
                    <td>
                        @if($fila->apto)
                        <span class="badge bg-success">Apto para certificar</span>
                        @else
                        <span class="badge bg-danger">No apto</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>

@endif
@endsection