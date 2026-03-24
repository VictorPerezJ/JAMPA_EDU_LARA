<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Validación de certificado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: linear-gradient(135deg, #f3f4f6, #e5e7eb); min-height: 100vh;">
    <div class="container py-5">
        <div class="mx-auto bg-white shadow rounded-5 p-5" style="max-width: 950px;">
            <div class="text-center mb-5">
                <img src="{{ asset('logo.png') }}" alt="JAMPA EDU" style="height: 80px;">
                <h1 class="mt-4 text-success fw-bold">✔ Certificado válido</h1>
                <p class="text-muted fs-5">Este certificado ha sido verificado correctamente</p>
            </div>

            <div class="border rounded-5 p-5 bg-light">
                <div class="text-center mb-5">
                    <p class="text-muted fs-4 mb-2">Se certifica a</p>
                    <h2 class="fw-bold" style="font-size: 3rem;">{{ $certificado->alumno->nombre_completo }}</h2>
                </div>

                <div class="row g-4 text-center">
                    <div class="col-md-6">
                        <p class="text-muted mb-1">Colegio</p>
                        <h4>{{ $certificado->alumno->colegio->nombre_colegio }}</h4>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted mb-1">Curso</p>
                        <h4>{{ $certificado->curso->nombre_curso }}</h4>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted mb-1">Fecha de emisión</p>
                        <h4>{{ \Carbon\Carbon::parse($certificado->fecha_emision)->format('d/m/Y') }}</h4>
                    </div>

                    <div class="col-md-6">
                        <p class="text-muted mb-1">Estado</p>
                        @if((int)$certificado->status === 1)
                            <span class="badge bg-success fs-6 px-4 py-2">Activo</span>
                        @else
                            <span class="badge bg-danger fs-6 px-4 py-2">Cancelado</span>
                        @endif
                    </div>
                </div>

                <div class="text-center mt-5">
                    <p class="text-muted mb-1">UUID de validación</p>
                    <p class="font-monospace">{{ $certificado->uuid_validacion }}</p>
                </div>
            </div>

            <div class="text-center mt-4 text-muted">
                JAMPA EDU • Sistema de certificación digital
            </div>
        </div>
    </div>
</body>
</html>