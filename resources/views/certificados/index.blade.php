@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Certificados</h2>
        <p class="text-muted mb-0">Emisión y control de certificados por asistencia.</p>
    </div>
</div>

<div class="card card-soft p-4 mb-4">
    <form method="GET" action="{{ route('certificados.index') }}" class="row g-3">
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
            <label class="form-label">Buscar alumno</label>
            <input
                type="text"
                name="search"
                value="{{ $search }}"
                class="form-control rounded-4"
                placeholder="Buscar por nombre">
        </div>
    </form>
</div>

@if($relacion_id)
<div class="card card-soft p-4 mb-4">
    <div class="mb-4">
        <h4 class="mb-1">Emitir certificado</h4>
        <p class="text-muted mb-0">Solo alumnos con 80% o más pueden certificarse.</p>
    </div>

    <form method="POST" action="{{ route('certificados.store') }}" class="row g-3">
        @csrf

        <input type="hidden" name="colegio_id" value="{{ $colegio_id }}">
        <input type="hidden" name="id_relacion" value="{{ $relacion_id }}">

        <div class="col-md-8">
            <label class="form-label">Alumno</label>
            <select name="id_alumno" class="form-control rounded-4" required>
                <option value="">Selecciona alumno</option>
                @foreach($resumen as $fila)
                <option value="{{ $fila->id_alumno }}">
                    {{ $fila->nombre_completo }} ({{ number_format($fila->porcentaje, 0) }}%)
                </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4 d-flex align-items-end">
            <button class="btn btn-dark rounded-4 px-4 w-100">Emitir certificado</button>
        </div>
    </form>

    @if($resumen->count() > 0)
    <div class="table-responsive mt-4">
        <table class="table align-middle">
            <thead>
                <tr class="text-muted">
                    <th>Alumno</th>
                    <th>Asistencias</th>
                    <th>Total sesiones</th>
                    <th>% Asistencia</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($resumen as $fila)

                @php
                $porcentaje = min($fila->porcentaje, 100);
                $color = $fila->apto ? 'bg-success' : 'bg-danger';
                @endphp
                <tr>
                    <td class="fw-semibold">{{ $fila->nombre_completo }}</td>
                    <td>{{ $fila->asistencias }}</td>
                    <td>{{ $fila->total_sesiones }}</td>
                    <td style="min-width: 220px;">
                        <div class="d-flex align-items-center gap-3">
                            <div class="progress w-100" style="height: 10px;">
                                <div
                                    class="progress-bar {{ $fila->apto ? 'bg-success' : 'bg-danger' }}"
                                    role="progressbar"
                                    style="width: {{ $porcentaje }}%;"
                                    aria-valuenow="{{ (int) min($fila->porcentaje, 100) }}"
                                    aria-valuemin="0"
                                    aria-valuemax="100"></div>
                            </div>
                            <span class="fw-semibold">{{ number_format($fila->porcentaje, 0) }}%</span>
                        </div>
                    </td>
                    <td>
                        @if($fila->apto)
                        <span class="badge bg-success">Apto</span>
                        @else
                        <span class="badge bg-danger">No apto</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <button class="btn btn-outline-dark rounded-4 px-4 mb-3">
            Exportar seleccionados
        </button>

    </div>
    @endif
</div>
@endif

<div class="card card-soft p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Certificados emitidos</h4>
            <p class="text-muted mb-0">Consulta y administra certificados emitidos.</p>
        </div>
    </div>

    @if($certificados->count() === 0)
    <div class="text-center py-4 text-muted">
        No hay certificados registrados.
    </div>
    @else
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr class="text-muted">
                    <th>ID</th>
                    <th>Alumno</th>
                    <th>Curso</th>
                    <th>Fecha</th>
                    <th>Estado</th>
                    <th>UUID</th>
                    <th class="text-end">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($certificados as $certificado)
                <tr>
                    <td>#{{ $certificado->id_certificado }}</td>
                    <td>
                        <div class="fw-semibold">{{ $certificado->alumno?->nombre_completo }}</div>
                        <div class="text-muted small">{{ $certificado->alumno?->colegio?->nombre_colegio }}</div>
                    </td>
                    <td>{{ $certificado->curso?->nombre_curso }}</td>
                    <td>{{ \Carbon\Carbon::parse($certificado->fecha_emision)->format('d/m/Y') }}</td>
                    <td>
                        @if((int)$certificado->status === 1)
                        <span class="badge bg-success">Activo</span>
                        @else
                        <span class="badge bg-danger">Cancelado</span>
                        @endif
                    </td>
                    <td class="small text-muted">{{ $certificado->uuid_validacion }}</td>
                    <td class="text-end">
                        <a
                            href="{{ route('certificados.public.show', $certificado->uuid_validacion) }}"
                            target="_blank"
                            class="btn btn-sm btn-outline-primary rounded-3">
                            Ver
                        </a>

                        <a href="{{ route('certificados.pdf', $certificado->id_certificado) }}"
                            target="_blank"
                            class="btn btn-sm btn-outline-dark rounded-3">
                            PDF
                        </a>

                        <button
                            type="button"
                            class="btn btn-sm btn-outline-secondary rounded-3"
                            data-link="{{ route('certificados.public.show', $certificado->uuid_validacion) }}"
                            onclick="navigator.clipboard.writeText(this.dataset.link); alert('Link copiado');">
                            Copiar link
                        </button>

                        <form action="{{ route('certificados.toggle', $certificado->id_certificado) }}" method="POST" class="d-inline">
                            @csrf
                            <button
                                type="submit"
                                class="btn btn-sm {{ (int)$certificado->status === 1 ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-3">
                                {{ (int)$certificado->status === 1 ? 'Cancelar' : 'Reactivar' }}
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $certificados->links() }}
    </div>
    @endif
</div>
@endsection