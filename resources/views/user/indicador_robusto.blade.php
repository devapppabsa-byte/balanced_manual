@extends('plantilla')
@section('title', 'Detalle del Indicador')
@section('contenido')
@php
    use Carbon\Carbon;
    use App\Models\InformacionInputPrecargado;
    use App\Models\MetaIndicador;
@endphp
<div class="container-fluid sticky-top ">

    <div class="row bg-primary d-flex align-items-center justify-content-start">
        <div class="col-12 col-sm-12 col-md-6 col-lg-10 pt-2">
            <h1 class="text-white league-spartan">{{$indicador->nombre}}</h1>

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

    <div class="row">
        
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body py-3 px-4">

                <form action="#" method="GET" id="filtro_analisis_datos">
                    <div class="d-flex flex-wrap align-items-end gap-3">

                        <!-- Fecha inicio -->
                        <div>
                            <label class="form-label small text-muted fw-semibold mb-1">Desde</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-0">
                                    <i class="fa-solid fa-calendar-days text-primary"></i>
                                </span>

                                <input type="date"
                                    name="fecha_inicio"
                                    value="{{ request('fecha_inicio') ?? now()->startOfYear()->format('Y-m-d') }}"
                                    class="form-control border-0 bg-light datepicker"
                                    onchange="this.form.submit()">
                            </div>
                        </div>

                        <!-- Fecha fin -->
                        <div>
                            <label class="form-label small text-muted fw-semibold mb-1">Hasta</label>
                            <div class="input-group input-group-sm">
                                <span class="input-group-text bg-light border-0">
                                    <i class="fa-solid fa-calendar-days text-danger"></i>
                                </span>
                                <input type="date"
                                    name="fecha_fin"
                                    value="{{ request('fecha_fin') ?? now()->format('Y-m-d') }}"
                                    class="form-control border-0 bg-light datepicker"
                                    onchange="this.form.submit()">
                            </div>
                        </div>

                        <div>
                    
                            <label class="form-label small text-muted fw-semibold mb-1">
                                <i class="fa fa-calendar"></i>
                                Selecciona un mes para mostrar</label>
                            <select class="form-select form-select-sm fw-bold" form="filtro_analisis_datos"  name="mostrar_mes" onchange="this.form.submit()">
                                <option value="" disabled {{ request('mostrar_mes') ? '' : 'selected' }}>
                                    Selecciona un mes.
                                </option>
                                @foreach ($fechas_seleccionar as $fecha)
                                    <option value="{{ $fecha }}" {{ request('mostrar_mes') == $fecha ? 'selected' : '' }}>
                                        {{Carbon::parse($fecha)->translatedFormat('F Y') }}
                                    </option>
                                @endforeach
                                
                            </select>
        
                        </div>

                        <div>
                    
                            <label class="form-label small text-muted fw-semibold mb-1">
                                <i class="fa fa-table"></i>
                                Selecciona un campo para graficar</label>
                            <select class="form-select form-select-sm fw-bold" form="filtro_analisis_datos" name="campos_a_graficar" onchange="this.form.submit()">
                                <option value="" disabled {{ request('campos_a_graficar') ? '' : 'selected' }}>
                                    Selecciona un campo a graficar.
                                </option>

                                @forelse ($campos_graficar as $campo)
                                    @if ($campo != 'Registro' && $campo != "comentario")
                                        <option value="{{ $campo }}"
                                            {{ request('campos_a_graficar') == $campo ? 'selected' : '' }}>
                                            {{ $campo }}
                                        </option>
                                    @endif
                                @empty
                                    <option value="">No hay datos</option>
                                @endforelse
                            </select>
        
                        </div>

                        <div>
                            <label class="form-label small text-muted fw-semibold mb-1">&nbsp;</label>
                            <a href="{{ route('comparar.indicador.usuario', $indicador->id) }}" class="btn btn-primary px-4">
                                <i class="fa-solid fa-scale-balanced me-1"></i>
                                Comparar con otro indicador
                            </a>
                            <button type="button" class="btn btn-outline-primary px-4" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#modal_campos_precargados">
                                <i class="fa-solid fa-table me-1"></i>
                                Campos precargados
                            </button>
                            <a href="{{ route('analizar.cruzados.vista.usuario', $indicador->id) }}" class="btn btn-dark px-4" style="display: none;">
                                <i class="fa-solid fa-robot me-1"></i>
                                Análisis con IA
                            </a>
                        </div>

                    </div>
                    {{-- <button type="submit" id="btn-trigger-form" style="display: none;"></button> --}}
                </form>

            </div>
        </div>
    </div>
</div>





{{-- boton flotante y modal de llenado de indicadores --}}
@php

    if(empty($ultima_carga_excel)){

        $fecha_excel = Carbon::parse("2026-01-20 12:51:28");
    }

    else{
        
        $fecha_excel = Carbon::parse($ultima_carga_excel->created_at);
    }


    if(empty($ultima_carga_indicador)){
        $fecha_indicador = Carbon::parse("2026-01-20 12:51:28");
    }
    else{
        $fecha_indicador = Carbon::parse($ultima_carga_indicador->fecha_periodo)->addMonth();
    }


    $carga_excel = $fecha_excel->format('Y-m') ?? '0000-00';    
    $carga_indicador = $fecha_indicador->format('Y-m') ?? '0000-00';
    $ahora = now()->format('Y-m') ?? '0000-00';
@endphp



  @if ($bloqueo_llenado === '1')

        <button class="btn btn-secondary flotante rounded btn-lg p-3" disabled>
            <i class="fa fa-ban"></i>
            Llenado bloqueado por el admin
        </button>

    @elseif ($activo_fecha_periodo === '1')

        <button class="btn btn-success flotante rounded btn-lg p-3" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#llenado_indicadores">
            <i class="fa fa-edit"></i>
            Llenar indicador del mes
        </button>

    @else

        @if ($carga_excel !== $ahora  || $carga_indicador === $ahora || $ya_llenado_periodo)

            @if ($carga_indicador === $ahora || $ya_llenado_periodo)

                    <button class="btn btn-danger  flotante" onclick="toastr.warning('{{'Ya se registro la información de este mes '}}', 'Aviso!')">
                        <i class="fa fa-plus"></i>
                        Ya se lleno el indicador este mes
                    </button>

            @endif
            @if ($carga_excel !== $ahora)

                    <button class="btn btn-primary  flotante" onclick="toastr.error('{{'El indicador aún no se puede llenar. Falta cargar información por parte del admin'}}', 'Error!')">
                        <i class="fa fa-plus"></i>
                        Llenar este Indicador (Aún no se carga el excel)
                    </button>

            @endif

        @else

            <button class="btn btn-success flotante rounded btn-lg p-3" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#llenado_indicadores">
                <i class="fa fa-edit"></i>
                Llenar indicador del mes
            </button>

        @endif

    @endif





