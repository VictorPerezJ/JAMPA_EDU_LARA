<?php

namespace App\Http\Controllers;

use App\Models\Colegio;
use App\Models\Curso;
use App\Models\Alumno;
use App\Models\Inscripcion;
use App\Models\Certificado;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
{
    $totalColegios = Colegio::count();
    $totalCursos = Curso::count();
    $totalAlumnos = Alumno::count();
    $totalInscripciones = Inscripcion::count();
    $totalCertificados = Certificado::count();

    // 🔥 CALCULAR ASISTENCIA GLOBAL
    $asistencias = DB::table('asistencias')
        ->selectRaw('SUM(presente) as presentes, COUNT(*) as total')
        ->first();

    $porcentajeGlobal = ($asistencias->total ?? 0) > 0
        ? ($asistencias->presentes / $asistencias->total) * 100
        : 0;

    return view('dashboard.index', compact(
        'totalColegios',
        'totalCursos',
        'totalAlumnos',
        'totalInscripciones',
        'totalCertificados',
        'porcentajeGlobal' // 👈 ESTE FALTABA
    ));
}
}
