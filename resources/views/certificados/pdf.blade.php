<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <style>
        @page {
            margin: 0;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: DejaVu Sans, sans-serif;
        }

        .page {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .background {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            text-align: center;
            padding: 80px 70px;
            box-sizing: border-box;
        }

        .logo {
            height: 85px;
            margin-bottom: 10px;
        }

        .titulo {
            font-size: 38px;
            font-weight: bold;
            color: #15803d;
            margin-top: 10px;
        }

        .subtitulo {
            font-size: 18px;
            margin-top: 30px;
            color: #333;
        }

        .nombre {
            font-size: 34px;
            font-weight: bold;
            margin: 30px 0 20px;
            color: #111;
        }

        .detalle {
            font-size: 18px;
            margin-top: 10px;
            color: #222;
        }

        .curso {
            font-size: 22px;
            font-weight: bold;
            margin-top: 15px;
            color: #111;
        }

        .meta {
            margin-top: 20px;
            font-size: 16px;
            color: #333;
        }

        .qr-box {
            position: absolute;
            bottom: 55px;
            right: 60px;
            text-align: center;
        }

        .qr-box img {
            width: 95px;
            height: 95px;
        }

        .uuid {
            margin-top: 8px;
            font-size: 10px;
            color: #444;
            width: 130px;
            word-wrap: break-word;
        }

        .firmas {
            position: absolute;
            left: 70px;
            right: 70px;
            bottom: 220px;
        }

        .firma-col {
            display: table-cell;
            text-align: center;
            vertical-align: bottom;
            width: 33.33%;
        }

        .firma-col img {
            height: 55px;
        }

        .linea {
            width: 180px;
            border-top: 1px solid #222;
            margin: 8px auto 6px;
        }

        .firma-label {
            font-size: 13px;
            color: #333;
        }

        .url-validacion {
            position: absolute;
            left: 70px;
            bottom: 25px;
            font-size: 10px;
            color: #555;
        }

        .bw .titulo,
        .bw .subtitulo,
        .bw .nombre,
        .bw .detalle,
        .bw .curso,
        .bw .meta,
        .bw .firma-label,
        .bw .uuid,
        .bw .url-validacion {
            color: #111 !important;
        }
    </style>
</head>

<body>
    @php
    $modo = $modo ?? 'color'; // color | bw
    @endphp

    <div class="page {{ $modo === 'bw' ? 'bw' : '' }}">
        <img class="background" src="{{ public_path('images/fondo_certificado.png') }}" alt="Fondo">

        <div class="overlay">
            <img src="{{ public_path('images/logo.png') }}" class="logo" alt="Logo">

            <div class="titulo">CERTIFICADO</div>

            <div class="subtitulo">
                Se otorga el presente certificado a:
            </div>

            <div class="nombre">
                {{ $certificado->alumno->nombre_completo }}
            </div>

            <div class="detalle">
                Por haber concluido satisfactoriamente el curso:
            </div>

            <div class="curso">
                {{ $certificado->curso->nombre_curso }}
            </div>

            <div class="meta">
                En {{ $certificado->alumno->colegio->nombre_colegio }}
            </div>

            <div class="meta">
                Fecha de emisión: {{ \Carbon\Carbon::parse($certificado->fecha_emision)->format('d/m/Y') }}
            </div>

            <div class="meta">
                Código de validación: {{ $certificado->uuid_validacion }}
            </div>

            <div style="margin-top: 20px; text-align: center;">
                <img src="data:image/svg+xml;base64,{{ $qr }}" style="height:90px;">

                <div style="font-size:12px; margin-top:8px;">
                    Escanea para validar
                </div>
            </div>

            <div class="firmas">
                <table width="100%" style="border-collapse: collapse;">
                    <tr>
                        @foreach($firmas as $firma)
                        <td style="width: 33%; text-align: center; vertical-align: bottom;">
                            @if(!empty($firma['path']))
                            <img src="{{ $firma['path'] }}" alt="{{ $firma['cargo'] }}" style="height: 55px; max-width: 160px;">
                            @else
                            <div style="height: 55px;"></div>
                            @endif

                            <div class="linea"></div>
                            <div class="firma-label">{{ $firma['nombre'] }}</div>
                            <div class="firma-label">{{ $firma['cargo'] }}</div>
                        </td>
                        @endforeach

                        <td style="width: 33%; text-align: center; vertical-align: bottom;">
                            @if(!empty($selloPath))
                            <img src="{{ $selloPath }}" alt="Sello" style="height: 80px; max-width: 120px;">
                            @else
                            <div style="height: 80px;"></div>
                            @endif

                            <div class="linea" style="visibility: hidden;"></div>
                            <div class="firma-label">Sello empresarial</div>
                        </td>
                    </tr>
                </table>
            </div>



            <div class="url-validacion">
                Validación: {{ $url }}
            </div>
        </div>
    </div>

</body>

</html>