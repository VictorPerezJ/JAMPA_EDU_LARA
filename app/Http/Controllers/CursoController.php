<?php

namespace App\Http\Controllers;

use App\Models\Curso;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $nivel = $request->get('nivel');

        $cursos = Curso::when($search, function ($q) use ($search) {
                $q->where('nombre_curso', 'like', "%$search%");
            })
            ->when($nivel, function ($q) use ($nivel) {
                $q->where('nivel', $nivel);
            })
            ->orderByDesc('id_curso')
            ->paginate(10)
            ->withQueryString();

        return view('cursos.index', compact('cursos', 'search', 'nivel'));
    }

    public function create()
    {
        return view('cursos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_curso' => 'required|max:150',
            'nivel' => 'required'
        ]);

        $existe = Curso::whereRaw('LOWER(nombre_curso) = ?', [strtolower($request->nombre_curso)])
            ->where('nivel', $request->nivel)
            ->exists();

        if ($existe) {
            return back()->withErrors([
                'nombre_curso' => 'Ya existe ese curso con ese nivel'
            ])->withInput();
        }

        Curso::create([
            'nombre_curso' => trim($request->nombre_curso),
            'descripcion' => $request->descripcion,
            'nivel' => $request->nivel,
            'activo' => 1,
        ]);

        return redirect()->route('cursos.index')->with('success', 'Curso creado');
    }

    public function edit($id)
    {
        $curso = Curso::findOrFail($id);
        return view('cursos.edit', compact('curso'));
    }

    public function update(Request $request, $id)
    {
        $curso = Curso::findOrFail($id);

        $request->validate([
            'nombre_curso' => 'required|max:150',
            'nivel' => 'required'
        ]);

        $existe = Curso::whereRaw('LOWER(nombre_curso) = ?', [strtolower($request->nombre_curso)])
            ->where('nivel', $request->nivel)
            ->where('id_curso', '!=', $curso->id_curso)
            ->exists();

        if ($existe) {
            return back()->withErrors([
                'nombre_curso' => 'Ya existe ese curso con ese nivel'
            ])->withInput();
        }

        $curso->update([
            'nombre_curso' => trim($request->nombre_curso),
            'descripcion' => $request->descripcion,
            'nivel' => $request->nivel,
            'activo' => $request->activo ?? 0,
        ]);

        return redirect()->route('cursos.index')->with('success', 'Curso actualizado');
    }

    public function toggle($id)
    {
        $curso = Curso::findOrFail($id);
        $curso->activo = !$curso->activo;
        $curso->save();

        return back()->with('success', 'Estado actualizado');
    }
}