@extends('plantilla')
@section('title', 'Encuesta')
    
@section('contenido')
<div class="container-fluid sticky-top">
    <div class="row bg-primary d-flex align-items-center">
        <div class="col-12 col-sm-12 col-md-6 col-lg-10  pt-2 text-white">
            <h3 class="mt-1 league-spartan">{{$encuesta->nombre}}</h3>
            @if (session('success'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('success')}}
                </div>
            @endif
            @if (session('editado'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('editado')}}
                </div>
            @endif
            @if (session('deleted'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('deleted')}}
                </div>
            @endif
            @if ($errors->any())
                <div class="text-white fw-bold bad_notifications">
                    <i class="fa fa-xmark-circle mx-2"></i>
                    {{$errors->first()}}
                </div>
            @endif
        </div>
        <div class="col-12 cl-sm-12 col-md-6 col-lg-2 text-center ">
            <form action="{{route('cerrar.session')}}" method="POST">
                @csrf 
                <button  class="btn btn-primary text-danger text-white fw-bold">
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
                            <i class="fa-solid fa-clipboard-question text-primary me-2"></i>
                            {{$encuesta->nombre}}
                        </h2>
                        <p class="text-muted mb-0">
                            <small>{{$encuesta->descripcion}}</small>
                        </p>
                    </div>
                    <div class="d-flex gap-2 mt-2 mt-md-0">
                        <button class="btn btn-info text-white" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#grafico">
                            <i class="fa-solid fa-chart-line me-2"></i>
                            Ver Gráficas
                        </button>
                        @if ($existe->isEmpty())
                            <button class="btn btn-primary" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#agregar_pregunta">
                                <i class="fa-solid fa-plus-circle me-2"></i>
                                Agregar Pregunta
                            </button>
                        @else
                            <button class="btn btn-secondary" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#encuesta_contestada">
                                <i class="fa-solid fa-lock me-2"></i>
                                Encuesta Contestada
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="container-fluid py-4" style="padding-bottom: 180px;">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">
            <!-- Header Card -->
            <!-- Two Column Layout -->
            <div class="row g-4">
                <!-- Columna 1: Preguntas -->
                <div class="col-12 col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="mb-0 fw-bold">
                                <i class="fa-solid fa-clipboard-question text-primary me-2"></i>
                                Preguntas de la Encuesta
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            @php
                                $numero_preguntas_cuantificables = 0;
                                $total_obtenido = 0;
                            @endphp

                            @if (!$preguntas->isEmpty())
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light border-bottom">
                                            <tr>
                                                <th class="ps-4" style="min-width: 200px;">
                                                    <small class="text-muted fw-semibold text-uppercase">Pregunta</small>
                                                </th>
                                                <th class="text-center" style="width: 120px;">
                                                    <small class="text-muted fw-semibold text-uppercase">Tipo</small>
                                                </th>
                                                <th class="text-center pe-4" style="width: 80px;">
                                                    <small class="text-muted fw-semibold text-uppercase">Acción</small>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($preguntas as $pregunta)
                                                <tr class="border-bottom">
                                                    <td class="ps-4">
                                                        <div class="d-flex align-items-center">
                                                            <div class="flex-shrink-0 me-3">
                                                                <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                                                                    <i class="fa-solid fa-question text-primary" style="font-size: 0.75rem;"></i>
                                                                </div>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <small class="text-dark fw-medium">
                                                                    {{$pregunta->pregunta}}
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td class="text-center">
                                                        @if ($pregunta->cuantificable === 1 || $pregunta->cuantificable === "on")
                                                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                                                                <i class="fa-solid fa-check-circle me-1"></i>
                                                                Cuantificable
                                                            </span>
                                                            @foreach ($pregunta->respuestas as $respuesta)
                                                                @php
                                                                    $numero_preguntas_cuantificables = $numero_preguntas_cuantificables + 1;
                                                                    $total_obtenido = $total_obtenido + $respuesta->respuesta;
                                                                @endphp
                                                            @endforeach
                                                        @else
                                                            <span class="badge bg-secondary bg-opacity-10 text-secondary border">
                                                                <i class="fa-solid fa-minus me-1"></i>
                                                                No cuantificable
                                                            </span>
                                                        @endif
                                                    </td>
                                                    <td class="text-center pe-4">
                                                        @if ($existe->isEmpty())
                                                            <button class="btn btn-sm btn-outline-danger" 
                                                                    data-mdb-tooltip-init 
                                                                    title="Eliminar pregunta" 
                                                                    data-mdb-ripple-init 
                                                                    data-mdb-modal-init 
                                                                    data-mdb-target="#elim{{$pregunta->id}}">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>
                                                        @else
                                                            <button class="btn btn-sm btn-outline-secondary" 
                                                                    disabled
                                                                    data-mdb-tooltip-init 
                                                                    title="La encuesta ya fue contestada">
                                                                <i class="fa-solid fa-lock"></i>
                                                            </button>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="card-body text-center py-5">
                                    <div class="mb-4">
                                        <i class="fa-solid fa-clipboard-question text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                                    </div>
                                    <h6 class="text-muted mb-2">No hay preguntas registradas</h6>
                                    <p class="text-muted mb-4">
                                        <small>Comienza agregando preguntas a esta encuesta.</small>
                                    </p>
                                    <button class="btn btn-primary btn-sm" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#agregar_pregunta">
                                        <i class="fa-solid fa-plus-circle me-2"></i>
                                        Agregar Pregunta
                                    </button>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Columna 2: Clientes y Respuestas -->
                <div class="col-12 col-lg-6">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="mb-0 fw-bold">
                                <i class="fa-solid fa-users text-primary me-2"></i>
                                Respuestas de Clientes
                            </h5>
                        </div>
                        <div class="card-body p-0">
                            @if (!$clientes->isEmpty())
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light border-bottom">
                                            <tr>
                                                <th class="ps-4" style="min-width: 150px;">
                                                    <small class="text-muted fw-semibold text-uppercase">Cliente</small>
                                                </th>
                                                <th style="min-width: 120px;">
                                                    <small class="text-muted fw-semibold text-uppercase">Línea</small>
                                                </th>
                                                <th style="min-width: 120px;">
                                                    <small class="text-muted fw-semibold text-uppercase">Fecha</small>
                                                </th>
                                                <th class="text-center pe-4" style="width: 140px;">
                                                    <small class="text-muted fw-semibold text-uppercase">Acción</small>
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($contestaciones as $c)
                                                <tr class="border-bottom">
                                                    <td class="ps-4">
                                                        <div class="d-flex align-items-center">
                                                            <div class="flex-shrink-0 me-3">
                                                                <div class="avatar-sm bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                                                                    <i class="fa-solid fa-user text-info" style="font-size: 0.75rem;"></i>
                                                                </div>
                                                            </div>
                                                            <div class="flex-grow-1">
                                                                <small class="fw-semibold text-dark d-block">
                                                                    {{ $c->cliente->nombre ?? 'Sin cliente' }}
                                                                </small>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25">
                                                            {{ $c->cliente->linea ?? '—' }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <small class="text-muted">
                                                            {{ \Carbon\Carbon::parse($c->created_at)->translatedFormat('d/m/Y') }}
                                                        </small>
                                                    </td>
                                                    <td class="text-center pe-4">
                                                        <a class="btn btn-sm btn-outline-primary" 
                                                           href="{{route('show.respuestas', ['cliente' => $c->id_cliente, 'encuesta' => $encuesta->id, 'contestacion' => $c->id])}}"
                                                           data-mdb-tooltip-init 
                                                           title="Ver respuestas de {{ $c->cliente->nombre ?? 'cliente' }} del {{ \Carbon\Carbon::parse($c->created_at)->translatedFormat('d/m/Y') }}">
                                                            <i class="fa-solid fa-eye me-1"></i>
                                                            Ver
                                                        </a>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="card-body text-center py-5">
                                    <div class="mb-4">
                                        <i class="fa-solid fa-users text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                                    </div>
                                    <h6 class="text-muted mb-2">Aún no hay respuestas</h6>
                                    <p class="text-muted mb-0">
                                        <small>Los clientes aún no han respondido esta encuesta.</small>
                                    </p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- Resultados Card fija al fondo de la pantalla -->
{{-- <div class="resultados-footer">
    <div class="resultados-footer-inner">
        <div class="row g-0 mt-2">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-0">
                        <div class="card-header bg-white border-bottom py-3">
                            <h5 class="mb-0 fw-bold">
                                <i class="fa-solid fa-medal text-primary me-2"></i>
                                Resultados de la Encuesta
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row g-4 justify-content-center">
                                <div class="col-12 col-md-4">
                                    <div class="text-center py-2 px-4 bg-light rounded">
                                        <div class="mb-2">
                                            <i class="fa-solid fa-trophy text-warning" style="font-size: 1.4rem;"></i>
                                        </div>
                                        <h6 class="text-muted fw-semibold mb-2">Puntuación Máxima</h6>
                                        @if ($numero_preguntas_cuantificables != 0)
                                            <h3 class="fw-bold text-primary mb-0">
                                                {{$numero_preguntas_cuantificables * 10}}
                                            </h3>
                                        @else
                                            <small class="text-muted">
                                                <i class="fa-solid fa-exclamation-circle me-1"></i>
                                                Sin respuestas
                                            </small>
                                        @endif
                                    </div>
                                </div>
                                
                                <div class="col-12 col-md-4">
                                    <div class="text-center py-2 px-4 bg-light rounded">
                                        <div class="mb-2">
                                            <i class="fa-solid fa-star text-success" style="font-size: 1.4rem;"></i>
                                        </div>
                                        <h6 class="text-muted fw-semibold mb-2">Puntuación Obtenida</h6>
                                        @if ($total_obtenido !== null && $total_obtenido > 0)
                                            <h3 class="fw-bold text-success mb-0">
                                                {{$total_obtenido}}
                                            </h3>
                                        @else
                                            <small class="text-muted">
                                                <i class="fa-solid fa-exclamation-circle me-1"></i>
                                                Sin respuestas
                                            </small>
                                        @endif
                                    </div>
                                </div>

                                <div class="col-12 col-md-4">
                                    <div class="text-center py-2 px-4 bg-light rounded">
                                        <div class="mb-2">
                                            <i class="fa-solid fa-percent text-info" style="font-size: 1.4rem;"></i>
                                        </div>
                                        <h6 class="text-muted fw-semibold mb-2">% Cumplimiento</h6>
                                        @if ($total_obtenido !== null && $total_obtenido > 0 && $numero_preguntas_cuantificables > 0)
                                            @php
                                                $porcentaje = round((($total_obtenido) / ($numero_preguntas_cuantificables * 10)) * 100, 2);
                                                $esCumplido = $porcentaje >= ($encuesta->meta_minima ?? 0);
                                            @endphp
                                            <h3 class="fw-bold {{ $esCumplido ? 'text-success' : 'text-danger' }} mb-0">
                                                {{ $porcentaje }}%
                                            </h3>
                                        @else
                                            <small class="text-muted">
                                                <i class="fa-solid fa-exclamation-circle me-1"></i>
                                                Sin respuestas
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div> --}}

<style>
    .avatar-sm {
        width: 32px;
        height: 32px;
    }

    .resultados-footer {
        position: fixed;
        bottom: 0;
        left: 0;
        right: 0;
        z-index: 1030;
        background-color: #ffffff;
        border-top: 1px solid rgba(0, 0, 0, .125);
        box-shadow: 0 -0.25rem 0.5rem rgba(0, 0, 0, .05);
    }

    .resultados-footer-inner {
        max-width: 1140px;
        margin: 0 auto;
        padding: 0 .75rem;
    }
    
    .table tbody tr {
        transition: background-color 0.2s ease;
    }
    
    .table tbody tr:hover {
        background-color: #f8f9fa !important;
    }
    
    .badge {
        font-size: 0.75rem;
        padding: 0.35rem 0.65rem;
    }
    
    .btn-sm {
        padding: 0.35rem 0.65rem;
    }
    
    @media (max-width: 768px) {
        .table-responsive {
            font-size: 0.875rem;
        }
        
        .avatar-sm {
            width: 28px;
            height: 28px;
        }
    }
</style>



<!-- Modal Encuesta Contestada -->
<div class="modal fade" id="encuesta_contestada" tabindex="-1" aria-labelledby="encuestaContestadaLabel" aria-hidden="true" data-mdb-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-warning text-dark border-0 py-3">
                <h5 class="modal-title fw-bold" id="encuestaContestadaLabel">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                    Encuesta Bloqueada
                </h5>
                <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <div class="text-center mb-4">
                    <div class="mb-3">
                        <i class="fa-solid fa-lock text-warning" style="font-size: 3rem;"></i>
                    </div>
                    <h6 class="fw-semibold">La encuesta ya tiene respuestas</h6>
                    <p class="text-muted mb-0 mt-3">
                        La encuesta ya fue respondida por clientes. Para mantener la integridad de los datos, no se pueden agregar, editar o eliminar preguntas.
                    </p>
                </div>
                <div class="d-flex justify-content-end">
                    <button type="button" class="btn btn-primary" data-mdb-ripple-init data-mdb-dismiss="modal">
                        Entendido
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>



<!-- Modal de Gráficas -->
<div class="modal fade" id="grafico" tabindex="-1" aria-labelledby="graficasModalLabel" aria-hidden="true" data-mdb-backdrop="static">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white border-0 py-3">
                <h5 class="modal-title fw-bold" id="graficasModalLabel">
                    <i class="fa-solid fa-chart-line me-2"></i>
                    Gráficas por Cliente
                </h5>
                <button type="button" class="btn-close btn-close-white" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <!-- Tabs de semestre -->
                <ul class="nav nav-pills nav-justified mb-3" id="semestresTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a data-mdb-tab-init class="nav-link fw-semibold {{ ($total_s1 > 0 || $total_s2 == 0) ? 'active' : '' }}" id="sem1-tab" href="#sem1-pane" role="tab" aria-controls="sem1-pane" aria-selected="{{ ($total_s1 > 0 || $total_s2 == 0) ? 'true' : 'false' }}">
                            <i class="fa-solid fa-calendar me-2"></i>
                            Enero - Junio
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a data-mdb-tab-init class="nav-link fw-semibold {{ ($total_s2 > 0 && $total_s1 == 0) ? 'active' : '' }}" id="sem2-tab" href="#sem2-pane" role="tab" aria-controls="sem2-pane" aria-selected="{{ ($total_s2 > 0 && $total_s1 == 0) ? 'true' : 'false' }}">
                            <i class="fa-solid fa-calendar me-2"></i>
                            Julio - Diciembre
                        </a>
                    </li>
                </ul>
                <!-- Tabs de semestre -->

                <!-- Tabs content de semestre -->
                <div class="tab-content" id="semestresContent" data-semestre-activo="{{ ($total_s1 > 0 || $total_s2 == 0) ? 'S1' : 'S2' }}">
                    <div class="tab-pane fade {{ ($total_s1 > 0 || $total_s2 == 0) ? 'show active' : '' }}" id="sem1-pane" role="tabpanel" aria-labelledby="sem1-tab">
                        @if($total_s1 > 0)
                        <div class="d-flex flex-wrap gap-3 mb-2 indicadores-semestre">
                            <div class="border rounded px-3 py-2 bg-light">
                                <small class="text-muted d-block">Promedio general</small>
                                <strong class="fs-5">{{ $promedio_s1 }} pts ({{ $pct_s1 }}%)</strong>
                            </div>
                            <div class="border rounded px-3 py-2 bg-light">
                                <small class="text-muted d-block">Clientes evaluados</small>
                                <strong class="fs-5"><i class="fa-solid fa-users me-1"></i>{{ $clientes_s1 }}</strong>
                            </div>
                            <div class="border rounded px-3 py-2 bg-light">
                                <small class="text-muted d-block">Preguntas cuantificables</small>
                                <strong class="fs-5">{{ $preguntas->where('cuantificable', 1)->count() }}</strong>
                            </div>
                        </div>
                        <ul class="nav nav-tabs nav-justified mb-3 border-bottom" id="graficasTabs1" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a data-mdb-tab-init class="nav-link fw-semibold active" id="tab-barras-1" href="#tabs-barras-1" role="tab" aria-controls="tabs-barras-1" aria-selected="true">
                                    <i class="fa-solid fa-chart-column me-2"></i>
                                    Gráfico de Barras
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a data-mdb-tab-init class="nav-link fw-semibold" id="tab-lineas-1" href="#tabs-lineas-1" role="tab" aria-controls="tabs-lineas-1" aria-selected="false">
                                    <i class="fa-solid fa-chart-line me-2"></i>
                                    Gráfico de Línea
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content" id="graficasContent1">
                            <div class="tab-pane show active" id="tabs-barras-1" role="tabpanel" aria-labelledby="tab-barras-1">
                                <div class="contenedor-barras" style="overflow-y:auto;">
                                    <div style="position:relative;height:340px;"><canvas id="chartBarrasS1"></canvas></div>
                                </div>
                            </div>
                            <div class="tab-pane" id="tabs-lineas-1" role="tabpanel" aria-labelledby="tab-lineas-1">
                                <div class="contenedor-linea" style="overflow-y:auto;">
                                    <div style="position:relative;height:340px;"><canvas id="chartLineaS1"></canvas></div>
                                </div>
                            </div>
                        </div>
                        @else
                            <div class="text-center p-5">
                                <i class="fa-solid fa-circle-info fa-3x text-muted mb-3"></i>
                                <p class="text-muted fs-5">Sin contestaciones en este semestre.</p>
                            </div>
                        @endif
                    </div>
                    <div class="tab-pane fade {{ ($total_s2 > 0 && $total_s1 == 0) ? 'show active' : '' }}" id="sem2-pane" role="tabpanel" aria-labelledby="sem2-tab">
                        @if($total_s2 > 0)
                        <div class="d-flex flex-wrap gap-3 mb-2 indicadores-semestre">
                            <div class="border rounded px-3 py-2 bg-light">
                                <small class="text-muted d-block">Promedio general</small>
                                <strong class="fs-5">{{ $promedio_s2 }} pts ({{ $pct_s2 }}%)</strong>
                            </div>
                            <div class="border rounded px-3 py-2 bg-light">
                                <small class="text-muted d-block">Clientes evaluados</small>
                                <strong class="fs-5"><i class="fa-solid fa-users me-1"></i>{{ $clientes_s2 }}</strong>
                            </div>
                            <div class="border rounded px-3 py-2 bg-light">
                                <small class="text-muted d-block">Preguntas cuantificables</small>
                                <strong class="fs-5">{{ $preguntas->where('cuantificable', 1)->count() }}</strong>
                            </div>
                        </div>
                        <ul class="nav nav-tabs nav-justified mb-3 border-bottom" id="graficasTabs2" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a data-mdb-tab-init class="nav-link fw-semibold active" id="tab-barras-2" href="#tabs-barras-2" role="tab" aria-controls="tabs-barras-2" aria-selected="true">
                                    <i class="fa-solid fa-chart-column me-2"></i>
                                    Gráfico de Barras
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a data-mdb-tab-init class="nav-link fw-semibold" id="tab-lineas-2" href="#tabs-lineas-2" role="tab" aria-controls="tabs-lineas-2" aria-selected="false">
                                    <i class="fa-solid fa-chart-line me-2"></i>
                                    Gráfico de Línea
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content" id="graficasContent2">
                            <div class="tab-pane show active" id="tabs-barras-2" role="tabpanel" aria-labelledby="tab-barras-2">
                                <div class="contenedor-barras" style="overflow-y:auto;">
                                    <div style="position:relative;height:340px;"><canvas id="chartBarrasS2"></canvas></div>
                                </div>
                            </div>
                            <div class="tab-pane" id="tabs-lineas-2" role="tabpanel" aria-labelledby="tab-lineas-2">
                                <div class="contenedor-linea" style="overflow-y:auto;">
                                    <div style="position:relative;height:340px;"><canvas id="chartLineaS2"></canvas></div>
                                </div>
                            </div>
                        </div>
                        @else
                            <div class="text-center p-5">
                                <i class="fa-solid fa-circle-info fa-3x text-muted mb-3"></i>
                                <p class="text-muted fs-5">Sin contestaciones en este semestre.</p>
                            </div>
                        @endif
                    </div>
                </div>
                <!-- Tabs content de semestre -->
            </div>
        </div>
    </div>
</div>

<style>
    #grafico .modal-dialog.modal-fullscreen {
        height: 100%;
    }

    #grafico .modal-dialog.modal-fullscreen .modal-content {
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    #grafico .modal-body {
        flex: 1 1 auto;
        min-height: 0;
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    #grafico .modal-body > .col-12,
    #grafico .modal-body > .py-3 {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-height: 0;
    }

    #grafico #semestresContent.tab-content {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-height: 0;
    }

    #grafico .tab-pane.show.active {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-height: 0;
    }

    #grafico .tab-pane.show.active .tab-content {
        display: flex;
        flex-direction: column;
        flex: 1;
        min-height: 0;
    }

    #grafico .contenedor-barras,
    #grafico .contenedor-linea {
        flex: 1;
        min-height: calc(100vh - 280px);
        overflow-y: auto;
    }

    #grafico .contenedor-barras > div,
    #grafico .contenedor-linea > div {
        position: relative;
    }

    #grafico #semestresTabs .nav-link,
    #grafico #graficasTabs1 .nav-link,
    #grafico #graficasTabs2 .nav-link {
        padding: .3rem .5rem;
        font-size: .8rem;
    }

    #grafico #semestresTabs,
    #grafico #graficasTabs1,
    #grafico #graficasTabs2 {
        margin-bottom: .5rem !important;
    }

    #grafico #semestresTabs .nav-link i,
    #grafico #graficasTabs1 .nav-link i,
    #grafico #graficasTabs2 .nav-link i {
        font-size: .75rem;
    }

    #grafico .indicadores-semestre {
        gap: .5rem !important;
        margin-bottom: .5rem !important;
    }

    #grafico .indicadores-semestre > div {
        padding: .25rem .6rem !important;
    }

    #grafico .indicadores-semestre small {
        font-size: .7rem;
    }

    #grafico .indicadores-semestre strong,
    #grafico .indicadores-semestre strong .fa-users {
        font-size: 1rem !important;
    }
