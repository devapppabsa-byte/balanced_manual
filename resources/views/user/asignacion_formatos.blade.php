@extends('plantilla')
@section('title', 'Asignación de formatos a usuarios')

@section('contenido')
<div class="container-fluid">
    <div class="row bg-primary d-flex align-items-center">
        <div class="col-10 col-sm-9 col-md-6 col-lg-8 py-4 text-white">
            <h1 class="mt-1">Asignación de formatos</h1>
            <h5 class="fw-bold"><i class="fa-solid fa-user-check me-1"></i> Marca los formatos asignados a cada usuario (puedes elegir varios)</h5>
            @if (session('success'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('success')}}
                </div>
            @endif
            @if ($errors->any())
                <div class="text-white fw-bold">
                    <i class="fa fa-exclamation-circle mx-2"></i>
                    {{$errors->first()}}
                </div>
            @endif
        </div>
        <div class="col-2 col-sm-3 col-md-6 col-lg-4 text-end">
            <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap">
                <button type="button"
                    class="btn btn-light text-primary fw-bold"
                    data-mdb-ripple-init
                    data-mdb-modal-init
                    data-mdb-target="#manual_asignacion_formatos">
                    <i class="fa-solid fa-circle-question me-1"></i>
                    Manual
                </button>
                <form action="{{route('cerrar.session')}}" method="POST">
                    @csrf
                    <button class="btn btn-primary text-danger text-white fw-bold">
                        <i class="fa-solid fa-arrow-right-from-bracket"></i>
                        Cerrar Sesión
                    </button>
                </form>
            </div>
        </div>
    </div>
    @include('user.assets.nav')