<div class="modal fade" id="llenado_indicadores" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-mdb-backdrop="static">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header bg-primary py-4">
                <h3 class="text-white" id="exampleModalLabel">{{$indicador->nombre}}</h3>
                <button type="button" class="btn-close " data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Cloeesdasdse"></button>
            </div>
            <div class="modal-body py-4">

                <form id="formulario_llenado_indicadores" method="POST" action="{{route('llenado.informacion.indicadores', $indicador->id)}}" enctype="multipart/form-data" class="row gap-4 p-2 justify-content-center form-loader">
                    @csrf
                    @forelse ($campos_vacios as $campo_vacio)



                    <div class="col-11 col-sm-11 col-md-4 col-lg-3 mb-4">

                        <div class="p-3 rounded-4 shadow-sm border bg-white campos_vacios h-100">

                            {{-- Nombre del campo --}}
                            <label class="fw-semibold mb-2 text-dark">
                                {{$campo_vacio->nombre}}
                            </label>

                            {{-- Input --}}
                            <input  type="number" step="0.0001"  class="form-control form-control-sm" name="informacion_indicador[]" id="{{$campo_vacio->id_input}}" placeholder="Ingrese {{$campo_vacio->nombre}}" required min="-999999" >

                            {{-- Campos ocultos (NO se tocan) --}}
                            <input type="hidden" name="id_input[]" value="{{$campo_vacio->id}}">
                            <input type="hidden" name="tipo_input[]" value="{{$campo_vacio->unidad_medida}}">
                            <input type="hidden" name="id_input_vacio[]" value="{{$campo_vacio->id_input}}">
                            <input type="hidden" name="nombre_input_vacio[]" value="{{$campo_vacio->nombre}}">

                            {{-- Descripción --}}
                            <div class="mt-2 p-2 bg-light rounded-3">
                                <small class="text-muted">
                                    {{$campo_vacio->descripcion}}
                                </small>
                            </div>

                        </div>

                    </div>

                    @empty
                        <div class="col-11 border border-4 p-5 text-center">
                            <h2>
                                <i class="fa fa-exclamation-circle text-danger"></i>
                                No se encontraron datos
                            </h2>
                        </div>
                    @endforelse



                    @if (!$campos_vacios->isEmpty() )
                              
                    
                    @if ($activo_fecha_periodo === '1')

                    <div class="col-12">
                            <div class="form-group">
                                <label class="fw-bold">Periodo (mes a registrar)</label>
                                <input type="date" name="fecha_periodo" class="form-control" value="{{ $fecha_indicador->format('Y-m-d') }}" required>
                            </div>
                      </div>

                    @endif
                    
                    <div class="col-12 bg-light p-3 rounded ql-toolbar">
                            <label> <i class="fa fa-table"></i> Información extra para el Indicador: </label>

                        <div class="form-group">
                            <div id="editor_info_extra"></div>
                            <input type="hidden" name="info_extra" id="info_extra">
                        </div>

                        </div>

                        <div class="col-12 bg-light p-3 rounded">
                            <label class="fw-bold"> <i class="fa fa-paperclip"></i> Archivo adjunto: </label>

                            <div class="form-group">
                                <input type="file" name="archivo_adjunto" class="form-control" accept=".pdf,.jpg,.bmp,.webp,.docx,.pptx,.xlsx">
                                <small class="text-muted d-block mt-2">
                                    <i class="fa fa-info-circle"></i> Tamaño máximo: <strong>25 MB</strong>.
                                    Formatos permitidos: PDF, JPG, BMP, WEBP, DOCX, PPTX, XLSX.
                                </small>
                            </div>
                        </div>
                </form>

                <div class="row justify-content-center bg-light  rounded p-4">
                    <div class="col-12">
                        <i class="fa fa-exclamation-circle"></i>
                        <span class="fw-bold">Descripción:</span>
                    </div>
                    <div class="col-12">
                        <span>{{$indicador->descripcion}}</span>
                    </div>
                </div>
            </div>


            <div class="modal-footer">
                <button  class="btn btn-primary w-100 py-3" form="formulario_llenado_indicadores" data-mdb-ripple-init>
                    <h6>Guardar</h6>
                </button>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- boton flotante y modal de llenado de indicadores --}}


@if (!empty($ultimo_mes))
{{-- Datos de los indicadores, solo el numerito final y se agregara un modal  para ver los detalles --}}

@php
    $semaforo="";
    $campo_comentario = $campos_llenos->firstWhere('nombre_campo', 'comentario');
    if($indicador->tipo_indicador == "riesgo"){

        if($indicador->meta_esperada <= $ultimo_mes->informacion_campo){
            $semaforo = "bg-danger";
        }
        if($indicador->meta_esperada > $ultimo_mes->informacion_campo){
            $semaforo = "bg-success";
        }
    }

    if($indicador->tipo_indicador == "normal"){

        if($indicador->meta_esperada < $ultimo_mes->informacion_campo){
            $semaforo = "bg-success";
        }
        if($indicador->meta_esperada >= $ultimo_mes->informacion_campo){
            $semaforo = "bg-danger";

        }
    }


@endphp



<!-- Modal -->
<div class="modal fade" id="modal_info_extra" tabindex="-1" aria-labelledby="modalInfoExtraLabel" aria-hidden="true">
  <div class="modal-dialog modal-fullscreen modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-primary text-white py-3">
        <h5 class="modal-title" id="modalInfoExtraLabel">
            <i class="fa-solid fa-circle-info me-2"></i> Información Extra
            <small class="d-block fw-light text-white-50">
                {{ request('mostrar_mes') ? Carbon::parse(request('mostrar_mes'))->translatedFormat('F Y') : Carbon::parse($ultimo_mes->fecha_periodo)->translatedFormat('F Y') }}
            </small>
        </h5>
        <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <div class="row justify-content-center g-3">

            @php
                $registro = "";
                $nombre_registro = "";
                $campo_comentario = $campos_llenos->firstWhere('nombre_campo', 'comentario');
                $prev_tipo = null;
                $etiquetas = [
                    'resultado'  => 'Resultado',
                    'referencia' => 'Referencias',
                    'datos'      => 'Datos',
                ];
                $campos_llenos = $campos_llenos->sortBy(function ($campo) {
                    if ($campo->final == 'on')        return 0;
                    if ($campo->referencia == 'on')   return 1;
                    return 2;
                });
            @endphp

            @forelse ($campos_llenos as $campo_lleno)
                @if ($campo_lleno->nombre_campo == "Registro")
                    @php
                        $nombre_registro = $campo_lleno->nombre_campo;
                        $registro = $campo_lleno->informacion_campo;
                    @endphp
                @elseif ($campo_lleno->nombre_campo == 'comentario')
                @else
                    @php
                        $es_final = $campo_lleno->final == 'on';
                        $es_referencia = $campo_lleno->referencia == 'on';
                        $tipo = $es_final ? 'resultado' : ($es_referencia ? 'referencia' : 'datos');
                    @endphp
                    @if ($tipo !== $prev_tipo)
                        @if ($prev_tipo !== null)
                            <div class="w-100"></div>
                        @endif
                        <div class="col-12 fw-bolder text-uppercase small text-muted mt-2">
                            {{ $etiquetas[$tipo] }}
                        </div>
                        @php $prev_tipo = $tipo; @endphp
                    @endif
                    <div class="{{ $es_final ? 'col-12' : ($es_referencia ? 'col-6 col-md-4 col-xxl-3' : 'col-6 col-md-3 col-xxl-2') }}">
                        <div class="card h-100 {{ $es_final ? $semaforo : ($es_referencia ? 'bg-primary text-white border-0 shadow-sm' : 'bg-light border-0 shadow-sm') }}">
                            <div class="card-body py-2 text-center">
                                @if ($es_referencia)
                                    <div class="text-uppercase small fw-bold mb-1" style="opacity:.85">
                                        <i class="fa-solid fa-eye"></i> Referencia
                                    </div>
                                @endif
                                <div class="fw-bold {{ $es_final ? 'h4' : ($es_referencia ? 'h5' : '') }} {{ ($es_final || $es_referencia) ? 'text-white' : 'text-dark' }}">
                                    {{ $campo_lleno->nombre_campo }}
                                </div>
                                <div class="fw-bold {{ $es_final ? 'fs-1' : ($es_referencia ? 'fs-3' : 'fs-4') }} {{ ($es_final || $es_referencia) ? 'text-white' : 'text-primary' }}">
                                    @if($campo_lleno->unidad_medida === 'pesos')
                                        $ {{ number_format($campo_lleno->informacion_campo, 2) }}
                                    @elseif($campo_lleno->unidad_medida === 'porcentaje')
                                        {{ number_format($campo_lleno->informacion_campo, 2) }} %
                                    @elseif($campo_lleno->unidad_medida === 'dias')
                                        {{ number_format($campo_lleno->informacion_campo, 2) }} Días
                                    @elseif($campo_lleno->unidad_medida === 'toneladas')
                                        {{ number_format($campo_lleno->informacion_campo, 2) }} Ton.
                                    @else
                                        {{ round($campo_lleno->informacion_campo, 2) }}
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
            @empty
            @endforelse

            @if ($nombre_registro)
                <div class="col-12 d-flex align-items-center justify-content-between small fw-bold text-muted py-2">
                    <span class="text-start">
                        <i class="fa fa-edit"></i>
                        {{ $nombre_registro }}: {{ $registro }}
                    </span>
                </div>
            @endif

        </div>

        @if ($campo_comentario)
            <div class="ck-content mt-4">
                {!! $campo_comentario->informacion_campo !!}
            </div>
        @endif

        @if (!empty($adjunto))
            <div class="mt-4 p-3 border rounded bg-light">
                <div class="fw-bold text-dark mb-2">
                    <i class="fa-solid fa-paperclip"></i> Archivo adjunto
                </div>
                @php
                    $adjunto_url = Storage::url($adjunto->evidencia);
                    $adjunto_nombre = $adjunto->nombre_archivo;
                @endphp
                @if (substr($adjunto->evidencia, -4) === ".pdf")
                    <a href="{{ $adjunto_url }}" target="_blank" data-mdb-tooltip-init title="{{ $adjunto_nombre }}">
                        <i class="fa-regular fa-file-pdf text-danger me-2"></i>
                        <span class="text-truncate">{{ $adjunto_nombre }}</span>
                    </a>
                @elseif (substr($adjunto->evidencia, -4) === ".jpg" || substr($adjunto->evidencia, -4) === ".bmp" || substr($adjunto->evidencia, -5) === ".webp")
                    <a href="{{ $adjunto_url }}" target="_blank" data-mdb-tooltip-init title="{{ $adjunto_nombre }}">
                        <i class="fa-regular fa-file-image text-primary me-2"></i>
                        <span class="text-truncate">{{ $adjunto_nombre }}</span>
                    </a>
                @else
                    <a href="{{ $adjunto_url }}" download="{{ $adjunto_nombre }}" data-mdb-tooltip-init title="{{ $adjunto_nombre }}">
                        <i class="fa-regular fa-file text-secondary me-2"></i>
                        <span class="text-truncate">{{ $adjunto_nombre }}</span>
                    </a>
                @endif
            </div>
        @endif
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
<div class="container-fluid mt-3">
    <div class="row justify-content-center mt-3">
        <div class="col-12">
            <div class="row justify-content-center">
                <div class="col-3 text-center my-1">
                    <h6 class="py-1 text-dark bg-white p-0 rounded-pill fw-bolder">
                        <i class="fa-solid fa-bullseye text-danger"></i>
                        {{ ($indicador->tipo_indicador == 'normal') ? 'Meta' : 'Limite' }}
                        @if($indicador->unidad_medida === 'pesos')
                            $ {{ $indicador->meta_esperada }}
                        @elseif($indicador->unidad_medida === 'porcentaje')
                            {{ $indicador->meta_esperada }}%
                        @elseif($indicador->unidad_medida === 'dias')
                            {{ $indicador->meta_esperada }} Días
                        @elseif($indicador->unidad_medida === 'toneladas')
                            {{ $indicador->meta_esperada }} Ton.
                        @else
                            {{ $indicador->meta_esperada }}
                        @endif
                    </h6>
                </div>
            </div>
        </div>

        <div class="col-8 col-md-6 col-xxl-4 {{ $ultimo_mes->id_movimiento }}">
            <button type="button"
                    class="w-100 border-0 bg-transparent p-0"
                    data-mdb-ripple-init
                    data-mdb-modal-init
                    data-mdb-target="#modal_info_extra">

                <div class="card h-100 {{ $semaforo }}">
                    <div class="card-body py-2 text-center h5">
                        <div class="fw-bold text-white">
                            @if ($campo_comentario)
                                <i class="fa-solid fa-circle-info me-1"></i>
                            @endif
                            {{ $ultimo_mes->nombre_campo }}
                        </div>

                        <div class="fw-bold text-white fs-1">
                            @if($indicador->unidad_medida === 'pesos')
                                ${{ number_format($ultimo_mes->informacion_campo, 2) }}
                            @elseif($indicador->unidad_medida === 'porcentaje')
                                {{ round($ultimo_mes->informacion_campo, 2) }}%
                            @elseif($indicador->unidad_medida === 'dias')
                                {{ round($ultimo_mes->informacion_campo, 2) }} Días
                            @elseif($indicador->unidad_medida === 'toneladas')
                                {{ round($ultimo_mes->informacion_campo, 2) }} Ton.
                            @else
                                {{ round($ultimo_mes->informacion_campo, 2) }}
                            @endif
                        </div>

                        <div class="text-white text-capitalize small fw-semibold fs-2">
                            {{ Carbon::parse($ultimo_mes->fecha_periodo)->translatedFormat('F Y') }}
                        </div>
                    </div>
                </div>
            </button>
        </div>
    </div>
