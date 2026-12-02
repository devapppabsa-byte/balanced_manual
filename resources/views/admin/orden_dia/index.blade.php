@extends('plantilla')
@section('title', 'Orden del día')

@section('contenido')
@php
    $tipoInfo = [
        'indicador' => ['label' => 'Indicador', 'clase' => 'bg-primary'],
        'encuesta' => ['label' => 'Encuesta', 'clase' => 'bg-info text-dark'],
        'norma' => ['label' => 'Norma', 'clase' => 'bg-warning text-dark'],
    ];
@endphp

<style>
    .min-w-0 {
        min-width: 0;
    }

    .panel-disponibles-scroll {
        max-height: calc(100vh - 210px);
        overflow-y: auto;
        scrollbar-gutter: stable;
    }

    .panel-disponibles-scroll::-webkit-scrollbar {
        width: 8px;
    }

    .panel-disponibles-scroll::-webkit-scrollbar-thumb {
        background: #adb5bd;
        border-radius: 8px;
    }

    .panel-disponibles-scroll::-webkit-scrollbar-track {
        background: #f1f3f5;
    }

    @media (max-width: 991.98px) {
        .panel-disponibles-scroll {
            max-height: 70vh;
        }
    }

    .disponible-item {
        background: #fff;
        transition: border-color .2s ease, box-shadow .2s ease, opacity .2s ease;
    }

    .disponible-item:hover {
        border-color: #5476ac !important;
        box-shadow: 0 4px 12px rgba(84, 118, 172, .12);
    }

    .disponible-item.seleccionado {
        opacity: .55;
        background: #f8f9fa;
    }

    .orden-item {
        transition: box-shadow .2s ease, opacity .2s ease;
    }

    .orden-item:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, .08);
    }

    .orden-item.dragging {
        opacity: .45;
    }

    .drag-handle {
        cursor: grab;
    }

    .drag-handle:active {
        cursor: grabbing;
    }
</style>