</style>











{{-- Modales de Eliminación --}}
@foreach ($preguntas as $pregunta)
    <div class="modal fade" id="elim{{$pregunta->id}}" tabindex="-1" aria-labelledby="eliminarPreguntaLabel{{$pregunta->id}}" aria-hidden="true" data-mdb-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-danger text-white border-0 py-3">
                    <h5 class="modal-title fw-bold" id="eliminarPreguntaLabel{{$pregunta->id}}">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>
                        Confirmar Eliminación
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <i class="fa-solid fa-trash text-danger" style="font-size: 3rem;"></i>
                        </div>
                        <h6 class="fw-semibold">¿Estás seguro de eliminar esta pregunta?</h6>
                        <p class="text-muted mb-0 mt-3">
                            <strong>"{{$pregunta->pregunta}}"</strong>
                        </p>
                        <small class="text-muted d-block mt-2">
                            Esta acción no se puede deshacer.
                        </small>
                    </div>
                    <form action="{{route('pregunta.delete', $pregunta->id)}}" method="POST">
                        @csrf 
                        @method('DELETE')
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary flex-fill" data-mdb-ripple-init data-mdb-dismiss="modal">
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-danger flex-fill" data-mdb-ripple-init>
                                <i class="fa-solid fa-trash me-2"></i>
                                Eliminar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach







