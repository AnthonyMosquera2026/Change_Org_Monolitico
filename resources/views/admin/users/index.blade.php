@extends('layouts.admin')

@section('content')
    <div class="container">
        <h2 class="py-5 text-center">Usuarios Registrados</h2>

        {{-- Mensajes flash de éxito o error --}}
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

        @foreach($users as $user)
            <div class="card flex-row align-items-center m-auto mb-2 p-2">
                <div class="card-body my-auto mx-3">
                    <p class="card-text fw-bold mb-1">{{ $user->name }}</p>
                    <p class="card-text text-secondary small mb-1">{{ $user->email }}</p>
                </div>

                {{-- Botones de Editar y Eliminar --}}
                <div class="card-body my-auto d-flex justify-content-end gap-2">
                    <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary">Editar</a>

                    <form action="{{ route('admin.users.delete', $user->id) }}" method="POST"
                          onsubmit="return confirm('¿Seguro que deseas eliminar este usuario?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Eliminar</button>
                    </form>
                </div>
            </div>
        @endforeach

        <div class="mt-4">
            {!! $users->links() !!}
        </div>
    </div>
@endsection