<div class="container-fluid sticky-top">
    <div class="row bg-primary d-flex align-items-center">
        <div class="col-12 col-sm-12 col-md-6 col-lg-10 pt-2 text-white">
            <h3 class="mt-1 league-spartan">Orden del día</h3>
            @if (session('success'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="text-white fw-bold bad_notifications">
                    <i class="fa fa-xmark-circle mx-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif
        </div>
        <div class="col-12 col-sm-12 col-md-6 col-lg-2 text-center">
            <form action="{{ route('cerrar.session') }}" method="POST">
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
    <div class="row g-4">
        <div class="col-12 col-xl-5">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body panel-disponibles-scroll">
                    <div class="d-flex align-items-start justify-content-between gap-3 mb-3">
                        <div>
                            <h4 class="fw-bold mb-1">
                                <i class="fa-solid fa-layer-group text-primary me-2"></i>
                                Elementos disponibles
                            </h4>
                            <p class="text-muted small mb-0">
                                Indicadores, encuestas y normas de cumplimiento normativo.
                            </p>
                        </div>
                        <span class="badge bg-primary rounded-pill">{{ $conteos['todos'] }}</span>
                    </div>

                    <div class="mb-3">
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="fa-solid fa-magnifying-glass"></i></span>
                            <input type="search"
                                   id="buscarDisponible"
                                   class="form-control"
                                   placeholder="Buscar por nombre o departamento">
                        </div>
                    </div>

                    <div class="btn-group w-100 mb-3" role="group" id="filtrosTipo">
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-filtro="todos">
                            Todos <span class="badge bg-light text-dark ms-1">{{ $conteos['todos'] }}</span>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-filtro="indicador">
                            Indicadores <span class="badge bg-light text-dark ms-1">{{ $conteos['indicador'] }}</span>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-filtro="encuesta">
                            Encuestas <span class="badge bg-light text-dark ms-1">{{ $conteos['encuesta'] }}</span>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" data-filtro="norma">
                            Normas <span class="badge bg-light text-dark ms-1">{{ $conteos['norma'] }}</span>
                        </button>
                    </div>

                    <div id="listaDisponibles" class="pe-1">
                        @foreach ($disponibles as $item)
                            @php
                                $info = $tipoInfo[$item['tipo']];
                            @endphp
                            <div class="disponible-item border rounded-3 p-3 mb-2"
                                 data-tipo="{{ $item['tipo'] }}"
                                 data-id="{{ $item['id'] }}"
                                 data-key="{{ $item['tipo'].':'.$item['id'] }}"
                                 data-nombre="{{ $item['nombre'] }}"
                                 data-departamento="{{ $item['departamento'] ?? '' }}"
                                 data-url="{{ $item['url'] }}"
                                 data-busqueda="{{ $item['nombre'].' '.($item['departamento'] ?? '') }}">
                                <div class="d-flex align-items-center justify-content-between gap-3">
                                    <div class="min-w-0">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="badge {{ $info['clase'] }}">{{ $info['label'] }}</span>
                                            <small class="text-muted text-truncate">
                                                {{ $item['departamento'] ?? 'Sin departamento' }}
                                            </small>
                                        </div>
                                        <div class="fw-semibold text-truncate">{{ $item['nombre'] }}</div>
                                    </div>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-primary btn-agregar flex-shrink-0"
                                            title="Agregar a la orden del día">
                                        <i class="fa-solid fa-plus"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div id="sinDisponibles" class="text-center text-muted py-4 d-none">
                        <i class="fa-solid fa-magnifying-glass mb-2"></i>
                        <div class="small">No hay elementos que coincidan con el filtro.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-7">
            <form action="{{ route('orden.dia.guardar') }}"
                  method="POST"
                  id="formOrdenDia"
                  class="form-loader">
                @csrf
                <input type="hidden" name="periodo" value="{{ $periodo }}">

                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap mb-3">
                            <div>
                                <h4 class="fw-bold mb-1">
                                    <i class="fa-solid fa-calendar-check text-primary me-2"></i>
                                    Orden del día
                                </h4>
                                <p class="text-muted small mb-0">{{ $periodoLabel }}</p>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                <a href="{{ route('orden.dia.index', ['periodo' => $periodo]) }}"
                                   class="btn btn-sm btn-outline-secondary"
                                   title="Recargar orden guardada">
                                    <i class="fa-solid fa-rotate"></i>
                                </a>
                                <button type="button" id="vaciarOrden" class="btn btn-sm btn-outline-danger">
                                    <i class="fa-solid fa-trash-can me-1"></i>
                                    Vaciar
                                </button>
                            </div>
                        </div>

                        <div id="ordenVacia" class="text-center py-5 text-muted border rounded-3 bg-light">
                            <i class="fa-solid fa-list-check fa-3x mb-3 opacity-50"></i>
                            <h6 class="mb-1">La orden del día está vacía</h6>
                            <p class="small mb-0">Agrega elementos desde el panel de la izquierda.</p>
                        </div>

                        <div id="listaOrden" class="d-flex flex-column"></div>

                        <div class="d-flex align-items-center justify-content-between gap-3 flex-wrap mt-3 pt-3 border-top">
                            <span id="contadorOrden" class="text-muted small">0 elementos</span>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk me-2"></i>
                                Guardar orden del día
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body">
                    <div class="d-flex align-items-center justify-content-between mb-2">
                        <h5 class="fw-bold mb-0">
                            <i class="fa-solid fa-clock-rotate-left text-primary me-2"></i>
                            Meses guardados
                        </h5>
                    </div>

                    @if ($mesesGuardados->isEmpty())
                        <p class="text-muted small mb-0">Todavía no hay órdenes del día guardadas.</p>
                    @else
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($mesesGuardados as $mesGuardado)
                                <div class="d-inline-flex">
                                    <a href="{{ route('orden.dia.index', ['periodo' => $mesGuardado['periodo']]) }}"
                                       class="btn btn-sm {{ $mesGuardado['periodo'] === $periodo ? 'btn-primary' : 'btn-outline-primary' }}"
                                       style="border-top-right-radius: 0; border-bottom-right-radius: 0;">
                                        {{ $mesGuardado['label'] }}
                                        <span class="badge {{ $mesGuardado['periodo'] === $periodo ? 'bg-white text-primary' : 'bg-light text-dark' }} ms-1">
                                            {{ $mesGuardado['total'] }}
                                        </span>
                                    </a>
                                    <form action="{{ route('orden.dia.destroy', ['ordenDia' => $mesGuardado['id'], 'periodo' => $periodo]) }}"
                                          method="POST"
                                          class="d-flex"
                                          onsubmit="return confirm('¿Eliminar la orden del día de {{ $mesGuardado['label'] }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="btn btn-sm btn-outline-danger"
                                                title="Eliminar orden del día de {{ $mesGuardado['label'] }}"
                                                style="border-top-left-radius: 0; border-bottom-left-radius: 0;">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<template id="templateOrdenItem">
    <div class="orden-item card border rounded-3 mb-2" draggable="true">
        <div class="card-body py-2 px-3">
            <div class="d-flex align-items-center gap-2">
                <div class="drag-handle text-muted flex-shrink-0" title="Arrastrar para reordenar">
                    <i class="fa-solid fa-grip-vertical"></i>
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="badge tipo-badge"></span>
                        <small class="text-muted text-truncate dept"></small>
                    </div>
                    <div class="fw-semibold text-truncate item-nombre"></div>
                </div>
                <div class="d-flex align-items-center gap-1 flex-shrink-0">
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-subir" title="Subir">
                        <i class="fa-solid fa-arrow-up"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-bajar" title="Bajar">
                        <i class="fa-solid fa-arrow-down"></i>
                    </button>
                    <a href="#" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary btn-abrir" title="Abrir">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                    </a>
                    <button type="button" class="btn btn-sm btn-outline-danger btn-quitar" title="Quitar">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
            </div>
        </div>
        <input type="hidden" class="item-tipo">
        <input type="hidden" class="item-id">
        <input type="hidden" class="item-posicion">
    </div>
</template>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tipoInfo = {
        indicador: { label: 'Indicador', clase: 'bg-primary' },
        encuesta: { label: 'Encuesta', clase: 'bg-info text-dark' },
        norma: { label: 'Norma', clase: 'bg-warning text-dark' },
    };

    const itemsGuardados = @json($itemsGuardados);

    const listaDisponibles = document.getElementById('listaDisponibles');
    const listaOrden = document.getElementById('listaOrden');
    const templateOrdenItem = document.getElementById('templateOrdenItem');
    const ordenVacia = document.getElementById('ordenVacia');
    const contadorOrden = document.getElementById('contadorOrden');
    const sinDisponibles = document.getElementById('sinDisponibles');
    const buscarDisponible = document.getElementById('buscarDisponible');
    const filtrosTipo = document.getElementById('filtrosTipo');
    const formOrdenDia = document.getElementById('formOrdenDia');
    const vaciarOrden = document.getElementById('vaciarOrden');

    const seleccionados = new Set();
    let filtroTipo = 'todos';
    let dragItem = null;

    function normalizar(texto) {
        return (texto || '')
            .toString()
            .toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .trim();
    }

    function crearItemOrden(data) {
        const nodo = templateOrdenItem.content.firstElementChild.cloneNode(true);
        const info = tipoInfo[data.tipo] || { label: data.tipo, clase: 'bg-secondary' };

        nodo.dataset.tipo = data.tipo;
        nodo.dataset.id = data.id;
        nodo.dataset.key = data.tipo + ':' + data.id;

        const badge = nodo.querySelector('.tipo-badge');
        badge.textContent = info.label;
        badge.className = 'badge tipo-badge ' + info.clase;

        nodo.querySelector('.dept').textContent = data.departamento || 'Sin departamento';

        const nombre = nodo.querySelector('.item-nombre');
        nombre.textContent = data.nombre;

        if (data.disponible === false) {
            const noDisponible = document.createElement('span');
            noDisponible.className = 'badge bg-danger ms-2';
            noDisponible.textContent = 'No disponible';
            nombre.appendChild(noDisponible);
        }

        const abrir = nodo.querySelector('.btn-abrir');
        if (data.url) {
            abrir.href = data.url;
        } else {
            abrir.classList.add('disabled');
            abrir.setAttribute('aria-disabled', 'true');
            abrir.removeAttribute('href');
            abrir.title = 'Elemento no disponible';
        }

        nodo.querySelector('.item-tipo').value = data.tipo;
        nodo.querySelector('.item-id').value = data.id;

        return nodo;
    }

    function reindexarOrden() {
        const items = Array.from(listaOrden.querySelectorAll('.orden-item'));

        items.forEach(function (item, index) {
            item.querySelector('.item-tipo').name = 'items[' + index + '][tipo]';
            item.querySelector('.item-id').name = 'items[' + index + '][id]';
            item.querySelector('.item-posicion').name = 'items[' + index + '][posicion]';
            item.querySelector('.item-posicion').value = index;
        });

        contadorOrden.textContent = items.length + (items.length === 1 ? ' elemento' : ' elementos');
        ordenVacia.classList.toggle('d-none', items.length > 0);
    }

    function actualizarDisponibles() {
        document.querySelectorAll('.disponible-item').forEach(function (card) {
            const seleccionado = seleccionados.has(card.dataset.key);
            const boton = card.querySelector('.btn-agregar');

            card.classList.toggle('seleccionado', seleccionado);
            boton.disabled = seleccionado;
            boton.title = seleccionado ? 'Ya está en la orden del día' : 'Agregar a la orden del día';
            boton.innerHTML = seleccionado
                ? '<i class="fa-solid fa-check"></i>'
                : '<i class="fa-solid fa-plus"></i>';
        });
    }

    function agregarItem(data) {
        const key = data.tipo + ':' + data.id;

        if (seleccionados.has(key)) {
            return;
        }

        listaOrden.appendChild(crearItemOrden(data));
        seleccionados.add(key);
        reindexarOrden();
        actualizarDisponibles();
    }

    function aplicarFiltros() {
        const busqueda = normalizar(buscarDisponible.value);
        let visibles = 0;

        document.querySelectorAll('.disponible-item').forEach(function (card) {
            const coincideTipo = filtroTipo === 'todos' || card.dataset.tipo === filtroTipo;
            const coincideTexto = !busqueda || normalizar(card.dataset.busqueda).includes(busqueda);
            const visible = coincideTipo && coincideTexto;

            card.classList.toggle('d-none', !visible);

            if (visible) {
                visibles++;
            }
        });

        sinDisponibles.classList.toggle('d-none', visibles > 0);
    }

    function actualizarFiltrosActivos() {
        filtrosTipo.querySelectorAll('[data-filtro]').forEach(function (boton) {
            const activo = boton.dataset.filtro === filtroTipo;
            boton.classList.toggle('btn-primary', activo);
            boton.classList.toggle('btn-outline-secondary', !activo);
        });
    }

    function elementoDespuesDelCursor(container, y) {
        const elementos = Array.from(container.querySelectorAll('.orden-item:not(.dragging)'));

        return elementos.reduce(function (closest, child) {
            const box = child.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;

            if (offset < 0 && offset > closest.offset) {
                return { offset: offset, element: child };
            }

            return closest;
        }, { offset: Number.NEGATIVE_INFINITY, element: null }).element;
    }

    listaDisponibles.addEventListener('click', function (event) {
        const boton = event.target.closest('.btn-agregar');

        if (!boton) {
            return;
        }

        const card = boton.closest('.disponible-item');

        agregarItem({
            tipo: card.dataset.tipo,
            id: card.dataset.id,
            nombre: card.dataset.nombre,
            departamento: card.dataset.departamento,
            url: card.dataset.url,
            disponible: true,
        });
    });

    listaOrden.addEventListener('click', function (event) {
        const item = event.target.closest('.orden-item');

        if (!item) {
            return;
        }

        if (event.target.closest('.btn-quitar')) {
            seleccionados.delete(item.dataset.key);
            item.remove();
            reindexarOrden();
            actualizarDisponibles();
            return;
        }

        if (event.target.closest('.btn-subir')) {
            const anterior = item.previousElementSibling;

            if (anterior) {
                listaOrden.insertBefore(item, anterior);
                reindexarOrden();
            }
            return;
        }

        if (event.target.closest('.btn-bajar')) {
            const siguiente = item.nextElementSibling;

            if (siguiente) {
                listaOrden.insertBefore(siguiente, item);
                reindexarOrden();
            }
        }
    });

    listaOrden.addEventListener('dragstart', function (event) {
        const item = event.target.closest('.orden-item');

        if (!item) {
            return;
        }

        dragItem = item;
        item.classList.add('dragging');
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', '');
    });

    listaOrden.addEventListener('dragover', function (event) {
        event.preventDefault();

        if (!dragItem) {
            return;
        }

        const despues = elementoDespuesDelCursor(listaOrden, event.clientY);

        if (despues == null) {
            listaOrden.appendChild(dragItem);
        } else {
            listaOrden.insertBefore(dragItem, despues);
        }
    });

    listaOrden.addEventListener('drop', function (event) {
        event.preventDefault();
    });

    listaOrden.addEventListener('dragend', function () {
        if (dragItem) {
            dragItem.classList.remove('dragging');
            dragItem = null;
        }

        reindexarOrden();
    });

    buscarDisponible.addEventListener('input', aplicarFiltros);

    filtrosTipo.addEventListener('click', function (event) {
        const boton = event.target.closest('[data-filtro]');

        if (!boton) {
            return;
        }

        filtroTipo = boton.dataset.filtro;
        actualizarFiltrosActivos();
        aplicarFiltros();
    });

    vaciarOrden.addEventListener('click', function () {
        if (!listaOrden.querySelector('.orden-item')) {
            return;
        }

        if (!window.confirm('¿Vaciar la orden del día? Los cambios se aplicarán al guardar.')) {
            return;
        }

        listaOrden.innerHTML = '';
        seleccionados.clear();
        reindexarOrden();
        actualizarDisponibles();
    });

    formOrdenDia.addEventListener('submit', function () {
        reindexarOrden();
    });

    itemsGuardados.forEach(agregarItem);
    actualizarFiltrosActivos();
    aplicarFiltros();
    actualizarDisponibles();
    reindexarOrden();
});
</script>
@endsection