</div>


        <div class="col-10 text-center">

            @php
                $idMovimientoEliminar = $ultimo_mes->id_movimiento;
                $esMesVigente = \Carbon\Carbon::parse($ultimo_mes->fecha_periodo)->isSameMonth(\Carbon\Carbon::now()->subMonth());
            @endphp

            <button class="btn btn-dark w-20 btn-sm" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#e{{$idMovimientoEliminar}}">
                <i class="fa fa-trash"></i>
            </button>

            <div class="modal fade" id="e{{$idMovimientoEliminar}}" tabindex="-1" aria-labelledby="eliminarRegistroLabel{{$idMovimientoEliminar}}" aria-hidden="true" data-mdb-backdrop="static">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-danger text-white border-0 py-3">
                            <h5 class="modal-title fw-bold" id="eliminarRegistroLabel{{$idMovimientoEliminar}}">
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
                                <h6 class="fw-semibold">¿Estás seguro de eliminar este registro?</h6>
                                <p class="text-muted mb-0">
                                    <strong>{{$ultimo_mes->nombre_campo}}</strong>
                                </p>
                                <small class="text-muted d-block mt-2">
                                    Esta acción no se puede deshacer.
                                </small>
                            </div>
                            <form action="{{route('borrar.info.indicador.admin', $idMovimientoEliminar)}}" method="POST">
                                @csrf @method('DELETE')
                                @if(!$esMesVigente)
                                <div class="mb-3 text-start">
                                    <label class="form-label fw-semibold small mb-1">Correo del administrador</label>
                                    <input type="email" name="email" class="form-control" placeholder="admin@empresa.com" required>
                                </div>
                                <div class="mb-3 text-start">
                                    <label class="form-label fw-semibold small mb-1">Contraseña del administrador</label>
                                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                                </div>
                                <small class="text-danger d-block mb-3">
                                    <i class="fa-solid fa-shield-halved me-1"></i>
                                    Se requiere autorización de un administrador para eliminar registros.
                                </small>
                                @endif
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


        </div>


            
    </div>
</div>


{{-- Datos de los indicadores, solo el numerito final y se agregara un modal  para ver los detalles --}}
@endif







