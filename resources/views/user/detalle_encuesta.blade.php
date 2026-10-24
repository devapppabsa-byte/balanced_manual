@extends('plantilla')
@section('title', 'Detalle encuesta')
@php
    use Carbon\Carbon;
@endphp
@section('contenido')


<div class="container-fluid">
    <div class="row bg-primary d-flex align-items-center justify-content-start ">
        <div class="col-12 col-sm-12 col-md-6 col-lg-10  py-4">
            <h2 class="text-white">
                <i class="fa-regular fa-file-lines"></i>
                {{Auth::user()->departamento->nombre}} - Cumplimiento Normativo
            </h2>
            <h5 class="text-white fw-bold" id="fecha"></h5>

            @if (session('success'))
                <div class="text-white fw-bold ">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('success')}}
                </div>
            @endif

            @if (session('actualizado'))
                <div class="text-white fw-bold ">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('actualizado')}}
                </div>
            @endif

            @if (session('eliminado'))
                <div class="text-white fw-bold ">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('eliminado')}}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-white  fw-bold p-2 rounded">
                    <i class="fa fa-xmark-circle mx-2  text-danger"></i>
                        No se agrego! <br> 
                    <i class="fa fa-exclamation-circle mx-2  text-danger"></i>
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
    @include('user.assets.nav')
</div> 


{{-- <button class="btn btn-danger flotante btn-lg " data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#grafico">
    <i class="fa-solid fa-chart-pie fa-4x "></i>
</button> --}}




{{-- <div class="container-fluid mt-3">

    <div class="row justify-content-around">
            <div class="col-12 col-sm-12 col-md-10 col-lg-5 m table-responsive bg-white p-5 rounded shadow-sm">
                <h3 class="text-center">
                    <i class="fa-solid fa-clipboard-question"></i>
                    {{$encuesta->nombre}}
                </h3>
                    @if (!$preguntas->isEmpty())
                        <table class="table border shadow-sm">
                            <thead class="table-primary border">
                                <th scope="col">Pregunta</th>
                                <th scope="col">Cuantificable</th>
                            </thead>
                            <tbody class="">
                    @endif
                                @php
                                    $numero_preguntas_cuantificables = 0;
                                    $total_obtenido = 0;
                                @endphp

                            @forelse ($preguntas as $pregunta)
                                <tr>

                                    <th>{{$pregunta->pregunta}}</th>
                                    @if ($pregunta->cuantificable === 0)
                                        <td>No</td>
                                    @else
                                        <td>Si</td>
                                        @forelse ($pregunta->respuestas as $respuesta)
                                            @php
                                                $numero_preguntas_cuantificables = $numero_preguntas_cuantificables + 1;
                                                $total_obtenido = $total_obtenido + $respuesta->respuesta ;
                                            @endphp
                                        @empty
                                            
                                        @endforelse
                                    @endif
                                </tr>
                            @empty
                                <div class="row justify-content-center border py-5">
                                
                                    <div class="col-12 text-center">
                                        <img src="{{asset('/img/iconos/empty.png')}}" class="img-fluid" alt="">
                                    </div>

                                    <div class="col-12 text-center">
                                        <i class="fa fa-exclamation-circle text-danger"></i>
                                        No cuenta con preguntas, pero las puedes agregar aqui.
                                    </div>
                                    
                                    <div class="col-12 text-center">
                                        <a class="btn btn-secondary btn-sm" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#agregar_pregunta">
                                            <i class="fa fa-plus"></i>
                                            Agregar Pregunta
                                        </a>
                                    </div>
                                </div>
                            @endforelse
                        </tbody>
                    </table>
            </div>
            
            <div class="col-12 col-sm-12 col-md-10 col-lg-5 mt-2 table-responsive bg-white p-5 rounded shadow-sm">
                <h3 class="text-center">
                    <i class="fa-solid fa-clipboard-list"></i>
                    Respuestas de los Clientes
                </h3>
                    @if (!$clientes->isEmpty())
                        <table class="table border shadow-sm">
                            <thead class="table-secondary border">
                                <th scope="col">Cliente</th>
                                <th scope="col">Linea</th>
                                <th scope="col">Respuestas</th>
                                
                            </thead>
                            <tbody class="">
                        
                    @endif
                            @forelse ($clientes as $cliente)
                                <tr>
                                        <th>{{$cliente->nombre}}</th>
                                        <td>{{$cliente->linea}}</td>

                                        <td class="form-group shadow-0">
                                            <a class="btn btn-light btn-sm" href="{{route('show.respuestas.usuario', ['cliente' => $cliente->id, 'encuesta' => $encuesta->id])}}">
                                                <i class="fa fa-eye mx-1"></i>
                                                Ver Respuestas
                                            </a>
                                        </td>


                                </tr>
                            @empty

                            <div class="row justify-content-center py-5 border">
                                <div class="col-12 text-center">
                                    <img src="{{asset('/img/iconos/empty.png')}}" class="img-fluid" alt="">
                                </div>
                                <div class="col-12 text-center">
                                    <i class="fa fa-exclamation-circle text-danger"></i>
                                    Aún no se cuenta con respuestas.
                                </div>
                            </div>

                            @endforelse
                        </tbody>
                    </table>
            </div>
            
    </div>

    <div class="row justify-content-center mt-2 d-flex align-items-center">

        <div class="col-12 col-sm-12 col-md-10 p-3 col-lg-10 mt-2 text-center bg-white border shadow shadow-sm rounded">
            <div class="row justify-content-around">
                <div class="col-12 text-center">
                    <h3>
                        <i class="fa-solid fa-medal"></i>
                        Resultados
                    </h3>
                </div>
                
                <div class="col-auto    border-bottom border-2 p-3">

                    <h5 class="fw-bold">Puntuación Maxima</h5>
                    @if ($numero_preguntas_cuantificables != 0)
                        <h4 class="fw-bold" id="puntuacion_maxima">
                            {{$numero_preguntas_cuantificables * 10}}
                        </h4>
                    @else
                        <h6>
                            <i class="fa fa-exclamation-circle text-danger"></i>
                            No hay respuestas resgistradas.
                        </h6>         
                    @endif
                        
                </div>
                
                <div class="col-auto   border-bottom border-2 p-3">
                    <h5 class="fw-bold">Puntuación Obtenida </h5>

                    @if ($total_obtenido !== null )
                        <h4 class="fw-bold" id="puntuacion_maxima">
                            {{$total_obtenido}}
                        </h4>
                    @else
                        <h6>
                            <i class="fa fa-exclamation-circle text-danger"></i>
                            No hay respuestas resgistradas.
                        </h6>         
                    @endif
                
                </div>

                <div class="col-auto   border-bottom border-2 p-3">
                    <h5 class="fw-bold">% Cumplimiento</h5>

                    @if ($total_obtenido !== null)
                        <h4 class="fw-bold" id="puntuacion_maxima">
                            @if ($total_obtenido>0)
                                {{round((( $total_obtenido) /($numero_preguntas_cuantificables * 10)) * 100, 3)}}
                            @else
                                0
                            @endif
                        </h4>
                    @else
                        <h6>
                            <i class="fa fa-exclamation-circle text-danger"></i>
                            No hay respuestas resgistradas.
                        </h6>         
                    @endif
                   
                </div>

            </div>
        </div>
    </div>

</div> --}}








