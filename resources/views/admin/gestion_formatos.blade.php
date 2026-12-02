@extends('plantilla')
@section('title', 'Formatos de reevaluación')

@section('contenido')
<div class="container-fluid">
    <div class="row bg-primary d-flex align-items-center">
        <div class="col-10 col-sm-9 col-md-6 col-lg-9 py-4 text-white">
            <h1 class="mt-1">Gestión de formatos de reevaluación</h1>
            <h5 class="fw-bold"><i class="fa-solid fa-file-circle-check me-1"></i> Encabezados y códigos editables de los formatos</h5>
            @if (session('success'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('success')}}
                </div>
            @endif
            @if ($errors->any())
                <div class="text-white fw-bold">
                    <i class="fa fa-exclamation-circle mx-2"></i>
                    {{$errors->first()}}
                </div>
            @endif
        </div>
        <div class="col-2 col-sm-3 col-md-6 col-lg-3 text-end">
            <form action="{{route('cerrar.session')}}" method="POST">
                @csrf
                <button class="btn btn-primary text-danger text-white fw-bold">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </div>
    @include('admin.assets.nav')
</div>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">

            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4 gap-2">
                <h5 class="fw-bold mb-0">
                    <i class="fa-solid fa-layer-group text-primary me-2"></i>
                    Formatos registrados ({{ $formatos->count() }})
                </h5>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('reevaluaciones.asignacion.formatos') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fa-solid fa-user-check me-1"></i>Asignación a usuarios
                    </a>
                    <a href="{{ route('reevaluaciones.asignacion.por.formato') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fa-solid fa-file-circle-check me-1"></i>Asignación por formato
                    </a>
                    <a href="{{ route('reevaluaciones.estadisticas') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fa-solid fa-chart-pie me-1"></i>Estadísticas
                    </a>
                </div>
            </div>

            @if ($formatos->isEmpty())
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fa-solid fa-file-circle-xmark text-muted mb-3" style="font-size: 3.5rem; opacity: 0.3;"></i>
                        <h5 class="text-muted">No hay formatos registrados</h5>
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light border-bottom">
                                <tr>
                                    <th class="ps-4"><small class="text-muted fw-semibold text-uppercase">#</small></th>
                                    <th><small class="text-muted fw-semibold text-uppercase">Nombre</small></th>
                                    <th><small class="text-muted fw-semibold text-uppercase">Código</small></th>
                                    <th><small class="text-muted fw-semibold text-uppercase">Ver. / Vigencia</small></th>
                                    {{-- <th><small class="text-muted fw-semibold text-uppercase">Cálculo</small></th> --}}
                                    <th class="text-center"><small class="text-muted fw-semibold text-uppercase">Criterios</small></th>
                                    <th class="text-center"><small class="text-muted fw-semibold text-uppercase">Usuarios</small></th>
                                    <th class="text-center"><small class="text-muted fw-semibold text-uppercase">Estado</small></th>
                                    <th class="text-center pe-4"><small class="text-muted fw-semibold text-uppercase">Acciones</small></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($formatos as $i => $formato) 
                                    <tr class="border-bottom" style="display: none">
                                        <td class="ps-4"><small class="text-muted">{{ $i + 1 }}</small></td>
                                        <td>
                                             <small class="fw-semibold d-block">{{ $formato->nombre }}</small>
                                        </td>
                                        <td><span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">{{ $formato->codigo ?? '—' }}</span></td>
                                        <td>
                                            <small class="d-block">V. {{ $formato->version ?? '—' }}</small>
                                            <small class="text-muted">{{ $formato->vigencia ?? '—' }}</small>
                                        </td>
                                        {{-- <td>
                                            <span class="badge {{ $formato->tipo_calculo === 'ponderado' ? 'bg-info bg-opacity-10 text-info' : 'bg-secondary bg-opacity-10 text-muted' }} border">
                                                {{ $formato->tipo_calculo === 'ponderado' ? 'Ponderado' : 'Puntos' }}
                                            </span>
                                        </td> --}}
                                        <td class="text-center"><span class="badge bg-dark bg-opacity-10 text-dark">{{ $formato->criterios_count }}</span></td>
                                        <td class="text-center"><span class="badge bg-dark bg-opacity-10 text-dark">{{ $formato->usuarios_count }}</span></td>
                                        <td class="text-center">
                                            @if ($formato->activo)
                                                <span class="badge bg-success bg-opacity-10 text-success">Activo</span>
                                            @else
                                                <span class="badge bg-danger bg-opacity-10 text-danger">Inactivo</span>
                                            @endif
                                        </td>
                                        <td class="text-center pe-4">
                                            <a href="{{ route('reevaluaciones.vista.previa', $formato->id) }}" class="btn btn-sm btn-outline-secondary me-1" data-mdb-tooltip-init title="Vista previa">
                                                <i class="fa-solid fa-eye"></i>
                                            </a>
                                            <a href="{{ route('reevaluaciones.editar.formato', $formato->id) }}" class="btn btn-sm btn-outline-primary" data-mdb-tooltip-init title="Editar encabezado / código">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif

        </div>
    </div>
</div>
@endsection