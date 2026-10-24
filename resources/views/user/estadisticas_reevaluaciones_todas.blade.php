@extends('plantilla')
@section('title', 'Estadísticas generales de reevaluaciones')

@section('contenido')
<div class="container-fluid">
    <div class="row bg-primary d-flex align-items-center">
        <div class="col-8 col-sm-8 col-md-6 col-lg-9 py-4">
            <h2 class="text-white">Estadísticas Generales de Reevaluación</h2>
            <h5 class="text-white fw-bold"><i class="fa-solid fa-chart-line me-1"></i> Análisis de todas las reevaluaciones registradas en el sistema</h5>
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

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">

            <a href="{{ route('reevaluaciones.mis.formatos') }}" class="btn btn-link btn-sm px-0 mb-3">
                <i class="fa-solid fa-arrow-left me-1"></i>Volver a mis formatos
            </a>

            {{-- Filtros --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    @php
                        $formatoSel = request('formato') ? $formatos->firstWhere('id', (int) request('formato')) : null;
                        $catSelId = $formatoSel->id_categoria ?? null;
                        $catSelNombre = $catSelId ? optional($categorias->firstWhere('id', $catSelId))->nombre : null;
                        $sinCategoria = $formatoSel && ! $catSelId;
                        if (! $formatoSel) {
                            $provFiltrados = $proveedores;
                        } else {
                            $provFiltrados = $catSelId ? $proveedores->where('id_categoria', $catSelId)->values() : collect();
                        }
                        if (! $formatoSel) {
                            $catDisplay = '';
                        } else {
                            $catDisplay = $catSelNombre ?? 'Sin categoría';
                        }
                    @endphp
                    <form method="GET" action="{{ route('reevaluaciones.estadisticas.todas') }}" class="row g-3 align-items-end">
                        <div class="col-12 col-md-3">
                            <label class="form-label fw-semibold small text-uppercase text-muted">Formato</label>
                            <select name="formato" id="filtro_formato" class="form-select">
                                <option value="">Todos</option>
                                @foreach ($formatos as $formato)
                                    <option value="{{ $formato->id }}" @selected(request('formato') == $formato->id)>{{ $formato->nombre }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label fw-semibold small text-uppercase text-muted">Categoría</label>
                            <input type="text" id="filtro_categoria_display" class="form-control" value="{{ $catDisplay }}" readonly>
                        </div>
                        <div class="col-12 col-md-3">
                            <label class="form-label fw-semibold small text-uppercase text-muted">Proveedor</label>
                            <select name="proveedor" id="filtro_proveedor" class="form-select" @disabled($sinCategoria)>
                                <option value="">Todos</option>
                                @foreach ($provFiltrados as $proveedor)
                                    <option value="{{ $proveedor->id }}" @selected(request('proveedor') == $proveedor->id)>{{ $proveedor->nombre }}</option>
                                @endforeach
                            </select>
                            <div id="msg_sin_categoria" class="form-text text-danger {{ $sinCategoria ? '' : 'd-none' }}">Este formato no tiene categoría de proveedor asignada.</div>
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label fw-semibold small text-uppercase text-muted">Desde</label>
                            <input type="date" name="fecha_inicio" class="form-control" value="{{ request('fecha_inicio') }}">
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label fw-semibold small text-uppercase text-muted">Hasta</label>
                            <input type="date" name="fecha_fin" class="form-control" value="{{ request('fecha_fin') }}">
                        </div>
                        <div class="col-12 col-md-2">
                            <label class="form-label fw-semibold small text-uppercase text-muted">Dictamen</label>
                            <select name="dictamen" class="form-select">
                                <option value="">Todos</option>
                                <option value="aprobado" @selected(request('dictamen') === 'aprobado')>Aprobado</option>
                                <option value="condicionado" @selected(request('dictamen') === 'condicionado')>Condicionado</option>
                                <option value="no_aprobado" @selected(request('dictamen') === 'no_aprobado')>No aprobado</option>
                            </select>
                        </div>
                        <div class="col-12 d-flex gap-2 justify-content-end">
                            <a href="{{ route('reevaluaciones.estadisticas.todas') }}" class="btn btn-outline-secondary btn-sm">Limpiar</a>
                            <button type="submit" class="btn btn-secondary btn-sm">
                                <i class="fa-solid fa-filter me-1"></i>Filtrar
                            </button>
                            <a href="{{ route('reevaluaciones.exportar.excel.user', request()->query()) }}" class="btn btn-outline-success btn-sm">
                                <i class="fa-solid fa-file-excel me-1"></i>Excel
                            </a>
                            <a href="{{ route('reevaluaciones.exportar.pdf.user', request()->query()) }}" class="btn btn-outline-danger btn-sm">
                                <i class="fa-solid fa-file-pdf me-1"></i>PDF
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            {{-- KPIs --}}
            <div class="row g-3 mb-4">
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                <i class="fa-solid fa-file-circle-check fs-5"></i>
                            </div>
                            <div>
                                <div class="text-muted small text-uppercase fw-semibold">Reevaluaciones</div>
                                <div class="fs-4 fw-bold">{{ $total }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                <i class="fa-solid fa-ranking-star fs-5"></i>
                            </div>
                            <div>
                                <div class="text-muted small text-uppercase fw-semibold">Promedio global</div>
                                <div class="fs-4 fw-bold">{{ $promedioGlobal ? round($promedioGlobal, 2) : '—' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-success bg-opacity-10 text-success d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                <i class="fa-solid fa-check fs-5"></i>
                            </div>
                            <div>
                                <div class="text-muted small text-uppercase fw-semibold">Aprobados</div>
                                <div class="fs-4 fw-bold">{{ $porDictamen['aprobado'] ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-xl-3">
                    <div class="card border-0 shadow-sm h-100">
                        <div class="card-body d-flex align-items-center gap-3">
                            <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                                <i class="fa-solid fa-xmark fs-5"></i>
                            </div>
                            <div>
                                <div class="text-muted small text-uppercase fw-semibold">No aprobados</div>
                                <div class="fs-4 fw-bold">{{ $porDictamen['no_aprobado'] ?? 0 }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tabla de resultados --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold"><i class="fa-solid fa-table-list text-primary me-2"></i>Reevaluaciones</h6>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light border-bottom">
                            <tr>
                                <th class="ps-4"><small class="text-muted fw-semibold text-uppercase">Fecha</small></th>
                                <th><small class="text-muted fw-semibold text-uppercase">Proveedor</small></th>
                                <th><small class="text-muted fw-semibold text-uppercase">Formato</small></th>
                                <th><small class="text-muted fw-semibold text-uppercase">Evaluó</small></th>
                                <th class="text-center"><small class="text-muted fw-semibold text-uppercase">Calificación</small></th>
                                <th class="text-center"><small class="text-muted fw-semibold text-uppercase">Dictamen</small></th>
                                <th class="text-center pe-4"><small class="text-muted fw-semibold text-uppercase">Ver</small></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($reevaluaciones as $r)
                                <tr class="border-bottom">
                                    <td class="ps-4"><small>{{ $r->fecha_evaluacion->format('d/m/Y') }}</small></td>
                                    <td><small class="fw-semibold">{{ $r->proveedor_nombre }}</small></td>
                                    <td>
                                        <small class="d-block fw-semibold">{{ $r->formato->nombre }}</small>
                                        <small class="text-muted">{{ $r->formato->codigo }}</small>
                                    </td>
                                    <td><small>{{ $r->user->name ?? '—' }}</small></td>
                                    <td class="text-center">
                                        <span class="badge fs-6 {{ $r->calificacion_total >= 80 ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">{{ $r->calificacion_total }}</span>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $clase = ['aprobado' => 'success', 'condicionado' => 'warning', 'no_aprobado' => 'danger'][$r->dictamen];
                                        @endphp
                                        <span class="badge bg-{{ $clase }} bg-opacity-10 text-{{ $clase }} border border-{{ $clase }} border-opacity-25">{{ ucfirst($r->dictamen) }}</span>
                                    </td>
                                    <td class="text-center pe-4">
                                        <a href="{{ route('reevaluaciones.detalle.todas', $r->id) }}" class="btn btn-sm btn-outline-primary" title="Ver detalle">
                                            <i class="fa-solid fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        <i class="fa-solid fa-circle-info me-2"></i>
                                        No hay reevaluaciones con los filtros seleccionados.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Gráficas --}}
            @if ($total > 0)
                <div class="row g-4 mb-4">
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom py-3">
                                <h6 class="mb-0 fw-bold">Dictámenes emitidos</h6>
                            </div>
                            <div class="card-body d-flex justify-content-center align-items-center" style="min-height: 260px;">
                                <canvas id="chart_dictamen" height="220"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-md-6 col-xl-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom py-3">
                                <h6 class="mb-0 fw-bold">Promedio por formato</h6>
                            </div>
                            <div class="card-body d-flex justify-content-center align-items-center" style="min-height: 260px;">
                                <canvas id="chart_formato" height="220"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-xl-4">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-header bg-white border-bottom py-3">
                                <h6 class="mb-0 fw-bold">Tendencia mensual (promedio)</h6>
                            </div>
                            <div class="card-body d-flex justify-content-center align-items-center" style="min-height: 260px;">
                                <canvas id="chart_mes" height="220"></canvas>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm">
                    <div class="card-header bg-white border-bottom py-3">
                        <h6 class="mb-0 fw-bold"><i class="fa-solid fa-chart-column text-primary me-2"></i>Promedio por proveedor</h6>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light border-bottom">
                                <tr>
                                    <th class="ps-4"><small class="text-muted fw-semibold text-uppercase">Proveedor</small></th>
                                    <th><small class="text-muted fw-semibold text-uppercase">Formato</small></th>
                                    <th class="text-center"><small class="text-muted fw-semibold text-uppercase">Evaluaciones</small></th>
                                    <th class="text-center pe-4"><small class="text-muted fw-semibold text-uppercase">Promedio</small></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($porProveedor as $item)
                                    <tr class="border-bottom">
                                        <td class="ps-4"><small class="fw-semibold">{{ $item['proveedor'] }}</small></td>
                                        <td><small>{{ $item['formato'] }}</small></td>
                                        <td class="text-center"><small>{{ $item['conteo'] }}</small></td>
                                        <td class="text-center pe-4">
                                            <span class="badge {{ $item['promedio'] >= 80 ? 'bg-success bg-opacity-10 text-success' : 'bg-danger bg-opacity-10 text-danger' }}">{{ $item['promedio'] }}</span>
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
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var formatos = @json($formatos->map(fn ($f) => ['id' => $f->id, 'id_categoria' => $f->id_categoria]));
    var categorias = @json($categorias->pluck('nombre', 'id'));
    var proveedores = @json($proveedores);

    var formatoSelect = document.getElementById('filtro_formato');
    var catDisplay = document.getElementById('filtro_categoria_display');
    var provSelect = document.getElementById('filtro_proveedor');
    var msg = document.getElementById('msg_sin_categoria');

    if (!formatoSelect || !provSelect) {
        return;
    }

    var seleccionado = provSelect.value;

    function poblar(lista, conservar) {
        provSelect.innerHTML = '';
        provSelect.add(new Option('Todos', ''));
        lista.forEach(function (p) {
            provSelect.add(new Option(p.nombre, p.id, false, conservar && String(p.id) === seleccionado));
        });
    }

    function aplicarFormato() {
        var formatoId = formatoSelect.value;
        var formato = formatoId ? formatos.find(function (f) { return String(f.id) === formatoId; }) : null;
        var catId = formato ? formato.id_categoria : null;

        if (!formato) {
            catDisplay.value = '';
            msg.classList.add('d-none');
            provSelect.disabled = false;
            poblar(proveedores, true);
            return;
        }

        if (!catId) {
            catDisplay.value = 'Sin categoría';
            msg.classList.remove('d-none');
            provSelect.disabled = true;
            poblar([], false);
            return;
        }

        catDisplay.value = categorias[catId] || 'Sin categoría';
        msg.classList.add('d-none');
        provSelect.disabled = false;
        poblar(proveedores.filter(function (p) { return String(p.id_categoria) === String(catId); }), true);
    }

    formatoSelect.addEventListener('change', function () {
        seleccionado = '';
        aplicarFormato();
    });

    aplicarFormato();
});
</script>
@if ($total > 0)
<script>
document.addEventListener('DOMContentLoaded', function () {
    new Chart(document.getElementById('chart_dictamen'), {
        type: 'doughnut',
        data: {
            labels: ['Aprobado', 'Condicionado', 'No aprobado'],
            datasets: [{
                data: [{{ $porDictamen['aprobado'] ?? 0 }}, {{ $porDictamen['condicionado'] ?? 0 }}, {{ $porDictamen['no_aprobado'] ?? 0 }}],
                backgroundColor: ['#198754', '#ffc107', '#dc3545']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom' },
                datalabels: {
                    color: '#fff',
                    font: { weight: 'bold' },
                    formatter: function (value) { return value > 0 ? value : ''; }
                }
            }
        }
    });

    new Chart(document.getElementById('chart_formato'), {
        type: 'bar',
        data: {
            labels: [@foreach ($porFormato as $item) "{{ $item['formato'] }}", @endforeach],
            datasets: [{
                label: 'Promedio',
                data: [@foreach ($porFormato as $item) {{ $item['promedio'] }}, @endforeach],
                backgroundColor: '#3b71ca'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                datalabels: {
                    color: '#3b71ca',
                    font: { weight: 'bold', size: 11 },
                    anchor: 'end',
                    align: 'end',
                    formatter: function (value) { return value; }
                }
            },
            scales: {
                y: { beginAtZero: true, max: 100 }
            }
        }
    });

    new Chart(document.getElementById('chart_mes'), {
        type: 'line',
        data: {
            labels: [@foreach ($porMes as $mes => $valor) "{{ $mes }}", @endforeach],
            datasets: [{
                label: 'Promedio',
                data: [@foreach ($porMes as $valor) {{ $valor }}, @endforeach],
                borderColor: '#198754',
                backgroundColor: 'rgba(25,135,84,0.1)',
                fill: true,
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                datalabels: {
                    color: '#198754',
                    font: { weight: 'bold', size: 11 },
                    anchor: 'end',
                    align: 'top',
                    formatter: function (value) { return value; }
                }
            },
            scales: {
                y: { beginAtZero: true, max: 100 }
            }
        }
    });
});
</script>
@endif
@endsection
