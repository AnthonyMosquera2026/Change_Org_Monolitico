@extends('layouts.admin')
@section('content')
    <style>
        .imagen {
            width: 100%;
            height: 100%;
        }
    </style>
    <div class="container">
        <h2 class="py-5 text-center">Categorías Creadas</h2>
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="">
            {{-- Agregar categoría --}}
            <div class="mb-3">
                <a href="{{ route('admin.categorias.create') }}" class="btn btn-success">Agregar Categoría</a>
            </div>

            @foreach($categorias as $categoria)
                <div class="card flex-row m-auto mb-2">
                    <div class="card-body my-auto mx-4">
                        <p class="card-text">{{ $categoria->nombre }}</p>
                    </div>

                    {{-- Botones de Editar y Eliminar --}}
                    <div class="card-body my-auto ml-auto">
                        <a href="{{ route('admin.categorias.edit', $categoria->id) }}" class="btn btn-primary mr-2">Editar</a>
                        <form action="{{ route('admin.categorias.delete', $categoria->id) }}" method="post">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </div>
                </div>
            @endforeach

            {!! $categorias->links() !!}
        </div>
    </div>
@endsection

