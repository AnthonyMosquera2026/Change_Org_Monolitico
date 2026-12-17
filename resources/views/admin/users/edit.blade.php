@extends('layouts.admin')

@section('content')
    <main class="bg-body-tertiary flex-grow-1 pb-5 mb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-9 col-xxl-8">

                    @if (session('error'))
                        <div class="alert alert-danger mt-3 mb-0">{{ session('error') }}</div>
                    @endif

                    <form id="formEditarUser" method="POST" novalidate
                          action="{{ route('admin.users.update', $user->id) }}"
                          class="bg-white rounded-top-3 overflow-hidden mt-3 pb-4">
                        @csrf
                        @method('PUT')

                        {{-- ================= NOMBRE (bloque negro) ================= --}}
                        <div class="bg-black px-3 px-md-4 pt-5 pb-4">
                            <div class="col-lg-8 mx-auto">
                                <span class="barra-roja bg-primary d-block mb-3"></span>
                                <label for="name" class="form-label text-white small mb-2">Nombre del usuario</label>
                                <input type="text"
                                       class="form-control form-control-lg titulo-peticion bg-black text-white border-secondary @error('name') is-invalid @enderror"
                                       id="name" name="name" maxlength="255"
                                       value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                <div class="invalid-feedback">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $message }}
                                </div>
                                @enderror
                            </div>
                        </div>

                        <div class="px-3 px-md-4">
                            <div class="col-lg-8 mx-auto">

                                {{-- ================= EMAIL ================= --}}
                                <div class="mt-4 mb-3">
                                    <label for="email" class="form-label fw-semibold">Correo electrónico</label>
                                    <input type="email"
                                           class="form-control @error('email') is-invalid @enderror"
                                           id="email" name="email" maxlength="255"
                                           value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $message }}
                                    </div>
                                    @enderror
                                </div>

                                {{-- ================= PASSWORD ================= --}}
                                <div class="mb-3">
                                    <label for="password" class="form-label fw-semibold">Nueva contraseña (opcional)</label>
                                    <input type="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           id="password" name="password"
                                           placeholder="Déjalo en blanco para mantener la contraseña actual">
                                    <div class="form-text">Mínimo 8 caracteres si decides cambiarla.</div>
                                    @error('password')
                                    <div class="invalid-feedback">
                                        <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ $message }}
                                    </div>
                                    @enderror
                                </div>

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
                        <i class="bi bi-person me-2"></i>
                        <strong>Estás editando el usuario {{ $user->name }}</strong>
                        — Guarda los cambios para actualizar su perfil.
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white border-top py-2">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-12 col-lg-9 col-xxl-8 d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-dark fw-semibold">Volver</a>
                        <button type="submit" form="formEditarUser" class="btn btn-warning btn-amarillo fw-semibold px-4">
                            Guardar cambios
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
