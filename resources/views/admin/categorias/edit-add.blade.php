@extends('layouts.admin')

@section('content')
    @php
        $editando = isset($categoria);
    @endphp

    <main class="bg-body-tertiary flex-grow-1 pb-5 mb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-9 col-xxl-8">

                    @if (session('error'))
                        <div class="alert alert-danger mt-3 mb-0">{{ session('error') }}</div>
                    @endif

                    <form id="formCrearCategoria" method="POST" novalidate
                          action="{{ $editando ? route('admin.categorias.update', $categoria->id) : route('admin.categorias.store') }}"
                          class="bg-white rounded-top-3 overflow-hidden mt-3 pb-5">
                        @csrf
                        @if ($editando)
                            @method('PUT')
                        @endif

                        {{-- ================= NOMBRE (bloque negro) ================= --}}
                        <div class="bg-black px-3 px-md-4 pt-5 pb-4">
                            <div class="col-lg-8 mx-auto">
                                <span class="barra-roja bg-primary d-block mb-3"></span>
                                <label for="nombre" class="form-label text-white small mb-2">
                                    {{ $editando ? 'Editar categoría' : 'Nueva categoría' }}
                                </label>
                                <input type="text"
                                       class="form-control form-control-lg titulo-peticion bg-black text-white border-secondary @error('nombre') is-invalid @enderror"
                                       id="nombre" name="nombre" maxlength="100"
                                       placeholder="Ej.: Medio Ambiente"
                                       value="{{ old('nombre', $categoria->nombre ?? '') }}" required>
                                @error('nombre')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="px-3 px-md-4 pt-4">
                            <div class="col-lg-8 mx-auto">
                                <p class="text-secondary small mb-0">
                                    El nombre de la categoría debe ser claro y breve para que los usuarios puedan
                                    clasificar fácilmente sus peticiones.
                                </p>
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
                        <i class="bi bi-tag me-2"></i>
                        <strong>{{ $editando ? 'Estás editando una categoría' : 'Nueva categoría sin guardar' }}</strong>
                        — Guarda los cambios para que aparezca en el selector de peticiones.
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white border-top py-2">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-9 col-xxl-8 d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.categorias.index') }}"
                           class="btn btn-outline-dark fw-semibold">Volver</a>
                        <button type="submit" form="formCrearCategoria"
                                class="btn btn-warning btn-amarillo fw-semibold px-4">
                            {{ $editando ? 'Guardar cambios' : 'Crear categoría' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