<div class="container-fluid">

    @if (isset($resultado['tendencia']))
   

            {{-- @if($resultado['mensaje'])
                <div class="row justify-content-center border me-1">
                    <div class="col-12 bg-white mt-3 p-3 ">
                        <div class="row g-2">
                            <div class="col-12 my-2">
                                <h5 class="fw-bold">
                                    <i class="fa-regular fa-message"></i>
                                    Mensaje:
                                </h5>
                            </div>

                            <div class="col-12">
                                <div class="card-body text-center text-white ">
                                    @if(($resultado['mensaje']))
                                    <div class="alert alert-info py-2 border-dashed border-info h-3">
                                        <i class="fa-solid fa-comment-dots"></i>
                                           <b> {{ $resultado['mensaje'] }} </b> <br> en el periodo seleccionado.
                                    </div>
                                    @endif                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            @endif --}}




    <div class="row justify-content-center px-2">


        <div class="col-12 col-sm-12 col-md-12 col-lg-6">
            <div class="row">

                <div class="col-12 p-1 bg-white mt-3 p-3">
        <!-- BOTÓN + GRAFICA 1 -->
                        {{--esto afecta a todos los nombre de las graficas --}}
                              @php
                                    $tipos = [
                                        "g" => "<i class='fa-solid fa-city'></i> Indicador General",
                                        "p" => "<i class='fa-solid fa-cow'></i> Pecuarios",
                                        "m" => "<i class='fa-solid fa-dog'></i> Mascotas",
                                    ];
                            @endphp

                    <h4>{{ request('campos_a_graficar') ? request('campos_a_graficar') : 'Gráfico de Barras + Linea'  }} |

                        {!!  
                            empty($indicador->planta)
                                ? "<i class='fa-solid fa-circle-exclamation'></i> Sin asignación"
                                : ($tipos[strtolower($indicador->planta)] 
                                    ?? " <i class='fa-solid fa-industry'></i> Planta {$indicador->planta}")
                        !!}
                        
                    </h4>
                    <canvas id="grafico"></canvas>

                </div>

                <div class="col-12 p-1 bg-white mt-3 p-3">

                    <h4>{{ request('campos_a_graficar') ? request('campos_a_graficar') : 'Gráfico de Dona'  }} |

                        {!!  
                            empty($indicador->planta)
                                ? "<i class='fa-solid fa-circle-exclamation'></i> Sin asignación"
                                : ($tipos[strtolower($indicador->planta)] 
                                    ?? " <i class='fa-solid fa-industry'></i> Planta {$indicador->planta}")
                        !!}
                        
                    </h4>
                    <canvas id="graficoPie"></canvas>
                </div>

            </div>
        </div>


        <div class="col-12 col-sm-12 col-md-9 col-lg-6 ">


            <div class="row justify-content-center border ms-1">
                <div class="col-12 p-1 bg-white mt-3 p-3">
                    <h4>{{ request('campos_a_graficar') ? request('campos_a_graficar') : 'Gráfico de Tendencia'  }} |

                        {!!  
                            empty($indicador->planta)
                                ? "<i class='fa-solid fa-circle-exclamation'></i> Sin asignación"
                                : ($tipos[strtolower($indicador->planta)] 
                                    ?? " <i class='fa-solid fa-industry'></i> Planta {$indicador->planta}")
                        !!}
                        
                    </h4>
                    <canvas id="graficoLine"></canvas>
                </div>
            </div>
                <div class="col-12 bg-white mt-3 p-3 shadow-sm">
                    <div class="row">
                        <div class="col-12 my-2">
                            <h5 class="fw-bold">
                                <i class="fa-solid fa-calendar"></i>
                                Promedios Anuales:
                            </h5>
                        </div>

                            @forelse ($promedios as $promedio)
                                <div class="col-12 col-sm-6 col-md-5 col-lg-4 mt-1">
                                    <div class="card shadow-sm bg-info text-white border-0 h-100 text-center">
                                        <div class="card-body  py-3">
                                            <span class="text-white d-block mb-1">
                                                <i class="fa-solid fa-calendar-days"></i>                                            
                                                Promedio Anual
        
                                            </span>

                                            <h5 class="fw-bold mb-2">
                                                @if (empty($campo_graficar) )

                                                    @if($indicador->unidad_medida === 'pesos')
                                                        $ {{ number_format($promedio->promedio, 2) }}

                                                    @elseif($indicador->unidad_medida === 'porcentaje')
                                                        {{ round($promedio->promedio, 2) }} %

                                                    @elseif($indicador->unidad_medida === 'dias')
                                                        {{ round($promedio->promedio, 2) }} Días

                                                    @elseif($indicador->unidad_medida === 'toneladas')
                                                        {{ round($promedio->promedio, 2) }} Ton.

                                                    @else
                                                        {{ round($promedio->promedio, 2) }}
                                                    @endif
                                                    
                                                @else

                                                    @if($datos_campo_graficar->unidad_medida === 'pesos')
                                                        $ {{ number_format($promedio->promedio, 2) }}

                                                    @elseif($datos_campo_graficar->unidad_medida === 'porcentaje')
                                                        {{ round($promedio->promedio, 2) }} %

                                                    @elseif($datos_campo_graficar->unidad_medida === 'dias')
                                                        {{ round($promedio->promedio, 2) }} Días

                                                    @elseif($datos_campo_graficar->unidad_medida === 'toneladas')
                                                        {{ round($promedio->promedio, 2) }} Ton.

                                                    @else
                                                        {{ round($promedio->promedio, 2) }}
                                                    @endif                                             
                                                                                                
                                                @endif

                                            </h5>

                                            <h5>
                                                <span class="badge bg-light text-dark badge-lg">
                                                       Año: {{ $promedio->anio }}                                                 
                                                </span>                                                 
                                            </h5>
                                        </div>

                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-center py-4">
                                    <div class="alert alert-light border">
                                        <h5 class="mb-0 text-muted">
                                            <i class="fa fa-exclamation-circle"></i>
                                            No hay datos que mostrar
                                        </h5>
                                    </div>
                                </div>
                            @endforelse

                    </div>
                </div>
            </div>

            <div class="row justify-content-center border ms-1">
                <div class="col-12 bg-white mt-3 p-3 shadow-sm">
                    <div class="row g-2">
                        <div class="col-12 my-2">
                            <h5 class="fw-bold">
                                <i class="fa-solid fa-up-down"></i>
                                Mejor y Peor mes:
                            </h5>
                        </div>

                        <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="card bg-success">
                                <div class="card-body text-center text-white">
                                    <span class="h4 fw-bold">
                                        <i class="fa fa-calendar"></i>
                                        {{ $mejor_mes["mes"] }}  {{ $mejor_mes["anio"] }}
                                    </span> <br>
                                    <span class="h3 fw-bold">

                                        @if (empty($campo_graficar))
                                            @if($indicador->unidad_medida === 'pesos')
                                                $ {{ number_format($mejor_mes["valor"], 2) }}

                                            @elseif($indicador->unidad_medida === 'porcentaje')
                                                {{ number_format($mejor_mes["valor"], 2) }} %

                                            @elseif($indicador->unidad_medida === 'dias')
                                                {{ number_format($mejor_mes["valor"], 2) }} Días

                                            @elseif($indicador->unidad_medida === 'toneladas')
                                                {{ number_format($mejor_mes["valor"], 2) }} Ton.

                                            @else
                                                {{ number_format($mejor_mes["valor"], 2) }}
                                            @endif                                        
                                        @else

                                            @if($datos_campo_graficar->unidad_medida === 'pesos')
                                               $ {{ number_format($mejor_mes["valor"], 2) }}

                                            @elseif($datos_campo_graficar->unidad_medida === 'porcentaje')
                                               {{ number_format($mejor_mes["valor"], 2) }} %

                                            @elseif($datos_campo_graficar->unidad_medida === 'dias')
                                               {{ number_format($mejor_mes["valor"], 2) }} Días

                                            @elseif($datos_campo_graficar->unidad_medida === 'toneladas')
                                                {{ number_format($mejor_mes["valor"], 2) }} Ton.

                                            @else
                                                {{ number_format($mejor_mes["valor"], 2) }}
                                            @endif                                             
                                            
                                             
                                        @endif
                                        
                                    </span>
                                </div>
                
                            </div>
                        </div>

                        <div class="col-12 col-sm-12 col-md-6 col-lg-6">
                            <div class="card bg-danger">
                                <div class="card-body text-center text-white">
                                    <span class="h4 fw-bold">
                                        <i class="fa fa-calendar"></i>
                                        {{ $peor_mes["mes"] }}  {{ $peor_mes["anio"] }}
                                    </span> <br>
                                    <span class="h3 fw-bold">
                                        @if (empty($campo_graficar))
                                            @if($indicador->unidad_medida === 'pesos')
                                                $ {{ number_format($peor_mes["valor"], 2) }}

                                            @elseif($indicador->unidad_medida === 'porcentaje')
                                                {{ number_format($peor_mes["valor"], 2) }} %

                                            @elseif($indicador->unidad_medida === 'dias')
                                                {{ number_format($peor_mes["valor"], 2) }} Días

                                            @elseif($indicador->unidad_medida === 'toneladas')
                                                {{ number_format($peor_mes["valor"], 2) }} Ton.

                                            @else
                                                {{ number_format($peor_mes["valor"], 2) }}
                                            @endif  

                                        @else

                                            @if($datos_campo_graficar->unidad_medida === 'pesos')
                                              $ {{ number_format($peor_mes["valor"], 2) }}

                                            @elseif($datos_campo_graficar->unidad_medida === 'porcentaje')
                                               {{ number_format($peor_mes["valor"], 2) }} %

                                            @elseif($datos_campo_graficar->unidad_medida === 'dias')
                                               {{ number_format($peor_mes["valor"], 2) }} Días

                                            @elseif($datos_campo_graficar->unidad_medida === 'toneladas')
                                               {{ number_format($peor_mes["valor"], 2) }} Ton.

                                            @else
                                                {{ number_format($peor_mes["valor"], 2) }}
                                            @endif   


                                        @endif

                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>



            <div class="row  mt-1 mb-1 ms-1">
                <div class="col-12 bg-white mt-3 p-3 shadow-sm">
                    <div class="row">
                        <div class="col-12 my-2">
                            <h5 class="fw-bold">
                                <i class="fa fa-list"></i>
                                Historial:
                            </h5>
                        </div>

                    
                    @forelse ($info_meses as $info_mes)
                    <div class="col-12 col-sm-5 col-md-5 col-lg-3 shadow-sm mx-1  mb-1 p-2 bg-white ">
                        <span class="fw-bold">
                            <i class="fa {{ ($loop->first ? 'fa-location-dot text-primary' : 'fa-calendar') }} "></i>
                            {{ Carbon::parse($info_mes->fecha_periodo)->translatedFormat('F Y') }} 
                        </span>
                        
                        <br>
                        
                        <span class="format-number">

                            @if (empty($campo_graficar))
                                @if($indicador->unidad_medida === 'pesos')
                                $ {{ number_format($info_mes->informacion_campo, 2) }}
                                
                                @elseif($indicador->unidad_medida === 'porcentaje')
                                {{ round($info_mes->informacion_campo, 2) }} %
                                
                                @elseif($indicador->unidad_medida === 'dias')
                                {{ round($info_mes->informacion_campo, 2) }} Días
                                
                                @elseif($indicador->unidad_medida === 'toneladas')
                                {{ round($info_mes->informacion_campo, 2) }} Ton.
                                
                                @else
                                {{ round($info_mes->informacion_campo, 2) }}
                                @endif 

                            @else


                                @if($datos_campo_graficar->unidad_medida === 'pesos')
                                    $ {{ number_format($info_mes->informacion_campo, 2) }}

                                @elseif($datos_campo_graficar->unidad_medida === 'porcentaje')
                                     {{ round($info_mes->informacion_campo, 2) }} %

                                @elseif($datos_campo_graficar->unidad_medida === 'dias')
                                    {{ round($info_mes->informacion_campo, 2) }} Días

                                @elseif($datos_campo_graficar->unidad_medida === 'toneladas')
                                    {{ round($info_mes->informacion_campo, 2) }} Ton.

                                @else
                                   {{ round($info_mes->informacion_campo, 2) }}
                                @endif  


                            @endif
                            
                        </span>
                        
                    </div>
                    
                    @empty
                    
                    @endforelse
                    </div>
                </div>
            </div>




            <div class="row  mt-2 mb-4 ms-1">
                <div class="col-12 bg-white mt-1 p-3 shadow-sm">
                    <div class="row">
                        <div class="col-12 my-2">
                            <h5 class="fw-bold">
                                <i class="fa-solid fa-scale-balanced"></i>
                                Estacionalidad:
                            </h5>
                        </div>
                            <div class="col-12">
                                <div class="row">
                                    @foreach($historico as $item)
                                        @php
                                            $valor = round($item['valor'], 2);
                                            $prev = $item['valor_anterior'];
                                            $dif = $item['diferencia'];

                                        if ($indicador->tipo_indicador === "riesgo"){
                                    
                                            if(is_null($dif)){
                                                $color = 'secondary';
                                                $icon = 'fa-minus';
                                            } elseif($dif < 0){
                                                $color = 'success';
                                                $icon = 'fa-arrow-down';
                                            } elseif($dif > 0){
                                                $color = 'danger';
                                                $icon = 'fa-arrow-up';
                                            } else {
                                                $color = 'info';
                                                $icon = 'fa-equals';
                                            }
                                        }

                                        if($indicador->tipo_indicador === "normal"){

                                            if(is_null($dif)){
                                                $color = 'secondary';
                                                $icon = 'fa-minus';
                                            } elseif($dif > 0){
                                                $color = 'success';
                                                $icon = 'fa-arrow-up';
                                            } elseif($dif < 0){
                                                $color = 'danger';
                                                $icon = 'fa-arrow-down';
                                            } else {
                                                $color = 'info';
                                                $icon = 'fa-equals';
                                            }


                                        }
                                        


                                        @endphp

                                        @if (!is_null($prev))

                                            <div class="col-12 col-sm-12 col-md-6 col-lg-4 mb-4">
                                                <div class="card shadow-3 border-0 h-100">

                                                    <!-- HEADER -->
                                                    <div class="card-header bg-dark text-white text-center">
                                                        <h5 class="mb-0 text-capitalize">
                                                            {{ $item['mes'] }}
                                                        </h5>
                                                        <span class="fw-bold">{{ $item['anio'] }}</span>
                                                    </div>

                                                    <!-- BODY -->
                                                    <div class="card-body text-center">

                                                        <!-- Valor actual -->
                                                        <h3 class="fw-bold format-number">

                                                            @if (empty($campo_graficar))
                                                                @if($indicador->unidad_medida === 'pesos')
                                                                    ${{ number_format($valor, 2) }}

                                                                @elseif($indicador->unidad_medida === 'porcentaje')
                                                                    {{ round($valor, 2) }}%

                                                                @elseif($indicador->unidad_medida === 'dias')
                                                                    {{ round($valor, 2) }} Días

                                                                @elseif($indicador->unidad_medida === 'toneladas')
                                                                    {{ round($valor, 2) }} Ton.

                                                                @else
                                                                    {{ round($valor, 2) }}
                                                                @endif
                                                                
                                                            @else

                                                                @if($datos_campo_graficar->unidad_medida === 'pesos')
                                                                    ${{ number_format($valor, 2) }}

                                                                @elseif($datos_campo_graficar->unidad_medida === 'porcentaje')
                                                                    {{ round($valor, 2) }}%

                                                                @elseif($datos_campo_graficar->unidad_medida === 'dias')
                                                                    {{ round($valor, 2) }} Días

                                                                @elseif($datos_campo_graficar->unidad_medida === 'toneladas')
                                                                    {{ round($info_mes->informacion_campo, 2) }} Ton.

                                                                @else
                                                                    {{ round($info_mes->informacion_campo, 2) }}
                                                                @endif                                  


                                                            @endif



                                                        </h3>

                                                        <!-- Valor anterior -->
                                                        @if(!is_null($prev))
                                                            <span class="cascadia-code d-block">
                                                                Año anterior {{ $item['anio']-1 }}: 
                                                                <h4>
                                                                    <div class="badge badge-secondary format-number">
                                                                        @if (empty($campo_graficar))
                                                                            @if($indicador->unidad_medida === 'pesos')
                                                                                ${{ number_format($prev, 2) }}

                                                                            @elseif($indicador->unidad_medida === 'porcentaje')
                                                                                {{ round($prev, 2) }}%

                                                                            @elseif($indicador->unidad_medida === 'dias')
                                                                                {{ round($prev, 2) }} Días

                                                                            @elseif($indicador->unidad_medida === 'toneladas')
                                                                                {{ round($prev, 2) }} Ton.

                                                                            @else
                                                                                {{ round($prev, 2) }}
                                                                            @endif

                                                                            
                                                                        @else


                                                                            @if($datos_campo_graficar->unidad_medida === 'pesos')
                                                                                ${{ number_format($prev, 2) }}

                                                                            @elseif($datos_campo_graficar->unidad_medida === 'porcentaje')
                                                                                {{ round($prev, 2) }}%

                                                                            @elseif($datos_campo_graficar->unidad_medida === 'dias')
                                                                                {{ round($prev, 2) }} Días

                                                                            @elseif($datos_campo_graficar->unidad_medida === 'toneladas')
                                                                                {{ round($prev, 2) }} Ton.

                                                                            @else
                                                                                {{ round($prev, 2) }}
                                                                            @endif 

                                                                            
                                                                        @endif

                                                                    </div> 
                                                                </h4>
                                                            </span>
                                                        @endif

                                                        <!-- Diferencia -->
                                                        @if(!is_null($dif))

                                                            <div class="mt-2">
                                                                <span class="badge bg-{{ $color }} fs-6 format-number">
                                                                    <i class="fa-solid {{ $icon }} me-1"></i>
                                                                    
                                                                        @if (empty($campo_graficar))
                                                                        
                                                                            @if($indicador->unidad_medida === 'pesos')
                                                                                ${{ $dif > 0 ? '+ ' : '' }}{{ $dif }}

                                                                            @elseif($indicador->unidad_medida === 'porcentaje')
                                                                                {{ $dif > 0 ? '+ ' : '' }}{{ $dif }} %

                                                                            @elseif($indicador->unidad_medida === 'dias')
                                                                                {{ $dif > 0 ? '+ ' : '' }}{{ $dif }} Días

                                                                            @elseif($indicador->unidad_medida === 'toneladas')
                                                                                {{ $dif > 0 ? '+' : '' }}{{ $dif }} Ton.

                                                                            @else
                                                                            {{ $dif > 0 ? '+ ' : '' }}{{ $dif }}
                                                                            @endif

                                                                        @else

                                                                    
            
                                                                            @if($datos_campo_graficar->unidad_medida === 'pesos')
                                                                                $ {{ $dif > 0 ? '+ ' : '' }}{{ $dif }}

                                                                            @elseif($datos_campo_graficar->unidad_medida === 'porcentaje')
                                                                                {{ $dif > 0 ? '+ ' : '' }}{{ $dif }} %

                                                                            @elseif($datos_campo_graficar->unidad_medida === 'dias')
                                                                                {{ $dif > 0 ? '+ ' : '' }}{{ $dif }} Días

                                                                            @elseif($datos_campo_graficar->unidad_medida === 'toneladas')
                                                                                {{ $dif > 0 ? '+ ' : '' }}{{ $dif }} Ton.

                                                                            @else
                                                                                {{ $dif > 0 ? '+ ' : '' }}{{ $dif }}
                                                                            @endif                                                                        


                                                                         
                                                                        @endif
                                                                                                                                
                                                                </span>
                                                            </div>

                                                        @else
                                                            <span class="badge bg-secondary mt-2">
                                                                Sin histórico
                                                            </span>
                                                        @endif

                                                    </div>

                                                </div>
                                            </div>
                                            
                                        @endif

                                    @endforeach
                                </div>      
                            </div>                    
                        </div>
                    </div>
             </div>
        </div>



        @else

        <div class="row justify-content-center">
            <div class="col-10 col-md-8 col-lg-6 mt-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <div class="mb-4">
                            <i class="fa-solid fa-chart-line text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                        </div>
                        <h5 class="text-muted mb-2">No hay suficientes datos para analizar</h5>
                        <p class="text-muted mb-0">
                            <small>El indicador no cuenta con la información necesaria para generar un análisis. Espera a que se registren más datos.</small>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @endif

    </div>
