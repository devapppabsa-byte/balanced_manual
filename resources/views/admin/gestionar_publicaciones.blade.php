@extends('plantilla')
@section('title', 'Publicaciones')

@section('contenido')

<div class="container-fluid sticky-top">

    <div class="row bg-primary d-flex align-items-center">
        <div class="col-12 col-sm-12 col-md-6 col-lg-10 pt-2 text-white">
            <h3 class="mt-1 league-spartan mb-0">Publicaciones</h3>
            <span>Muro para usuarios</span>

            @if (session('success'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('success')}}
                </div>
            @endif

            @if (session('eliminado'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('eliminado')}}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-white fw-bold p-2 rounded">
                    <i class="fa fa-exclamation-circle mx-2 text-danger"></i>
                    {{$errors->first()}}
                </div>
            @endif
        </div>

        <div class="col-12 cl-sm-12 col-md-6 col-lg-2 text-center">
            <form action="{{route('cerrar.session')}}" method="POST">
                @csrf
                <button class="btn btn-primary text-white fw-bold">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </div>

    @include('admin.assets.nav')

    <div class="row">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between flex-wrap">
                    <div>
                        <h2 class="mb-1 fw-bold">
                            <i class="fa-solid fa-newspaper text-primary me-2"></i>
                            Publicaciones
                        </h2>
                        <p class="text-muted mb-0">
                            <small>Crear publicaciones para el muro de usuarios</small>
                        </p>
                    </div>
                    <div class="mt-2 mt-md-0">
                        <a href="{{ route('publicaciones.create') }}" class="btn btn-primary">
                            <i class="fa-solid fa-plus-circle me-2"></i>
                            Nueva publicación
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">

            @if ($publicaciones->count())
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light border-bottom">
                                    <tr>
                                        <th class="ps-4">Título</th>
                                        <th>Posición</th>
                                        <th>Autor</th>
                                        <th>Fecha</th>
                                        <th>Adjuntos</th>
                                        <th>Link</th>
                                        <th class="text-center pe-4">Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($publicaciones as $publicacion)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-semibold">{{ $publicacion->titulo }}</div>
                                            </td>
                                            <td>
                                                @php
                                                    $pos = $publicacion->posicion === 'derecha' ? 'derecha' : 'centro';
                                                    $posLabel = $pos === 'derecha' ? 'Derecha' : 'Centro';
                                                    $posIcon = $pos === 'derecha' ? 'fa-align-right' : 'fa-align-center';
                                                @endphp
                                                <span class="badge bg-light text-dark border"><i class="fa-solid {{ $posIcon }} me-1"></i>{{ $posLabel }}</span>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $publicacion->admin ? $publicacion->admin->nombre : '-' }}</small>
                                            </td>
                                            <td>
                                                <small class="text-muted">{{ $publicacion->published_at ? $publicacion->published_at->format('d/m/Y H:i') : ($publicacion->created_at ? $publicacion->created_at->format('d/m/Y H:i') : '-') }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-light text-dark">{{ $publicacion->archivos->count() }}</span>
                                            </td>
                                            <td>
                                                @if ($publicacion->link)
                                                    <a href="{{ $publicacion->link }}" target="_blank" rel="noopener noreferrer" class="text-primary"><i class="fa-solid fa-link"></i></a>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center pe-4">
                                                <div class="d-flex align-items-center justify-content-center gap-2">
                                                    <a href="{{ route('publicaciones.edit', $publicacion) }}" class="btn btn-sm btn-outline-primary" data-mdb-tooltip-init title="Editar">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </a>
                                                    <button class="btn btn-sm btn-outline-danger" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#del_pub{{$publicacion->id}}" data-mdb-tooltip-init title="Eliminar">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                @foreach ($publicaciones as $publicacion)
                    <div class="modal fade" id="del_pub{{$publicacion->id}}" tabindex="-1" aria-hidden="true" data-mdb-backdrop="static">
                        <div class="modal-dialog modal-dialog-centered">
                            <div class="modal-content border-0 shadow-lg">
                                <div class="modal-header bg-danger text-white border-0 py-3">
                                    <h5 class="modal-title fw-bold"><i class="fa-solid fa-triangle-exclamation me-2"></i>Eliminar publicación</h5>
                                    <button type="button" class="btn-close btn-close-white" data-mdb-ripple-init data-mdb-dismiss="modal"></button>
                                </div>
                                <div class="modal-body py-4 text-center">
                                    <i class="fa-solid fa-trash text-danger mb-3" style="font-size: 3rem;"></i>
                                    <h6 class="fw-semibold">¿Eliminar "{{ $publicacion->titulo }}"?</h6>
                                    <p class="text-muted mb-0">También se eliminarán sus archivos adjuntos.</p>
                                </div>
                                <div class="modal-footer border-0">
                                    <button type="button" class="btn btn-outline-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">Cancelar</button>
                                    <form action="{{ route('publicaciones.destroy', $publicacion) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-danger"><i class="fa-solid fa-trash me-2"></i>Eliminar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach

                <div class="mt-3">
                    {{ $publicaciones->links() }}
                </div>
            @else
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fa-solid fa-newspaper text-muted mb-3" style="font-size: 4rem; opacity: 0.3;"></i>
                        <h5 class="text-muted mb-2">No hay publicaciones</h5>
                        <a href="{{ route('publicaciones.create') }}" class="btn btn-primary mt-3"><i class="fa-solid fa-plus-circle me-2"></i>Nueva publicación</a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection
