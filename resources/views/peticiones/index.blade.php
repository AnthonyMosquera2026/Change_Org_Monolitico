@extends('layouts.public')

@section('content')

    {{-- ================= CABECERA ================= --}}
    <section class="bg-body-tertiary border-bottom">
        <div class="container py-4 py-lg-5">
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <p class="text-uppercase small fw-bold text-secondary mb-1">Explora</p>
            <h1 class="display-5 fw-bold mb-3">{{ $titulo ?? 'Descubrir peticiones' }}</h1>
            <ul class="list-unstyled mb-4">
                <li class="mb-1">
                    <strong>{{ number_format($totalFirmas, 0, ',', '.') }}</strong>
                    personas que apoyan estas causas están tomando medidas.
                </li>
                <li><strong>{{ number_format($totalPeticiones, 0, ',', '.') }}</strong> peticiones comenzaron en esta comunidad.</li>
            </ul>
            <a href="{{ route('peticiones.create') }}" class="btn btn-primary">Inicia una petición</a>
        </div>
    </section>

    {{-- ================= LISTADO ================= --}}
    <section class="py-4 py-lg-5">
        <div class="container">
            <h2 class="h3 fw-bold mb-3">Explora {{ number_format($peticiones->total(), 0, ',', '.') }} peticiones</h2>

            {{-- Buscador (mantiene el orden y la categoría elegidos) --}}
            <form method="GET" action="{{ request()->url() }}" class="mb-3">
                @if ($orden === 'recientes')
                    <input type="hidden" name="orden" value="recientes">
                @endif
                @if ($categoriaId)
                    <input type="hidden" name="categoria" value="{{ $categoriaId }}">
                @endif
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="search" class="form-control" name="q" value="{{ $q }}"
                           placeholder="Buscar peticiones" aria-label="Buscar peticiones">
                    <button type="submit" class="btn btn-primary">Buscar</button>
                </div>
            </form>

            <div class="d-flex flex-column flex-lg-row justify-content-between gap-3 mb-4">
                {{-- Orden --}}
                <ul class="nav nav-pills">
                    <li class="nav-item">
                        <a class="nav-link {{ $orden === 'populares' ? 'active' : '' }}"
                           href="{{ request()->fullUrlWithQuery(['orden' => null, 'page' => null]) }}">Populares</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ $orden === 'recientes' ? 'active' : '' }}"
                           href="{{ request()->fullUrlWithQuery(['orden' => 'recientes', 'page' => null]) }}">Más recientes</a>
                    </li>
                </ul>

                {{-- Filtros por categoría --}}
                @if ($categorias->isNotEmpty())
                    <div class="d-flex flex-nowrap overflow-auto pb-1">
                        <a href="{{ request()->fullUrlWithQuery(['categoria' => null, 'page' => null]) }}"
                           class="btn btn-sm rounded-pill me-2 text-nowrap {{ $categoriaId ? 'btn-outline-secondary' : 'btn-dark' }}">Todos</a>
                        @foreach ($categorias as $categoria)
                            <a href="{{ request()->fullUrlWithQuery(['categoria' => $categoria->id, 'page' => null]) }}"
                               class="btn btn-sm rounded-pill me-2 text-nowrap {{ $categoriaId === $categoria->id ? 'btn-dark' : 'btn-outline-secondary' }}">
                                {{ $categoria->nombre }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($peticiones->isEmpty())
                <div class="text-center text-secondary my-5">
                    <p class="mb-3">No hemos encontrado peticiones con esos criterios.</p>
                    <a href="{{ request()->url() }}" class="btn btn-outline-dark">Quitar filtros</a>
                </div>
            @else
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                    @foreach ($peticiones as $petition)
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="ratio ratio-16x9">
                                    <img src="{{ $petition->imagen_url }}"
                                         class="card-img-top object-fit-cover" alt="" loading="lazy">
                                </div>
                                <div class="card-body">
                                    <h3 class="h6 fw-bold mb-2">
                                        <a href="{{ route('peticiones.show', $petition->id) }}"
                                           class="stretched-link text-reset text-decoration-none">{{ $petition->titulo }}</a>
                                    </h3>
                                    <p class="small text-secondary mb-2">{{ \Illuminate\Support\Str::limit($petition->descripcion, 90) }}</p>
                                    <p class="small fw-semibold mb-0">
                                        <i class="bi bi-people-fill text-primary me-1"></i>{{ number_format($petition->firmantes, 0, ',', '.') }} firmas
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Paginación --}}
                <div class="d-flex justify-content-center mt-5">
                    {{ $peticiones->links() }}
                </div>
            @endif
        </div>
    </section>

    {{-- ================= LLAMADA A LA ACCIÓN ================= --}}
    <section class="container pb-5">
        <div class="bg-primary-subtle rounded-4 p-4 p-lg-5 text-center">
            <h2 class="h3 fw-bold mb-3">No estás solo: hay una comunidad de firmantes lista para apoyarte.</h2>
            <a href="{{ route('peticiones.create') }}" class="btn btn-primary btn-lg px-4">Inicia una petición</a>
        </div>
    </section>
@endsection
