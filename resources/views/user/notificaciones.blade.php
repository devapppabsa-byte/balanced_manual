@extends('plantilla')

@section('title', 'Notificaciones')

@section('contenido')
<div class="container-fluid">
    <div class="row bg-primary d-flex align-items-center">
        <div class="col-12 py-4">
            <h2 class="text-white mb-1">Notificaciones</h2>
            <h5 class="text-white fw-bold mb-0">
                <i class="fa-solid fa-bell me-2"></i> Centro de notificaciones
            </h5>
        </div>
    </div>
    @include('user.assets.nav')
</div>

<div class="container bg-white py-4 mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="mb-0">Notificaciones</h4>
        <form action="{{ route('user.notificaciones.leer.todas') }}" method="POST">
            @csrf
            <button class="btn btn-sm btn-outline-primary" type="submit">Marcar todas como leídas</button>
        </form>
    </div>

    @if($notificaciones->isEmpty())
        <div class="alert alert-light border">No tienes notificaciones.</div>
    @else
        <div class="list-group">
            @foreach($notificaciones as $notificacion)
                @php
                    $data = $notificacion->data;
                    $titulo = $data['titulo'] ?? 'Nueva publicación';
                    $mensaje = $data['mensaje'] ?? '';
                    $publicacionId = $data['publicacion_id'] ?? null;
                    $leida = !is_null($notificacion->read_at);
                @endphp
                <a href="{{ route('user.notificaciones.abrir', $notificacion->id) }}" class="list-group-item list-group-item-action {{ $leida ? '' : 'list-group-item-primary' }}">
                    <div class="d-flex w-100 justify-content-between">
                        <h6 class="mb-1">{{ $titulo }}</h6>
                        <small>{{ $notificacion->created_at->diffForHumans() }}</small>
                    </div>
                    @if($mensaje)
                        <p class="mb-1">{{ $mensaje }}</p>
                    @endif
                    <small>{{ $leida ? 'Leída' : 'Sin leer' }}</small>
                </a>
            @endforeach
        </div>

        <div class="mt-3">
            {{ $notificaciones->links() }}
        </div>
    @endif
</div>
@endsection
