@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Dashboard</h1>

    <div class="row">
        <div class="col-md-3 mb-3">
            <div class="card p-3">
                <h5>Colegios</h5>
                <h2>{{ $totalColegios }}</h2>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card p-3">
                <h5>Cursos</h5>
                <h2>{{ $totalCursos }}</h2>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card p-3">
                <h5>Alumnos</h5>
                <h2>{{ $totalAlumnos }}</h2>
            </div>
        </div>

        <div class="col-md-3 mb-3">
            <div class="card p-3">
                <h5>Certificados</h5>
                <h2>{{ $totalCertificados }}</h2>
            </div>
        </div>
    </div>
    
    <div class="row">
        <div class="card p-4 mt-3 shadow-sm text-center">
            <h5>Estado del sistema</h5>

            <div style="font-size: 40px;">
                @if($porcentajeGlobal >= 80)
                🟢
                @else
                🔴
                @endif
            </div>

            <div class="mt-2">
                {{ $porcentajeGlobal >= 80 ? 'Todo en orden' : 'Atención requerida' }}
            </div>
        </div>
    </div>
</div>
@endsection