</div>


<div class="modal fade" id="modal_campos_precargados" tabindex="-1" aria-labelledby="modalCamposPrecargadosLabel" aria-hidden="true" data-mdb-backdrop="static">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header bg-primary py-4">
                <h4 class="text-white" id="modalCamposPrecargadosLabel">
                    <i class="fa-solid fa-table me-2"></i>
                    Campos precargados de: {{$indicador->nombre}}
                </h4>
                <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4 bg-light">

                <div class="row gap-4 justify-content-center">

                    @forelse ($campos_precargados as $campo_precargado)
                        @php
                            $info_precargada = InformacionInputPrecargado::where('id_input_precargado', $campo_precargado->id)->latest()->first();
                        @endphp

                        <div class="col-11 col-sm-11 col-md-5 col-lg-3 border border-4 p-4 shadow-sm bg-white rounded-3">

                            <span class="fw-bold">{{$campo_precargado->nombre}}</span>

                            <input type="text" class="form-control mt-2" value="{{ $info_precargada->informacion ?? '' }}" disabled>

                            <small class="text-muted d-block mt-2">{{$campo_precargado->descripcion}}</small>

                        </div>
                    @empty
                        <div class="col-11 border border-4 p-5 text-center bg-white rounded-3">
                            <h2>
                                <i class="fa fa-exclamation-circle text-danger"></i>
                                No se encontraron campos precargados
                            </h2>
                        </div>
                    @endforelse

                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">Cerrar</button>
            </div>
        </div>
    </div>
