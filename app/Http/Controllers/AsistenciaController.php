<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Asistencia;
use App\Models\Colegio;
use App\Models\ColegioCurso;
use App\Models\Inscripcion;
use App\Models\SesionAsistencia;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AsistenciaController extends Controller
{
    public function index(Request $request)
    {
        $colegio_id = $request->get('colegio_id');
        $relacion_id = $request->get('relacion_id');
        $fecha = $request->get('fecha', now()->toDateString());

        $colegios = Colegio::orderBy('nombre_colegio')->get();
        $relaciones = collect();
        $alumnosInscritos = collect();
        $resumen = collect();

        $asistencias = DB::table('asistencias')
            ->selectRaw('SUM(presente) as presentes, COUNT(*) as total')
            ->first();

        $porcentajeGlobal = $asistencias->total > 0
            ? ($asistencias->presentes / $asistencias->total) * 100
            : 0;

        if ($colegio_id) {
            $relaciones = ColegioCurso::with('curso')
                ->where('id_colegio', $colegio_id)
                ->get();
        }

        if ($colegio_id && $relacion_id) {
            $inscripciones = Inscripcion::with('alumno')
                ->where('id_relacion', $relacion_id)
                ->get()
                ->filter(function ($inscripcion) use ($colegio_id) {
                    return $inscripcion->alumno && (int)$inscripcion->alumno->id_colegio === (int)$colegio_id;
                });

            $sesion = SesionAsistencia::where('id_relacion', $relacion_id)
                ->where('fecha', $fecha)
                ->first();

            $asistenciasDelDia = collect();

            if ($sesion) {
                $asistenciasDelDia = Asistencia::where('id_sesion', $sesion->id_sesion)->get()->keyBy('id_alumno');
            }

            $alumnosInscritos = $inscripciones->map(function ($inscripcion) use ($asistenciasDelDia) {
                $alumno = $inscripcion->alumno;
                $registro = $asistenciasDelDia->get($alumno->id_alumno);

                return (object) [
                    'id_alumno' => $alumno->id_alumno,
                    'nombre_completo' => $alumno->nombre_completo,
                    'presente' => $registro ? (bool)$registro->presente : false,
                ];
            });

            $resumen = $this->generarResumen($relacion_id, $colegio_id);
        }

        return view('asistencias.index', compact(
            'colegios',
            'relaciones',
            'alumnosInscritos',
            'resumen',
            'colegio_id',
            'relacion_id',
            'fecha'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_relacion' => 'required|integer',
            'colegio_id' => 'required|integer',
            'fecha' => 'required|date',
        ]);

        $relacion = ColegioCurso::findOrFail($request->id_relacion);

        if ((int)$relacion->id_colegio !== (int)$request->colegio_id) {
            return back()->withErrors([
                'colegio_id' => 'La relación no pertenece al colegio seleccionado.',
            ])->withInput();
        }

        DB::beginTransaction();

        try {
            $sesion = SesionAsistencia::firstOrCreate(
                [
                    'id_relacion' => $request->id_relacion,
                    'fecha' => $request->fecha,
                ],
                [
                    'created_at' => now(),
                ]
            );

            $presentes = $request->input('presentes', []);

            $inscripciones = Inscripcion::with('alumno')
                ->where('id_relacion', $request->id_relacion)
                ->get()
                ->filter(function ($inscripcion) use ($request) {
                    return $inscripcion->alumno && (int)$inscripcion->alumno->id_colegio === (int)$request->colegio_id;
                });

            foreach ($inscripciones as $inscripcion) {
                $idAlumno = $inscripcion->id_alumno;
                $presente = in_array($idAlumno, $presentes);

                Asistencia::updateOrCreate(
                    [
                        'id_sesion' => $sesion->id_sesion,
                        'id_alumno' => $idAlumno,
                    ],
                    [
                        'presente' => $presente ? 1 : 0,
                        'created_at' => now(),
                    ]
                );
            }

            DB::commit();

            return redirect()->route('asistencias.index', [
                'colegio_id' => $request->colegio_id,
                'relacion_id' => $request->id_relacion,
                'fecha' => $request->fecha,
            ])->with('success', 'Asistencia guardada correctamente.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withErrors([
                'general' => 'Ocurrió un error al guardar la asistencia.',
            ])->withInput();
        }
    }

    private function generarResumen($relacionId, $colegioId)
    {
        $inscripciones = Inscripcion::with('alumno')
            ->where('id_relacion', $relacionId)
            ->get()
            ->filter(function ($inscripcion) use ($colegioId) {
                return $inscripcion->alumno && (int)$inscripcion->alumno->id_colegio === (int)$colegioId;
            });

        $sesiones = SesionAsistencia::with('asistencias')
            ->where('id_relacion', $relacionId)
            ->get();

        $totalSesiones = $sesiones->count();

        return $inscripciones->map(function ($inscripcion) use ($sesiones, $totalSesiones) {
            $idAlumno = $inscripcion->id_alumno;
            $presentes = 0;

            foreach ($sesiones as $sesion) {
                $registro = $sesion->asistencias->firstWhere('id_alumno', $idAlumno);

                if ($registro && (int)$registro->presente === 1) {
                    $presentes++;
                }
            }

            $porcentaje = $totalSesiones > 0 ? round(($presentes / $totalSesiones) * 100, 2) : 0;

            return (object) [
                'id_alumno' => $inscripcion->alumno->id_alumno,
                'nombre_completo' => $inscripcion->alumno->nombre_completo,
                'asistencias' => $presentes,
                'total_sesiones' => $totalSesiones,
                'porcentaje' => $porcentaje,
                'apto' => $porcentaje >= 80,
            ];
        });
    }
}
