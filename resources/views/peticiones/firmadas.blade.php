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

            <p class="text-uppercase small fw-bold text-secondary mb-1">Tu actividad</p>
            <h1 class="display-5 fw-bold mb-3">Mis firmas</h1>
            <p class="mb-0">
                Has firmado <strong>{{ $peticiones->total() }}</strong>
                {{ $peticiones->total() === 1 ? 'petición' : 'peticiones' }}.
            </p>
        </div>
    </section>

    {{-- ================= LISTADO ================= --}}
    <section class="py-4 py-lg-5">
        <div class="container">

            @if ($peticiones->isEmpty())
                <div class="text-center py-5">
                    <i class="bi bi-pen display-3 text-secondary"></i>
                    <h2 class="h4 fw-bold mt-3">Todavía no has firmado ninguna petición</h2>
                    <p class="text-secondary">Encuentra una causa que te importe y haz que cuente tu firma.</p>
                    <a href="{{ route('peticiones.index') }}" class="btn btn-primary">Explorar peticiones</a>
                </div>
            @else
                <div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-4">
                    @foreach ($peticiones as $peticion)
                        <div class="col">
                            <div class="card h-100 border-0 shadow-sm">
                                <div class="ratio ratio-16x9">
                                    <img src="{{ $peticion->imagen_url }}"
                                         class="card-img-top object-fit-cover" alt="" loading="lazy">
                                </div>
                                <div class="card-body">
                                    <span class="badge rounded-pill text-bg-secondary mb-2">
                                        {{ $peticion->categoria?->nombre ?? 'Sin categoría' }}
                                    </span>
                                    <h3 class="h6 fw-bold mb-2">
                                        <a href="{{ route('peticiones.show', $peticion->id) }}"
                                           class="stretched-link text-reset text-decoration-none">{{ $peticion->titulo }}</a>
                                    </h3>
                                    <p class="small fw-semibold mb-1">
                                        <i class="bi bi-people-fill text-primary me-1"></i>{{ number_format($peticion->firmantes, 0, ',', '.') }} firmas
                                    </p>
                                    @if ($peticion->pivot->created_at)
                                        <p class="small text-secondary mb-0">
                                            <i class="bi bi-check-circle-fill text-success me-1"></i>
                                            Firmaste el {{ $peticion->pivot->created_at->translatedFormat('j \d\e F \d\e Y') }}
                                        </p>
                                    @endif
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
@endsection