</div>


@endsection




@section('scripts')



@if (!empty($ultimo_mes))

<script>
document.addEventListener("DOMContentLoaded", function () {

    const indicador = @json($indicador);
    const datos = @json($graficar);
    const TIPO_INDICADOR = "{{ $indicador->tipo_indicador }}";
    const MODO_DINAMICO = !datos.some(d => d.final === "on" ); //|| d.referencia === "on"
    
    const mesesES = [
        "Enero", "Febrero", "Marzo", "Abril", "Mayo", "Junio",
        "Julio", "Agosto", "Septiembre", "Octubre", "Noviembre", "Diciembre"
    ];

    if (!datos || datos.length === 0) return;

    const datosFinal = MODO_DINAMICO 
        ? datos 
        : datos.filter(d => d.final === "on");

    const datosReferencia = MODO_DINAMICO 
        ? [] 
        : datos.filter(d => d.referencia === "on");


    const fechasGrafica = datosFinal.map(item => new Date(item.fecha_periodo));
    const idxPrimerMes = fechasGrafica.length
        ? Math.min(...fechasGrafica.map(f => f.getFullYear() * 12 + f.getMonth()))
        : new Date().getFullYear() * 12;
    const idxUltimoMes = fechasGrafica.length
        ? Math.max(...fechasGrafica.map(f => f.getFullYear() * 12 + f.getMonth()))
        : new Date().getFullYear() * 12 + new Date().getMonth();
    const labels = [];
    for (let i = idxPrimerMes; i <= idxUltimoMes; i++) {
        labels.push(`${mesesES[i % 12]} ${Math.floor(i / 12)}`);
    }



    const VARIACION_ON = "{{ $indicador->variacion }}" === "on";

    const META_MINIMA = {{ $indicador->meta_minima }};
    const META_ESPERADA = {{ $indicador->meta_esperada }};

    const VARIACION = VARIACION_ON ? META_MINIMA : null;

    const LIMITE_INFERIOR = VARIACION_ON ? META_ESPERADA - VARIACION : null;
    const LIMITE_SUPERIOR = VARIACION_ON ? META_ESPERADA + VARIACION : null;

    const UNIDAD_MEDIDA = "{{ $indicador->unidad_medida }}";
    const UNIDAD_MEDIDA_CAMPO   = "{{ $datos_campo_graficar->unidad_medida  }}"

    // ============================
    // DATASET PRINCIPAL (BARRAS)
    // ============================

    const datasetFinal = {
        type: "bar",
        label: datosFinal.length > 0 ? datosFinal[0].nombre_campo : "Cumplimiento",

        data: labels.map(label => {
            const item = datosFinal.find(d => {
                const fecha = new Date(d.fecha_periodo);
                return `${mesesES[fecha.getMonth()]} ${fecha.getFullYear()}` === label;
            });
            return item ? parseFloat(item.informacion_campo) : null;
        }),

        backgroundColor: ctx => {
            const value = ctx.raw;

            if (value === null) return "rgba(200,200,200,0.3)";


            if (MODO_DINAMICO) {
                return "rgba(143, 193, 76, .8)";
            }

            if (VARIACION_ON) {
                if (value < LIMITE_INFERIOR || value > LIMITE_SUPERIOR) {
                    return "rgba(255,99,132,0.8)";
                }
                return "rgba(75,192,75,0.8)";
            }

            if (TIPO_INDICADOR === "riesgo") {
                return value < META_MINIMA
                    ? "rgba(75,192,75,0.8)"
                    : "rgba(255,99,132,0.8)";
            }

            return value < META_MINIMA
                ? "rgba(255,99,132,0.8)"
                : "rgba(75,192,75,0.8)";
        },

        borderWidth: 1,
        order: 1,

        datalabels: {
            anchor: function(context) {
                const meta = context.chart.getDatasetMeta(context.datasetIndex);
                const bar = meta.data[context.dataIndex];

                // altura real en pixeles
                const height = bar.height;

                return height < 30 ? 'end' : 'center';
            },

            align: function(context) {
                const meta = context.chart.getDatasetMeta(context.datasetIndex);
                const bar = meta.data[context.dataIndex];

                const height = bar.height;

                return height < 30 ? 'top' : 'center';
            },

            rotation: function(context) {
                const meta = context.chart.getDatasetMeta(context.datasetIndex);
                const bar = meta.data[context.dataIndex];

                const height = bar.height;

                return height < 30 ? 0 : -90;
            },

            clamp: true,
            clip: false,

            color: function(context) {
                const meta = context.chart.getDatasetMeta(context.datasetIndex);
                const bar = meta.data[context.dataIndex];

                const height = bar.height;

                return height < 30 ? '#000' : '#fff';
            },
    
            font: function(context) {
                const meta = context.chart.getDatasetMeta(context.datasetIndex);
                const bar = meta.data[context.dataIndex];
                const height = bar.height;

                let size = 20;

                if (height < 30) size = 10;
                if (height < 20) size = 8;

                return {
                    weight: 'bold',
                    size: size
                };
            },

            
            formatter: function(value) {
                if (value === null) return '';

                if (MODO_DINAMICO) {

                    switch (UNIDAD_MEDIDA_CAMPO) {
                        case 'pesos':
                            return '$ ' + Number(value).toLocaleString('es-MX', { maximumFractionDigits:2 });
                        case 'porcentaje':
                            return Number(value).toLocaleString('es-MX', { maximumFractionDigits:2 }) + ' %';
                        case 'dias':
                            return Number(value).toLocaleString('es-MX', { maximumFractionDigits:2 }) + ' Días';
                        case 'toneladas':
                            return Number(value).toLocaleString('es-MX', { maximumFractionDigits:2 }) + '   Ton.';
                        default:
                            return Number(value).toLocaleString('es-MX', { maximumFractionDigits:2 });
                    }

                    return Number(value).toLocaleString('es-MX');

                }

                switch (UNIDAD_MEDIDA) {
                    case 'pesos':
                        return '$ ' + Number(value).toLocaleString('es-MX', { maximumFractionDigits:2 });
                    case 'porcentaje':
                        return Number(value).toLocaleString('es-MX', { maximumFractionDigits:2 }) + ' %';
                    case 'dias':
                        return Number(value).toLocaleString('es-MX', { maximumFractionDigits:2 }) + ' Días';
                    case 'toneladas':
                        return Number(value).toLocaleString('es-MX', { maximumFractionDigits:2 }) + ' Ton.';
                    default:
                        return Number(value).toLocaleString('es-MX', { maximumFractionDigits:2 });
                }
            }
        }

    };

    // ============================
    // REFERENCIAS (LÍNEAS)
    // ============================

    const referenciasAgrupadas = {};

    datosReferencia.forEach(item => {
        const fecha = new Date(item.fecha_periodo);
        const label = `${mesesES[fecha.getMonth()]} ${fecha.getFullYear()}`;

        if (!referenciasAgrupadas[item.nombre_campo]) {
            referenciasAgrupadas[item.nombre_campo] = {};
        }

        referenciasAgrupadas[item.nombre_campo][label] =
            parseFloat(item.informacion_campo);
    });

    const datasetsReferencias = Object.keys(referenciasAgrupadas).map((nombre, index) => ({
        type: "line",
        label: nombre,
        data: labels.map(label => referenciasAgrupadas[nombre][label] ?? null),
        borderWidth: 3,
        tension: 0.1,
        fill: false,
        borderColor: `rgba(${50 + index * 60}, 120, 255, 1)`,
        spanGaps: true,
        order: 10
    }));

    // ============================
    // CANVAS
    // ============================

    const canvas = document.getElementById("grafico");
    if (!canvas) return;

    // 🔥 EVITAR DUPLICACIÓN
    if (window.miGrafica) {
        window.miGrafica.destroy();
    }

    // ============================
    // CREAR GRÁFICA
    // ============================

    window.miGrafica = new Chart(canvas.getContext("2d"), {

        data: {
            labels,
datasets: [
    datasetFinal,

    // SOLO agregar líneas si NO es dinámico
    ...(!MODO_DINAMICO ? [
        ...datasetsReferencias,

        ...(VARIACION_ON ? [
            {
                type: "line",
                label: "Meta esperada",
                data: labels.map(() => META_ESPERADA),
                borderColor: "green",
                borderWidth: 3,
                order: 10
            },
            {
                type: "line",
                label: "Variación inferior",
                data: labels.map(() => LIMITE_INFERIOR),
                borderColor: "red",
                borderWidth: 2,
                borderDash: [6, 6],
                order: 10
            },
            {
                type: "line",
                label: "Variación superior",
                data: labels.map(() => LIMITE_SUPERIOR),
                borderColor: "red",
                borderWidth: 2,
                borderDash: [6, 6],
                order: 10
            }
        ] : [
            {
                type: "line",
                label: "Meta mínima",
                data: labels.map(() => META_MINIMA),
                borderColor: "red",
                borderWidth: 2,
                borderDash: [6, 6],
                order: 10
            },
            {
                type: "line",
                label: "Meta máxima",
                data: labels.map(() => META_ESPERADA),
                borderColor: "green",
                borderWidth: 3,
                order: 10
            }
        ])
    ] : [])
]
        },

        options: {
            responsive: true,

            plugins: {
                legend: {
                    display: true,
                    labels: {
                        filter: function(item, chart) {

                            const dataset = chart.datasets[item.datasetIndex];

                            return dataset.type !== 'bar'; 
                        }
                    }
                },
                datalabels: {
                    display: context => context.dataset.type === 'bar'
                }
            },

            scales: {
                y: {
                    beginAtZero: true
                }
            }
        },

        plugins: [ChartDataLabels]

    });

});
</script>


