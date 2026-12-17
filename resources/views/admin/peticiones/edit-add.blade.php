@extends('layouts.admin')

@section('content')
    @php
        $editando = isset($peticione);
    @endphp

    <main class="bg-body-tertiary flex-grow-1 pb-5 mb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-9 col-xxl-8">

                    @if (session('error'))
                        <div class="alert alert-danger mt-3 mb-0">{{ session('error') }}</div>
                    @endif

                    <form id="formCrear" method="POST" enctype="multipart/form-data" novalidate
                          action="{{ $editando ? route('admin.peticiones.update', $peticione->id) : route('admin.peticiones.create') }}"
                          class="bg-white rounded-top-3 overflow-hidden mt-3 pb-4">
                        @csrf
                        @if ($editando)
                            @method('PUT')
                        @endif

                        {{-- ================= TÍTULO (bloque negro) ================= --}}
                        <div class="bg-black px-3 px-md-4 pt-5 pb-3">
                            <div class="col-lg-8 mx-auto">
                                <span class="barra-roja bg-primary d-block mb-3"></span>
                                <label for="titulo" class="form-label text-white small mb-2">Título</label>
                                <textarea class="form-control titulo-peticion bg-black text-white border-secondary @error('titulo') is-invalid @enderror"
                                          id="titulo" name="titulo" rows="2" maxlength="150"
                                          placeholder="Tu título único" required>{{ old('titulo', $peticione->titulo ?? '') }}</textarea>
                                @error('titulo')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="px-3 px-md-4">
                            <div class="col-lg-8 mx-auto">

                                {{-- ================= IMAGEN ================= --}}
                                <div class="mt-4 mb-4">
                                    <label for="imagen" class="form-label fw-semibold">Imagen de la petición (opcional)</label>
                                    <input type="file" class="form-control @error('imagen') is-invalid @enderror"
                                           id="imagen" name="imagen" accept="image/png,image/jpeg,image/webp">
                                    <div class="form-text">JPG, PNG o WebP, máximo 2 MB.</div>
                                    @error('imagen')
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $message }}
                                    </div>
                                    @enderror

                                    @if ($editando && $peticione->files->isNotEmpty())
                                        <div class="mt-3">
                                            <p class="small text-secondary mb-1">Imagen actual (si subes otra, se reemplazará):</p>
                                            <img src="{{ $peticione->imagen_url }}" alt="Imagen actual"
                                                 class="rounded-3" style="max-height: 10rem;">
                                        </div>
                                    @endif
                                </div>

                                {{-- ================= LA CAUSA ================= --}}
                                <h2 class="h3 fw-bold mt-4 mb-3">La causa</h2>
                                <textarea class="form-control editor-causa border-secondary @error('descripcion') is-invalid @enderror"
                                          id="descripcion" name="descripcion" rows="10" maxlength="5000"
                                          aria-label="La causa"
                                          placeholder="Explica qué ocurre, a quién afecta y qué cambio concreto pides."
                                          required>{{ old('descripcion', $peticione->descripcion ?? '') }}</textarea>
                                @error('descripcion')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $message }}
                                </div>
                                @enderror

                                {{-- ================= CATEGORÍA ================= --}}
                                <h2 class="h3 fw-bold mt-5 mb-1">¿De qué trata?</h2>
                                <p class="text-secondary mb-3">Elige la categoría que mejor encaje con tu petición.</p>
                                <select class="form-select @error('categoria_id') is-invalid @enderror"
                                        id="categoria_id" name="categoria_id" aria-label="Categoría" required>
                                    <option value="" disabled @selected(!old('categoria_id', $peticione->categoria_id ?? null))>Selecciona una categoría</option>
                                    @foreach ($categorias as $categoria)
                                        <option value="{{ $categoria->id }}"
                                            @selected(old('categoria_id', $peticione->categoria_id ?? null) == $categoria->id)>
                                            {{ $categoria->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('categoria_id')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $message }}
                                </div>
                                @enderror

                                {{-- ================= DESTINATARIO ================= --}}
                                <h2 class="h3 fw-bold mt-5 mb-1">¿A quién va dirigida?</h2>
                                <p class="text-secondary mb-3">Indica quién tiene el poder de hacer el cambio.</p>
                                <label class="form-label small mb-1" for="destinatario">Nombre o institución</label>
                                <input type="text" class="form-control @error('destinatario') is-invalid @enderror"
                                       id="destinatario" name="destinatario" maxlength="255"
                                       placeholder="Ej.: Ayuntamiento de Logroño"
                                       value="{{ old('destinatario', $peticione->destinatario ?? '') }}" required>
                                @error('destinatario')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $message }}
                                </div>
                                @enderror

                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

    {{-- ================= BARRA INFERIOR FIJA ================= --}}
    <div class="fixed-bottom">
        <div class="banner-borrador text-white py-2">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-9 col-xxl-8 small">
                        <i class="bi bi-hand-index me-2"></i>
                        <strong>{{ $editando ? 'Estás editando tu petición' : 'Este es un borrador sin guardar' }}</strong>
                        ¡Continúa para publicar y compartir!
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white border-top py-2">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-9 col-xxl-8 d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.peticiones.index') }}" class="btn btn-outline-dark fw-semibold">Volver</a>
                        <button type="submit" form="formCrear" class="btn btn-warning btn-amarillo fw-semibold px-4">
                            {{ $editando ? 'Guardar cambios' : 'Continuar' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

