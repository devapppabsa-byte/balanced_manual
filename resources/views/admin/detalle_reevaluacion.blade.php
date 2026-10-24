@extends('plantilla')
@section('title', 'Detalle de reevaluación')

@section('contenido')
<div class="container-fluid print-hide">
    <div class="row bg-primary d-flex align-items-center">
        <div class="col-10 col-sm-9 col-md-6 col-lg-9 py-4 text-white">
            <h1 class="mt-1">Detalle de reevaluación</h1>
            <h5 class="fw-bold"><i class="fa-solid fa-file-circle-check me-1"></i> {{ $reevaluacion->formato->nombre }}</h5>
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
    @if (!empty($esUsuario) && $esUsuario)
        @include('user.assets.nav')
    @else
        @include('admin.assets.nav')
    @endif
</div>

@include('partials.pabsa_styles')

<div class="pabsa-bg">
    <div class="container">
        <a href="{{ route($volverRuta ?? (!empty($esUsuario) && $esUsuario ? 'reevaluaciones.historial.user' : 'reevaluaciones.estadisticas')) }}" class="btn btn-link btn-sm px-0 mb-2 no-print">
            <i class="fa-solid fa-arrow-left me-1"></i>Volver
        </a>

        @include('partials.documento_lectura', [
            'reevaluacion' => $reevaluacion,
            'detallesPorCriterio' => $detallesPorCriterio,
        ])
    </div>
</div>
@endsection