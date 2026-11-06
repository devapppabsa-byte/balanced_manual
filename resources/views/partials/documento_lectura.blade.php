@php
    $f = $reevaluacion->formato;
    $usaEvaluador = $f->criterios->contains(fn ($c) => $c->id_departamento !== null);
    $umbralC = $f->umbral_condicionado;
    $esPonderado = $f->tipo_calculo === 'ponderado';
    $claseDictamen = $reevaluacion->dictamen ? (['aprobado' => 'approved', 'condicionado' => 'conditional', 'no_aprobado' => 'failed'][$reevaluacion->dictamen] ?? 'failed') : 'failed';
    $total = (float) $reevaluacion->calificacion_total;
@endphp

<div class="pabsa-doc">

    <div class="row g-0 align-items-stretch mb-4 header-row">
        <div class="col-2 col-border d-flex align-items-center justify-content-center p-3">
            <img src="{{ asset('img/pabsa.png') }}" class="img-fluid" alt="">
        </div>
        <div class="col-7 col-border text-center d-flex flex-column justify-content-center p-2">
            <h5 class="fw-bold mb-1">LISTA DE VERIFICACIÓN</h5>
            <h6 class="fw-bold mb-0 text-uppercase small text-muted">{{ $f->nombre }}</h6>
        </div>
        <div class="col-3 col-border p-2 text-x-small">
            <div class="row g-0"><div class="col-6 fw-bold">Código:</div><div class="col-6 text-end">{{ $f->codigo }}</div></div>
            <div class="row g-0"><div class="col-6 fw-bold">Versión:</div><div class="col-6 text-end">{{ $f->version }}</div></div>
            <div class="row g-0"><div class="col-6 fw-bold">Vigencia:</div><div class="col-6 text-end">{{ $f->vigencia }}</div></div>
            <div class="row g-0"><div class="col-6 fw-bold">Folio:</div><div class="col-6 text-end">#{{ $reevaluacion->folioCodigo() }}</div></div>
        </div>
    </div>

    <div class="row mb-4 g-4 info-row">
        <div class="col-7 col-md-7">
            <label class="small fw-bold text-uppercase">Proveedor:</label>
            <div class="fw-bold" style="border-bottom: 1px solid #ced4da !important; padding-left: 1px;">{{ $reevaluacion->proveedor_nombre }}</div>
        </div>
        <div class="col-5 col-md-5">
            <label class="small fw-bold text-uppercase">Fecha:</label>
            <div class="fw-bold" style="border-bottom: 1px solid #ced4da !important; padding-left: 1px;">{{ $reevaluacion->fecha_evaluacion->format('d/m/Y') }}</div>
        </div>
        @if ($reevaluacion->departamento)
            <div class="col-12 col-md-6">
                <label class="small fw-bold text-uppercase">Departamento:</label>
                <div class="fw-bold" style="border-bottom: 1px solid #ced4da !important; padding-left: 1px;">{{ $reevaluacion->departamento }}</div>
            </div>
        @endif
        @if ($reevaluacion->planta)
            <div class="col-12 col-md-6">
                <label class="small fw-bold text-uppercase">Planta:</label>
                <div class="fw-bold" style="border-bottom: 1px solid #ced4da !important; padding-left: 1px;">{{ $reevaluacion->planta }}</div>
            </div>
        @endif
        @if ($reevaluacion->producto)
            <div class="col-12">
                <label class="small fw-bold text-uppercase">Producto / Servicio:</label>
                <div class="fw-bold" style="border-bottom: 1px solid #ced4da !important; padding-left: 1px;">{{ $reevaluacion->producto }}</div>
            </div>
        @endif
        <div class="col-12">
            <label class="small fw-bold text-uppercase">Firma (evaluó):</label>
            <div class="fw-bold" style="border-bottom: 1px solid #ced4da !important; padding-left: 1px;">{{ $reevaluacion->firma ?? '—' }}</div>
        </div>
    </div>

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

            @foreach ($f->criterios as $criterio)
                @php
                    $detalles = $detallesPorCriterio->get($criterio->id, collect());
                    $apporte = (float) round($detalles->avg('puntos_obtenidos') ?? $detalles->sum('puntos_obtenidos') ?? 0, 2);
                    $opcionSel = null;
                    if ($criterio->tipo_entrada === 'radio') {
                        $detalle = $detalles->first();
                        $opcionSel = $detalle?->opcion;
                        $apporte = (float) ($detalle?->puntos_obtenidos ?? 0);
                    }
                    $resultadoBase = $criterio->tipo_entrada === 'radio'
                        ? (float) ($opcionSel?->valor ?? 0)
                        : round($detalles->avg('puntos_obtenidos') ?? 0, 2);
                    if ($esPonderado) {
                        if ($criterio->tipo_entrada === 'numero') {
                            $resultadoDisplay = number_format($resultadoBase, $resultadoBase == round($resultadoBase) ? 0 : 1);
                        } else {
                            $resultadoDisplay = number_format($resultadoBase, $resultadoBase == round($resultadoBase) ? 0 : 1);
                        }
                    } else {
                        $resultadoDisplay = $criterio->peso > 0 ? round(($resultadoBase / $criterio->peso) * 100, 1) . '%' : '';
                    }
                    $primerDetalle = $detalles->first();
                    $areaNombre = $criterio->departamento->nombre ?? $primerDetalle?->aporte?->departamento?->nombre ?? '—';
                    $evaluadorNombre = $primerDetalle?->aporte?->user?->name ?? $reevaluacion->firma ?? '—';
                @endphp
                <div class="row g-0 border-start border-end border-bottom align-items-stretch small">

                    @if ($usaEvaluador)
                        <div class="col-2 border-end p-2 d-flex align-items-center text-x-small">{{ $areaNombre }}</div>
                        <div class="col-2 border-end p-2 d-flex align-items-center text-x-small">{{ $evaluadorNombre }}</div>
                        <div class="col-2 border-end p-2 d-flex align-items-center">
                            {{ $criterio->nombre }}
                            <span class="fw-bold ms-1">({{ $criterio->peso }}{{ $esPonderado ? '%' : ' pts' }})</span>
                        </div>
                        <div class="col-4 border-end p-0">
                            @if ($criterio->tipo_entrada === 'radio')
                                @foreach ($criterio->opciones as $opcion)
                                    <div class="eval-option-row eval-option-row--evaluador">
                                        <label class="radio-label {{ $opcionSel && $opcionSel->id === $opcion->id ? 'selected' : '' }}">
                                            <input type="radio" class="eval-radio" @checked($opcionSel && $opcionSel->id === $opcion->id) disabled>
                                            {{ $opcion->etiqueta }}
                                        </label>
                                        <div class="eval-option-points">{{ $opcion->es_no_aplica ? 'N/A' : $opcion->valor }}</div>
                                    </div>
                                @endforeach
                            @else
                                <div class="eval-option-row eval-option-row--evaluador">
                                    <div class="eval-option-numeric-left p-2 d-flex flex-wrap gap-2">
                                        @foreach ($detalles->sortBy('numero_fila') as $detalle)
                                            <span class="badge bg-dark bg-opacity-10 text-dark">Fila {{ $detalle->numero_fila }}: {{ $detalle->puntos_obtenidos }}</span>
                                        @endforeach
                                        @if ($detalles->isEmpty())
                                            <span class="text-muted text-x-small">—</span>
                                        @endif
                                    </div>
                                    <div class="eval-option-numeric-right">0 a {{ $esPonderado ? 100 : $criterio->peso }}</div>
                                </div>
                            @endif
                        </div>
                        <div class="col-2 d-flex align-items-center justify-content-center fw-bold">@if($opcionSel && $opcionSel->es_no_aplica) N/A @else {{ $esPonderado ? number_format($apporte, 1) . '%' : number_format($apporte, $apporte == round($apporte) ? 0 : 2) }} @endif</div>
                    @else
                        <div class="col-4 border-end p-2 d-flex flex-column justify-content-center align-items-start">
                            {{ $criterio->nombre }}
                            <span class="fw-bold text-muted small ms-0 mt-1">({{ $criterio->peso }}{{ $esPonderado ? '%' : ' pts' }})</span>
                        </div>
                        <div class="col-4 border-end p-0">
                            @if ($criterio->tipo_entrada === 'radio')
                                @foreach ($criterio->opciones as $opcion)
                                    <div class="eval-option-row">
                                        <label class="radio-label {{ $opcionSel && $opcionSel->id === $opcion->id ? 'selected' : '' }}">
                                            <input type="radio" class="eval-radio" @checked($opcionSel && $opcionSel->id === $opcion->id) disabled>
                                            {{ $opcion->etiqueta }}
                                        </label>
                                        <div class="eval-option-points">{{ $opcion->es_no_aplica ? 'N/A' : $opcion->valor }}</div>
                                    </div>
                                @endforeach
                            @else
                                @php
                                    $capturaNumeroUnicoLecturaDoc = method_exists($f, 'capturaNumeroUnico') ? $f->capturaNumeroUnico($criterio) : ($f->codigo === 'FO/GP/CP/005/18' && $criterio->tipo_entrada === 'numero');
                                @endphp
                                <div class="eval-option-row">
                                    <div class="eval-option-numeric-left p-2 d-flex flex-wrap gap-2">
                                        @if ($capturaNumeroUnicoLecturaDoc)
                                            @foreach ($detalles->sortBy('numero_fila') as $detalle)
                                                <span class="badge bg-dark bg-opacity-10 text-dark">{{ $detalle->puntos_obtenidos }}</span>
                                            @endforeach
                                        @else
                                            @foreach ($detalles->sortBy('numero_fila') as $detalle)
                                                <span class="badge bg-dark bg-opacity-10 text-dark">Fila {{ $detalle->numero_fila }}: {{ $detalle->puntos_obtenidos }}</span>
                                            @endforeach
                                        @endif
                                        @if ($detalles->isEmpty())
                                            <span class="text-muted text-x-small">—</span>
                                        @endif
                                    </div>
                                    <div class="eval-option-numeric-right">{{ $capturaNumeroUnicoLecturaDoc ? '1 a 100' : '0 a ' . ($esPonderado ? 100 : $criterio->peso) }}</div>
                                </div>
                            @endif
                        </div>
                        <div class="col-2 border-end d-flex align-items-center justify-content-center fw-bold">{{ $esPonderado ? number_format($apporte, 1) . '%' : number_format($apporte, $apporte == round($apporte) ? 0 : 2) }}</div>
                        <div class="col-2 d-flex align-items-center justify-content-center text-muted">{{ $resultadoDisplay }}</div>
                    @endif
                </div>
            @endforeach

            <div class="row g-0 border-start border-end border-bottom bg-light align-items-center">
                <div class="col-10 text-end p-2 fw-bold small text-uppercase">Calificación Total</div>
                <div class="col-2 text-center p-2 fw-bold total-box {{ $claseDictamen }}">{{ number_format($total, $total == round($total) ? 0 : 1) }}</div>
            </div>

        </div>
    </div>

    @if ($reevaluacion->observaciones)
        <div class="mt-3 mb-4">
            <label class="fw-bold small mb-1 text-uppercase">Observaciones:</label>
            <div class="text-dark">{{ $reevaluacion->observaciones }}</div>
        </div>
    @endif

    <div class="row g-2 mb-5 status-row">
        <div class="{{ $umbralC === null ? 'col-6' : 'col-4' }}">
            <div class="border p-2 d-flex align-items-center status-box approved {{ $reevaluacion->dictamen === 'aprobado' ? 'active approved' : '' }}">
                <i class="{{ $reevaluacion->dictamen === 'aprobado' ? 'fas fa-check-square' : 'far fa-square' }} fa-lg {{ $reevaluacion->dictamen === 'aprobado' ? 'text-success' : '' }} me-2"></i>
                <div>
                    <div class="fw-bold small">Aprobado:</div>
                    <span class="text-x-small">Igual o Mayor a {{ $f->umbral_aprobado }} puntos</span>
                </div>
            </div>
        </div>
        @if ($umbralC !== null)
            <div class="col-4">
                <div class="border p-2 d-flex align-items-center status-box conditional {{ $reevaluacion->dictamen === 'condicionado' ? 'active conditional' : '' }}">
                    <i class="{{ $reevaluacion->dictamen === 'condicionado' ? 'fas fa-check-square' : 'far fa-square' }} fa-lg {{ $reevaluacion->dictamen === 'condicionado' ? 'text-warning' : '' }} me-2"></i>
                    <div>
                        <div class="fw-bold small">Condicionado:</div>
                        <span class="text-x-small">De {{ $umbralC }} a {{ $f->umbral_aprobado - 1 }} puntos</span>
                    </div>
                </div>
            </div>
        @endif
        <div class="{{ $umbralC === null ? 'col-6' : 'col-4' }}">
            <div class="border p-2 d-flex align-items-center status-box failed {{ $reevaluacion->dictamen === 'no_aprobado' ? 'active failed' : '' }}">
                <i class="{{ $reevaluacion->dictamen === 'no_aprobado' ? 'fas fa-check-square' : 'far fa-square' }} fa-lg {{ $reevaluacion->dictamen === 'no_aprobado' ? 'text-danger' : '' }} me-2"></i>
                <div>
                    <div class="fw-bold small">No Aprobado:</div>
                    <span class="text-x-small">Menor a {{ $umbralC ?? $f->umbral_aprobado }} puntos</span>
                </div>
            </div>
        </div>
    </div>

    <div class="text-center mt-2 no-print">
        <button type="button" class="btn btn-outline-primary btn-sm" onclick="window.print()">
            <i class="fas fa-print"></i> Imprimir
        </button>
    </div>

</div>