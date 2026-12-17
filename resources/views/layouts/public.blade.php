@php
    use Illuminate\Support\Facades\Auth;
@endphp
    <!DOCTYPE html>
<html lang="es">
<head>
    <title>Change.org</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="{{ asset('vendor/assets/css/estilos.css') }}" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-light bg-light sticky-top">
    <div class="container">
        <a class="navbar-brand text-primary" href="{{ route('home') }}">Change.org</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
                aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">
            <ul class="navbar-nav mx-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.index') }}">Peticiones</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.create') }}">Inicia una petición</a></li>
                @if (Auth::check())
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('peticiones.mine') }}">Mis peticiones</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('peticiones.peticionesfirmadas') }}">Peticiones firmadas</a>
                    </li>
                @endif
            </ul>

            {{-- Enlaces de autenticación correctamente fuera del <ul> pero dentro del navbar --}}
            <div class="d-grid d-lg-flex gap-2 pb-2 pb-lg-0">
                @if (Auth::check())
                    <span class="navbar-text fs-5 m-2">{{ Auth::user()->name }}</span>

                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit"
                                class="nav-link fs-5 m-2 link-danger btn btn-link p-0 border-0 text-decoration-none">
                            Logout
                        </button>
                    </form>
                @else
                    <a class="btn btn-primary" href="{{ route('register') }}">Register</a>
                    <a class="btn btn-outline-dark" href="{{ route('login') }}">Login</a>
                @endif
            </div>
        </div>
    </div>
</nav>

<main id="content">
    @yield('content')
</main>

<footer class="bg-light border-top mt-auto">
    <div class="container py-4">
        <div class="row align-items-center gy-2">
            <div class="col-md-4">
                <a class="fs-5 text-primary text-decoration-none" href="{{ route('home') }}">Change.org</a>
            </div>
            <div class="col-md-8">
                <ul class="nav justify-content-md-end">
                    <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.index') }}">Peticiones</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('peticiones.create') }}">Inicia una petición</a></li>
                </ul>
            </div>
        </div>
        <hr>
        <p class="small text-secondary mb-0">Recreación educativa inspirada en Change.org. No es el sitio oficial y todos los datos son ficticios.</p>
    </div>
</footer>

    <!-- Copyright -->
    <div class="text-center p-4" style="background-color: rgba(0, 0, 0, 0.05);">
        © {{ date('Y') }} Copyright:
        <a class="text-reset fw-bold text-decoration-none" href="{{ route('home') }}">Change.org</a>
    </div>
</footer>

<script src="{{ asset('vendor/assets/vendors/js/vendor.bundle.base.js') }}"></script>
<script src="{{ asset('vendor/assets/vendors/js/vendor.bundle.addons.js') }}"></script>
<script src="{{ asset('vendor/assets/js/shared/off-canvas.js') }}"></script>
<script src="{{ asset('vendor/assets/js/shared/misc.js') }}"></script>
<script src="{{ asset('vendor/assets/js/demo_1/dashboard.js') }}"></script>
</body>
</html>