</div>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-10">

            @if (\App\Models\Configuracion::departamentoConAccesoReevaluaciones(Auth::user()->id_departamento ?? 0))
                <a href="{{ route('reevaluaciones.mis.formatos') }}" class="btn btn-link btn-sm px-0 mb-2">
                    <i class="fa-solid fa-arrow-left me-1"></i>Volver a mis formatos
                </a>
            @else
                <a href="{{ route('perfil.usuario') }}" class="btn btn-link btn-sm px-0 mb-2">
                    <i class="fa-solid fa-arrow-left me-1"></i>Volver al perfil
                </a>
            @endif

            {{-- Seleccionar usuario --}}
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="fa-solid fa-user text-primary me-2"></i>
                        Paso 1 · Selecciona el usuario
                    </h6>
                </div>
                <div class="card-body">
                    <label class="form-label fw-semibold">Usuario</label>
                    <select id="select_usuario" class="form-select" required>
                        <option value="">Seleccione un usuario...</option>
                        @foreach ($usuarios as $usuario)
                            <option value="{{ $usuario->id }}" @selected($usuarioSeleccionado && $usuarioSeleccionado->id === $usuario->id)>
                                {{ $usuario->name }} {{ $usuario->apellidos ?? '' }}
                                @if ($usuario->departamento)
                                    — {{ $usuario->departamento->nombre }}
                                @endif
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted mt-2 d-block">
                        <i class="fa-solid fa-circle-info me-1"></i>
                        Al cambiar el usuario se cargan automáticamente sus formatos. Recuerda: puedes marcar 2 o más a la vez.
                    </small>
                </div>
            </div>

            {{-- Formulario de formatos (contenido dinamico) --}}
            <div class="card border-0 shadow-sm mb-4 d-none" id="panel_formatos">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-start flex-wrap gap-2">
                    <div>
                        <h6 class="mb-0 fw-bold">
                            <i class="fa-solid fa-list-check text-primary me-2"></i>
                            Paso 2 · Formatos asignados a
                            <span class="text-dark" id="usuario_nombre">—</span>
                            <small class="text-muted" id="usuario_departamento"></small>
                        </h6>
                        <small class="text-muted">
                            Marca los formatos y pulsa Guardar. Lo que desmarques se quitará de la asignación.
                        </small>
                    </div>
                    <div class="d-flex gap-2 d-none" id="acciones_panel">
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="btn_todas">
                            <i class="fa-solid fa-check-double me-1"></i>Marcar todas
                        </button>
                        <button type="button" class="btn btn-outline-secondary btn-sm" id="btn_ninguna">
                            <i class="fa-solid fa-square-minus me-1"></i>Desmarcar todas
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div id="estado_panel" class="text-center py-4 text-muted d-none">
                        <i class="fa-solid fa-spinner fa-spin me-2"></i>Cargando formatos...
                    </div>

                    <form id="form_sync" method="POST" action="{{ route('reevaluaciones.usuario.sync.asignacion') }}" class="d-none">
                        @csrf
                        <input type="hidden" name="id_user" id="id_user">

                        <div class="row g-2 mb-3" id="contenedor_formatos"></div>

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

            {{-- Tabla global de asignaciones --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 mb-3">
                <h5 class="fw-bold mb-0">
                    <i class="fa-solid fa-arrows-turn-to-dots text-primary me-2"></i>
                    Asignaciones registradas ({{ $asignaciones->count() }})
                </h5>
            </div>

            @if ($asignaciones->isEmpty())
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fa-solid fa-user-slash text-muted mb-3" style="font-size: 3.5rem; opacity: 0.3;"></i>
                        <h5 class="text-muted">Aún no hay formatos asignados</h5>
                        <p class="text-muted mb-0"><small>Usa los pasos de arriba para asignar los primeros formatos.</small></p>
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
                                    <th><small class="text-muted fw-semibold text-uppercase">Formato</small></th>
                                    <th><small class="text-muted fw-semibold text-uppercase">Código / Tipo</small></th>
                                    <th><small class="text-muted fw-semibold text-uppercase">Fecha de asignación</small></th>
                                    <th class="text-center pe-4"><small class="text-muted fw-semibold text-uppercase">Acción</small></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($asignaciones as $asignacion)
                                    <tr class="border-bottom">
                                        <td class="ps-4"><small class="fw-semibold">{{ $asignacion->user->name ?? '—' }}</small></td>
                                        <td><small>{{ $asignacion->user->departamento->nombre ?? '—' }}</small></td>
                                        <td>
                                            <small class="d-block fw-semibold">{{ $asignacion->formato->nombre ?? '—' }}</small>
                                            @if ($asignacion->formato && !$asignacion->formato->activo)
                                                <span class="badge bg-danger bg-opacity-10 text-danger">Inactivo</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="d-block">{{ $asignacion->formato->codigo ?? '—' }}</small>
                                            <span class="badge {{ $asignacion->formato->tipo_calculo === 'ponderado' ? 'bg-info bg-opacity-10 text-info' : 'bg-secondary bg-opacity-10 text-muted' }} border">
                                                {{ $asignacion->formato->tipo_calculo === 'ponderado' ? 'Ponderado' : 'Puntos' }}
                                            </span>
                                        </td>
                                        <td>
                                            <small>{{ $asignacion->created_at ? $asignacion->created_at->format('d/m/Y H:i') : '—' }}</small>
                                        </td>
                                        <td class="text-center pe-4">
                                            <form method="POST" action="{{ route('reevaluaciones.usuario.destroy.asignacion', $asignacion->id) }}"
                                                  onsubmit="return confirm('¿Desasignar el formato \"{{ $asignacion->formato->nombre }}\" de \"{{ $asignacion->user->name }}\"?');">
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

            {{-- Tabla de asignaciones automáticas por área --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 mb-3">
                <h5 class="fw-bold mb-0">
                    <i class="fa-solid fa-sitemap text-primary me-2"></i>
                    Formatos asignados por área (automáticos)
                    <span class="badge bg-primary bg-opacity-10 text-primary">{{ $asignacionesArea->count() }}</span>
                </h5>
                <small class="text-muted">
                    <i class="fa-solid fa-circle-info me-1"></i>
                    Estos formatos se habilitan para todos los usuarios del departamento indicado; no requieren asignación individual.
                </small>
            </div>

            @if ($asignacionesArea->isEmpty())
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fa-solid fa-sitemap text-muted mb-3" style="font-size: 3.5rem; opacity: 0.3;"></i>
                        <h5 class="text-muted">No hay formatos por área</h5>
                        <p class="text-muted mb-0"><small>Los formatos con criterios asignados a un departamento aparecerán aquí.</small></p>
                    </div>
                </div>
            @else
                <div class="card border-0 shadow-sm">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light border-bottom">
                                <tr>
                                    <th class="ps-4"><small class="text-muted fw-semibold text-uppercase">Formato</small></th>
                                    <th><small class="text-muted fw-semibold text-uppercase">Código / Tipo</small></th>
                                    <th class="pe-4"><small class="text-muted fw-semibold text-uppercase">Áreas (departamentos)</small></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($asignacionesArea as $fila)
                                    <tr class="border-bottom">
                                        <td class="ps-4">
                                            <small class="d-block fw-semibold">{{ $fila['formato']->nombre }}</small>
                                            @if (!$fila['formato']->activo)
                                                <span class="badge bg-danger bg-opacity-10 text-danger">Inactivo</span>
                                            @endif
                                        </td>
                                        <td>
                                            <small class="d-block">{{ $fila['formato']->codigo ?? '—' }}</small>
                                            <span class="badge {{ $fila['formato']->tipo_calculo === 'ponderado' ? 'bg-info bg-opacity-10 text-info' : 'bg-secondary bg-opacity-10 text-muted' }} border">
                                                {{ $fila['formato']->tipo_calculo === 'ponderado' ? 'Ponderado' : 'Puntos' }}
                                            </span>
                                        </td>
                                        <td class="pe-4">
                                            @foreach ($fila['departamentos'] as $dep)
                                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 me-1 mb-1">
                                                    <i class="fa-solid fa-building me-1"></i>{{ $dep->nombre }}
                                                </span>
                                            @endforeach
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

<div class="modal fade" id="manual_asignacion_formatos" tabindex="-1" aria-labelledby="manualAsignacionFormatosLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="manualAsignacionFormatosLabel">
                    <i class="fa-solid fa-circle-question me-2"></i>
                    Manual de uso · Asignación de formatos
                </h5>
                <button type="button" class="btn-close btn-close-white" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-primary border-0 mb-4">
                    <i class="fa-solid fa-circle-info me-2"></i>
                    Este módulo permite asignar formatos de reevaluación a usuarios y consultar asignaciones existentes.
                </div>

                <h6 class="fw-bold mb-2"><i class="fa-solid fa-user-shield text-primary me-2"></i>¿Quién puede usar este módulo?</h6>
                <p class="text-muted mb-4">Usuarios de departamentos con permiso de asignación. Pueden usarlo tanto usuarios <strong>Principal</strong> como <strong>Solo lectura</strong>, siempre que su departamento tenga acceso.</p>

                <h6 class="fw-bold mb-2"><i class="fa-solid fa-list-ol text-primary me-2"></i>Paso 1: seleccionar usuario</h6>
                <ul class="text-muted mb-4">
                    <li>Elige un usuario en el selector <strong>Usuario</strong>.</li>
                    <li>Al cambiar de usuario, el sistema carga automáticamente sus formatos.</li>
                    <li>Verifica el nombre y departamento mostrados antes de guardar.</li>
                </ul>

                <h6 class="fw-bold mb-2"><i class="fa-solid fa-list-check text-primary me-2"></i>Paso 2: marcar formatos</h6>
                <ul class="text-muted mb-4">
                    <li>Marca uno o varios formatos que el usuario debe tener asignados.</li>
                    <li>Usa <strong>Marcar todas</strong> para seleccionar los formatos individuales disponibles.</li>
                    <li>Usa <strong>Desmarcar todas</strong> para limpiar la selección de formatos individuales.</li>
                    <li>Los formatos con etiqueta <strong>Por área</strong> están asignados automáticamente por departamento: aparecen marcados y no se pueden desmarcar desde aquí.</li>
                </ul>

                <h6 class="fw-bold mb-2"><i class="fa-solid fa-floppy-disk text-primary me-2"></i>Guardar la asignación</h6>
                <ul class="text-muted mb-4">
                    <li>Pulsa <strong>Guardar asignación</strong> para aplicar los cambios.</li>
                    <li>Los formatos que desmarques se quitarán de la asignación individual del usuario.</li>
                    <li>Si cambias de usuario sin guardar, los cambios no guardados se perderán.</li>
                </ul>

                <h6 class="fw-bold mb-2"><i class="fa-solid fa-arrows-turn-to-dots text-primary me-2"></i>Asignaciones registradas</h6>
                <ul class="text-muted mb-4">
                    <li>La tabla inferior muestra las asignaciones individuales registradas.</li>
                    <li>Para quitar una asignación, usa el botón de eliminar en la fila correspondiente y confirma la acción.</li>
                    <li>Eliminar una asignación solo afecta al formato individual seleccionado para ese usuario.</li>
                </ul>

                <h6 class="fw-bold mb-2"><i class="fa-solid fa-sitemap text-primary me-2"></i>Formatos por área</h6>
                <p class="text-muted mb-4">Los formatos por área se habilitan automáticamente para todos los usuarios del departamento indicado. No requieren asignación individual ni se eliminan desde este módulo.</p>

                <h6 class="fw-bold mb-2"><i class="fa-solid fa-triangle-exclamation text-warning me-2"></i>Errores o situaciones comunes</h6>
                <ul class="text-muted mb-0">
                    <li><strong>No hay formatos disponibles:</strong> no existen formatos activos para asignar.</li>
                    <li><strong>No se cargan los formatos:</strong> vuelve a seleccionar el usuario o recarga la página.</li>
                    <li><strong>No aparece el módulo:</strong> tu departamento no tiene permiso para asignar formatos.</li>
                </ul>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-mdb-ripple-init data-mdb-dismiss="modal">
                    Entendido
                </button>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    var select = document.getElementById('select_usuario');
    var panel = document.getElementById('panel_formatos');
    var acciones = document.getElementById('acciones_panel');
    var estado = document.getElementById('estado_panel');
    var form = document.getElementById('form_sync');
    var idUser = document.getElementById('id_user');
    var contenedor = document.getElementById('contenedor_formatos');
    var contador = document.getElementById('contador_marcados');
    var urlDatos = "{{ route('reevaluaciones.usuario.asignacion.datos') }}";

    var formatos = [];
    var checks = [];

    function actualizarContador() {
        var marcados = document.querySelectorAll('.formato-check:checked').length;
        contador.innerHTML = 'Marcados: <b>' + marcados + '</b> de ' + formatos.length;
    }

    function bindAcciones() {
        document.getElementById('btn_todas').addEventListener('click', function () {
            checks.forEach(function (c) { c.checked = true; });
            actualizarContador();
        });
        document.getElementById('btn_ninguna').addEventListener('click', function () {
            checks.forEach(function (c) { c.checked = false; });
            actualizarContador();
        });
        checks.forEach(function (c) { c.addEventListener('change', actualizarContador); });
    }

    function renderFormatos(resp) {
        formatos = resp.formatos;
        checks = [];

        document.getElementById('usuario_nombre').textContent = resp.usuario.nombre;
        document.getElementById('usuario_departamento').textContent = resp.usuario.departamento
            ? '(' + resp.usuario.departamento + ')' : '';

        contenedor.innerHTML = '';

        if (formatos.length === 0) {
            estado.classList.remove('d-none');
            estado.classList.remove('text-danger');
            estado.classList.add('text-muted');
            estado.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-2"></i>No hay formatos activos disponibles para asignar a este usuario.';
            form.classList.add('d-none');
            acciones.classList.add('d-none');
            return;
        }

        form.classList.remove('d-none');
        acciones.classList.remove('d-none');

        formatos.forEach(function (f) {
            if (!Number.isInteger(f.id) || f.id <= 0) {
                return;
            }

            var col = document.createElement('div');
            col.className = 'col-12 col-md-6';

            var card = document.createElement('div');
            card.className = 'form-check card-check border rounded p-3 mb-0';

            var input = document.createElement('input');
            input.type = 'checkbox';
            input.className = 'form-check-input formato-check';
            input.name = 'formatos[]';
            input.value = f.id;
            input.id = 'formato_' + f.id;
            input.checked = f.asignado;
            input.dataset.asignado = f.asignado ? '1' : '0';

            if (f.por_area) {
                input.checked = true;
                input.disabled = true;
            }

            var label = document.createElement('label');
            label.className = 'form-check-label w-100';
            label.htmlFor = input.id;

            var nombre = document.createElement('span');
            nombre.className = 'fw-semibold d-block small';
            nombre.textContent = f.nombre;

            var meta = document.createElement('span');
            meta.className = 'text-muted d-block';
            var detalle = document.createElement('small');
            detalle.textContent = (f.codigo || 'Sin código') + ' · ' +
                (f.tipo_calculo === 'ponderado' ? 'Ponderado' : 'Puntos') + ' · ' +
                f.criterios_count + ' criterios';
            meta.appendChild(detalle);

            if (f.por_area) {
                var badge = document.createElement('span');
                badge.className = 'badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 mt-1';
                badge.textContent = 'Por área · ' + (f.area || 'Departamento');
                meta.appendChild(badge);
            }

            label.appendChild(nombre);
            label.appendChild(meta);
            card.appendChild(input);
            card.appendChild(label);
            col.appendChild(card);
            contenedor.appendChild(col);

            if (!f.por_area) {
                checks.push(input);
            }
        });

        bindAcciones();
        actualizarContador();
    }

    async function cargarFormatos(userId) {
        if (!userId) {
            panel.classList.add('d-none');
            form.classList.add('d-none');
            acciones.classList.add('d-none');
            contenedor.innerHTML = '';
            return;
        }

        panel.classList.remove('d-none');
        estado.classList.remove('d-none');
        estado.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-2"></i>Cargando formatos...';

        try {
            var resp = await fetch(urlDatos + '?id_user=' + encodeURIComponent(userId), {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
            });
            var data = await resp.json();
            estado.classList.add('d-none');
            idUser.value = userId;
            renderFormatos(data);
        } catch (e) {
            estado.classList.remove('d-none');
            estado.classList.remove('text-muted');
            estado.classList.add('text-danger');
            estado.innerHTML = '<i class="fa-solid fa-triangle-exclamation me-2"></i>No se pudieron cargar los formatos. Inténtalo de nuevo.';
            form.classList.add('d-none');
        }
    }

    select.addEventListener('change', function () {
        cargarFormatos(this.value);
    });

    document.addEventListener('DOMContentLoaded', function () {
        if (select.value) {
            cargarFormatos(select.value);
        }
    });
})();
</script>
@endsection