{{-- los otros graficos  --}}

<script>
document.addEventListener("DOMContentLoaded", function () {



    const indicador = @json($indicador);
    const datos = @json($graficar);

    const TIPO_INDICADOR = "{{ $indicador->tipo_indicador }}";
    const UNIDAD_MEDIDA = "{{ $indicador->unidad_medida }}";
    const UNIDAD_MEDIDA_CAMPO   = "{{ $datos_campo_graficar->unidad_medida }}"

    const MODO_DINAMICO = !datos.some(d => d.final === "on");

    const mesesES = [
        "Enero","Febrero","Marzo","Abril","Mayo","Junio",
        "Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"
    ];

    if (!datos || datos.length === 0) return;

    // ============================
    // FILTRAR
    // ============================

    const datosFinal = MODO_DINAMICO 
        ? datos 
        : datos.filter(d => d.final === "on");

    const todosDatos = [...datosFinal];

    const fechasTendencia = todosDatos.map(item => new Date(item.fecha_periodo));
    const idxPrimerMes = fechasTendencia.length
        ? Math.min(...fechasTendencia.map(f => f.getFullYear() * 12 + f.getMonth()))
        : new Date().getFullYear() * 12;
    const idxUltimoMes = fechasTendencia.length
        ? Math.max(...fechasTendencia.map(f => f.getFullYear() * 12 + f.getMonth()))
        : new Date().getFullYear() * 12 + new Date().getMonth();
    const labels = [];
    for (let i = idxPrimerMes; i <= idxUltimoMes; i++) {
        labels.push(`${mesesES[i % 12]} ${Math.floor(i / 12)}`);
    }

    // ============================
    // METAS
    // ============================

    const VARIACION_ON = "{{ $indicador->variacion }}" === "on";

    const META_MINIMA = {{ $indicador->meta_minima ?? 0 }};
    const META_ESPERADA = {{ $indicador->meta_esperada ?? 0 }};

    const VARIACION = VARIACION_ON ? META_MINIMA : null;

    const LIMITE_INFERIOR = VARIACION_ON ? META_ESPERADA - VARIACION : null;
    const LIMITE_SUPERIOR = VARIACION_ON ? META_ESPERADA + VARIACION : null;

    // ============================
    // DATA
    // ============================

    const dataValores = labels.map(label => {
        const item = datosFinal.find(d => {
            const fecha = new Date(d.fecha_periodo);
            return `${mesesES[fecha.getMonth()]} ${fecha.getFullYear()}` === label;
        });
        return item ? parseFloat(item.informacion_campo) : null;
    });

    const nombreCampo = datosFinal.length > 0
        ? datosFinal[0].nombre_campo
        : "Indicador";

    // ============================
    // COLOR
    // ============================

    function obtenerColor(valor) {

        if (valor === null) return "rgba(200,200,200,0.3)";

        if (MODO_DINAMICO) {
             return "rgba(143, 193, 76, .8)";
        }

        if (VARIACION_ON) {
            if (valor < LIMITE_INFERIOR || valor > LIMITE_SUPERIOR) {
                return "rgba(255,99,132,0.8)";
            }
            return "rgba(75,192,75,0.8)";
        }

        if (TIPO_INDICADOR === "riesgo") {
            return valor < META_MINIMA
                ? "rgba(75,192,75,0.8)"
                : "rgba(255,99,132,0.8)";
        }

        return valor < META_MINIMA
            ? "rgba(255,99,132,0.8)"
            : "rgba(75,192,75,0.8)";
    }

    // ============================
    // FORMATO
    // ============================

    function formatear(valor) {

        if (valor === null) return '';

        if (MODO_DINAMICO) {

            switch (UNIDAD_MEDIDA_CAMPO) {
                case 'pesos':
                    return '$ ' + Number(valor).toLocaleString('es-MX', { maximumFractionDigits:2 });
                case 'porcentaje':
                    return Number(valor).toLocaleString('es-MX', { maximumFractionDigits:2 }) + ' %';
                case 'dias':
                    return Number(valor).toLocaleString('es-MX', { maximumFractionDigits:2 }) + ' Días';
                case 'toneladas':
                    return Number(valor).toLocaleString('es-MX', { maximumFractionDigits:2 }) + ' Ton.';
                default:
                    return Number(valor).toLocaleString('es-MX', { maximumFractionDigits:2 });
            }

            return Number(valor).toLocaleString('es-MX');

        }

        else{
            
            switch (UNIDAD_MEDIDA) {
                case 'pesos':
                    return '$ ' + Number(valor).toLocaleString('es-MX', { maximumFractionDigits:2 });
                case 'porcentaje':
                    return Number(valor).toLocaleString('es-MX', { maximumFractionDigits:2 }) + ' %';
                case 'dias':
                    return Number(valor).toLocaleString('es-MX', { maximumFractionDigits:2 }) + ' Días';
                case 'toneladas':
                    return Number(valor).toLocaleString('es-MX', { maximumFractionDigits:2 }) + ' Ton.';
                default:
                    return Number(valor).toLocaleString('es-MX', { maximumFractionDigits:2 });
            }

        }

    }

    const ctxLine = document.getElementById("graficoLine");

    if (!ctxLine) return;

    if (window.miGraficaLine) {
        window.miGraficaLine.destroy();
    }

    window.miGraficaLine = new Chart(ctxLine.getContext("2d"), {

        data: {
            labels,
            datasets: [
                {
                    type: "line",
                    label: nombreCampo,
                    data: dataValores,
                    borderWidth: 3,
                    tension: 0.2,
                    fill: true,
                    backgroundColor:"rgba(54, 162, 235, .15)",
                    borderColor: MODO_DINAMICO 
                        ? "rgba(143, 193, 76, .8)" 
                        : "rgba(143, 19, 176, .8)",
                    pointBackgroundColor: ctx => obtenerColor(ctx.raw),
                    pointRadius: 6
                },

                ...(!MODO_DINAMICO ? (VARIACION_ON ? [
                    {
                        type: "line",
                        label: "Meta esperada",
                        data: labels.map(() => META_ESPERADA),
                        borderColor: "green",
                        borderWidth: 3
                    },
                    {
                        type: "line",
                        label: "Variación inferior",
                        data: labels.map(() => LIMITE_INFERIOR),
                        borderColor: "red",
                        borderDash: [6,6]
                    },
                    {
                        type: "line",
                        label: "Variación superior",
                        data: labels.map(() => LIMITE_SUPERIOR),
                        borderColor: "red",
                        borderDash: [6,6]
                    }
                ] : [
                    {
                        type: "line",
                        label: "Meta mínima",
                        data: labels.map(() => META_MINIMA),
                        borderColor: "red",
                        borderDash: [6,6]
                    },
                    {
                        type: "line",
                        label: "Meta máxima",
                        data: labels.map(() => META_ESPERADA),
                        borderColor: "green"
                    }
                ]) : [])
            ]
        },

        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true }
            },
            plugins: {
                legend: {
                    display: !MODO_DINAMICO
                },
datalabels: {

    // 👇 SOLO mostrar en la línea principal
    display: (ctx) => ctx.datasetIndex === 0,

    formatter: (value, ctx) => formatear(value),

    color: '#000',

    backgroundColor: 'rgba(255,255,255,0.8)',
    borderRadius: 4,
    padding: 6,

    borderColor: 'rgba(0,0,0,0.2)',
    borderWidth: 1,

    font: { weight: 'bold', size: 14 }
}
            }
        },

        plugins: [ChartDataLabels]
    });

});
</script>



