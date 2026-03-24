<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JAMPA EDU</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f7fb;
        }

        .sidebar {
            min-height: 100vh;
            background: #0f172a;
            color: white;
        }

        .sidebar a {
            color: #cbd5e1;
            text-decoration: none;
            display: block;
            padding: 12px 16px;
            border-radius: 12px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: linear-gradient(90deg, #22c55e, #15803d);
            color: white;
        }

        .card-soft {
            border: 0;
            border-radius: 20px;
            box-shadow: 0 8px 30px rgba(15, 23, 42, .06);
        }
    </style>
</head>

<body>
    <div class="container-fluid">
        <div class="row">
            <aside class="col-md-3 col-lg-2 sidebar p-3">
                <div class="mb-4">
                    <h4 class="mb-0">JAMPA EDU</h4>
                    <small class="text-secondary">Panel administrativo</small>
                </div>

                <nav class="d-flex flex-column gap-2">
                    <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('colegios.index') }}" class="{{ request()->routeIs('colegios.*') ? 'active' : '' }}">
                        Colegios
                    </a>

                    <a href="{{ route('cursos.index') }}" class="{{ request()->routeIs('cursos.*') ? 'active' : '' }}">
                        Cursos
                    </a>

                    <a href="{{ route('asignaciones.index') }}" class="{{ request()->routeIs('asignaciones.*') ? 'active' : '' }}">
                        Asignaciones
                    </a>

                    <a href="{{ route('alumnos.index') }}" class="{{ request()->routeIs('alumnos.*') ? 'active' : '' }}">
                        Alumnos
                    </a>
                    <a href="{{ route('inscripciones.index') }}" class="{{ request()->routeIs('inscripciones.*') ? 'active' : '' }}">
                        Inscripciones
                    </a>
                    <a href="{{ route('asistencias.index') }}" class="{{ request()->routeIs('asistencias.*') ? 'active' : '' }}">
                        Asistencias
                    </a>
                    <a href="{{ route('certificados.index') }}" class="{{ request()->routeIs('certificados.*') ? 'active' : '' }}">
                        Certificados
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-danger w-100 mt-3">Salir</button>
                    </form>
                </nav>
            </aside>

            <main class="col-md-9 col-lg-10 p-4">
                @if(session('success'))
                <div class="alert alert-success rounded-4">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger rounded-4">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>

</html>