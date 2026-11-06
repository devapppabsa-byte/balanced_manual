@extends('plantilla')
@section('title', ($reevaluacion ? 'Folio #' . $reevaluacion->folioCodigo() : 'Nuevo folio') . ' - ' . $formato->nombre)

@section('contenido')
<div class="container-fluid print-hide">
    <div class="row bg-primary d-flex align-items-center">
        <div class="col-8 col-sm-8 col-md-6 col-lg-9 py-4">
            <h2 class="text-white"><i class="fa-solid fa-clipboard-list me-2"></i> {{ $formato->nombre }}</h2>
            <h5 class="text-white fw-bold" id="fecha"></h5>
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

@include('partials.pabsa_styles')

@php
    $umbralC = $formato->umbral_condicionado;
    $esNuevo = $reevaluacion === null;
    $areaActual = auth()->user()->departamento->nombre ?? null;
    $idsEditablesArr = isset($idsEditables) ? $idsEditables->all() : [];
    $detallesPorCriterioArr = isset($detallesPorCriterio) ? $detallesPorCriterio : collect();
    $aportesArr = isset($aportes) ? $aportes : collect();
    $areasResumenArr = isset($areasResumen) ? $areasResumen : collect();
    $totalAcumuladoBaseVal = isset($totalAcumuladoBase) ? (float)$totalAcumuladoBase : 0.0;
@endphp