<script>
document.addEventListener("DOMContentLoaded", function () {

    window.indicador = @json($indicador);
    window.datos = @json($graficar);

    window.TIPO_INDICADOR = "{{ $indicador->tipo_indicador }}";
    window.UNIDAD_MEDIDA = "{{ $indicador->unidad_medida }}";

    window.MODO_DINAMICO = !datos.some(d => d.final === "on");
    


    if (!datos || datos.length === 0) return;

    window.mesesES = [
        "Enero","Febrero","Marzo","Abril","Mayo","Junio",
        "Julio","Agosto","Septiembre","Octubre","Noviembre","Diciembre"
    ];

    window.datosFinal = MODO_DINAMICO 
        ? datos 
        : datos.filter(d => d.final === "on");

    const fechasGlobal = datosFinal.map(item => new Date(item.fecha_periodo));
    const idxPrimerMes = fechasGlobal.length
        ? Math.min(...fechasGlobal.map(f => f.getFullYear() * 12 + f.getMonth()))
        : new Date().getFullYear() * 12;
    const idxUltimoMes = fechasGlobal.length
        ? Math.max(...fechasGlobal.map(f => f.getFullYear() * 12 + f.getMonth()))
        : new Date().getFullYear() * 12 + new Date().getMonth();
    window.labels = [];
    for (let i = idxPrimerMes; i <= idxUltimoMes; i++) {
        window.labels.push(`${mesesES[i % 12]} ${Math.floor(i / 12)}`);
    }

    window.VARIACION_ON = "{{ $indicador->variacion }}" === "on";

    window.META_MINIMA = {{ $indicador->meta_minima ?? 0 }};
    window.META_ESPERADA = {{ $indicador->meta_esperada ?? 0 }};

    window.VARIACION = VARIACION_ON ? META_MINIMA : null;

    window.LIMITE_INFERIOR = VARIACION_ON ? META_ESPERADA - VARIACION : null;
    window.LIMITE_SUPERIOR = VARIACION_ON ? META_ESPERADA + VARIACION : null;

    window.dataValores = labels.map(label => {
        const item = datosFinal.find(d => {
            const fecha = new Date(d.fecha_periodo);
            return `${mesesES[fecha.getMonth()]} ${fecha.getFullYear()}` === label;
        });
        return item ? parseFloat(item.informacion_campo) : null;
    });

    window.obtenerColor = function(valor) {

        if (valor === null) return "rgba(200,200,200,0.3)";

        if (VARIACION_ON) {
            if (valor < LIMITE_INFERIOR || valor > LIMITE_SUPERIOR) {
                return "rgba(255,99,132,0.8)";
            }
            return "rgba(75,192,75,0.8)";
        }

        if (TIPO_INDICADOR === "riesgo") {
            return valor < META_MINIMA
                ? "rgba(75,192,75,0.8)"
                : "rgba(255,99,132,0.8)";
        }

        return valor < META_MINIMA
            ? "rgba(255,99,132,0.8)"
            : "rgba(75,192,75,0.8)";
    };

});
</script>


<script>
    document.addEventListener("DOMContentLoaded", function () {
    const UNIDAD_MEDIDA_CAMPO   = "{{ $datos_campo_graficar->unidad_medida }}"
    if (!window.datos || window.datos.length === 0) return;

    let dataPie;
    let labelsPie;
    let coloresPie;

    if (MODO_DINAMICO) {

        dataPie = dataValores;
        labelsPie = labels;
        coloresPie = "rgba(143, 193, 76, 1)";

    } else {

        let dentro = 0;
        let fuera = 0;

        dataValores.forEach(v => {
            if (v === null) return;

            if (VARIACION_ON) {
                if (v < LIMITE_INFERIOR || v > LIMITE_SUPERIOR) {
                    fuera++;
                } else {
                    dentro++;
                }
            } else {
                if (TIPO_INDICADOR === "riesgo") {
                    v < META_MINIMA ? dentro++ : fuera++;
                } else {
                    v < META_MINIMA ? fuera++ : dentro++;
                }
            }
        });

        dataPie = [dentro, fuera];
        labelsPie = ["Dentro de meta", "Fuera de meta"];
        coloresPie = ["rgba(75,192,75,0.8)", "rgba(255,99,132,0.8)"];
    }

    const ctxPie = document.getElementById("graficoPie");
    if (!ctxPie) return;

    if (window.miGraficaPie) {
        window.miGraficaPie.destroy();
    }

    window.miGraficaPie = new Chart(ctxPie.getContext("2d"), {

        type: "doughnut",

        data: {
            labels: labelsPie,
            datasets: [{
                data: dataPie,
                backgroundColor: coloresPie
            }]
        },

        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: !MODO_DINAMICO
                },
                datalabels: {
                    formatter: (value, ctx) => {
                   
                        if (!MODO_DINAMICO) {
                            const total = ctx.chart._metasets[0].total;
                            const porcentaje = (value / total * 100).toFixed(1);
                            return porcentaje + "%";
                        }
                        else{
                            const label = ctx.chart.data.labels[ctx.dataIndex];
                            let valorFormateado = Number(value).toLocaleString('es-MX');
    
          
                            if (UNIDAD_MEDIDA_CAMPO === "pesos") {
                                valorFormateado = "$" + valorFormateado;
                            } else if (UNIDAD_MEDIDA_CAMPO === "porcentaje") {
                                valorFormateado = valorFormateado + "%";
                            } else if (UNIDAD_MEDIDA_CAMPO === "dias") {
                                valorFormateado = valorFormateado + " días";
                            } else if (UNIDAD_MEDIDA_CAMPO) {
                                valorFormateado = valorFormateado + " " + UNIDAD_MEDIDA_CAMPO;
                            }
                            return label + '\n' + valorFormateado;

                        }


                    },
                    color: '#000000',
                    font: { weight: 'bold', size: 12 }
                }
            }
        },

        plugins: [ChartDataLabels]
    });

});
</script>



{{-- Aqui yacen os scripts de la estacionalidad --}}
@endif






@endsection