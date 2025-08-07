<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi CRUD de Vehículos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>
<body>


<nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-secondary" href="{{ route('vehiculos.index') }}">
        Transportes ACME
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item">
                    <a class="nav-link text-secondary fw-semibold" href="{{ route('vehiculos.index') }}">Vehículos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-secondary fw-semibold" href="{{ route('vehiculos.create') }}">Registrar Vehículo</a>
                </li>
                    <li class="nav-item">
                    <a class="nav-link text-secondary fw-semibold" href="{{ route('personas.index') }}">Personas</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-secondary fw-semibold" href="{{ route('personas.create') }}">Registrar personas</a>
                </li>
                   <li class="nav-item">
                    <a class="nav-link" href="{{ route('informes.index') }}">Informes</a>
                </li>
                {{-- Aquí puedes agregar más enlaces si deseas --}}
            </ul>
        </div>
    </div>
</nav>


    <hr>

    <main class="container mt-4">
        @yield('content')
    </main>

    <hr>
    <footer class="text-center mb-3">
        <small>© {{ date('Y') }} Transportes ACME S.A.</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
</body>
</html>
