@extends('plantilla')
@section('title', 'Llenar formato - ' . $formato->nombre)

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
    $usaEvaluador = $formato->criterios->contains(fn ($c) => $c->id_departamento !== null);
    $umbralC = $formato->umbral_condicionado;
@endphp

<div class="pabsa-bg">
    <div class="container">
        <a href="{{ route('reevaluaciones.mis.formatos') }}" class="btn btn-link btn-sm px-0 mb-2 no-print">
            <i class="fa-solid fa-arrow-left me-1"></i>Volver a mis formatos
        </a>

        <form id="form_reevaluacion"
              method="POST"
              action="{{ route('reevaluaciones.guardar', $formato->id) }}"
              data-tipo="{{ $formato->tipo_calculo }}"
              data-umbral-aprobado="{{ $formato->umbral_aprobado }}"
              data-umbral-condicionado="{{ $formato->umbral_condicionado ?? '' }}">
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
                        <div class="row g-0"><div class="col-6 fw-bold">Página:</div><div class="col-6 text-end">1 de 1</div></div>
                    </div>
                </div>

                <div class="row mb-4 g-4 info-row">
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
                            <input type="text" name="departamento" class="form-control form-control-sm border-0 border-bottom rounded-0 ps-1 bg-light" style="border-color: #ced4da !important;" value="{{ $datosUsuario['departamento'] ?? '' }}" readonly>
                            <div class="form-text">Se toma automáticamente de tu usuario.</div>
                        </div>
                    @endif
                    @if ($formato->pide_planta)
                        <div class="col-12 col-md-6">
                            <label class="small fw-bold text-uppercase">Planta:</label>
                            <input type="text" name="planta" class="form-control form-control-sm border-0 border-bottom rounded-0 ps-1 bg-light" style="border-color: #ced4da !important;" value="{{ $datosUsuario['planta'] ?? '' }}" readonly>
                            <div class="form-text">Se toma automáticamente de tu usuario.</div>
                        </div>
                    @endif
                    @if ($formato->pide_producto)
                        <div class="col-12">
                            <label class="small fw-bold text-uppercase">Producto / Servicio:</label>
                            <input type="text" name="producto" class="form-control form-control-sm border-0 border-bottom rounded-0 ps-1" style="border-color: #ced4da !important;" value="{{ old('producto') }}">
                        </div>
                    @endif
                    <div class="col-12">
                        <label class="small fw-bold text-uppercase">Firma (evaluó):</label>
                        <input type="text" class="form-control form-control-sm border-0 border-bottom rounded-0 ps-1" style="border-color: #ced4da !important;" value="{{ auth()->user()->name }}" readonly>
                    </div>
                </div>

                @if(method_exists($formato, 'capturaServicioLaboratorio') && $formato->capturaServicioLaboratorio())
                    @include('user.partials.servicio_laboratorio_captura')
                @else
                <div class="overflow-auto">
                    <div class="eval-table">

                        <div class="row g-0 bg-header text-white text-center fw-bold small py-2">
                            @if ($usaEvaluador)
                                <div class="col-2 border-end border-light">Evaluador</div>
                                <div class="col-2 border-end border-light">Nombre y firma</div>
                                <div class="col-2 border-end border-light">Criterios</div>
                                <div class="col-3 border-end border-light">Concepto a verificar</div>
                                <div class="col-1 border-end border-light">Puntos</div>
                                <div class="col-2 border-end border-light">Calificación</div>
                            @else
                                <div class="col-4 border-end border-light">Concepto a verificar</div>
                                <div class="col-2 border-end border-light">Estado</div>
                                <div class="col-2 border-end border-light">Puntos</div>
                                <div class="col-2 border-end border-light">Calificación</div>
                                <div class="col-2">Resultado</div>
                            @endif
                        </div>

                        @forelse ($formato->criterios as $criterio)
                            @php
                                $esPonderado = $formato->tipo_calculo === 'ponderado';
                                $capturaNumeroUnico = method_exists($formato, 'capturaNumeroUnico') ? $formato->capturaNumeroUnico($criterio) : ($formato->codigo === 'FO/GP/CP/005/18' && $criterio->tipo_entrada === 'numero');
                            @endphp
                            <div class="row g-0 border-start border-end border-bottom align-items-stretch small row-criterio"
                                 data-criterio-id="{{ $criterio->id }}"
                                 data-tipo-entrada="{{ $criterio->tipo_entrada }}"
                                 data-peso="{{ $criterio->peso }}">

                                @if ($usaEvaluador)
                                    <div class="col-2 border-end p-2 d-flex align-items-center">
                                        <input type="text" class="form-control form-control-sm border-0" placeholder="Evaluador">
                                    </div>
                                    <div class="col-2 border-end p-1">
                                        <input type="text" class="form-control form-control-sm border-0 h-100" placeholder="Nombre y firma">
                                    </div>
                                    <div class="col-2 border-end p-2 d-flex align-items-center">
                                        {{ $criterio->nombre }}
                                        <span class="fw-bold ms-1">({{ $criterio->peso }}{{ $esPonderado ? '%' : ' pts' }})</span>
                                    </div>
                                    <div class="col-4 border-end p-0">
                                        @if ($criterio->tipo_entrada === 'radio')
                                            @foreach ($criterio->opciones as $opcion)
                                                <div class="eval-option-row eval-option-row--evaluador">
                                                    <label class="radio-label {{ old('respuestas.' . $criterio->id) == $opcion->id ? 'selected' : '' }}">
                                                        <input type="radio"
                                                               name="respuestas[{{ $criterio->id }}]"
                                                               value="{{ $opcion->id }}"
                                                               class="eval-radio"
                                                               data-valor="{{ $opcion->valor }}"
                                                               data-peso="{{ $criterio->peso }}"
                                                               @checked(old('respuestas.' . $criterio->id) == $opcion->id)>
                                                        {{ $opcion->etiqueta }}
                                                    </label>
                                                    <div class="eval-option-points">{{ $opcion->valor }}</div>
                                                </div>
                                            @endforeach
                                        @else
                                            @php
                                                $maxNumeroEval = $esPonderado ? 100 : $criterio->peso;
                                                $minNumeroEval = $capturaNumeroUnico ? 1 : 0;
                                                $maxNumeroEvalShow = $capturaNumeroUnico && $esPonderado ? 100 : $maxNumeroEval;
                                            @endphp
                                            <div class="eval-option-row eval-option-row--evaluador">
                                                <div class="eval-option-numeric-left p-2 d-flex flex-wrap gap-2 numero-rows" data-criterio="{{ $criterio->id }}">
                                                    <input type="number" step="1" min="{{ $minNumeroEval }}" max="{{ $maxNumeroEvalShow }}"
                                                           name="numeros[{{ $criterio->id }}][]"
                                                           class="form-control form-control-sm text-center calif-input numero-input"
                                                           placeholder="{{ $capturaNumeroUnico ? '1 - 100' : ($minNumeroEval . ' - ' . $maxNumeroEvalShow) }}">
                                                </div>
                                                <div class="eval-option-numeric-right">{{ $capturaNumeroUnico ? '1 a 100' : $minNumeroEval . ' a ' . $maxNumeroEvalShow }}</div>
                                            </div>
                                            @if (!$capturaNumeroUnico)
                                            <div class="p-1">
                                                <button type="button" class="btn btn-outline-primary btn-sm mt-1 ms-2 mb-2 btn-agregar-fila" data-criterio="{{ $criterio->id }}" data-peso="{{ $criterio->peso }}">
                                                    <i class="fas fa-plus"></i> Agregar
                                                </button>
                                            </div>
                                            @endif
                                        @endif
                                    </div>
                                    <div class="col-2 d-flex align-items-center justify-content-center fw-bold" id="score{{ $criterio->id }}">--</div>
                                @else
                                    <div class="col-4 border-end p-2 d-flex flex-column justify-content-center align-items-start">
                                        <div>{{ $criterio->nombre }}</div>
                                        <div class="fw-bold text-muted small">({{ $criterio->peso }}{{ $esPonderado ? '%' : ' pts' }})</div>
                                    </div>
                                    <div class="col-4 border-end p-0">
                                        @if ($criterio->tipo_entrada === 'radio')
                                            @foreach ($criterio->opciones as $opcion)
                                                <div class="eval-option-row">
                                                    <label class="radio-label {{ old('respuestas.' . $criterio->id) == $opcion->id ? 'selected' : '' }}">
                                                        <input type="radio"
                                                               name="respuestas[{{ $criterio->id }}]"
                                                               value="{{ $opcion->id }}"
                                                               class="eval-radio"
                                                               data-valor="{{ $opcion->valor }}"
                                                               data-no-aplica="{{ $opcion->es_no_aplica ? 1 : 0 }}"
                                                               data-peso="{{ $criterio->peso }}"
                                                               @checked(old('respuestas.' . $criterio->id) == $opcion->id)>
                                                        {{ $opcion->etiqueta }}
                                                    </label>
                                                    <div class="eval-option-points">{{ $opcion->es_no_aplica ? 'N/A' : $opcion->valor }}</div>
                                                </div>
                                            @endforeach
                                        @else
                                            @php
                                                $maxNumeroNormal = $esPonderado ? 100 : $criterio->peso;
                                                $minNumeroNormal = $capturaNumeroUnico ? 1 : 0;
                                                $maxNumeroNormalShow = $capturaNumeroUnico && $esPonderado ? 100 : $maxNumeroNormal;
                                            @endphp
                                            <div class="eval-option-row">
                                                <div class="eval-option-numeric-left p-2 d-flex flex-wrap gap-2 numero-rows" data-criterio="{{ $criterio->id }}">
                                                    <input type="number" step="1" min="{{ $minNumeroNormal }}" max="{{ $maxNumeroNormalShow }}"
                                                           name="numeros[{{ $criterio->id }}][]"
                                                           class="form-control form-control-sm text-center calif-input numero-input"
                                                           placeholder="{{ $capturaNumeroUnico ? '1 - 100' : ($minNumeroNormal . ' - ' . $maxNumeroNormalShow) }}">
                                                </div>
                                                <div class="eval-option-numeric-right">{{ $capturaNumeroUnico ? '1 a 100' : $minNumeroNormal . ' a ' . $maxNumeroNormalShow }}</div>
                                            </div>
                                            @if (!$capturaNumeroUnico)
                                            <div class="p-1">
                                                <button type="button" class="btn btn-outline-primary btn-sm mt-1 ms-2 mb-2 btn-agregar-fila" data-criterio="{{ $criterio->id }}" data-peso="{{ $criterio->peso }}">
                                                    <i class="fas fa-plus"></i> Agregar
                                                </button>
                                            </div>
                                            @endif
                                        @endif
                                    </div>
                                    <div class="col-2 border-end d-flex align-items-center justify-content-center fw-bold" id="score{{ $criterio->id }}">--</div>
                                    <div class="col-2 d-flex align-items-center justify-content-center text-muted" id="result{{ $criterio->id }}"></div>
                                @endif
                            </div>
                        @empty
                            <div class="row g-0 border-start border-end border-bottom small py-3 px-3 text-muted">Este formato no tiene criterios definidos.</div>
                        @endforelse

                        <div class="row g-0 border-start border-end border-bottom bg-light align-items-center">
                            <div class="col-10 text-end p-2 fw-bold small text-uppercase">Calificación Total</div>
                            <div class="col-2 text-center p-2 fw-bold total-box" id="totalDisplay">--</div>
                        </div>

                    </div>
                </div>
                @endif

                <div class="mt-3 mb-4">
                    <label class="fw-bold small mb-1 text-uppercase">Observaciones:</label>
                    <textarea name="observaciones" rows="3" class="form-control" style="resize: none;" placeholder="Ingrese notas adicionales...">{{ old('observaciones') }}</textarea>
                </div>

                <div class="row g-2 mb-5 status-row">
                    <div class="{{ $umbralC === null ? 'col-6' : 'col-4' }}">
                        <div class="border p-2 d-flex align-items-center status-box approved" id="statusAprobado">
                            <i class="far fa-square fa-lg me-2"></i>
                            <div>
                                <div class="fw-bold small">Aprobado:</div>
                                <span class="text-x-small">Igual o Mayor a {{ $formato->umbral_aprobado }} puntos</span>
                            </div>
                        </div>
                    </div>
                    @if ($umbralC !== null)
                        <div class="col-4">
                            <div class="border p-2 d-flex align-items-center text-muted status-box conditional" id="statusCondicionado">
                                <i class="far fa-square fa-lg me-2"></i>
                                <div>
                                    <div class="fw-bold small">Condicionado:</div>
                                    <span class="text-x-small">De {{ $umbralC }} a {{ $formato->umbral_aprobado - 1 }} puntos</span>
                                </div>
                            </div>
                        </div>
                    @endif
                    <div class="{{ $umbralC === null ? 'col-6' : 'col-4' }}">
                        <div class="border p-2 d-flex align-items-center text-muted status-box failed" id="statusNoAprobado">
                            <i class="far fa-square fa-lg me-2"></i>
                            <div>
                                <div class="fw-bold small">No Aprobado:</div>
                                <span class="text-x-small">Menor a {{ $umbralC ?? $formato->umbral_aprobado }} puntos</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="text-center mt-4 no-print">
                    <button type="button" class="btn btn-outline-primary btn-sm me-2" onclick="window.print()">
                        <i class="fas fa-print"></i> Imprimir
                    </button>
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fa-solid fa-floppy-disk me-1"></i>
                        Guardar reevaluación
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
<script>
(function () {
    var selectProveedorEl = document.getElementById('select_proveedor');
    if (selectProveedorEl && typeof Choices !== 'undefined') {
        new Choices('#select_proveedor', {
            searchEnabled: true,
            searchPlaceholderValue: 'Buscar proveedor...',
            itemSelectText: '',
            shouldSort: false
        });
    }

    var contenido = document.getElementById('form_reevaluacion');
    var tipoFormato = contenido.getAttribute('data-tipo');
    var umbralAprobado = parseFloat(contenido.getAttribute('data-umbral-aprobado'));
    var umbralCondicionadoRaw = contenido.getAttribute('data-umbral-condicionado');
    var umbralCondicionado = umbralCondicionadoRaw === '' || umbralCondicionadoRaw === null ? null : parseFloat(umbralCondicionadoRaw);

    var fechaEl = document.getElementById('fecha');
    if (fechaEl) {
        var hoy = new Date().toLocaleDateString('es-MX', { year: 'numeric', month: 'long', day: 'numeric' });
        fechaEl.textContent = 'Fecha: ' + hoy;
    }

    function aporteCriterio(row) {
        var tipo = row.getAttribute('data-tipo-entrada');
        var peso = parseFloat(row.getAttribute('data-peso')) || 0;

        if (tipo === 'radio') {
            var seleccionado = row.querySelector('.eval-radio:checked');
            if (!seleccionado) return null;
            var valor = parseFloat(seleccionado.getAttribute('data-valor')) || 0;
            return tipoFormato === 'ponderado' ? (valor / 100) * peso : valor;
        }

        var suma = 0, n = 0;
        row.querySelectorAll('.numero-input').forEach(function (inp) {
            var v = parseFloat(inp.value);
            if (!isNaN(v)) { suma += v; n++; }
        });
        if (n <= 0) return null;
        var promedio = suma / n;
        return tipoFormato === 'ponderado' ? (promedio / 100) * peso : promedio;
    }

    function aplicarEstado(total, permitirCero) {
        var boxes = document.querySelectorAll('.status-box');
        boxes.forEach(function (b) {
            b.classList.remove('active', 'approved', 'conditional', 'failed');
            var icon = b.querySelector('i');
            if (icon) icon.className = 'far fa-square fa-lg me-2';
        });

        var totalBox = document.getElementById('totalDisplay');
        if (!totalBox) return;
        totalBox.className = 'col-2 text-center p-2 fw-bold total-box';

        if (total === 0 && permitirCero) {
            totalBox.textContent = '0';
            totalBox.classList.add('failed');
            activar('statusNoAprobado', 'danger');
            return;
        }

        if (!(total > 0)) {
            totalBox.textContent = '--';
            return;
        }

        totalBox.textContent = (Math.round(total * 100) / 100).toString();
        if (total >= umbralAprobado) {
            totalBox.classList.add('approved');
            activar('statusAprobado', 'success');
        } else if (umbralCondicionado !== null && total >= umbralCondicionado) {
            totalBox.classList.add('conditional');
            activar('statusCondicionado', 'warning');
        } else {
            totalBox.classList.add('failed');
            activar('statusNoAprobado', 'danger');
        }
    }

    function activar(id, tono) {
        var box = document.getElementById(id);
        if (!box) return;
        box.classList.add('active', id === 'statusAprobado' ? 'approved' : id === 'statusCondicionado' ? 'conditional' : 'failed');
        var icon = box.querySelector('i');
        if (icon) icon.className = 'fas fa-check-square fa-lg ' + (tono === 'success' ? 'text-success' : tono === 'warning' ? 'text-warning' : 'text-danger') + ' me-2';
    }

    function opcionEsNoAplica(row) {
        if ((row.getAttribute('data-tipo-entrada') || '') !== 'radio') return false;
        var sel = row.querySelector('.eval-radio:checked');
        return !!(sel && sel.getAttribute('data-no-aplica') === '1');
    }

    function recalcular() {
        var total = 0;
        var hayRespuestas = false;
        var hayNoAplica = false;
        var maxAplicable = 0;
        var todosNoAplica = true;

        document.querySelectorAll('.row-criterio').forEach(function (row) {
            var id = row.getAttribute('data-criterio-id');
            var peso = parseFloat(row.getAttribute('data-peso')) || 0;
            var tipo = row.getAttribute('data-tipo-entrada') || '';
            var app = aporteCriterio(row);

            var score = document.getElementById('score' + id);
            var result = document.getElementById('result' + id);

            if (opcionEsNoAplica(row)) {
                hayNoAplica = true;
                if (score) score.textContent = 'N/A';
                if (result) result.textContent = 'N/A';
                return;
            }

            todosNoAplica = false;

            if (tipo === 'radio') {
                if (row.querySelector('.eval-radio:checked')) {
                    maxAplicable += peso;
                } else {
                    if (score) score.textContent = '--';
                    if (result) result.textContent = '';
                    return;
                }
            } else {
                var ins = row.querySelectorAll('.numero-input');
                var has = false;
                ins.forEach(function (inp) { if (inp.value !== '' && !isNaN(parseFloat(inp.value))) has = true; });
                if (has) {
                    maxAplicable += peso;
                } else {
                    if (score) score.textContent = '--';
                    if (result) result.textContent = '';
                    return;
                }
            }

            if (app === null) {
                if (score) score.textContent = '--';
                if (result) result.textContent = '';
                return;
            }
            if (typeof app === 'object' && app.noAplica) {
                hayNoAplica = true;
                if (score) score.textContent = 'N/A';
                if (result) result.textContent = 'N/A';
                return;
            }

            hayRespuestas = true;
            total += app;

            if (tipoFormato === 'ponderado') {
                if (tipo === 'radio') {
                    var seleccionado = row.querySelector('.eval-radio:checked');
                    var valorCrudo = seleccionado ? parseFloat(seleccionado.getAttribute('data-valor')) || 0 : 0;
                    if (score) score.textContent = (Math.round(app * 100) / 100) + '%';
                    if (result) result.textContent = Math.round(valorCrudo);
                } else {
                    var sumaN = 0, cntN = 0;
                    row.querySelectorAll('.numero-input').forEach(function (inp) {
                        var vv = parseFloat(inp.value);
                        if (!isNaN(vv)) { sumaN += vv; cntN++; }
                    });
                    var valorCrudoN = cntN > 0 ? sumaN / cntN : 0;
                    if (score) score.textContent = (Math.round(app * 100) / 100) + '%';
                    if (result) result.textContent = Math.round(valorCrudoN);
                }
            } else {
                if (score) score.textContent = (Math.round(app * 100) / 100).toString();
                if (result) result.textContent = peso > 0 ? (Math.round((app / peso) * 1000) / 10) + '%' : '';
            }
        });

        if (todosNoAplica && hayNoAplica) {
            total = 0;
            aplicarEstado(0, true);
            var totalBox = document.getElementById('totalDisplay');
            if (totalBox) {
                totalBox.textContent = '0';
                totalBox.classList.remove('approved', 'conditional');
                totalBox.classList.add('failed');
            }
            return;
        }

        if (hayNoAplica && maxAplicable > 0 && hayRespuestas) {
            total = (total / maxAplicable) * 100;
        }

        aplicarEstado(hayRespuestas ? total : 0, false);
        if (hayRespuestas && total === 0 && !(todosNoAplica && hayNoAplica)) {
            var totalBox2 = document.getElementById('totalDisplay');
            if (totalBox2) {
                totalBox2.textContent = '0';
                totalBox2.classList.remove('approved', 'conditional');
                totalBox2.classList.add('failed');
            }
        }
    }

    document.querySelectorAll('.eval-radio').forEach(function (radio) {
        radio.addEventListener('change', function () {
            var name = this.getAttribute('name');
            document.querySelectorAll('input[name="' + name + '"]').forEach(function (r) {
                r.closest('.radio-label').classList.remove('selected');
            });
            if (this.checked) {
                this.closest('.radio-label').classList.add('selected');
            }
            recalcular();
        });
    });

    function agregarFila(btn) {
        var criterioId = btn.getAttribute('data-criterio');
        var peso = btn.getAttribute('data-peso');
        var contenedor = document.querySelector('.numero-rows[data-criterio="' + criterioId + '"]');
        if (!contenedor) return;
        var tipoFormatoBtn = contenido ? contenido.getAttribute('data-tipo') : tipoFormato;
        var maxNum = tipoFormatoBtn === 'ponderado' ? 100 : parseFloat(peso) || 0;

        var input = document.createElement('input');
        input.type = 'number';
        input.step = '1';
        input.min = '0';
        input.max = maxNum;
        input.name = 'numeros[' + criterioId + '][]';
        input.className = 'form-control form-control-sm text-center calif-input numero-input';
        input.placeholder = '0 - ' + maxNum;

        var btnQuitar = document.createElement('button');
        btnQuitar.type = 'button';
        btnQuitar.className = 'btn btn-outline-danger btn-sm btn-quitar-fila';
        btnQuitar.innerHTML = '<i class="fas fa-xmark"></i>';

        var wrap = document.createElement('span');
        wrap.className = 'd-inline-flex gap-1';
        wrap.appendChild(input);
        wrap.appendChild(btnQuitar);

        contenedor.appendChild(wrap);

        input.addEventListener('input', recalcular);
        btnQuitar.addEventListener('click', function () {
            wrap.remove();
            recalcular();
        });
    }

    document.querySelectorAll('.btn-agregar-fila').forEach(function (btn) {
        btn.addEventListener('click', function () { agregarFila(btn); });
    });

    document.querySelectorAll('.numero-input').forEach(function (inp) {
        inp.addEventListener('input', recalcular);
    });
    document.querySelectorAll('.btn-quitar-fila').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var wrap = btn.closest('span');
            if (wrap) wrap.remove();
            recalcular();
        });
    });

    recalcular();
})();
</script>
@endsection