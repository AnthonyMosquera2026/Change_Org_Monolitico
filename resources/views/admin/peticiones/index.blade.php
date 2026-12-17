@extends('layouts.admin')
@section('content')
    <style>
        .imagen{
            width: 100%;
            height: 100%;
        }
    </style>
    <div class="container">
        <h2 class="py-5 text-center">Peticiones Creadas</h2>
        <div class="mb-3">
            <a href="{{ route('admin.peticiones.create') }}" class="btn btn-success">Agregar Petición</a>
        </div>

        <div class="">
            @foreach($peticiones as $peticion)
                <div class="card flex-row m-auto mb-2">

                    <div class="w-25">
                        @if($peticion->files->isNotEmpty())
                            <img class="card-img-left imagen" src="{{ asset('storage/' . $peticion->files->first()->ruta) }}" alt="{{ $peticion->files->first()->nombre }}">
                        @endif
                    </div>

                    <div class="card-body my-auto mx-4">
                        <h4 class="card-title h5 h4-sm">{{$peticion->titulo}}</h4>
                        <p class="card-text">{{$peticion->descripcion}}</p>

                        <p class="card-text"><strong>Destinatario:</strong> {{$peticion->destinatario}}</p>
                        <p class="card-text"><strong>Firmantes:</strong> {{$peticion->firmantes}}</p>
                        <p class="card-text"><strong>Estado:</strong> {{$peticion->estado}}</p>
                        <a href="{{ route('admin.peticiones.show', $peticion->id) }}" class="btn btn-danger">Ver detalle</a>
                        <a href="{{ route('admin.peticiones.edit', $peticion->id) }}" class="btn btn-danger">Editar</a>
                        <form method="post" action="{{ route('admin.peticiones.delete', $peticion->id)}}">
                            {{ csrf_field() }}
                            {{ method_field('DELETE') }}
                            <button onclick="return confirm('Are you sure?')" type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                        <a href="{{ route('admin.peticiones.cambiarEstado', $peticion->id) }}" class="btn btn-danger">Cambiar Estado</a>
                    </div>
                </div>

            @endforeach
            {!! $peticiones->links() !!}
        </div>

    </div>

@endsection