<!-- Modal Agregar Pregunta -->
<div class="modal fade" id="agregar_pregunta" tabindex="-1" aria-labelledby="agregarPreguntaLabel" aria-hidden="true" data-mdb-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white border-0 py-3">
                <h5 class="modal-title fw-bold" id="agregarPreguntaLabel">
                    <i class="fa-solid fa-plus-circle me-2"></i>
                    Agregar Pregunta
                </h5>
                <button type="button" class="btn-close btn-close-white" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <form action="{{route('pregunta.store', $encuesta->id)}}" method="post">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-outline" data-mdb-input-init>
                                <textarea class="form-control {{ $errors->first('pregunta') ? 'is-invalid' : '' }}" 
                                          id="pregunta" 
                                          name="pregunta" 
                                          rows="3"
                                          required>{{old('pregunta')}}</textarea>
                                <label class="form-label" for="pregunta">
                                    Escribe tu pregunta
                                    <span class="text-danger">*</span>
                                </label>
                                @if ($errors->first('pregunta'))
                                    <div class="invalid-feedback">
                                        {{ $errors->first('pregunta') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-check p-3 bg-light rounded">
                                <input type="checkbox" 
                                       name="cuantificable" 
                                       class="form-check-input" 
                                       id="cuantificable"
                                       value="1"
                                       {{old('cuantificable') ? 'checked' : ''}}>
                                <label class="form-check-label fw-semibold" for="cuantificable">
                                    <i class="fa-solid fa-calculator me-2"></i>
                                    Es cuantificable
                                </label>
                                <small class="text-muted d-block mt-1">
                                    Las preguntas cuantificables se evalúan numéricamente (1-10)
                                </small>
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="alert alert-info mb-0">
                                <i class="fa-solid fa-info-circle me-2"></i>
                                <small>
                                    <strong>Nota:</strong> Las preguntas de las encuestas para los clientes se evaluarán con: 
                                    <strong>una puntuación del 1 al 10.</strong>
                                    Por lo que se deben poner preguntas que se puedan contestar.
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-4">
                        <button type="button" class="btn btn-outline-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary" data-mdb-ripple-init>
                            <i class="fa-solid fa-save me-2"></i>
                            Guardar Pregunta
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>



@endsection


@section('scripts')

<script>
const minimo = 5;

const datosSemestres = [
    {
        etiquetas: @json($labels_s1),
        valores: @json($valores_s1),
        sufijo: 'S1'
    },
    {
        etiquetas: @json($labels_s2),
        valores: @json($valores_s2),
        sufijo: 'S2'
    }
];

const chartsInstances = {};

const pluginEtiquetasBarras = {
    id: 'etiquetasBarras',
    afterDatasetsDraw(grafico) {
        const { ctx, chartArea } = grafico;
        const escalaX = grafico.scales.x;
        const escalaY = grafico.scales.y;
        const dataset = grafico.data.datasets[0];
        if (!dataset || !escalaX || !escalaY || !chartArea) return;

        ctx.save();
        ctx.font = 'bold 11px Roboto, sans-serif';
        ctx.textBaseline = 'middle';

        dataset.data.forEach((valor, i) => {
            if (valor === undefined || valor === null) return;

            const xFin = escalaX.getPixelForValue(valor);
            const yCentro = escalaY.getPixelForValue(i);
            const texto = (Math.round(valor * 100) / 100) + '%';

            if (xFin + ctx.measureText(texto).width < chartArea.right - 4) {
                ctx.fillStyle = '#2c3e50';
                ctx.textAlign = 'left';
                ctx.fillText(texto, xFin + 6, yCentro);
            } else {
                ctx.fillStyle = '#ffffff';
                ctx.textAlign = 'right';
                ctx.fillText(texto, xFin - 6, yCentro);
            }
        });

        ctx.restore();
    }
};

const pluginBadgesLinea = {
    id: 'badgesLinea',
    afterDatasetsDraw(grafico) {
        const { ctx } = grafico;
        const escalaX = grafico.scales.x;
        const escalaY = grafico.scales.y;
        const dataset = grafico.data.datasets[0];
        if (!dataset || !escalaX || !escalaY) return;

        ctx.save();
        ctx.font = 'bold 9px Roboto, sans-serif';
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';

        dataset.data.forEach((valor, i) => {
            if (valor === undefined || valor === null) return;

            const x = escalaX.getPixelForValue(valor);
            const y = escalaY.getPixelForValue(i);
            const texto = (Math.round(valor * 100) / 100) + '%';

            ctx.fillStyle = '#000000';
            ctx.fillText(texto, x, y);
        });

        ctx.restore();
    }
};

function destruirSiExiste(canvasId) {
    if (chartsInstances[canvasId]) {
        chartsInstances[canvasId].destroy();
        delete chartsInstances[canvasId];
    }
}

function crearBarrasSemestre(etiquetas, valores, sufijo) {
    const canvas = document.getElementById('chartBarras' + sufijo);
    if (!canvas) return;

    const canvasId = 'chartBarras' + sufijo;
    destruirSiExiste(canvasId);

    const valoresPorcentaje = valores.map(v => v * 10);

    const colores = valoresPorcentaje.map(v =>
        v < minimo * 10 ? '#e74c3c' : '#2ecc71'
    );

    const contenedorScroll = canvas.closest('.contenedor-barras');
    const altoVisible = (contenedorScroll && contenedorScroll.clientHeight > 0) ? contenedorScroll.clientHeight : 340;
    canvas.parentElement.style.height = Math.max(altoVisible, etiquetas.length * 44) + 'px';

    chartsInstances[canvasId] = new Chart(canvas.getContext('2d'), {
    type: 'bar',
    plugins: [ pluginEtiquetasBarras ],
    data: {
        labels: etiquetas,
        datasets: [{
            label: 'Puntuación promedio por cliente (%)',
            data: valoresPorcentaje,
            backgroundColor: colores,
            borderColor: '#2c3e50',
            borderWidth: 1,
            barPercentage: 0.6,
            categoryPercentage: 0.7
        }]
    },
    options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            title: {
                display: true,
                text: 'Resultados de la encuesta por cliente (%)'
            }
        },
        scales: {
            x: {
                beginAtZero: true,
                max: 100,
                ticks: {
                    stepSize: 10,
                    callback: value => value + '%'
                }
            },
            y: {
                ticks: {
                    autoSkip: false,
                    font: {
                        size: 11
                    }
                }
            }
        }
    }
    });
}

