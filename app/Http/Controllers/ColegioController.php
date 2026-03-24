<?php

namespace App\Http\Controllers;

use App\Models\Colegio;
use Illuminate\Http\Request;

class ColegioController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->get('search', ''));

        $colegios = Colegio::when($search, function ($query) use ($search) {
                $query->where('nombre_colegio', 'like', "%{$search}%")
                      ->orWhere('ubicacion', 'like', "%{$search}%")
                      ->orWhere('contacto_director', 'like', "%{$search}%");
            })
            ->orderByDesc('id_colegio')
            ->paginate(10)
            ->withQueryString();

        return view('colegios.index', compact('colegios', 'search'));
    }

    public function create()
    {
        return view('colegios.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_colegio' => 'required|string|max:150',
            'ubicacion' => 'nullable|string|max:255',
            'contacto_director' => 'nullable|string|max:100',
        ], [
            'nombre_colegio.required' => 'El nombre del colegio es obligatorio.',
        ]);

        $existe = Colegio::where('nombre_colegio', $request->nombre_colegio)->exists();

        if ($existe) {
            return back()
                ->withErrors(['nombre_colegio' => 'Ese colegio ya existe.'])
                ->withInput();
        }

        Colegio::create([
            'nombre_colegio' => $request->nombre_colegio,
            'ubicacion' => $request->ubicacion,
            'contacto_director' => $request->contacto_director,
            'fecha_registro' => now(),
        ]);

        return redirect()
            ->route('colegios.index')
            ->with('success', 'Colegio registrado correctamente.');
    }

    public function edit($id)
    {
        $colegio = Colegio::findOrFail($id);

        return view('colegios.edit', compact('colegio'));
    }

    public function update(Request $request, $id)
    {
        $colegio = Colegio::findOrFail($id);

        $request->validate([
            'nombre_colegio' => 'required|string|max:150',
            'ubicacion' => 'nullable|string|max:255',
            'contacto_director' => 'nullable|string|max:100',
        ]);

        $existe = Colegio::where('nombre_colegio', $request->nombre_colegio)
            ->where('id_colegio', '!=', $colegio->id_colegio)
            ->exists();

        if ($existe) {
            return back()
                ->withErrors(['nombre_colegio' => 'Ese colegio ya existe.'])
                ->withInput();
        }

        $colegio->update([
            'nombre_colegio' => $request->nombre_colegio,
            'ubicacion' => $request->ubicacion,
            'contacto_director' => $request->contacto_director,
        ]);

        return redirect()
            ->route('colegios.index')
            ->with('success', 'Colegio actualizado correctamente.');
    }

    public function destroy($id)
    {
        $colegio = Colegio::findOrFail($id);
        $colegio->delete();

        return redirect()
            ->route('colegios.index')
            ->with('success', 'Colegio eliminado correctamente.');
    }
}