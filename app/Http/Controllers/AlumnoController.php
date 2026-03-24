<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Colegio;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->get('search', ''));
        $colegio_id = $request->get('colegio_id');

        $colegios = Colegio::orderBy('nombre_colegio')->get();

        $alumnos = Alumno::with('colegio')
            ->when($search, function ($query) use ($search) {
                $query->where('nombre_completo', 'like', "%{$search}%")
                      ->orWhere('grado_grupo', 'like', "%{$search}%");
            })
            ->when($colegio_id, function ($query) use ($colegio_id) {
                $query->where('id_colegio', $colegio_id);
            })
            ->orderByDesc('id_alumno')
            ->paginate(10)
            ->withQueryString();

        return view('alumnos.index', compact('alumnos', 'colegios', 'search', 'colegio_id'));
    }

    public function create()
    {
        $colegios = Colegio::orderBy('nombre_colegio')->get();

        return view('alumnos.create', compact('colegios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_colegio' => 'required|integer',
            'nombre_completo' => 'required|string|max:150',
            'grado_grupo' => 'nullable|string|max:50',
            'fecha_inscripcion' => 'nullable|date',
        ], [
            'id_colegio.required' => 'Selecciona un colegio.',
            'nombre_completo.required' => 'El nombre completo es obligatorio.',
        ]);

        $nombre = trim($request->nombre_completo);

        $existe = Alumno::where('id_colegio', $request->id_colegio)
            ->whereRaw('LOWER(nombre_completo) = ?', [mb_strtolower($nombre)])
            ->exists();

        if ($existe) {
            return back()
                ->withErrors(['nombre_completo' => 'Ese alumno ya existe en ese colegio.'])
                ->withInput();
        }

        Alumno::create([
            'id_colegio' => $request->id_colegio,
            'nombre_completo' => $nombre,
            'grado_grupo' => $request->grado_grupo,
            'fecha_inscripcion' => $request->fecha_inscripcion ?: now()->toDateString(),
        ]);

        return redirect()
            ->route('alumnos.index')
            ->with('success', 'Alumno registrado correctamente.');
    }

    public function edit($id)
    {
        $alumno = Alumno::findOrFail($id);
        $colegios = Colegio::orderBy('nombre_colegio')->get();

        return view('alumnos.edit', compact('alumno', 'colegios'));
    }

    public function update(Request $request, $id)
    {
        $alumno = Alumno::findOrFail($id);

        $request->validate([
            'id_colegio' => 'required|integer',
            'nombre_completo' => 'required|string|max:150',
            'grado_grupo' => 'nullable|string|max:50',
            'fecha_inscripcion' => 'nullable|date',
        ]);

        $nombre = trim($request->nombre_completo);

        $existe = Alumno::where('id_colegio', $request->id_colegio)
            ->whereRaw('LOWER(nombre_completo) = ?', [mb_strtolower($nombre)])
            ->where('id_alumno', '!=', $alumno->id_alumno)
            ->exists();

        if ($existe) {
            return back()
                ->withErrors(['nombre_completo' => 'Ese alumno ya existe en ese colegio.'])
                ->withInput();
        }

        $alumno->update([
            'id_colegio' => $request->id_colegio,
            'nombre_completo' => $nombre,
            'grado_grupo' => $request->grado_grupo,
            'fecha_inscripcion' => $request->fecha_inscripcion ?: $alumno->fecha_inscripcion,
        ]);

        return redirect()
            ->route('alumnos.index')
            ->with('success', 'Alumno actualizado correctamente.');
    }

    public function destroy($id)
    {
        $alumno = Alumno::findOrFail($id);
        $alumno->delete();

        return redirect()
            ->route('alumnos.index')
            ->with('success', 'Alumno eliminado correctamente.');
    }
}