function crearLineaSemestre(etiquetas, valores, sufijo) {
    const canvas = document.getElementById('chartLinea' + sufijo);
    if (!canvas) return;

    const canvasId = 'chartLinea' + sufijo;
    destruirSiExiste(canvasId);

    const valoresPorcentaje = valores.map(v => v * 10);

    const coloresPuntos = valoresPorcentaje.map(v =>
        v < minimo * 10 ? '#e74c3c' : '#2ecc71'
    );

    const contenedorScroll = canvas.closest('.contenedor-linea');
    const altoVisible = (contenedorScroll && contenedorScroll.clientHeight > 0) ? contenedorScroll.clientHeight : 340;
    canvas.parentElement.style.height = Math.max(altoVisible, etiquetas.length * 44) + 'px';

    chartsInstances[canvasId] = new Chart(canvas.getContext('2d'), {
        type: 'line',
        plugins: [ pluginBadgesLinea ],
        data: {
            labels: etiquetas,
            datasets: [{
                label: 'Puntuación promedio por cliente (%)',
                data: valoresPorcentaje,
                borderColor: '#2980b9',
                backgroundColor: 'rgba(52, 152, 219, 0.15)',
                fill: true,
                tension: 0.3,
                pointBackgroundColor: coloresPuntos,
                pointBorderColor: '#2c3e50',
                pointRadius: 12,
                pointHoverRadius: 14
            }]
        },
        options: {
            indexAxis: 'y',
            responsive: true,
            maintainAspectRatio: false,
            layout: {
                padding: {
                    right: 20,
                    top: 8
                }
            },
            scales: {
                x: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: value => value + '%'
                    }
                },
                y: {
                    ticks: {
                        autoSkip: false,
                        font: {
                            size: 11
                        }
                    }
                }
            }
        }
    });
}