<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">
            <!-- Header Card -->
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
                                {{-- <button class="btn btn-primary" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#agregar_pregunta">
                                    <i class="fa-solid fa-plus-circle me-2"></i>
                                    Agregar Pregunta
                                </button> --}}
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
                                    {{-- <p class="text-muted mb-4">
                                        <small>Comienza agregando preguntas a esta encuesta.</small>
                                    </p>
                                    <button class="btn btn-primary btn-sm" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#agregar_pregunta">
                                        <i class="fa-solid fa-plus-circle me-2"></i>
                                        Agregar Pregunta
                                    </button> --}}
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
                            @if (!$contestaciones->isEmpty())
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
                                                            {{ Carbon::parse($c->created_at)->translatedFormat('d/m/Y') }}
                                                        </small>
                                                    </td>
                                                    
                                                    <td class="text-center pe-4">
                                                        <a class="btn btn-sm btn-outline-primary" 
                                                           href="{{route('show.respuestas.usuario', ['cliente' => $c->id_cliente, 'encuesta' => $encuesta->id, 'contestacion' => $c->id])}}"
                                                           data-mdb-tooltip-init 
                                                           title="Ver respuestas de {{ $c->cliente->nombre ?? 'cliente' }} del {{ Carbon::parse($c->created_at)->translatedFormat('d/m/Y') }}">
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

