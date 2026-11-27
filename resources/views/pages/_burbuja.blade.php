@php
    // Imagen subida por el creador; si no tiene, la foto circular de la portada
    $imagenBurbuja = $p->files->isNotEmpty()
        ? $p->imagen_url
        : asset('vendor/assets/images/' . $foto);
@endphp

<a href="{{ route('peticiones.show', $p->id) }}"
   class="burbuja d-block position-relative pb-4 text-decoration-none text-reset {{ $clases }}">
    <div class="ratio ratio-1x1">
        <img src="{{ $imagenBurbuja }}" class="rounded-circle object-fit-cover" alt="{{ $p->titulo }}">
    </div>
    <div class="position-absolute bottom-0 start-0 w-100 bg-white border rounded-pill text-center py-2 shadow-sm">
        <div class="fw-semibold small">
            <span class="d-inline-block rounded-circle bg-primary p-1 me-1"></span>¡Tendencia!
        </div>
        <div class="small">{{ number_format($p->firmantes, 0, ',', '.') }} firmas</div>
    </div>
</a>
