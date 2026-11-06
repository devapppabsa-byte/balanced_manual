@extends('plantilla')
@section('title', 'Editar formato - ' . $formato->nombre)

@section('contenido')
<div class="container-fluid">
    <div class="row bg-primary d-flex align-items-center">
        <div class="col-10 col-sm-9 col-md-6 col-lg-9 py-4 text-white">
            <h1 class="mt-1">Editar formato</h1>
            <h5 class="fw-bold"><i class="fa-solid fa-pen-to-square me-1"></i> {{ $formato->nombre }}</h5>
            @if (session('success'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('success')}}
                </div>
            @endif
            @if ($errors && $errors->any())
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
    @include('partials.pabsa_styles')
    <style>
        .doc-input {
            width: 100%;
            border: 0;
            border-bottom: 1px solid transparent;
            background: transparent;
            padding: 0 2px;
            font: inherit;
            color: inherit;
            transition: border-color .15s ease, background .15s ease;
        }
        .doc-input:hover { border-bottom-color: #ced4da; }
        .doc-input:focus {
            outline: none;
            border-bottom-color: #0d6efd;
            background: rgba(13, 110, 253, .06);
        }
        .doc-input-title {
            font-weight: 700;
            font-size: .875rem;
            text-transform: uppercase;
            text-align: center;
            color: #6c757d;
        }
        .doc-input.text-end { text-align: right; }
    </style>
    <div class="row justify-content-center">
        <div class="col-12 col-lg-9">

            <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                <a href="{{ route('reevaluaciones.gestion.formatos') }}" class="btn btn-link btn-sm px-0">
                    <i class="fa-solid fa-arrow-left me-1"></i>Volver a formatos
                </a>
                <a href="{{ route('reevaluaciones.vista.previa', $formato->id) }}" class="btn btn-sm btn-outline-secondary">
                    <i class="fa-solid fa-eye me-1"></i>Vista previa
                </a>
            </div>

            <form method="POST" action="{{ route('reevaluaciones.update.formato', $formato->id) }}">
                @csrf
                @method('PATCH')

                <div class="pabsa-doc mb-4">
                    <div class="row g-0 align-items-stretch header-row">
                        <div class="col-2 col-border d-flex align-items-center justify-content-center p-3">
                            <img src="{{ asset('img/pabsa.png') }}" class="img-fluid" alt="">
                        </div>
                        <div class="col-7 col-border text-center d-flex flex-column justify-content-center p-2">
                            <h5 class="fw-bold mb-1">LISTA DE VERIFICACIÓN</h5>
                            <input type="text" name="nombre"
                                   class="doc-input doc-input-title"
                                   value="{{ old('nombre', $formato->nombre) }}" required>
                        </div>
                        <div class="col-3 col-border p-2 text-x-small">
                            <div class="row g-0 align-items-center mb-1">
                                <div class="col-6 fw-bold">Código:</div>
                                <div class="col-6"><input type="text" name="codigo" class="doc-input text-end" value="{{ old('codigo', $formato->codigo) }}"></div>
                            </div>
                            <div class="row g-0 align-items-center mb-1">
                                <div class="col-6 fw-bold">Versión:</div>
                                <div class="col-6"><input type="text" name="version" class="doc-input text-end" value="{{ old('version', $formato->version) }}"></div>
                            </div>
                            <div class="row g-0 align-items-center mb-1">
                                <div class="col-6 fw-bold">Vigencia:</div>
                                <div class="col-6"><input type="text" name="vigencia" class="doc-input text-end" value="{{ old('vigencia', $formato->vigencia) }}"></div>
                            </div>
                            <div class="row g-0">
                                <div class="col-6 fw-bold">Página:</div>
                                <div class="col-6 text-end">1 de 1</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold">
                            <i class="fa-solid fa-sliders text-primary me-2"></i>
                            Configuración del formato
                        </h6>
                    </div>
                    <div class="card-body">

                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">Tipo de cálculo <span class="text-danger">*</span></label>
                                <select name="tipo_calculo" class="form-select" required>
                                    <option value="ponderado" @selected($formato->tipo_calculo === 'ponderado')>Ponderado</option>
                                    <option value="puntos" @selected($formato->tipo_calculo === 'puntos')>Puntos</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">Categoría de proveedor</label>
                                <select name="id_categoria" class="form-select">
                                    <option value="">Sin categoría</option>
                                    @foreach ($categorias as $categoria)
                                        <option value="{{ $categoria->id }}" @selected(old('id_categoria', $formato->id_categoria) == $categoria->id)>{{ $categoria->nombre }}</option>
                                    @endforeach
                                </select>
                                <small class="text-muted">Proveedores que se podrán evaluar con este formato.</small>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">Umbral aprobado <span class="text-danger">*</span></label>
                                <input type="number" name="umbral_aprobado" step="0.01" min="0" max="100" class="form-control" value="{{ old('umbral_aprobado', $formato->umbral_aprobado) }}" required>
                                <small class="text-muted">Calificación mínima para dictamen "Aprobado".</small>
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold">Umbral condicionado</label>
                                <input type="number" name="umbral_condicionado" step="0.01" min="0" max="100" class="form-control" value="{{ old('umbral_condicionado', $formato->umbral_condicionado) }}">
                                <small class="text-muted">Mínimo para "Condicionado". Vacío = solo Aprobado / No aprobado.</small>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Campos adicionales que debe pedir el formulario</label>
                                <div class="d-flex flex-wrap gap-3">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="pide_planta" id="pide_planta" @checked($formato->pide_planta)>
                                        <label class="form-check-label" for="pide_planta">Planta</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="pide_departamento" id="pide_departamento" @checked($formato->pide_departamento)>
                                        <label class="form-check-label" for="pide_departamento">Departamento</label>
                                    </div>
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" name="pide_producto" id="pide_producto" @checked($formato->pide_producto)>
                                        <label class="form-check-label" for="pide_producto">Producto / Servicio</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-check form-switch">
                                    <input type="checkbox" class="form-check-input" name="activo" id="activo" @checked($formato->activo)>
                                    <label class="form-check-label" for="activo">Formato activo (visible para usuarios)</label>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('reevaluaciones.gestion.formatos') }}" class="btn btn-outline-secondary">Cancelar</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk me-1"></i>
                                Guardar cambios
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            @php
                $sumaCriterios = round((float) $formato->criterios->sum('peso'), 2);
                $sumaOk = abs($sumaCriterios - 100) <= 0.01;
            @endphp

            <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h6 class="mb-0 fw-bold">
                        <i class="fa-solid fa-list-check text-primary me-2"></i>
                        Criterios del formato
                    </h6>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="badge {{ $sumaOk ? 'bg-success' : 'bg-danger' }} px-3 py-2">
                            <i class="fa-solid {{ $sumaOk ? 'fa-check' : 'fa-triangle-exclamation' }} me-1"></i>
                            Total: {{ rtrim(rtrim(number_format($sumaCriterios, 2, '.', ''), '0'), '.') }}%
                        </span>
                        @if (!$formato->criterios->isEmpty())
                            <button type="submit" form="criteriosBulkForm" class="btn btn-primary btn-sm">
                                <i class="fa-solid fa-floppy-disk me-1"></i>Guardar pesos
                            </button>
                        @endif
                    </div>
                </div>

                <div class="card-body border-bottom bg-light">
                    <form method="POST" action="{{ route('reevaluaciones.criterio.store', $formato->id) }}" class="row g-2 align-items-end">
                        @csrf
                        <div class="col-12 col-md-4">
                            <label class="form-label fw-semibold small">Concepto a verificar <span class="text-danger">*</span></label>
                            <input type="text" name="concepto" class="form-control form-control-sm" value="{{ old('concepto') }}" maxlength="255" required>
                        </div>
                        <div class="col-4 col-md-2">
                            <label class="form-label fw-semibold small">Peso (%) <span class="text-danger">*</span></label>
                            <input type="number" name="peso" step="0.01" min="0.01" max="100" class="form-control form-control-sm" value="{{ old('peso') }}" required>
                        </div>
                        <div class="col-4 col-md-2">
                            <label class="form-label fw-semibold small">Tipo <span class="text-danger">*</span></label>
                            <select name="tipo_entrada" class="form-select form-select-sm" required>
                                <option value="radio" @selected(old('tipo_entrada', 'radio') === 'radio')>Opciones (radio)</option>
                                <option value="numero" @selected(old('tipo_entrada') === 'numero')>Numérico</option>
                            </select>
                            <small class="text-muted">FO/GP/CP/005/18 fuerza valor único 1–100.</small>
                        </div>
                        <div class="col-4 col-md-2">
                            <label class="form-label fw-semibold small">Área</label>
                            <select name="id_departamento" class="form-select form-select-sm">
                                <option value="">Cualquiera</option>
                                @foreach ($departamentos as $departamento)
                                    <option value="{{ $departamento->id }}" @selected(old('id_departamento') == $departamento->id)>{{ $departamento->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-4 col-md-2">
                            <button type="submit" class="btn btn-primary btn-sm w-100">
                                <i class="fa-solid fa-plus me-1"></i>Agregar criterio
                            </button>
                        </div>
                    </form>
                </div>

                <div class="card-body p-0">
                    @if ($formato->criterios->isEmpty())
                        <div class="text-center py-5 text-muted">
                            <i class="fa-solid fa-list-check d-block mb-2" style="font-size: 2rem; opacity: 0.3;"></i>
                            Este formato no tiene criterios. Agrega uno con el formulario de arriba.
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table table-sm table-hover align-middle mb-0">
                                <thead class="table-light border-bottom">
                                    <tr>
                                        <th class="ps-4" style="width: 50px;"><small class="text-muted fw-semibold text-uppercase">#</small></th>
                                        <th><small class="text-muted fw-semibold text-uppercase">Criterio</small></th>
                                        <th class="text-center" style="width: 90px;"><small class="text-muted fw-semibold text-uppercase">Peso</small></th>
                                        <th class="text-center" style="width: 110px;"><small class="text-muted fw-semibold text-uppercase">Tipo</small></th>
                                        <th class="text-center" style="width: 130px;"><small class="text-muted fw-semibold text-uppercase">Área</small></th>
                                        <th class="text-end pe-4" style="width: 150px;"><small class="text-muted fw-semibold text-uppercase">Acciones</small></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($formato->criterios as $criterio)
                                        <tr class="border-bottom">
                                            <td class="ps-4"><span class="badge bg-primary rounded-pill">{{ $loop->iteration }}</span></td>
                                            <td>
                                                <input type="hidden" form="criteriosBulkForm" name="criterios[{{ $criterio->id }}][id]" value="{{ $criterio->id }}">
                                                <span class="fw-semibold d-block">{{ $criterio->concepto }}</span>
                                                @if ($criterio->opciones->isNotEmpty())
                                                    <small class="text-muted d-block mt-1">
                                                        Opciones: {{ $criterio->opciones->map(fn($o) => $o->es_no_aplica ? 'N/A' : $o->etiqueta)->implode(' | ') }}
                                                    </small>
                                                @elseif ($criterio->tipo_entrada === 'numero')
                                                    @php
                                                        $esCapturaUnicaAdminTbl2 = method_exists($formato, 'capturaNumeroUnico') ? $formato->capturaNumeroUnico($criterio) : ($formato->codigo === 'FO/GP/CP/005/18' && $criterio->tipo_entrada === 'numero');
                                                    @endphp
                                                    <small class="text-muted d-block mt-1">{{ $esCapturaUnicaAdminTbl2 ? 'Entrada numérica (valor único 1–100)' : 'Entrada numérica (filas variables)' }}</small>
                                                @else
                                                    <small class="text-muted d-block mt-1">Sin opciones</small>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <input type="number" form="criteriosBulkForm" name="criterios[{{ $criterio->id }}][peso]" step="0.01" min="0.01" max="100" class="form-control form-control-sm text-center mx-auto" style="max-width: 90px;" value="{{ old('criterios.'.$criterio->id.'.peso', $criterio->peso) }}" required>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge {{ $criterio->tipo_entrada === 'radio' ? 'bg-info bg-opacity-10 text-info' : 'bg-warning bg-opacity-10 text-warning' }}">
                                                    {{ $criterio->tipo_entrada === 'radio' ? 'Radio / escala' : 'Numérico' }}
                                                </span>
                                            </td>
                                            <td class="text-center">
                                                @if ($criterio->id_departamento)
                                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">{{ $criterio->departamento->nombre ?? 'Área' }}</span>
                                                @else
                                                    <small class="text-muted">Cualquiera</small>
                                                @endif
                                            </td>
                                            <td class="text-end pe-4">
                                                <div class="btn-group btn-group-sm" role="group">
                                                    @if ($criterio->tipo_entrada === 'radio')
                                                        <button type="button" class="btn btn-outline-secondary" title="Opciones"
                                                                data-bs-toggle="collapse" data-bs-target="#opciones{{ $criterio->id }}">
                                                            <i class="fa-solid fa-list"></i>
                                                        </button>
                                                    @endif
                                                    <button type="button" class="btn btn-outline-primary" title="Editar criterio"
                                                            data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#modalCriterio{{ $criterio->id }}">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </button>
                                                    <form method="POST" action="{{ route('reevaluaciones.criterio.destroy', [$formato->id, $criterio->id]) }}"
                                                          class="d-inline" onsubmit="return confirm('¿Eliminar el criterio \"{{ $criterio->nombre }}\"? Sus opciones también se eliminarán.');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-outline-danger" title="Eliminar criterio">
                                                            <i class="fa-solid fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>

                                        @if ($criterio->tipo_entrada === 'radio')
                                            <tr class="border-bottom">
                                                <td colspan="6" class="p-0 border-0">
                                                    <div class="collapse" id="opciones{{ $criterio->id }}">
                                                        <div class="bg-light border-start border-end border-bottom p-3">
                                                            <div class="d-flex justify-content-between align-items-center mb-2">
                                                                <small class="fw-bold text-uppercase text-muted">
                                                                    <i class="fa-solid fa-list-ul me-1"></i>Opciones del criterio
                                                                </small>
                                                                <small class="text-muted">Etiqueta y valor (0 a 100)</small>
                                                            </div>

                                                            <div class="d-flex flex-column gap-2 mb-3">
                                                                @foreach ($criterio->opciones as $opcion)
                                                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                                                        <form method="POST" action="{{ route('reevaluaciones.opcion.update', [$formato->id, $criterio->id, $opcion->id]) }}"
                                                                              class="d-flex align-items-center gap-2 flex-wrap">
                                                                            @csrf
                                                                            @method('PATCH')
                                                                            <input type="text" name="etiqueta" class="form-control form-control-sm" style="max-width: 150px;"
                                                                                   value="{{ old('etiqueta.' . $opcion->id, $opcion->etiqueta) }}" required>
                                                                            <input type="number" name="valor" step="0.01" min="0" max="100" class="form-control form-control-sm text-center" style="max-width: 80px;"
                                                                                   value="{{ old('valor.' . $opcion->id, $opcion->es_no_aplica ? 0 : $opcion->valor) }}" {{ $opcion->es_no_aplica ? 'readonly' : '' }} required>
                                                                            <div class="form-check form-check-inline m-0">
                                                                                <input class="form-check-input" type="checkbox" name="es_no_aplica" value="1" id="na-up-{{ $opcion->id }}" {{ $opcion->es_no_aplica ? 'checked' : '' }} onchange="var v=this.form.querySelector('input[name=valor]'); v.readOnly=this.checked; if(this.checked)v.value=0;">
                                                                                <label class="form-check-label small" for="na-up-{{ $opcion->id }}">N/A</label>
                                                                            </div>
                                                                            <button type="submit" class="btn btn-sm btn-outline-primary" title="Guardar opción">
                                                                                <i class="fa-solid fa-floppy-disk"></i>
                                                                            </button>
                                                                        </form>
                                                                        <form method="POST" action="{{ route('reevaluaciones.opcion.destroy', [$formato->id, $criterio->id, $opcion->id]) }}"
                                                                              class="d-inline" onsubmit="return confirm('¿Eliminar la opción \"{{ $opcion->etiqueta }}\"?');">
                                                                            @csrf
                                                                            @method('DELETE')
                                                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Eliminar opción">
                                                                                <i class="fa-solid fa-trash"></i>
                                                                            </button>
                                                                        </form>
                                                                    </div>
                                                                @endforeach
                                                            </div>

                                                            <form method="POST" action="{{ route('reevaluaciones.opcion.store', [$formato->id, $criterio->id]) }}"
                                                                  class="row g-2 align-items-end">
                                                                @csrf
                                                                <div class="col-4 col-md-3">
                                                                    <label class="form-label small fw-semibold">Nueva etiqueta</label>
                                                                    <input type="text" name="etiqueta" class="form-control form-control-sm" maxlength="60" required>
                                                                </div>
                                                                <div class="col-3 col-md-2">
                                                                    <label class="form-label small fw-semibold">Valor</label>
                                                                    <input type="number" name="valor" step="0.01" min="0" max="100" class="form-control form-control-sm" required>
                                                                </div>
                                                                <div class="col-3 col-md-3 d-flex align-items-center">
                                                                    <div class="form-check">
                                                                        <input class="form-check-input" type="checkbox" name="es_no_aplica" value="1" id="na-store-{{ $criterio->id }}" onchange="var v=this.form.querySelector('input[name=valor]'); v.readOnly=this.checked; if(this.checked)v.value=0;">
                                                                        <label class="form-check-label small" for="na-store-{{ $criterio->id }}">N/A</label>
                                                                    </div>
                                                                </div>
                                                                <div class="col-2 col-md-3">
                                                                    <button type="submit" class="btn btn-sm btn-outline-primary w-100">
                                                                        <i class="fa-solid fa-plus me-1"></i>Agregar
                                                                    </button>
                                                                </div>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endif
                                    @endforeach
                                </tbody>
                    </table>
                </div>

                @if (!$formato->criterios->isEmpty())
                    <form id="criteriosBulkForm" method="POST" action="{{ route('reevaluaciones.criterios.bulk', $formato->id) }}">
                        @csrf
                        @method('PATCH')
                    </form>
                @endif

                @foreach ($formato->criterios as $criterio)
                            <div class="modal fade" id="modalCriterio{{ $criterio->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <form class="modal-content" method="POST" action="{{ route('reevaluaciones.criterio.update', [$formato->id, $criterio->id]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <div class="modal-header">
                                            <h6 class="modal-title fw-bold">
                                                <i class="fa-solid fa-pen-to-square me-2 text-primary"></i>Editar criterio #{{ $criterio->posicion }}
                                            </h6>
                                            <button type="button" class="btn-close" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Cerrar"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-2">
                                                <small class="text-muted">El peso se edita desde la tabla. Aquí puedes editar nombre, tipo y área.</small>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label fw-semibold">Concepto a verificar <span class="text-danger">*</span></label>
                                                <input type="text" name="concepto" class="form-control" value="{{ old('concepto', $criterio->concepto) }}" maxlength="255" required>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-6">
                                                    <label class="form-label fw-semibold">Peso (%) <span class="text-danger">*</span></label>
                                                    <input type="number" name="peso" step="0.01" min="0.01" max="100" class="form-control" value="{{ old('peso', $criterio->peso) }}" readonly required>
                                                    <div class="form-text">Se edita desde la tabla.</div>
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label fw-semibold">Tipo <span class="text-danger">*</span></label>
                                                    <select name="tipo_entrada" class="form-select" required>
                                                        <option value="radio" @selected(old('tipo_entrada', $criterio->tipo_entrada) === 'radio')>Opciones (radio)</option>
                                                        <option value="numero" @selected(old('tipo_entrada', $criterio->tipo_entrada) === 'numero')>Numérico</option>
                                                    </select>
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label fw-semibold">Área / Departamento</label>
                                                    <select name="id_departamento" class="form-select">
                                                        <option value="">Cualquiera</option>
                                                        @foreach ($departamentos as $departamento)
                                                            <option value="{{ $departamento->id }}" @selected(old('id_departamento', $criterio->id_departamento) == $departamento->id)>{{ $departamento->nombre }}</option>
                                                        @endforeach
                                                    </select>
                                                    <div class="form-text">Déjalo en "Cualquiera" para un formato de un solo evaluador.</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-outline-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">Cancelar</button>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fa-solid fa-floppy-disk me-1"></i>Guardar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>
@endsection