<style>
    .avatar-sm {
        width: 32px;
        height: 32px;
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





{{-- 
<div class="modal fade" id="encuesta_contestada" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-mdb-backdrop="static">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header bg-danger py-4">
        <h3 class="text-white" id="exampleModalLabel">La encuesta ya tiene respuestas.</h3>
        <button type="button" class="btn-close " data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body py-4">

            <div class="row justify-content-center">

                <div class="col-12 col-sm-12 col-md-12 col-lg-10 text-center mt-3">
                    <i class="fa fa-exclamation-circle fa-4x text-danger"></i>
                </div>

                <div class="col-12 col-sm-12 col-md-12 col-lg-10 text-justify  text-justify mt-3">
                    <p class="">La encuesta ya fue respondida por lo que para mantener la integridad de los datos no se puede modificar la encuesta.</p>
                </div>

            </div>
        </div>
    </div>
  </div>
</div> --}}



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

    #grafico .modal-body > .col-12 {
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

    #grafico #semestresTabs .nav-link,
    #grafico [id^="ex1-"] .nav-link {
        padding: .3rem .5rem;
        font-size: .8rem;
    }

    #grafico #semestresTabs,
    #grafico [id^="ex1-"] {
        margin-bottom: .5rem !important;
    }

    #grafico #semestresTabs .nav-link i,
    #grafico [id^="ex1-"] .nav-link i {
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

<div class="modal fade" id="grafico" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-mdb-backdrop="static">
  <div class="modal-dialog modal-fullscreen">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title" id="exampleModalLabel">Gráfica</h5>
        <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
      </div>
        <div class="modal-body">
            <div class="col-12" >
                <!-- Tabs de semestre -->
                <ul class="nav nav-pills nav-justified mb-3" id="semestresTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <a data-mdb-tab-init class="nav-link fw-bold {{ ($total_s1 > 0 || $total_s2 == 0) ? 'active' : '' }}" id="sem1-tab" href="#sem1-pane" role="tab" aria-controls="sem1-pane" aria-selected="{{ ($total_s1 > 0 || $total_s2 == 0) ? 'true' : 'false' }}">
                            <i class="fa-solid fa-calendar me-2"></i>
                            Enero - Junio
                        </a>
                    </li>
                    <li class="nav-item" role="presentation">
                        <a data-mdb-tab-init class="nav-link fw-bold {{ ($total_s2 > 0 && $total_s1 == 0) ? 'active' : '' }}" id="sem2-tab" href="#sem2-pane" role="tab" aria-controls="sem2-pane" aria-selected="{{ ($total_s2 > 0 && $total_s1 == 0) ? 'true' : 'false' }}">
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
                        <ul class="nav nav-tabs nav-justified mb-3" id="ex1-s1" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a data-mdb-tab-init class="nav-link fw-bold h-4 text-dark active" id="ex3-tab-1-s1" href="#ex3-tabs-1-s1" role="tab" aria-controls="ex3-tabs-1-s1" aria-selected="true">
                                    <i class="fa-solid fa-chart-simple"></i>
                                    Grafico de Barras
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a data-mdb-tab-init class="nav-link fw-bold h-4 text-dark" id="ex3-tab-2-s1" href="#ex3-tabs-2-s1" role="tab" aria-controls="ex3-tabs-2-s1" aria-selected="false">
                                    <i class="fa fa-chart-line"></i>
                                    Grafico de Linea
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content" id="ex2-content-s1">
                            <div class="tab-pane show active" id="ex3-tabs-1-s1" role="tabpanel" aria-labelledby="ex3-tab-1-s1">
<div class="contenedor-barras" style="overflow-y:auto;">
                                <div style="position:relative;height:340px;"><canvas id="chartBarrasS1"></canvas></div>
                            </div>
                            </div>
                            <div class="tab-pane p-5" id="ex3-tabs-2-s1" role="tabpanel" aria-labelledby="ex3-tab-2-s1">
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
                        <ul class="nav nav-tabs nav-justified mb-3" id="ex1-s2" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a data-mdb-tab-init class="nav-link fw-bold h-4 text-dark active" id="ex3-tab-1-s2" href="#ex3-tabs-1-s2" role="tab" aria-controls="ex3-tabs-1-s2" aria-selected="true">
                                    <i class="fa-solid fa-chart-simple"></i>
                                    Grafico de Barras
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a data-mdb-tab-init class="nav-link fw-bold h-4 text-dark" id="ex3-tab-2-s2" href="#ex3-tabs-2-s2" role="tab" aria-controls="ex3-tabs-2-s2" aria-selected="false">
                                    <i class="fa fa-chart-line"></i>
                                    Grafico de Linea
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content" id="ex2-content-s2">
                            <div class="tab-pane show active" id="ex3-tabs-1-s2" role="tabpanel" aria-labelledby="ex3-tab-1-s2">
