@extends('plantilla')
@section('title', 'Asignación de formatos por formato')

@section('contenido')
<div class="container-fluid">
    <div class="row bg-primary d-flex align-items-center">
        <div class="col-10 col-sm-9 col-md-6 col-lg-9 py-4 text-white">
            <h1 class="mt-1">Asignación de formatos por formato</h1>
            <h5 class="fw-bold"><i class="fa-solid fa-file-circle-check me-1"></i> Selecciona un formato y marca los usuarios que lo tendrán asignado</h5>
            @if (session('success'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="text-white fw-bold">
                    <i class="fa fa-exclamation-circle mx-2"></i>
                    {{ $errors->first() }}
                </div>
            @endif
        </div>
        <div class="col-2 col-sm-3 col-md-6 col-lg-3 text-end">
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
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                <a href="{{ route('reevaluaciones.gestion.formatos') }}" class="btn btn-link btn-sm px-0 mb-0">
                    <i class="fa-solid fa-arrow-left me-1"></i>Volver a formatos
                </a>
                <a href="{{ route('reevaluaciones.asignacion.formatos') }}" class="btn btn-outline-secondary btn-sm">
                    <i class="fa-solid fa-user-check me-1"></i>Asignar por usuario
                </a>
            </div>

            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="fa-solid fa-file-circle-check text-primary me-2"></i>
                        Paso 1 · Selecciona el formato
                    </h6>
                </div>
                <div class="card-body">
                    <label class="form-label fw-semibold" for="select_formato">Formato</label>
                    <select id="select_formato" class="form-select" required>
                        <option value="">Seleccione un formato...</option>
                        @foreach ($formatos as $formato)
                            <option value="{{ $formato->id }}" @selected((int) old('id_formato', $formatoSeleccionado->id ?? 0) === (int) $formato->id)>
                                {{ $formato->nombre }}
                                @if ($formato->codigo)
                                    — {{ $formato->codigo }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted mt-2 d-block">
                        <i class="fa-solid fa-circle-info me-1"></i>
                        Al cambiar el formato se cargan automáticamente los usuarios que pueden asignársele.
                    </small>
                </div>
            </div>

            <div class="card border-0 shadow-sm mb-4 d-none" id="panel_usuarios">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div>
                        <h6 class="mb-0 fw-bold">
                            <i class="fa-solid fa-users text-primary me-2"></i>
                            Paso 2 · Usuarios del formato
                            <span class="text-dark" id="formato_nombre">—</span>
                        </h6>
                        <small class="text-muted" id="formato_detalle"></small>
                    </div>
                    <div class="d-flex gap-2 d-none" id="acciones_panel">
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="btn_todos">
                            <i class="fa-solid fa-check-double me-1"></i>Marcar todos
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="btn_ninguno">
                            <i class="fa-solid fa-square-minus me-1"></i>Desmarcar todos
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <input type="text"
                            id="buscar_usuario"
                            class="form-control"
                            placeholder="Buscar usuario por nombre, puesto o departamento...">
                    </div>

                    <div id="alerta_area" class="alert alert-info border-0 d-none"></div>

                    <div id="estado_panel" class="text-center py-4 text-muted d-none">
                        <i class="fa-solid fa-spinner fa-spin me-2"></i>Cargando usuarios...
                    </div>

                    <form id="form_sync" method="POST" action="{{ route('reevaluaciones.sync.asignacion.por.formato') }}" class="d-none">
                        @csrf
                        <input type="hidden" name="id_formato" id="id_formato">

                        <div class="row g-2 mb-3" id="contenedor_usuarios"></div>

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <small class="text-muted" id="contador_marcados">Marcados: <b>0</b> de 0</small>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-floppy-disk me-1"></i>
                                Guardar asignación
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 mb-3">
                <h5 class="fw-bold mb-0">
                    <i class="fa-solid fa-arrows-turn-to-dots text-primary me-2"></i>
                    Asignaciones individuales registradas
                    @if ($formatoSeleccionado)
                        <span class="text-muted fw-normal">· {{ $formatoSeleccionado->nombre }}</span>
                        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $usuariosAsignados->count() }}</span>
                    @endif
                </h5>
            </div>

            @if (!$formatoSeleccionado)
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fa-solid fa-file-circle-question text-muted mb-3" style="font-size: 3.5rem; opacity: 0.3;"></i>
                        <h5 class="text-muted">Selecciona un formato</h5>
                        <p class="text-muted mb-0"><small>Elige un formato arriba para consultar y administrar sus usuarios asignados.</small></p>
                    </div>
                </div>
            @elseif ($asignaciones->isEmpty())
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fa-solid fa-user-slash text-muted mb-3" style="font-size: 3.5rem; opacity: 0.3;"></i>
                        <h5 class="text-muted">Sin asignaciones individuales</h5>
                        <p class="text-muted mb-0"><small>Este formato aún no tiene usuarios asignados individualmente.</small></p>
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light border-bottom">
                                <tr>
                                    <th class="ps-4"><small class="text-muted fw-semibold text-uppercase">Usuario</small></th>
                                    <th><small class="text-muted fw-semibold text-uppercase">Departamento</small></th>
                                    <th><small class="text-muted fw-semibold text-uppercase">Puesto</small></th>
                                    <th><small class="text-muted fw-semibold text-uppercase">Fecha de asignación</small></th>
                                    <th class="text-center pe-4"><small class="text-muted fw-semibold text-uppercase">Acción</small></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($asignaciones as $asignacion)
                                    <tr class="border-bottom">
                                        <td class="ps-4">
                                            <small class="fw-semibold">{{ $asignacion->user->name ?? '—' }}</small>
                                            @if ($asignacion->user && $asignacion->user->apellidos)
                                                <small class="text-muted d-block">{{ $asignacion->user->apellidos }}</small>
                                            @endif
                                        </td>
                                        <td><small>{{ $asignacion->user->departamento->nombre ?? '—' }}</small></td>
                                        <td><small>{{ $asignacion->user->puesto ?? '—' }}</small></td>
                                        <td>
                                            <small>{{ $asignacion->created_at ? $asignacion->created_at->format('d/m/Y H:i') : '—' }}</small>
                                        </td>
                                        <td class="text-center pe-4">
                                            <form method="POST" action="{{ route('reevaluaciones.destroy.asignacion', $asignacion->id) }}"
                                                  onsubmit="return confirm('¿Desasignar el formato \"{{ $formatoSeleccionado->nombre }}\" de \"{{ $asignacion->user->name }}\"?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger" data-mdb-tooltip-init title="Quitar asignación">
                                                    <i class="fa-solid fa-user-minus"></i>
                                                </button>
                                            </form>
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

<script>
(function () {
    var selectFormato = document.getElementById('select_formato');
    var panelUsuarios = document.getElementById('panel_usuarios');
    var accionesPanel = document.getElementById('acciones_panel');
    var alertaArea = document.getElementById('alerta_area');
    var estadoPanel = document.getElementById('estado_panel');
    var formSync = document.getElementById('form_sync');
    var idFormato = document.getElementById('id_formato');
    var contenedorUsuarios = document.getElementById('contenedor_usuarios');
    var contadorMarcados = document.getElementById('contador_marcados');
    var buscarUsuario = document.getElementById('buscar_usuario');
    var formatoNombre = document.getElementById('formato_nombre');
    var formatoDetalle = document.getElementById('formato_detalle');
    var urlDatos = "{{ route('reevaluaciones.asignacion.por.formato.datos') }}";

    var usuarios = [];
    var checks = [];

    function actualizarContador() {
        var marcados = document.querySelectorAll('.usuario-check:checked').length;
        var total = document.querySelectorAll('.usuario-check').length;
        contadorMarcados.innerHTML = 'Marcados: <b>' + marcados + '</b> de ' + total;
    }

    function bindAcciones() {
        document.getElementById('btn_todos').addEventListener('click', function () {
            checks.forEach(function (c) { c.checked = true; });
            actualizarContador();
        });

        document.getElementById('btn_ninguno').addEventListener('click', function () {
            checks.forEach(function (c) { c.checked = false; });
            actualizarContador();
        });

        checks.forEach(function (c) {
            c.addEventListener('change', actualizarContador);
        });
    }

    function renderUsuarios(resp) {
        usuarios = resp.usuarios;
        checks = [];

        formatoNombre.textContent = resp.formato.nombre;

        var detalles = [];
        if (resp.formato.codigo) {
            detalles.push(resp.formato.codigo);
        }
        detalles.push(resp.formato.tipo_calculo === 'ponderado' ? 'Ponderado' : 'Puntos');
        detalles.push(resp.formato.criterios_count + ' criterios');
        formatoDetalle.textContent = detalles.join(' · ');

        if (resp.formato.es_por_area && resp.formato.departamentos_area.length > 0) {
            alertaArea.classList.remove('d-none');
            alertaArea.textContent = 'Este formato es por área. Los usuarios de ' +
                resp.formato.departamentos_area.join(', ') +
                ' se asignan automáticamente y no se pueden desmarcar.';
        } else {
            alertaArea.classList.add('d-none');
            alertaArea.textContent = '';
        }

        contenedorUsuarios.innerHTML = '';

        if (usuarios.length === 0) {
            estadoPanel.classList.remove('d-none');
            estadoPanel.classList.remove('text-danger');
            estadoPanel.classList.add('text-muted');
            estadoPanel.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-2"></i>No hay usuarios disponibles para asignar a este formato.';
            formSync.classList.add('d-none');
            accionesPanel.classList.add('d-none');
            return;
        }

        formSync.classList.remove('d-none');
        idFormato.value = resp.formato.id;

        usuarios.forEach(function (u) {
            if (!Number.isInteger(u.id) || u.id <= 0) {
                return;
            }

            var col = document.createElement('div');
            col.className = 'col-12 col-md-6 usuario-item';
            col.dataset.buscar = (u.nombre + ' ' + (u.puesto || '') + ' ' + (u.departamento || '')).toLowerCase();

            var card = document.createElement('div');
            card.className = 'form-check card-check border rounded p-3 mb-0';

            var input = document.createElement('input');
            input.type = 'checkbox';
            input.className = 'form-check-input usuario-check';
            input.name = 'usuarios[]';
            input.value = u.id;
            input.id = 'usuario_' + u.id;
            input.checked = u.asignado;

            if (u.por_area) {
                input.checked = true;
                input.disabled = true;
            }

            var label = document.createElement('label');
            label.className = 'form-check-label w-100';
            label.htmlFor = input.id;

            var nombre = document.createElement('span');
            nombre.className = 'fw-semibold d-block small';
            nombre.textContent = u.nombre;

            var meta = document.createElement('span');
            meta.className = 'text-muted d-block';

            var detalle = document.createElement('small');
            detalle.textContent = (u.puesto || 'Sin puesto') + ' · ' + (u.departamento || 'Sin departamento');
            meta.appendChild(detalle);

            if (u.por_area) {
                var badge = document.createElement('span');
                badge.className = 'badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 mt-1';
                badge.textContent = 'Automático por área · ' + (u.area || 'Departamento');
                meta.appendChild(badge);
            }

            label.appendChild(nombre);
            label.appendChild(meta);
            card.appendChild(input);
            card.appendChild(label);
            col.appendChild(card);
            contenedorUsuarios.appendChild(col);

            if (!u.por_area) {
                checks.push(input);
            }
        });

        if (checks.length === 0) {
            accionesPanel.classList.add('d-none');
        } else {
            accionesPanel.classList.remove('d-none');
            bindAcciones();
        }

        actualizarContador();
    }

    async function cargarUsuarios(id) {
        if (!id) {
            panelUsuarios.classList.add('d-none');
            formSync.classList.add('d-none');
            accionesPanel.classList.add('d-none');
            contenedorUsuarios.innerHTML = '';
            alertaArea.classList.add('d-none');
            return;
        }

        panelUsuarios.classList.remove('d-none');
        formSync.classList.add('d-none');
        accionesPanel.classList.add('d-none');
        estadoPanel.classList.remove('d-none');
        estadoPanel.classList.remove('text-danger');
        estadoPanel.classList.add('text-muted');
        estadoPanel.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Cargando usuarios...';
        contenedorUsuarios.innerHTML = '';

        try {
            var resp = await fetch(urlDatos + '?id_formato=' + encodeURIComponent(id), {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });

            var data = await resp.json();
            estadoPanel.classList.add('d-none');
            renderUsuarios(data);
        } catch (e) {
            estadoPanel.classList.remove('d-none');
            estadoPanel.classList.remove('text-muted');
            estadoPanel.classList.add('text-danger');
            estadoPanel.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-2"></i>No se pudieron cargar los usuarios. Inténtalo de nuevo.';
            formSync.classList.add('d-none');
            accionesPanel.classList.add('d-none');
        }
    }

    selectFormato.addEventListener('change', function () {
        cargarUsuarios(this.value);
    });

    buscarUsuario.addEventListener('input', function () {
        var termino = this.value.toLowerCase().trim();

        document.querySelectorAll('.usuario-item').forEach(function (item) {
            var coincide = termino === '' || item.dataset.buscar.indexOf(termino) !== -1;
            item.classList.toggle('d-none', !coincide);
        });
    });

    document.addEventListener('DOMContentLoaded', function () {
        if (selectFormato.value) {
            cargarUsuarios(selectFormato.value);
        }
    });
})();
</script>
@endsection
