<?php

namespace App\Http\Controllers;

use App\Models\Alumno;
use App\Models\Asistencia;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Certificado;
use App\Models\Colegio;
use App\Models\ColegioCurso;
use App\Models\Inscripcion;
use App\Models\SesionAsistencia;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use ZipArchive;


class CertificadoController extends Controller
{
    public function index(Request $request)
    {
        $colegio_id = $request->get('colegio_id');
        $relacion_id = $request->get('relacion_id');
        $search = trim($request->get('search', ''));

        $colegios = Colegio::orderBy('nombre_colegio')->get();
        $relaciones = collect();
        $alumnos = collect();
        $resumen = collect();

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

            $alumnos = $inscripciones->map(function ($inscripcion) {
                return $inscripcion->alumno;
            });

            $resumen = $this->generarResumen($relacion_id, $colegio_id);
        }

        $certificados = Certificado::with(['alumno.colegio', 'curso'])
            ->when($colegio_id, function ($query) use ($colegio_id) {
                $query->whereHas('alumno', function ($q) use ($colegio_id) {
                    $q->where('id_colegio', $colegio_id);
                });
            })
            ->when($relacion_id, function ($query) use ($relacion_id) {
                $relacion = ColegioCurso::find($relacion_id);

                if ($relacion) {
                    $query->where('id_curso', $relacion->id_curso);
                }
            })
            ->when($search, function ($query) use ($search) {
                $query->whereHas('alumno', function ($q) use ($search) {
                    $q->where('nombre_completo', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('id_certificado')
            ->paginate(10)
            ->withQueryString();

        return view('certificados.index', compact(
            'colegios',
            'relaciones',
            'alumnos',
            'resumen',
            'certificados',
            'colegio_id',
            'relacion_id',
            'search'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'colegio_id' => 'required|integer',
            'id_relacion' => 'required|integer',
            'id_alumno' => 'required|integer',
        ]);

        $relacion = ColegioCurso::with('curso')->findOrFail($request->id_relacion);
        $alumno = Alumno::findOrFail($request->id_alumno);

        if ((int)$relacion->id_colegio !== (int)$request->colegio_id || (int)$alumno->id_colegio !== (int)$request->colegio_id) {
            return back()->withErrors([
                'id_alumno' => 'El alumno no pertenece al colegio seleccionado.',
            ])->withInput();
        }

        $yaExiste = Certificado::where('id_alumno', $alumno->id_alumno)
            ->where('id_curso', $relacion->id_curso)
            ->exists();

        if ($yaExiste) {
            return back()->withErrors([
                'id_alumno' => 'Ese alumno ya tiene certificado para este curso.',
            ])->withInput();
        }

        $resumen = $this->generarResumen($request->id_relacion, $request->colegio_id);
        $fila = $resumen->firstWhere('id_alumno', $alumno->id_alumno);

        $porcentaje = $fila ? $fila->porcentaje : 0;

        if ($porcentaje < 80) {
            return back()->withErrors([
                'id_alumno' => 'El alumno no cumple con el 80% de asistencia.',
            ])->withInput();
        }

        Certificado::create([
            'id_alumno' => $alumno->id_alumno,
            'id_curso' => $relacion->id_curso,
            'uuid_validacion' => (string) Str::uuid(),
            'fecha_emision' => now()->toDateString(),
            'status' => 1,
        ]);

        return redirect()->route('certificados.index', [
            'colegio_id' => $request->colegio_id,
            'relacion_id' => $request->id_relacion,
        ])->with('success', 'Certificado emitido correctamente.');
    }

    public function toggle($id)
    {
        $certificado = Certificado::findOrFail($id);
        $certificado->status = ((int)$certificado->status === 1) ? 0 : 1;
        $certificado->save();

        return back()->with('success', 'Estado del certificado actualizado.');
    }

    public function publicShow($uuid)
    {
        $certificado = Certificado::with(['alumno.colegio', 'curso'])
            ->where('uuid_validacion', $uuid)
            ->first();

        if (!$certificado) {
            return view('validacion.invalido');
        }

        return view('validacion.show', compact('certificado'));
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

    public function pdf(Request $request, $id)
    {
        $certificado = Certificado::with(['alumno.colegio', 'curso'])
            ->findOrFail($id);

        $url = route('certificados.public.show', $certificado->uuid_validacion);

        $qr = base64_encode(
            \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                ->size(140)
                ->generate($url)
        );

        $modo = $request->get('modo', 'color');

        $firmas = [
            [
                'nombre' => 'Victor A. Perez',
                'cargo' => 'Ingeniero',
                'path' => file_exists(public_path('images/firma.png')) ? public_path('images/firma.png') : null,
            ],
        ];

        $selloPath = file_exists(public_path('images/sello.png'))
            ? public_path('images/sello.png')
            : null;

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
            'certificados.pdf',
            compact('certificado', 'qr', 'url', 'firmas', 'selloPath', 'modo')
        )->setPaper('a4', 'landscape');

        return $pdf->stream("certificado-{$certificado->id_certificado}.pdf");
    }

    public function exportarMasivo(Request $request)
    {
        $ids = $request->input('certificados', []);

        if (empty($ids)) {
            return back()->withErrors([
                'general' => 'Selecciona al menos un certificado para exportar.'
            ]);
        }

        $certificados = Certificado::with(['alumno.colegio', 'curso'])
            ->whereIn('id_certificado', $ids)
            ->get();

        $zipFileName = 'certificados_' . now()->format('Ymd_His') . '.zip';
        $zipPath = storage_path('app/' . $zipFileName);

        $zip = new ZipArchive();

        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return back()->withErrors([
                'general' => 'No se pudo generar el ZIP.'
            ]);
        }

        foreach ($certificados as $certificado) {
            $url = route('certificados.public.show', $certificado->uuid_validacion);

            $qr = base64_encode(
                \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')
                    ->size(140)
                    ->generate($url)
            );

            $modo = 'color';

            $firmas = [
                [
                    'nombre' => 'VictorA. Perez',
                    'cargo' => 'Ingeniero',
                    'path' => public_path('images/firma.png'),
                ],
                [
                    'nombre' => 'Dirección Académica',
                    'cargo' => 'Coordinación',
                    'path' => public_path('images/firma2.png'),
                ],
            ];

            $selloPath = public_path('images/sello.png');

            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
                'certificados.pdf',
                compact('certificado', 'qr', 'url', 'firmas', 'selloPath', 'modo')
            )->setPaper('a4', 'landscape');

            $fileName = 'certificado_' . $certificado->id_certificado . '.pdf';
            $zip->addFromString($fileName, $pdf->output());
        }

        $zip->close();

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }
}
