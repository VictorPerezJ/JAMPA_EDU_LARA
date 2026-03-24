<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Colegio;
use App\Models\Curso;
use App\Models\ColegioCurso;
use App\Models\Inscripcion;
use Illuminate\Http\Request;

class InscripcionController extends Controller
{
    public function index(Request $request)
    {
        $colegio_id = $request->get('colegio_id');
        $relacion_id = $request->get('relacion_id');

        $colegios = Colegio::all();

        $relaciones = [];
        $alumnos = [];
        $inscritos = [];

        if ($colegio_id) {
            $relaciones = ColegioCurso::with('curso')
                ->where('id_colegio', $colegio_id)
                ->get();
        }

        if ($relacion_id) {
            $inscritos = Inscripcion::with('alumno')
                ->where('id_relacion', $relacion_id)
                ->get();

            $idsInscritos = $inscritos->pluck('id_alumno');

            $alumnos = Alumno::where('id_colegio', $colegio_id)
                ->whereNotIn('id_alumno', $idsInscritos)
                ->get();
        }

        return view('inscripciones.index', compact(
            'colegios',
            'relaciones',
            'alumnos',
            'inscritos',
            'colegio_id',
            'relacion_id'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_relacion' => 'required',
            'id_alumno' => 'required',
        ]);

        // validar duplicado
        $existe = Inscripcion::where('id_relacion', $request->id_relacion)
            ->where('id_alumno', $request->id_alumno)
            ->exists();

        if ($existe) {
            return back()->withErrors([
                'id_alumno' => 'El alumno ya está inscrito en ese curso'
            ]);
        }

        Inscripcion::create([
            'id_relacion' => $request->id_relacion,
            'id_alumno' => $request->id_alumno,
            'fecha_inscripcion' => now()->toDateString(),
        ]);

        return back()->with('success', 'Alumno inscrito correctamente');
    }

    public function destroy($id)
    {
        Inscripcion::findOrFail($id)->delete();

        return back()->with('success', 'Inscripción eliminada');
    }
}