<div class="pabsa-bg">
    <div class="container">
        <a href="{{ route('reevaluaciones.mis.formatos') }}" class="btn btn-link btn-sm px-0 mb-2 no-print">
            <i class="fa-solid fa-arrow-left me-1"></i>Volver a mis formatos
        </a>

        <form id="form_reevaluacion"
              method="POST"
              action="{{ $esNuevo ? route('reevaluaciones.area.crear', $formato->id) : route('reevaluaciones.area.guardar', [$formato->id, $reevaluacion->id]) }}"
              data-tipo="{{ $formato->tipo_calculo }}"
              data-umbral-aprobado="{{ $formato->umbral_aprobado }}"
              data-umbral-condicionado="{{ $formato->umbral_condicionado ?? '' }}"
              data-total-base="{{ $totalAcumuladoBaseVal }}">
            @csrf

            <div class="pabsa-doc">

                <div class="row g-0 align-items-stretch mb-4 header-row">
                    <div class="col-2 col-border d-flex align-items-center justify-content-center p-3">
                        <img src="{{ asset('img/pabsa.png') }}" class="img-fluid" alt="">
                    </div>
                    <div class="col-7 col-border text-center d-flex flex-column justify-content-center p-2">
                        <h5 class="fw-bold mb-1">LISTA DE VERIFICACIÓN</h5>
                        <h6 class="fw-bold mb-0 text-uppercase small text-muted">{{ $formato->nombre }}</h6>
                    </div>
                    <div class="col-3 col-border p-2 text-x-small">
                        <div class="row g-0"><div class="col-6 fw-bold">Código:</div><div class="col-6 text-end">{{ $formato->codigo }}</div></div>
                        <div class="row g-0"><div class="col-6 fw-bold">Versión:</div><div class="col-6 text-end">{{ $formato->version }}</div></div>
                        <div class="row g-0"><div class="col-6 fw-bold">Vigencia:</div><div class="col-6 text-end">{{ $formato->vigencia }}</div></div>
                        <div class="row g-0"><div class="col-6 fw-bold">Folio:</div><div class="col-6 text-end">{{ $esNuevo ? 'Nuevo' : '#' . $reevaluacion->folioCodigo() }}</div></div>
                    </div>
                </div>

                <div class="row mb-3 g-3 info-row">
                    @if ($esNuevo)
                        <div class="col-7 col-md-7">
                            <label class="small fw-bold text-uppercase">Proveedor:</label>
                            <select name="proveedor" id="select_proveedor" class="form-select form-select-sm border-0 border-bottom rounded-0 ps-1 bg-transparent" style="border-color: #ced4da !important;" required @disabled($proveedores->isEmpty())>
                                <option value="">Seleccione un proveedor...</option>
                                @foreach ($proveedores as $proveedorNombre)
                                    <option value="{{ $proveedorNombre }}" {{ old('proveedor') === $proveedorNombre ? 'selected' : '' }}>{{ $proveedorNombre }}</option>
                                @endforeach
                            </select>
                            @if ($formato->id_categoria === null)
                                <div class="form-text text-danger">Este formato no tiene categoría de proveedor asignada.</div>
                            @elseif ($proveedores->isEmpty())
                                <div class="form-text text-danger">La categoría asignada no tiene proveedores registrados.</div>
                            @endif
                        </div>
                        <div class="col-5 col-md-5">
                            <label class="small fw-bold text-uppercase">Fecha:</label>
                            <input type="date" name="fecha_evaluacion" class="form-control form-control-sm border-0 border-bottom rounded-0 ps-1" style="border-color: #ced4da !important;" value="{{ old('fecha_evaluacion', now()->format('Y-m-d')) }}" required>
                        </div>
                        @if ($formato->pide_departamento)
                            <div class="col-12 col-md-6">
                                <label class="small fw-bold text-uppercase">Departamento:</label>
                                <input type="text" name="departamento" class="form-control form-control-sm border-0 border-bottom rounded-0 ps-1" style="border-color: #ced4da !important;" value="{{ old('departamento') }}">
                            </div>
                        @endif
                        @if ($formato->pide_planta)
                            <div class="col-12 col-md-6">
                                <label class="small fw-bold text-uppercase">Planta:</label>
                                <input type="text" name="planta" class="form-control form-control-sm border-0 border-bottom rounded-0 ps-1" style="border-color: #ced4da !important;" value="{{ old('planta') }}">
                            </div>
                        @endif
                        @if ($formato->pide_producto)
                            <div class="col-12">
                                <label class="small fw-bold text-uppercase">Producto / Servicio:</label>
                                <input type="text" name="producto" class="form-control form-control-sm border-0 border-bottom rounded-0 ps-1" style="border-color: #ced4da !important;" value="{{ old('producto') }}">
                            </div>
                        @endif
                    @else
                        <div class="col-12 col-md-7">
                            <label class="small fw-bold text-uppercase">Proveedor:</label>
                            <div class="fw-semibold">{{ $reevaluacion->proveedor_nombre }}</div>
                        </div>
                        <div class="col-12 col-md-5">
                            <label class="small fw-bold text-uppercase">Fecha:</label>
                            <div class="fw-semibold">{{ $reevaluacion->fecha_evaluacion?->format('d/m/Y') }}</div>
                        </div>
                        @if ($reevaluacion->planta)
                            <div class="col-12 col-md-6">
                                <label class="small fw-bold text-uppercase">Planta:</label>
                                <div class="fw-semibold">{{ $reevaluacion->planta }}</div>
                            </div>
                        @endif
                        @if ($reevaluacion->departamento)
                            <div class="col-12 col-md-6">
                                <label class="small fw-bold text-uppercase">Departamento:</label>
                                <div class="fw-semibold">{{ $reevaluacion->departamento }}</div>
                            </div>
                        @endif
                        @if ($reevaluacion->producto)
                            <div class="col-12">
                                <label class="small fw-bold text-uppercase">Producto / Servicio:</label>
                                <div class="fw-semibold">{{ $reevaluacion->producto }}</div>
                            </div>
                        @endif
                        <div class="col-12">
                            <div class="alert alert-info py-2 mb-0 small">
                                <i class="fa-solid fa-circle-info me-1"></i>
                                Folio compartido: califica únicamente los criterios de tu área. La calificación final se genera al completar todas las áreas.
                            </div>
                        </div>
                    @endif
                </div>

                @if(method_exists($formato, 'capturaServicioLaboratorio') && $formato->capturaServicioLaboratorio())
                    @include('user.partials.servicio_laboratorio_captura')
                @else
                <div class="overflow-auto">
                    <div class="eval-table">

                        <div class="row g-0 bg-header text-white text-center fw-bold small py-2">
                            <div class="col-1 border-end border-light">#</div>
                            <div class="col-3 border-end border-light">Área</div>
                            <div class="col-4 border-end border-light">Concepto a verificar</div>
                            <div class="col-2 border-end border-light">Puntos</div>
                            <div class="col-2 border-end border-light">Calificación</div>
                        </div>

                        @forelse ($criterios as $criterio)
                            @php
                                $esPonderado = $formato->tipo_calculo === 'ponderado';
                                $editable = in_array($criterio->id, $idsEditablesArr);
                                $detallesC = $detallesPorCriterioArr->get($criterio->id) ?? collect();
                                $capturaNumeroUnico = method_exists($formato, 'capturaNumeroUnico') ? $formato->capturaNumeroUnico($criterio) : ($formato->codigo === 'FO/GP/CP/005/18' && $criterio->tipo_entrada === 'numero');
                                $maxNumeroArea = $esPonderado ? 100 : (float) $criterio->peso;
                                $minNumeroArea = $capturaNumeroUnico ? 1 : 0;
                                $maxNumeroAreaShow = ($capturaNumeroUnico && $esPonderado) ? 100 : $maxNumeroArea;
                            @endphp
                            <div class="row g-0 border-start border-end border-bottom align-items-stretch small row-criterio"
                                 data-criterio-id="{{ $criterio->id }}"
                                 data-tipo-entrada="{{ $criterio->tipo_entrada }}"
                                 data-peso="{{ $criterio->peso }}"
                                 data-editable="{{ $editable ? '1' : '0' }}">

                                <div class="col-1 border-end text-center d-flex align-items-center justify-content-center fw-bold">{{ $loop->iteration }}</div>
                                <div class="col-3 border-end p-2 d-flex align-items-center">
                                    {{ $criterio->departamento->nombre ?? $areaActual ?? 'Cualquiera' }}
                                </div>
                                <div class="col-4 border-end p-2 d-flex flex-column justify-content-center align-items-start">
                                    <div>{{ $criterio->nombre }}</div>
                                    <div class="fw-bold text-muted small">({{ $criterio->peso }}{{ $esPonderado ? '%' : ' pts' }})</div>
                                    @unless($editable)
                                        <span class="badge bg-secondary mt-1">Solo lectura</span>
                                    @endunless
                                </div>
                                <div class="col-2 border-end p-0">
                                    @if ($editable)
                                        @if ($criterio->tipo_entrada === 'radio')
                                            @foreach ($criterio->opciones as $opcion)
                                                <label class="radio-label {{ old('respuestas.' . $criterio->id) == $opcion->id ? 'selected' : '' }}">
                                                    <input type="radio"
                                                           name="respuestas[{{ $criterio->id }}]"
                                                           value="{{ $opcion->id }}"
                                                           class="eval-radio"
                                                           data-valor="{{ $opcion->valor }}"
                                                           data-peso="{{ $criterio->peso }}"
                                                           data-no-aplica="{{ $opcion->es_no_aplica ? 1 : 0 }}"
                                                           @checked(old('respuestas.' . $criterio->id) == $opcion->id)>
                                                    {{ $opcion->etiqueta }}
                                                    @if ($opcion->es_no_aplica)
                                                        <span class="badge bg-secondary">N/A</span>
                                                    @else
                                                        <span class="text-muted small">({{ $opcion->valor }}@if($esPonderado)%@endif)</span>
                                                    @endif
                                                </label>
                                            @endforeach
                                        @else
                                            <div class="p-2 d-flex flex-wrap gap-2 numero-rows" data-criterio="{{ $criterio->id }}">
                                                <input type="number" step="1" min="{{ $minNumeroArea }}" max="{{ $maxNumeroAreaShow }}"
                                                       name="numeros[{{ $criterio->id }}][]"
                                                       class="form-control form-control-sm text-center calif-input numero-input"
                                                       placeholder="{{ $capturaNumeroUnico ? '1 - 100' : ($minNumeroArea . ' - ' . $maxNumeroAreaShow) }}">
                                            </div>
                                            @unless($capturaNumeroUnico)
                                                <button type="button" class="btn btn-outline-primary btn-sm mt-1 ms-2 mb-2 btn-agregar-fila" data-criterio="{{ $criterio->id }}" data-peso="{{ $criterio->peso }}">
                                                    <i class="fas fa-plus"></i> Agregar
                                                </button>
                                            @endunless
                                        @endif
                                    @else
                                        <div class="p-2">
                                            @if ($criterio->tipo_entrada === 'radio')
                                                @forelse($detallesC as $detalle)
                                                    <div class="small">
                                                        {{ $detalle->opcion->etiqueta ?? '—' }}
                                                        @if ($detalle->opcion && $detalle->opcion->es_no_aplica)
                                                            <span class="badge bg-secondary">N/A</span>
                                                        @endif
                                                    </div>
                                                @empty
                                                    <div class="text-muted small">Pendiente de evaluar</div>
                                                @endforelse
                                            @else
                                                @forelse($detallesC as $detalle)
                                                    <div class="small">Valor: {{ $detalle->puntos_obtenidos }}</div>
                                                @empty
                                                    <div class="text-muted small">Pendiente de evaluar</div>
                                                @endforelse
                                            @endif
                                        </div>
                                    @endif
                                </div>
                                <div class="col-2 border-end d-flex align-items-center justify-content-center fw-bold" id="score{{ $criterio->id }}">
                                    @if (!$editable && $detallesC->isNotEmpty())
                                        {{ number_format($detallesC->sum('puntos_obtenidos'), 2) }}
                                    @else
                                        --
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="row g-0 border-start border-end border-bottom small py-3 px-3 text-muted">No hay criterios definidos.</div>
                        @endforelse

                        <div class="row g-0 border-start border-end border-bottom bg-light align-items-center">
                            <div class="col-8 text-end p-2 fw-bold small text-uppercase">Calificación de tu área</div>
                            <div class="col-4 text-center p-2 fw-bold total-box" id="totalDisplay">--</div>
                        </div>
                        <div class="row g-0 border-start border-end border-bottom bg-light align-items-center">
                            <div class="col-8 text-end p-2 fw-bold small text-uppercase">Total acumulado del folio</div>
                            <div class="col-4 text-center p-2 fw-bold total-box" id="totalFolioDisplay">{{ $totalAcumuladoBaseVal ? number_format($totalAcumuladoBaseVal, 2) : '0.00' }}</div>
                        </div>

                    </div>
                </div>
                @endif

                <div class="mt-3 mb-4">
                    <label class="fw-bold small mb-1 text-uppercase">Firma (evaluó):</label>
                    <input type="text" class="form-control" style="resize: none;" value="{{ auth()->user()->name }}" readonly>
                </div>

                <div class="mt-3 mb-4">
                    <label class="fw-bold small mb-1 text-uppercase">Observaciones:</label>
                    <textarea name="observaciones" rows="3" class="form-control" style="resize: none;" placeholder="Ingrese notas adicionales...">{{ old('observaciones') }}</textarea>
                </div>

                <div class="text-center mt-4 no-print">
                    <button type="button" class="btn btn-outline-primary btn-sm me-2" onclick="window.print()">
                        <i class="fas fa-print"></i> Imprimir
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-floppy-disk me-1"></i>
                        Guardar mi parte
                    </button>
                    <a href="{{ route('reevaluaciones.mis.formatos') }}" class="btn btn-outline-secondary btn-sm ms-2">
                        <i class="fa-solid fa-xmark me-1"></i>
                        Cancelar
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
@if(!(method_exists($formato, 'capturaServicioLaboratorio') && $formato->capturaServicioLaboratorio()))
    @include('user.partials.reevaluacion_script')
@endif
@endsection