function crearGrafica(etiquetas, valores, sufijo, tipo) {
    if (tipo === 'Barras') crearBarrasSemestre(etiquetas, valores, sufijo);
    else if (tipo === 'Linea') crearLineaSemestre(etiquetas, valores, sufijo);
}

let semestreActivo = document.getElementById('semestresContent').dataset.semestreActivo || 'S1';

function canvasDelSemestre(sufijo) {
    return ['chartBarras' + sufijo, 'chartLinea' + sufijo];
}

function renderizarSemestre(fuente) {
    const logs = [];

    const paneActivo = document.getElementById('sem' + (semestreActivo === 'S2' ? 2 : 1) + '-pane');
    const paneInactivo = document.getElementById(semestreActivo === 'S2' ? 'sem1-pane' : 'sem2-pane');
    if (paneActivo) paneActivo.classList.add('show', 'active');
    if (paneInactivo) paneInactivo.classList.remove('show', 'active');

    const body = document.querySelector('#grafico .modal-body');
    if (body) logs.push('body=' + Math.round(body.getBoundingClientRect().height));

    canvasDelSemestre(semestreActivo).forEach(canvasId => {
        const canvas = document.getElementById(canvasId);
        if (!canvas) return;
        const sufijo = canvasId.replace(/^chart(Barras|Linea)/, '');
        const datos = datosSemestres.find(d => d.sufijo === sufijo);
        if (!datos) return;
        const tipo = canvasId.match(/^chart(Barras|Linea)/)[1];

        const contenedorScroll = canvas.closest('.contenedor-barras, .contenedor-linea');
        const altoVisible = (contenedorScroll && contenedorScroll.clientHeight > 0) ? contenedorScroll.clientHeight : (window.innerHeight - 300);

        if (!chartsInstances[canvasId]) {
            crearGrafica(datos.etiquetas, datos.valores, sufijo, tipo);
        }
        canvas.parentElement.style.height = Math.max(340, altoVisible, datos.etiquetas.length * 44) + 'px';

        const instancia = chartsInstances[canvasId];
        if (instancia) {
            instancia.resize();
            const rect = canvas.getBoundingClientRect();
            logs.push(canvasId + '=' + Math.round(rect.width) + 'x' + Math.round(rect.height));
        }
    });
    console.log('[grafico] render(' + fuente + ') sem=' + semestreActivo + ' → ' + logs.join(' | '));
}

