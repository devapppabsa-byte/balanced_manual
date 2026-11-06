@extends('plantilla')
@section('title', 'Mi historial de reevaluaciones')

@section('contenido')
<div class="container-fluid">
    <div class="row bg-primary d-flex align-items-center">
        <div class="col-8 col-sm-8 col-md-6 col-lg-9 py-4">
            <h2 class="text-white">Mi historial de reevaluaciones</h2>
            <h5 class="text-white fw-bold"><i class="fa-solid fa-clock-rotate-left me-1"></i> Registros de evaluaciones realizadas a proveedores</h5>
            @if (session('success'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('success')}}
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

<style>
    .menu-card {
        max-width: 900px;
        margin: 0 auto;
        background: white;
        padding: 2.5rem;
        box-shadow: 0 4px 24px rgba(0,0,0,0.12);
        border-radius: 8px;
    }
    .menu-card h1 { font-size: 1.5rem; font-weight: 700; }
    .menu-card .list-group-item {
        border-left: none;
        border-right: none;
        padding: 0.85rem 0;
    }
    .menu-card .list-group-item:first-child { border-top: none; }
    .menu-card .list-group-item:last-child { border-bottom: none; }
    .menu-card .list-group-item a { text-decoration: none; color: #1266f1; }
    .menu-card .list-group-item a:hover { color: #0a3d8f; }
</style>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-lg-11">

            <div class="d-flex justify-content-between align-items-center flex-wrap mb-4">
                <div class="text-muted">
                    <i class="fa-solid fa-clock-rotate-left me-2"></i>
                    Reevaluaciones registradas
                </div>
                <a href="{{ route('reevaluaciones.mis.formatos') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fa-solid fa-arrow-left me-1"></i>
                    Mis formatos
                </a>
            </div>

            <div class="menu-card">
                <div class="text-center mb-3">
                    <img src="{{ asset('img/pabsa.png') }}" alt="PABSA" height="50">
                    <h1 class="mt-2">Reevaluaciones registradas</h1>
                    <p class="text-muted small mb-0">Evaluaciones realizadas a proveedores</p>
                </div>

                @if ($reevaluaciones->isEmpty())
                    <div class="text-center py-4">
                        <i class="fa-solid fa-box-archive text-muted mb-3" style="font-size: 3rem; opacity: 0.3;"></i>
                        <h6 class="text-muted fw-bold">Aún no has registrado reevaluaciones</h6>
                        <p class="text-muted mb-0 small">Entra a "Mis formatos" y elige un formato para evaluar a un proveedor.</p>
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($reevaluaciones as $r)
                            @php
                                $clase = $r->dictamen ? (['aprobado' => 'success', 'condicionado' => 'warning', 'no_aprobado' => 'danger'][$r->dictamen] ?? null) : null;
                                $involucrados = $r->formato->esPorArea() ? $r->departamentosInvolucrados() : collect();
                                $completados = $r->departamentosCompletados();
                            @endphp
                            <div class="list-group-item">
                                <a href="{{ route('reevaluaciones.detalle.user', $r->id) }}" class="d-flex align-items-center gap-3">
                                    <div class="text-center" style="min-width: 46px;">
                                        <i class="fa-regular fa-calendar text-muted"></i>
                                        <small class="d-block text-muted fw-semibold">{{ $r->fecha_evaluacion->format('d/m/Y') }}</small>
                                    </div>
                                    <div class="flex-grow-1">
                                        <span class="fw-semibold">{{ $r->proveedor_nombre }}</span>
                                        <small class="d-block text-muted">Folio #{{ $r->folioCodigo() }} · {{ $r->formato->nombre }} · {{ $r->formato->codigo }} / Ver. {{ $r->formato->version }}</small>
                                        @if ($r->producto)
                                            <small class="d-block text-muted">Producto: {{ $r->producto }}</small>
                                        @endif
                                    </div>
                                    @if ($involucrados->isNotEmpty())
                                        <span class="d-inline-flex gap-1">
                                            @foreach ($involucrados as $dep)
                                                @if ($completados->contains($dep->id))
                                                    <i class="fa-solid fa-circle-check text-success" data-mdb-tooltip-init title="{{ $dep->nombre }}"></i>
                                                @else
                                                    <i class="fa-regular fa-circle-check text-secondary" data-mdb-tooltip-init title="{{ $dep->nombre }}"></i>
                                                @endif
                                            @endforeach
                                        </span>
                                    @endif
                                    @if ($r->calificacion_total === null)
                                        <span class="badge fs-6 bg-secondary bg-opacity-10 text-secondary">En proceso</span>
                                    @else
                                        <span class="badge fs-6 {{ $r->calificacion_total >= 80 ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">{{ $r->calificacion_total }}</span>
                                    @endif
                                    @if ($clase === null)
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25">En proceso</span>
                                    @else
                                        <span class="badge bg-{{ $clase }} bg-opacity-10 text-{{ $clase }} border border-{{ $clase }} border-opacity-25">{{ ucfirst($r->dictamen) }}</span>
                                    @endif
                                    <span class="btn btn-sm btn-outline-primary">Ver</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

        </div>
    </div>
</div>
@endsection