<div class="contenedor-barras" style="overflow-y:auto;">
                                <div style="position:relative;height:340px;"><canvas id="chartBarrasS2"></canvas></div>
                            </div>
                            </div>
                            <div class="tab-pane p-5" id="ex3-tabs-2-s2" role="tabpanel" aria-labelledby="ex3-tab-2-s2">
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
</div>






<!-- Aqui van a estar los ciclos que me generan los modales -->

@forelse ($preguntas as $pregunta)

    <div class="modal fade" id="elim{{$pregunta->id}}" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-mdb-backdrop="static">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
            <div class="modal-header bg-danger py-4">
                <h3 class="text-white" id="exampleModalLabel">¿Eliminar la pregunta {{$pregunta->pregunta}} ?</h3>
                <button type="button" class="btn-close " data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <form action="{{route('pregunta.delete', $pregunta->id)}}" method="POST">
                    @csrf @method('DELETE')
                    <button  class="btn btn-danger w-100 py-3" data-mdb-ripple-init>
                        <h6>Eliminar</h6>
                    </button>
                </form>
            </div>

            </div>
        </div>
    </div>
    
    @empty
    
    @endforelse






<div class="modal fade" id="agregar_pregunta" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-mdb-backdrop="static">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header bg-primary py-4">
        <h3 class="text-white" id="exampleModalLabel">Agregar Pregunta</h3>
        <button type="button" class="btn-close " data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body py-4">
        <form action="{{route('pregunta.store', $encuesta->id)}}" method="post">
            @csrf
            <div class="row justify-content-center">
                <div class="col-12 text-center">

                    <div class="form-group mt-2">
                        <div class="form-outline" data-mdb-input-init>
                            <input type="text" class="form-control form-control-lg {{ $errors->first('pregunta') ? 'is-invalid' : '' }} " id="pregunta" name="pregunta" required>
                            <label class="form-label" for="pregunta" >Escribe tu pregunta</label>
                        </div>
                    </div>

                    <div class="form-check mt-3 text-start">
                        <label for="cuantificable">Es cuantificable</label>
                        <input type="checkbox" name="cuantificable"  class="form-check-input" id="cuantificable">
                    </div>

                </div>

                <div class="col-12 text-justify  bg-light mt-3">
                    <small class="m-2">
                        <i class="fa fa-exclamation-circle mx-1"></i>
                        Recuerda que las preguntas de las encuestas para los clientes se evaluaran con: <b>un calificación del 1 al 10.</b>
                        Por lo que se deben poner preguntas que se puedan contestar.
                    </small>
                </div>

            </div>
        </div>
        <div class="modal-footer">
            <button  class="btn btn-primary w-100 py-3" data-mdb-ripple-init>
                <h6>Guardar</h6>
            </button>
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
        urls: @json($urls_s1),
        sufijo: 'S1'
    },
    {
        etiquetas: @json($labels_s2),
        valores: @json($valores_s2),
        urls: @json($urls_s2),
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

function crearBarrasSemestre(etiquetas, valores, sufijo, urls) {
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
        onClick: (evt, els) => {
            if (!els.length || !urls) return;
            const url = urls[els[0].index];
            if (!url) return;
            if (evt.native && (evt.native.ctrlKey || evt.native.metaKey)) { window.open(url, '_blank'); return; }
            window.location.href = url;
        },
        onHover: (evt, els) => {
            if (evt.native) evt.native.target.style.cursor = els.length ? 'pointer' : 'default';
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

function crearLineaSemestre(etiquetas, valores, sufijo, urls) {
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
            },
            onClick: (evt, els) => {
                if (!els.length || !urls) return;
                const url = urls[els[0].index];
                if (!url) return;
                if (evt.native && (evt.native.ctrlKey || evt.native.metaKey)) { window.open(url, '_blank'); return; }
                window.location.href = url;
            },
            onHover: (evt, els) => {
                if (evt.native) evt.native.target.style.cursor = els.length ? 'pointer' : 'default';
            }
        }
    });
}

function crearGrafica(etiquetas, valores, sufijo, tipo, urls) {
    if (tipo === 'Barras') crearBarrasSemestre(etiquetas, valores, sufijo, urls);
    else if (tipo === 'Linea') crearLineaSemestre(etiquetas, valores, sufijo, urls);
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
            crearGrafica(datos.etiquetas, datos.valores, sufijo, tipo, datos.urls);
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
    const tabTipo = e.target.closest('#ex3-tab-1-s1, #ex3-tab-2-s1, #ex3-tab-1-s2, #ex3-tab-2-s2');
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
