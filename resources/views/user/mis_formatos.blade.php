@extends('plantilla')
@section('title', 'Mis Formatos de Reevaluación')

@section('contenido')
<div class="container-fluid">
    <div class="row bg-primary d-flex align-items-center">
        <div class="col-8 col-sm-8 col-md-6 col-lg-9 py-4">
            <h2 class="text-white">Mis Formatos de Reevaluación</h2>
            <h5 class="text-white fw-bold"><i class="fa-solid fa-clipboard-check me-1"></i> Formatos asignados para evaluar proveedores</h5>
            @if (session('success'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('success')}}
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-white fw-bold p-2 rounded">
                    <i class="fa fa-exclamation-circle mx-2 text-danger"></i>
                    {{$errors->first()}}
                </div>
            @endif
        </div>
        <div class="col-4 col-sm-4 col-md-6 col-lg-3 text-end">
            <form action="{{route('cerrar.session')}}" method="POST">
                @csrf
                <button class="btn btn-primary text-danger text-white fw-bold">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </div>
    @include('user.assets.nav')
</div>

@php
    $obtenerIcono = function ($nombre) {
        $mapa = [
            'Recepción de MP' => 'fa-boxes',
            'Reactivos, Medios' => 'fa-flask',
            'Detergentes y Desinfectantes' => 'fa-soap',
            'Control de Plagas (Fumigación)' => 'fa-spray-can',
            'Control de Plagas' => 'fa-bug',
            'Fletes' => 'fa-truck',
            'Calibración' => 'fa-wrench',
            'Mantenimiento de Equipos' => 'fa-cogs',
            'Servicio de Mantenimiento' => 'fa-tools',
            'Capacitación' => 'fa-chalkboard-teacher',
            'Dictámenes y Estudios' => 'fa-file-alt',
            'Servicios de Laboratorio' => 'fa-microscope',
        ];
        foreach ($mapa as $clave => $icono) {
            if (str_contains($nombre, $clave)) return $icono;
        }
        return 'fa-file-lines';
    };
@endphp

<style>
    .menu-card {
        max-width: 95%;
        margin: 0 auto 2rem;
        background: white;
        padding: 2.5rem;
        box-shadow: 0 4px 24px rgba(0,0,0,0.12);
        border-radius: 8px;
    }
    .menu-card h1 { font-size: 1.5rem; font-weight: 700; }
    .menu-card .list-group-item {
        border-left: none;
        border-right: none;
        padding: 0.75rem 0;
    }
    .menu-card .list-group-item:first-child { border-top: none; }
    .menu-card .list-group-item:last-child { border-bottom: none; }
    .menu-card .list-group-item a {
        text-decoration: none;
        font-weight: 500;
        color: #1266f1;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .menu-card .list-group-item a:hover { color: #0a3d8f; }
</style>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-11">

            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                <div class="text-muted">
                    <i class="fa-solid fa-clipboard-list me-2"></i>
                    Seleccione el formato a evaluar
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('reevaluaciones.estadisticas.user') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="fa-solid fa-chart-pie me-1"></i>
                        Estadísticas
                    </a>
                    <a href="{{ route('reevaluaciones.historial.user') }}" class="btn btn-outline-primary btn-sm">
                        <i class="fa-solid fa-clock-rotate-left me-1"></i>
                        Mi historial de reevaluaciones
                    </a>
                </div>
            </div>

            <div class="menu-card">
                <div class="text-center mb-4">
                    <img src="{{ asset('img/pabsa.png') }}" alt="PABSA" height="60">
                    <h1 class="mt-2">Formatos de Reevaluación</h1>
                    <p class="text-muted small mb-0">Seleccione el formato a evaluar</p>
                </div>

                @if ($asignaciones->isEmpty() && $formatosArea->isEmpty())
                    <div class="text-center py-4">
                        <i class="fa-solid fa-folder-open text-muted mb-3" style="font-size: 3rem; opacity: 0.3;"></i>
                        <h6 class="text-muted fw-bold">No tienes formatos asignados</h6>
                        <p class="text-muted mb-0 small">Solicita a un administrador que te asigne formatos de reevaluación.</p>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($asignaciones as $asignacion)
                            @php
                                $formato = $asignacion->formato;
                            @endphp
                            <div class="list-group-item">
                                <a href="{{ route('reevaluaciones.llenar.formato', $formato->id) }}">
                                    <i class="fas {{ $obtenerIcono($formato->nombre) }} fa-fw"></i>
                                    <span class="flex-grow-1">
                                        {{ $formato->nombre }}
                                        <small class="d-block text-muted" style="font-weight: 400;">
                                            {{ $formato->codigo }} · Ver. {{ $formato->version }} · {{ $formato->vigencia }} · {{ $formato->criterios->count() }} criterios
                                        </small>
                                    </span>
                                    <i class="fa-solid fa-chevron-right fa-fw text-muted"></i>
                                </a>
                            </div>
                        @endforeach
                        @foreach ($formatosArea as $formato)
                            <div class="list-group-item">
                                <a href="{{ route('reevaluaciones.area.nueva', $formato->id) }}">
                                    <i class="fas {{ $obtenerIcono($formato->nombre) }} fa-fw"></i>
                                    <span class="flex-grow-1">
                                        {{ $formato->nombre }}
                                        <small class="d-block text-muted" style="font-weight: 400;">
                                            {{ $formato->codigo }} · Ver. {{ $formato->version }} · {{ $formato->vigencia }} · {{ $formato->criterios->count() }} criterios
                                        </small>
                                    </span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary me-2">Multi-área</span>
                                    <i class="fa-solid fa-chevron-right fa-fw text-muted"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @if (!$pendientes->isEmpty())
                <div class="card border-0 shadow-sm mt-2">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold">
                            <i class="fa-solid fa-hourglass-half text-warning me-2"></i>
                            Evaluaciones pendientes de tu área
                        </h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light border-bottom">
                                <tr>
                                    <th class="ps-4"><small class="text-muted fw-semibold text-uppercase">Folio</small></th>
                                    <th><small class="text-muted fw-semibold text-uppercase">Proveedor</small></th>
                                    <th><small class="text-muted fw-semibold text-uppercase">Formato</small></th>
                                    <th class="text-center pe-4"><small class="text-muted fw-semibold text-uppercase">Acción</small></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($pendientes as $p)
                                    <tr class="border-bottom">
                                        <td class="ps-4"><small class="fw-semibold">#{{ $p->id }}</small></td>
                                        <td><small>{{ $p->proveedor_nombre }}</small></td>
                                        <td><small>{{ $p->formato->nombre ?? '—' }}</small></td>
                                        <td class="text-center pe-4">
                                            <a href="{{ route('reevaluaciones.area.llenar', [$p->id_formato, $p->id]) }}" class="btn btn-sm btn-primary">
                                                <i class="fa-solid fa-pen me-1"></i>Completar mi parte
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
</div>
@endsection