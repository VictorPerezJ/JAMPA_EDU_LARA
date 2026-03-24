<?php

namespace App\Http\Controllers;

use App\Models\Colegio;
use App\Models\Curso;
use App\Models\ColegioCurso;
use Illuminate\Http\Request;

class AsignacionController extends Controller
{
    public function index(Request $request)
    {
        $colegio_id = $request->get('colegio_id');

        $colegios = Colegio::all();
        $cursos = Curso::where('activo', 1)->get();

        $asignaciones = ColegioCurso::with(['colegio', 'curso'])
            ->when($colegio_id, function ($q) use ($colegio_id) {
                $q->where('id_colegio', $colegio_id);
            })
            ->orderByDesc('id_relacion')
            ->get();

        return view('asignaciones.index', compact('asignaciones', 'colegios', 'cursos', 'colegio_id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_colegio' => 'required',
            'id_curso' => 'required'
        ]);

        $existe = ColegioCurso::where('id_colegio', $request->id_colegio)
            ->where('id_curso', $request->id_curso)
            ->exists();

        if ($existe) {
            return back()->withErrors([
                'id_curso' => 'Ese curso ya está asignado a ese colegio'
            ]);
        }

        ColegioCurso::create([
            'id_colegio' => $request->id_colegio,
            'id_curso' => $request->id_curso,
            'instructor' => $request->instructor,
            'periodo' => $request->periodo,
        ]);

        return back()->with('success', 'Asignación creada');
    }

    public function destroy($id)
    {
        ColegioCurso::findOrFail($id)->delete();

        return back()->with('success', 'Asignación eliminada');
    }
}