<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ColegioController;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\AsignacionController;
use App\Http\Controllers\AlumnoController;
use App\Http\Controllers\InscripcionController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\CertificadoController;

/* LOGIN (SIN PROTECCIÓN) */
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

/* RUTAS PROTEGIDAS */
Route::middleware('auth.admin')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Colegios
    Route::get('/colegios', [ColegioController::class, 'index'])->name('colegios.index');
    Route::get('/colegios/create', [ColegioController::class, 'create'])->name('colegios.create');
    Route::post('/colegios', [ColegioController::class, 'store'])->name('colegios.store');
    Route::get('/colegios/{id}/edit', [ColegioController::class, 'edit'])->name('colegios.edit');
    Route::put('/colegios/{id}', [ColegioController::class, 'update'])->name('colegios.update');
    Route::delete('/colegios/{id}', [ColegioController::class, 'destroy'])->name('colegios.destroy');

    // Cursos
    Route::get('/cursos', [CursoController::class, 'index'])->name('cursos.index');
    Route::get('/cursos/create', [CursoController::class, 'create'])->name('cursos.create');
    Route::post('/cursos', [CursoController::class, 'store'])->name('cursos.store');
    Route::get('/cursos/{id}/edit', [CursoController::class, 'edit'])->name('cursos.edit');
    Route::put('/cursos/{id}', [CursoController::class, 'update'])->name('cursos.update');
    Route::post('/cursos/{id}/toggle', [CursoController::class, 'toggle'])->name('cursos.toggle');

    // Asignaciones
    Route::get('/asignaciones', [AsignacionController::class, 'index'])->name('asignaciones.index');
    Route::post('/asignaciones', [AsignacionController::class, 'store'])->name('asignaciones.store');
    Route::delete('/asignaciones/{id}', [AsignacionController::class, 'destroy'])->name('asignaciones.destroy');

    // Alumnos
    Route::get('/alumnos', [AlumnoController::class, 'index'])->name('alumnos.index');
    Route::get('/alumnos/create', [AlumnoController::class, 'create'])->name('alumnos.create');
    Route::post('/alumnos', [AlumnoController::class, 'store'])->name('alumnos.store');
    Route::get('/alumnos/{id}/edit', [AlumnoController::class, 'edit'])->name('alumnos.edit');
    Route::put('/alumnos/{id}', [AlumnoController::class, 'update'])->name('alumnos.update');
    Route::delete('/alumnos/{id}', [AlumnoController::class, 'destroy'])->name('alumnos.destroy');

    // Inscripciones
    Route::get('/inscripciones', [InscripcionController::class, 'index'])->name('inscripciones.index');
    Route::post('/inscripciones', [InscripcionController::class, 'store'])->name('inscripciones.store');
    Route::delete('/inscripciones/{id}', [InscripcionController::class, 'destroy'])->name('inscripciones.destroy');

    // Asistencias
    Route::get('/asistencias', [AsistenciaController::class, 'index'])->name('asistencias.index');
    Route::post('/asistencias', [AsistenciaController::class, 'store'])->name('asistencias.store');

    // Certificados
    Route::get('/certificados', [CertificadoController::class, 'index'])->name('certificados.index');
    Route::post('/certificados', [CertificadoController::class, 'store'])->name('certificados.store');
    Route::post('/certificados/{id}/toggle', [CertificadoController::class, 'toggle'])->name('certificados.toggle');
    Route::get('/certificados/{id}/pdf', [CertificadoController::class, 'pdf'])->name('certificados.pdf');

    //sello 
    Route::post('/certificados/exportar-masivo', [CertificadoController::class, 'exportarMasivo'])->name('certificados.exportar.masivo');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

/* VALIDACIÓN PÚBLICA */
Route::get('/validar-certificado/{uuid}', [CertificadoController::class, 'publicShow'])->name('certificados.public.show');