@extends('layouts.public')

@section('content')
    @php
        $objetivo   = 300000;
        $firmas     = (int) $peticione->firmantes;
        $porcentaje = min(100, round($firmas / $objetivo * 100));
        $imagen     = $peticione->imagen_url;
        $esDueno    = auth()->check() && auth()->id() === $peticione->user_id;
    @endphp

    <div class="container py-4 py-lg-5">
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="row g-4 g-lg-5">

            {{-- ================= CONTENIDO ================= --}}
            <div class="col-lg-8">
                <h1 class="h2 fw-bold mb-3">{{ $peticione->titulo }}</h1>

                <div class="ratio ratio-16x9 mb-4">
                    <img src="{{ $imagen }}" class="rounded-3 object-fit-cover" alt="{{ $peticione->titulo }}">
                </div>

                {{-- Resumen de firmas (solo móvil) --}}
                <div class="d-lg-none bg-body-tertiary rounded-3 p-3 mb-4">
                    <div class="d-flex align-items-baseline mb-2">
                        <span class="fs-2 fw-bold me-2">{{ number_format($firmas, 0, ',', '.') }}</span>
                        <span class="text-secondary">firmas</span>
                    </div>
                    <div class="progress mb-3" role="progressbar" aria-label="Progreso de firmas"
                         aria-valuenow="{{ $porcentaje }}" aria-valuemin="0" aria-valuemax="100">
                        <div class="progress-bar bg-primary" style="width: {{ $porcentaje }}%"></div>
                    </div>
                    <a href="#firmar" class="btn btn-primary w-100">Firma la petición</a>
                </div>

                {{-- Creador --}}
                @if ($peticione->user)
                    <div class="d-flex align-items-center border-top border-bottom py-3 mb-4">
                        <i class="bi bi-person-circle fs-1 text-secondary me-3"></i>
                        <div>
                            <div class="fw-semibold">{{ $peticione->user->name }}</div>
                            <div class="small text-secondary">Creador de la petición</div>
                        </div>
                        <span class="badge ms-auto {{ $peticione->estado === 'aceptada' ? 'text-bg-success' : 'text-bg-warning' }}">
                            {{ ucfirst($peticione->estado) }}
                        </span>
                    </div>
                @endif

                {{-- Acciones del creador --}}
                @if ($esDueno)
                    <div class="d-flex flex-wrap gap-2 mb-4">
                        <a href="{{ route('peticiones.edit', $peticione->id) }}" class="btn btn-outline-dark">
                            <i class="bi bi-pencil me-2"></i>Editar
                        </a>
                        @if ($firmas === 0)
                            <form action="{{ route('peticiones.delete', $peticione->id) }}" method="POST"
                                  onsubmit="return confirm('¿Seguro que quieres eliminar esta petición? Esta acción no se puede deshacer.');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger">
                                    <i class="bi bi-trash me-2"></i>Eliminar
                                </button>
                            </form>
                        @else
                            <button type="button" class="btn btn-outline-secondary" disabled
                                    title="No se puede eliminar una petición que ya tiene firmas">
                                <i class="bi bi-trash me-2"></i>Eliminar
                            </button>
                        @endif
                    </div>
                @endif

                {{-- Texto --}}
                <h2 class="h4 fw-bold mb-3">El problema</h2>
                <div class="mb-3">{!! nl2br(e($peticione->descripcion)) !!}</div>

                <p class="mb-4">
                    <span class="text-secondary">Categoría:</span>
                    <span class="badge rounded-pill text-bg-secondary">{{ $peticione->categoria?->nombre ?? 'Sin categoría' }}</span>
                </p>

                {{-- Destinatario --}}
                <hr class="my-4">
                <h2 class="h4 fw-bold mb-3">Destinatario de la petición</h2>
                <div class="d-flex align-items-center border rounded-3 p-3 mb-4">
                    <i class="bi bi-building fs-2 text-secondary me-3"></i>
                    <span class="fw-semibold">{{ $peticione->destinatario }}</span>
                </div>

                {{-- Compartir --}}
                <hr class="my-4">
                <h2 class="h4 fw-bold mb-3">Compartir esta petición</h2>
                <div class="d-flex flex-wrap gap-2 mb-4">
                    <a href="#" class="btn btn-outline-secondary" id="compartirWhatsapp" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-2"></i>WhatsApp</a>
                    <a href="#" class="btn btn-outline-secondary" id="compartirFacebook" target="_blank" rel="noopener"><i class="bi bi-facebook me-2"></i>Facebook</a>
                    <a href="#" class="btn btn-outline-secondary" id="compartirX" target="_blank" rel="noopener"><i class="bi bi-twitter-x me-2"></i>X</a>
                    <a href="#" class="btn btn-outline-secondary" id="compartirCorreo"><i class="bi bi-envelope me-2"></i>Correo</a>
                    <button type="button" class="btn btn-outline-secondary" id="copiarEnlace">
                        <i class="bi bi-link-45deg me-2"></i><span>Copiar enlace</span>
                    </button>
                </div>

                <p class="small text-secondary">
                    Petición creada el {{ $peticione->created_at?->translatedFormat('j \d\e F \d\e Y') }}
                </p>

                <nav aria-label="breadcrumb" class="mt-4">
                    <ol class="breadcrumb small mb-0">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Inicio</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('peticiones.index') }}">Peticiones</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ \Illuminate\Support\Str::limit($peticione->titulo, 30) }}</li>
                    </ol>
                </nav>
            </div>

            {{-- ================= FIRMAR ================= --}}
            <aside class="col-lg-4">
                <div class="sticky-top" style="top: 6rem;" id="firmar">
                    <div class="card border-0 shadow">
                        <div class="card-body p-4">

                            <div class="d-flex align-items-baseline mb-2">
                                <span class="display-6 fw-bold me-2">{{ number_format($firmas, 0, ',', '.') }}</span>
                                <span class="text-secondary">firmas</span>
                            </div>
                            <div class="progress mb-2" role="progressbar" aria-label="Progreso de firmas"
                                 aria-valuenow="{{ $porcentaje }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar bg-primary" style="width: {{ $porcentaje }}%"></div>
                            </div>
                            <p class="small text-secondary mb-3">Objetivo: {{ number_format($objetivo, 0, ',', '.') }} firmas</p>

                            <h2 class="h5 fw-bold mb-3">Firma la petición</h2>

                            @auth
                                @if ($yaFirmada)
                                    <button type="button" class="btn btn-success btn-lg w-100 mb-2" disabled>
                                        <i class="bi bi-check-circle-fill me-2"></i>Ya has firmado
                                    </button>
                                @else
                                    <form action="{{ route('peticiones.firmar', $peticione->id) }}" method="POST" class="mb-2">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-lg w-100">Firmar esta petición</button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100 mb-2">Inicia sesión para firmar</a>
                            @endauth

                            <p class="small text-secondary mb-0">
                                Al firmar aceptas los <a href="#">Términos de uso</a> y la <a href="#">Política de privacidad</a>.
                            </p>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <script>
        (function () {
            const url = encodeURIComponent(window.location.href);
            const titulo = encodeURIComponent(@json($peticione->titulo));

            document.getElementById('compartirWhatsapp').href = 'https://wa.me/?text=' + titulo + '%20' + url;
            document.getElementById('compartirFacebook').href = 'https://www.facebook.com/sharer/sharer.php?u=' + url;
            document.getElementById('compartirX').href = 'https://twitter.com/intent/tweet?text=' + titulo + '&url=' + url;
            document.getElementById('compartirCorreo').href = 'mailto:?subject=' + titulo + '&body=' + url;

            const btn = document.getElementById('copiarEnlace');
            btn.addEventListener('click', async () => {
                try {
                    await navigator.clipboard.writeText(window.location.href);
                    const span = btn.querySelector('span');
                    span.textContent = '¡Enlace copiado!';
                    setTimeout(() => span.textContent = 'Copiar enlace', 2000);
                } catch (e) { /* sin permiso de portapapeles */ }
            });
        })();
    </script>
@endsection
