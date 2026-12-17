@extends('layouts.public')

@section('content')

    {{-- Avisos (los usan los redirects del controlador) --}}
    @if (session('error'))
        <div class="container mt-3">
            <div class="alert alert-danger mb-0">{{ session('error') }}</div>
        </div>
    @endif
    @if (session('success'))
        <div class="container mt-3">
            <div class="alert alert-success mb-0">{{ session('success') }}</div>
        </div>
    @endif

    @php
        // 0 = centro, 1-2 = izquierda, 3-4 = derecha
        $centro = $destacadas->get(0);
        $izq1   = $destacadas->get(1);
        $izq2   = $destacadas->get(2);
        $der1   = $destacadas->get(3);
        $der2   = $destacadas->get(4);
    @endphp

    {{-- ================= PORTADA ================= --}}
    <section class="degradado-portada py-5">
        <div class="container">
            <div class="row gy-4">

                <!-- Centro: titular, texto, botones y la petición más firmada -->
                <div class="col-12 col-lg-6 order-first order-lg-2 text-center">
                    <h1 class="display-3 fw-bold mb-3">El cambio comienza aquí<span class="text-primary">.</span></h1>
                    <p class="fs-4 mb-4">
                        @if ($totalFirmas > 0)
                            Únete a <strong>{{ number_format($totalFirmas, 0, ',', '.') }}</strong> firmas que están impulsando un cambio real en sus comunidades.
                        @else
                            Sé la primera persona en impulsar un cambio real en tu comunidad.
                        @endif
                    </p>
                    <div class="d-grid d-sm-flex justify-content-sm-center gap-2">
                        <a href="{{ route('peticiones.create') }}" class="btn btn-primary btn-lg px-4">Crear una petición</a>
                        <a href="{{ route('peticiones.index') }}" class="btn btn-outline-dark btn-lg px-4">Explorar peticiones</a>
                    </div>
                    @if ($centro)
                        <div class="mt-5">
                            @include('pages._burbuja', [
                                'p'      => $centro,
                                'clases' => 'mx-auto',
                            ])
                        </div>
                    @endif
                </div>

                <!-- Izquierda -->
                <div class="col-6 col-lg-3 order-lg-1 d-flex flex-column gap-4 gap-lg-5">
                    @if ($izq1)
                        @include('pages._burbuja', [
                            'p'      => $izq1,
                            'clases' => 'align-self-center align-self-lg-start',
                        ])
                    @endif
                    @if ($izq2)
                        @include('pages._burbuja', [
                            'p'      => $izq2,
                            'clases' => 'align-self-center align-self-lg-end mt-lg-4',
                        ])
                    @endif
                </div>

                <!-- Derecha -->
                <div class="col-6 col-lg-3 order-lg-3 d-flex flex-column gap-4 gap-lg-5">
                    @if ($der1)
                        @include('pages._burbuja', [
                            'p'      => $der1,
                            'clases' => 'align-self-center align-self-lg-end',
                        ])
                    @endif
                    @if ($der2)
                        @include('pages._burbuja', [
                            'p'      => $der2,
                            'clases' => 'align-self-center align-self-lg-start mt-lg-4',
                        ])
                    @endif
                </div>
            </div>
        </div>
    </section>

    <!-- ================= COMO FUNCIONA ================= -->
    <section class="bg-light py-5">
        <div class="container">
            <h2 class="fw-bold text-center mb-4">Así de fácil</h2>
            <div class="row row-cols-1 row-cols-md-3 g-0">
                <div class="col text-center">
                    <div class="d-flex align-items-center mb-3">
                        <span class="d-none d-md-block flex-grow-1 border-top border-2 border-primary-subtle me-3 invisible"></span>
                        <i class="bi bi-1-circle-fill text-primary display-5 mx-auto mx-md-0"></i>
                        <span class="d-none d-md-block flex-grow-1 border-top border-2 border-primary-subtle ms-3"></span>
                    </div>
                    <div class="px-3">
                        <h3 class="h5 fw-bold">Crea tu petición</h3>
                        <p class="text-secondary mb-0">En un solo formulario y en dos minutos.</p>
                    </div>
                    <div class="d-md-none d-flex justify-content-center mt-3">
                        <div class="border-start border-2 border-primary-subtle py-3"></div>
                    </div>
                </div>
                <div class="col text-center">
                    <div class="d-flex align-items-center mb-3">
                        <span class="d-none d-md-block flex-grow-1 border-top border-2 border-primary-subtle me-3"></span>
                        <i class="bi bi-2-circle-fill text-primary display-5 mx-auto mx-md-0"></i>
                        <span class="d-none d-md-block flex-grow-1 border-top border-2 border-primary-subtle ms-3"></span>
                    </div>
                    <div class="px-3">
                        <h3 class="h5 fw-bold">Consigue firmas</h3>
                        <p class="text-secondary mb-0">Comparte tu causa con la comunidad.</p>
                    </div>
                    <div class="d-md-none d-flex justify-content-center mt-3">
                        <div class="border-start border-2 border-primary-subtle py-3"></div>
                    </div>
                </div>
                <div class="col text-center">
                    <div class="d-flex align-items-center mb-3">
                        <span class="d-none d-md-block flex-grow-1 border-top border-2 border-primary-subtle me-3"></span>
                        <i class="bi bi-3-circle-fill text-primary display-5 mx-auto mx-md-0"></i>
                        <span class="d-none d-md-block flex-grow-1 border-top border-2 border-primary-subtle ms-3 invisible"></span>
                    </div>
                    <div class="px-3">
                        <h3 class="h5 fw-bold">Llega a quien decide</h3>
                        <p class="text-secondary mb-0">Tu petición se entrega a los responsables.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ================= TEMAS Y PETICIONES ================= -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="fw-bold mb-2">Apoya causas que te importan</h2>
                <p class="text-secondary mb-3">Encuentra peticiones que afecten a tu comunidad.</p>
                <div>
                    @foreach ($categorias as $categoria)
                        <a href="{{ route('peticiones.index', ['categoria' => $categoria->id]) }}"
                           class="btn btn-outline-secondary rounded-pill me-2 mb-2">{{ $categoria->nombre }}</a>
                    @endforeach
                </div>
            </div>

            @if ($recientes->isEmpty())
                <div class="text-center text-secondary py-4">
                    <p class="mb-3">Todavía no hay peticiones publicadas. ¡Sé la primera persona en crear una!</p>
                    <a href="{{ route('peticiones.create') }}" class="btn btn-primary">Crear una petición</a>
                </div>
            @else
                <div class="row row-cols-1 row-cols-md-3 g-4">
                    @foreach ($recientes as $peticion)
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="ratio ratio-16x9">
                                    @if ($peticion->tiene_imagen)
                                        <img src="{{ $peticion->imagen_url }}"
                                             class="card-img-top object-fit-cover" alt="" loading="lazy">
                                    @else
                                        <div class="bg-body-secondary d-flex align-items-center justify-content-center">
                                            <i class="bi bi-image text-secondary display-4"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="card-body">
                                    <h3 class="h6 fw-bold mb-2">
                                        <a href="{{ route('peticiones.show', $peticion->id) }}"
                                           class="stretched-link text-reset text-decoration-none">{{ $peticion->titulo }}</a>
                                    </h3>
                                    <p class="small text-secondary mb-1">{{ $peticion->categoria?->nombre ?? 'Sin categoría' }}</p>
                                    <p class="small fw-semibold mb-0">
                                        <i class="bi bi-people-fill text-primary me-1"></i>{{ number_format($peticion->firmantes, 0, ',', '.') }} firmas
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="text-center mt-4">
                    <a href="{{ route('peticiones.index') }}" class="btn btn-outline-dark">Ver todas las peticiones</a>
                </div>
            @endif
        </div>
    </section>

    <!-- ================= LLAMADA A LA ACCION ================= -->
    <section class="bg-primary text-white text-center py-5">
        <div class="container">
            <h2 class="fw-bold mb-3">¿Hay algo que quieras cambiar?</h2>
            <a href="{{ route('peticiones.create') }}" class="btn btn-light btn-lg px-4">Inicia una petición</a>
        </div>
    </section>
@endsection