function intentarRenderizar(fuente) {
    [80, 400, 900].forEach(t => {
        setTimeout(() => {
            const modal = document.getElementById('grafico');
            if (!modal || !modal.classList.contains('show')) return;
            renderizarSemestre(fuente + '@' + t);
        }, t);
    });
}

document.addEventListener('DOMContentLoaded', () => renderizarSemestre('carga'));
window.addEventListener('resize', () => renderizarSemestre('window-resize'));

document.addEventListener('click', e => {
    const abrir = e.target.closest('[data-mdb-target="#grafico"]');
    if (abrir) {
        intentarRenderizar('abrir-modal');
        return;
    }
    const tabSem = e.target.closest('#sem1-tab, #sem2-tab');
    if (tabSem) {
        semestreActivo = tabSem.id === 'sem1-tab' ? 'S1' : 'S2';
        intentarRenderizar('cambiar-semestre');
        return;
    }
    const tabTipo = e.target.closest('#tab-barras-1, #tab-lineas-1, #tab-barras-2, #tab-lineas-2');
    if (tabTipo) {
        intentarRenderizar('cambiar-tipo');
    }
});

document.addEventListener('shown.bs.modal', e => {
    if (e.target && e.target.id === 'grafico') intentarRenderizar('shown-bs');
});

document.addEventListener('shown.mdb.modal', e => {
    if (e.target && e.target.id === 'grafico') intentarRenderizar('shown-mdb');
});

document.addEventListener('shown.bs.tab', () => {
    intentarRenderizar('tab-bs');
});

document.addEventListener('shown.mdb.tab', () => {
    intentarRenderizar('tab-mdb');
});
</script>

@endsection