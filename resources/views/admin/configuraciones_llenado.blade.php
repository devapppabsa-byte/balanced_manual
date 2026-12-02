@extends('plantilla')
@section('title', 'Configuraciones')

@section('contenido')

<style>
    .toggle-label {
        font-size: 1rem;
        font-weight: 600;
    }
    .deptos-wrap {
        position: relative;
    }
    .deptos-wrap:focus-within,
    .deptos-wrap:has(.choices.is-open) {
        z-index: 40;
    }
    .deptos-wrap .choices__list--dropdown {
        z-index: 31;
    }
    .particulas-preview {
        position: relative;
        height: 240px;
        border-radius: 1rem;
        overflow: hidden;
        border: 1px solid #e5e7eb;
        background: linear-gradient(135deg, #eef4ff 0%, #fdf7ff 100%);
    }
    #particulas-preview {
        position: absolute;
        inset: 0;
        pointer-events: none;
    }
    #particulas-preview canvas {
        display: block;
    }
    .config-tabs {
        flex-wrap: nowrap;
        overflow-x: auto;
    }
    .config-tabs .nav-link {
        white-space: nowrap;
    }
    #config-tabs-content > .tab-pane > .card {
        margin-top: 0;
    }
</style>

<div class="container-fluid sticky-top">

    <div class="row bg-primary d-flex align-items-center">
        <div class="col-12 col-sm-12 col-md-6 col-lg-10 pt-2 text-white">
            <h3 class="mt-1 league-spartan mb-0">Configuraciones</h3>
            <span>Control global del llenado de indicadores</span>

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

        <div class="col-12 cl-sm-12 col-md-6 col-lg-2 text-center">
            <form action="{{route('cerrar.session')}}" method="POST">
                @csrf
                <button class="btn btn-primary text-white fw-bold">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </div>

    @include('admin.assets.nav')

</div>

<div class="container-fluid mt-2">

    <div class="row justify-content-center">
        <div class="col-12 col-lg-10 col-xl-8">

            <ul class="nav nav-tabs mb-3 config-tabs bg-white p-3" id="config-tabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link active" id="config-tabs-tab-1" href="#config-tabs-1" role="tab" aria-controls="config-tabs-1" aria-selected="true">
                        <i class="fa-solid fa-ban fa-fw me-2"></i>Bloqueo
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link" id="config-tabs-tab-2" href="#config-tabs-2" role="tab" aria-controls="config-tabs-2" aria-selected="false">
                        <i class="fa-solid fa-calendar-days fa-fw me-2"></i>Periodo manual
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link" id="config-tabs-tab-3" href="#config-tabs-3" role="tab" aria-controls="config-tabs-3" aria-selected="false">
                        <i class="fa-solid fa-chart-line fa-fw me-2"></i>Estadísticas
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link" id="config-tabs-tab-4" href="#config-tabs-4" role="tab" aria-controls="config-tabs-4" aria-selected="false">
                        <i class="fa-solid fa-snowflake fa-fw me-2"></i>Partículas
                    </a>
                </li>
                <li class="nav-item" role="presentation">
                    <a data-mdb-tab-init class="nav-link" id="config-tabs-tab-5" href="#config-tabs-5" role="tab" aria-controls="config-tabs-5" aria-selected="false">
                        <i class="fa-solid fa-user-shield fa-fw me-2"></i>Módulos de usuario
                    </a>
                </li>
            </ul>

            <div class="tab-content" id="config-tabs-content">
                <div class="tab-pane fade show active" id="config-tabs-1" role="tabpanel" aria-labelledby="config-tabs-tab-1">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body py-4 px-4">

                    <h4 class="mb-1 fw-bold">
                        <i class="fa-solid fa-ban text-primary me-2"></i>
                        Bloqueo de llenado de indicadores
                    </h4>
                    <p class="text-muted mb-4">
                        Cuando esté activo, los usuarios no podrán llenar el indicador del mes en ningún indicador del sistema,
                        salvo los departamentos que tengan el periodo manual de llenado activo.
                    </p>

                    <form action="{{route('configuraciones.llenado.update')}}" method="POST">
                        @csrf
                        <input type="hidden" name="form_bloqueo" value="1">

                        <div class="form-check form-switch form-switch-lg d-flex align-items-center justify-content-between mb-4">
                            <label class="form-check-label toggle-label" for="bloqueo_llenado">
                                <i class="fa-solid fa-lock me-2 text-muted"></i>
                                Bloquear llenado de indicadores
                            </label>
                            <input class="form-check-input ms-3"
                                type="checkbox"
                                role="switch"
                                id="bloqueo_llenado"
                                name="bloqueo_llenado"
                                value="1"
                                {{ ($bloqueo === '1') ? 'checked' : '' }}>
                        </div>

                        <button type="submit" class="btn btn-primary  px-4">
                            <i class="fa-solid fa-floppy-disk me-2"></i>
                            Guardar
                        </button>
                    </form>

                </div>
            </div>
                </div>

                <div class="tab-pane fade" id="config-tabs-2" role="tabpanel" aria-labelledby="config-tabs-tab-2">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body py-4 px-4">

                    <h4 class="mb-1 fw-bold">
                        <i class="fa-solid fa-calendar-days text-primary me-2"></i>
                        Periodo manual de llenado
                    </h4>
                    <p class="text-muted mb-4">
                        Cuando esté activo, los usuarios podrán elegir el mes/periodo a registrar al llenar el indicador.
                        Está por encima del bloqueo de llenado. Solo aplica a los departamentos seleccionados abajo (la lista vacía significa que nadie puede elegir periodo).
                    </p>

                    <form action="{{route('configuraciones.llenado.update')}}" method="POST">
                        @csrf
                        <input type="hidden" name="form_periodo_manual" value="1">

                        <div class="form-check form-switch form-switch-lg d-flex align-items-center justify-content-between mb-4">
                            <label class="form-check-label toggle-label" for="fecha_periodo_manual">
                                <i class="fa-solid fa-pen-to-square me-2 text-muted"></i>
                                Permitir elegir el periodo (mes) a registrar
                            </label>
                            <input class="form-check-input ms-3"
                                type="checkbox"
                                role="switch"
                                id="fecha_periodo_manual"
                                name="fecha_periodo_manual"
                                value="1"
                                {{ ($activo_fecha_periodo === '1') ? 'checked' : '' }}>
                        </div>

                        <div class="mb-4">
                            <label class="form-check-label toggle-label d-block mb-2" for="select_deptos_manual">
                                <i class="fa-solid fa-building me-2 text-muted"></i>
                                Departamentos con periodo manual
                            </label>
                            <div class="deptos-wrap">
                                <select id="select_deptos_manual" name="departamentos_manual[]" multiple>
                                    @foreach ($departamentos as $departamento)
                                        <option value="{{ $departamento->id }}" {{ in_array($departamento->id, $deptos_manual) ? 'selected' : '' }}>
                                            {{ $departamento->nombre }} (Planta {{ $departamento->planta }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <small class="text-muted">
                                El periodo manual aplica solo si el switch está activo y el departamento del usuario está en esta lista.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary  px-4">
                            <i class="fa-solid fa-floppy-disk me-2"></i>
                            Guardar
                        </button>
                    </form>

                </div>
            </div>
                </div>

                <div class="tab-pane fade" id="config-tabs-3" role="tabpanel" aria-labelledby="config-tabs-tab-3">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body py-4 px-4">

                    <h4 class="mb-1 fw-bold">
                        <i class="fa-solid fa-chart-line text-primary me-2"></i>
                        Estadísticas generales de reevaluación
                    </h4>
                    <p class="text-muted mb-4">
                        Los usuarios de los departamentos seleccionados verán un nuevo enlace
                        "Estadísticas Generales de Reevaluación" y podrán consultar todas las estadísticas (de todos los
                        departamentos y formatos), con filtros, exportación a Excel/PDF y el detalle de cualquier reevaluación.
                    </p>

                    <form action="{{route('configuraciones.llenado.update')}}" method="POST">
                        @csrf
                        <input type="hidden" name="form_estadisticas" value="1">

                        <div class="mb-4">
                            <label class="form-check-label toggle-label d-block mb-2" for="select_deptos_estadisticas">
                                <i class="fa-solid fa-building me-2 text-muted"></i>
                                Departamentos con acceso a todas las estadísticas
                            </label>
                            <div class="deptos-wrap">
                                <select id="select_deptos_estadisticas" name="departamentos_estadisticas[]" multiple>
                                    @foreach ($departamentos as $departamento)
                                        <option value="{{ $departamento->id }}" {{ in_array($departamento->id, $deptos_estadisticas) ? 'selected' : '' }}>
                                            {{ $departamento->nombre }} (Planta {{ $departamento->planta }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <small class="text-muted">
                                Los usuarios de los departamentos seleccionados tendrán acceso a todas las estadísticas.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary  px-4">
                            <i class="fa-solid fa-floppy-disk me-2"></i>
                            Guardar
                        </button>
                    </form>

                </div>
            </div>
                </div>

                <div class="tab-pane fade" id="config-tabs-4" role="tabpanel" aria-labelledby="config-tabs-tab-4">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body py-4 px-4">

                    <h4 class="mb-1 fw-bold">
                        <i class="fa-solid fa-snowflake text-primary me-2"></i>
                        Efecto de partículas
                    </h4>
                    <p class="text-muted mb-4">
                        Configura los emojis que caerán en todas las páginas del sistema. El efecto se activa o desactiva desde aquí.
                    </p>

                    <form action="{{route('configuraciones.llenado.update')}}" method="POST">
                        @csrf
                        <input type="hidden" name="form_particulas" value="1">

                        <div class="form-check form-switch form-switch-lg d-flex align-items-center justify-content-between mb-4">
                            <label class="form-check-label toggle-label" for="particulas_activo">
                                <i class="fa-solid fa-wand-magic-sparkles me-2 text-muted"></i>
                                Activar efecto de partículas
                            </label>
                            <input class="form-check-input ms-3"
                                type="checkbox"
                                role="switch"
                                id="particulas_activo"
                                name="particulas_activo"
                                value="1"
                                {{ old('particulas_activo', $particulas['activo'] ? '1' : '0') ? 'checked' : '' }}>
                        </div>

                        <div class="mb-4">

                            <label class="form-label fw-semibold" for="particulas_emojis">
                                <i class="fa-solid fa-face-smile me-2 text-muted"></i>
                                Emojis/partículas
                            </label>

                            <textarea class="form-control"
                                id="particulas_emojis"
                                name="particulas_emojis"
                                rows="2"
                                maxlength="255"
                                required>{{ old('particulas_emojis', $particulas['emojis']) }}</textarea>
                            <small class="text-muted">Separa cada emoji con una coma. Máximo 20 partículas.</small>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold" for="particulas_cantidad">
                                    Cantidad: <span id="particulas_cantidad_valor">{{ old('particulas_cantidad', $particulas['cantidad']) }}</span>
                                </label>
                                <input type="range" class="form-range"
                                    id="particulas_cantidad"
                                    name="particulas_cantidad"
                                    min="1"
                                    max="200"
                                    value="{{ old('particulas_cantidad', $particulas['cantidad']) }}">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold" for="particulas_velocidad">
                                    Velocidad: <span id="particulas_velocidad_valor">{{ old('particulas_velocidad', $particulas['velocidad']) }}</span>
                                </label>
                                <input type="range" class="form-range"
                                    id="particulas_velocidad"
                                    name="particulas_velocidad"
                                    min="0.1"
                                    max="10"
                                    step="0.1"
                                    value="{{ old('particulas_velocidad', $particulas['velocidad']) }}">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold" for="particulas_tamano">
                                    Tamaño: <span id="particulas_tamano_valor">{{ old('particulas_tamano', $particulas['tamano']) }}</span>
                                </label>
                                <input type="range" class="form-range"
                                    id="particulas_tamano"
                                    name="particulas_tamano"
                                    min="5"
                                    max="100"
                                    value="{{ old('particulas_tamano', $particulas['tamano']) }}">
                            </div>
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold" for="particulas_opacidad">
                                    Opacidad: <span id="particulas_opacidad_valor">{{ old('particulas_opacidad', $particulas['opacidad']) }}</span>
                                </label>
                                <input type="range" class="form-range"
                                    id="particulas_opacidad"
                                    name="particulas_opacidad"
                                    min="0.05"
                                    max="1"
                                    step="0.05"
                                    value="{{ old('particulas_opacidad', $particulas['opacidad']) }}">
                            </div>
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold" for="particulas_direccion">
                                    <i class="fa-solid fa-arrow-down me-2 text-muted"></i>
                                    Dirección
                                </label>
                                <select class="form-select" id="particulas_direccion" name="particulas_direccion">
                                    <option value="bottom" {{ old('particulas_direccion', $particulas['direccion']) === 'bottom' ? 'selected' : '' }}>Hacia abajo</option>
                                    <option value="bottom-left" {{ old('particulas_direccion', $particulas['direccion']) === 'bottom-left' ? 'selected' : '' }}>Abajo a la izquierda</option>
                                    <option value="bottom-right" {{ old('particulas_direccion', $particulas['direccion']) === 'bottom-right' ? 'selected' : '' }}>Abajo a la derecha</option>
                                </select>
                            </div>
                            <div class="col-12 col-md-6 d-flex align-items-center justify-content-between">
                                <label class="form-check-label toggle-label" for="particulas_rotacion">
                                    <i class="fa-solid fa-rotate me-2 text-muted"></i>
                                    Rotación
                                </label>
                                <input class="form-check-input ms-3"
                                    type="checkbox"
                                    role="switch"
                                    id="particulas_rotacion"
                                    name="particulas_rotacion"
                                    value="1"
                                    {{ old('particulas_rotacion', $particulas['rotacion'] ? '1' : '0') ? 'checked' : '' }}>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Vista previa</label>
                            <div class="particulas-preview">
                                <div id="particulas-preview"></div>
                            </div>
                        </div>

                        <div class="d-flex flex-wrap gap-2">
                            <button type="button" class="btn btn-outline-primary px-4" id="particulas-probar">
                                <i class="fa-solid fa-play me-2"></i>
                                Probar efecto
                            </button>
                            <button type="submit" class="btn btn-primary px-4">
                                <i class="fa-solid fa-floppy-disk me-2"></i>
                                Guardar
                            </button>
                        </div>
                    </form>

                </div>
            </div>
                </div>

                <div class="tab-pane fade" id="config-tabs-5" role="tabpanel" aria-labelledby="config-tabs-tab-5">

            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body py-4 px-4">

                    <h4 class="mb-1 fw-bold">
                        <i class="fa-solid fa-user-shield text-primary me-2"></i>
                        Acceso a módulos de usuario
                    </h4>
                    <p class="text-muted mb-4">
                        Define qué departamentos pueden usar los módulos disponibles para usuarios. Si el acceso al módulo de reevaluaciones no se ha configurado antes, se considera activo para todos; al guardar esta configuración, solo los departamentos seleccionados conservarán el acceso.
                    </p>

                    <form action="{{route('configuraciones.llenado.update')}}" method="POST">
                        @csrf
                        <input type="hidden" name="form_modulos" value="1">

                        <div class="mb-4">
                            <label class="form-check-label toggle-label d-block mb-2" for="select_deptos_agregar_usuarios">
                                <i class="fa-solid fa-user-plus me-2 text-muted"></i>
                                Departamentos que pueden agregar usuarios
                            </label>
                            <div class="deptos-wrap">
                                <select id="select_deptos_agregar_usuarios" name="departamentos_agregar_usuarios[]" multiple>
                                    @foreach ($departamentos as $departamento)
                                        <option value="{{ $departamento->id }}" {{ in_array($departamento->id, $deptos_agregar_usuarios) ? 'selected' : '' }}>
                                            {{ $departamento->nombre }} (Planta {{ $departamento->planta }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <small class="text-muted">
                                Los usuarios principales de estos departamentos podrán registrar nuevos usuarios en cualquier departamento. Si no seleccionas ninguno, nadie tendrá acceso.
                            </small>
                        </div>

                        <div class="mb-4">
                            <label class="form-check-label toggle-label d-block mb-2" for="select_deptos_reevaluaciones">
                                <i class="fa-solid fa-clipboard-check me-2 text-muted"></i>
                                Departamentos con acceso al módulo de reevaluaciones
                            </label>
                            <div class="deptos-wrap">
                                <select id="select_deptos_reevaluaciones" name="departamentos_reevaluaciones[]" multiple>
                                    @foreach ($departamentos as $departamento)
                                        <option value="{{ $departamento->id }}" {{ in_array($departamento->id, $deptos_reevaluaciones) ? 'selected' : '' }}>
                                            {{ $departamento->nombre }} (Planta {{ $departamento->planta }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <small class="text-muted">
                                Controla el acceso a todo el módulo de reevaluaciones: formatos, historial, estadísticas y rutas relacionadas. Si no seleccionas ninguno, nadie tendrá acceso.
                            </small>
                        </div>

                        <div class="mb-4">
                            <label class="form-check-label toggle-label d-block mb-2" for="select_deptos_asignar_reevaluaciones">
                                <i class="fa-solid fa-user-check me-2 text-muted"></i>
                                Departamentos con acceso a asignación de formatos
                            </label>
                            <div class="deptos-wrap">
                                <select id="select_deptos_asignar_reevaluaciones" name="departamentos_asignar_reevaluaciones[]" multiple>
                                    @foreach ($departamentos as $departamento)
                                        <option value="{{ $departamento->id }}" {{ in_array($departamento->id, $deptos_asignar_reevaluaciones) ? 'selected' : '' }}>
                                            {{ $departamento->nombre }} (Planta {{ $departamento->planta }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <small class="text-muted">
                                Los usuarios de estos departamentos podrán administrar asignaciones de formatos de reevaluación para todos los usuarios y formatos activos. Si no seleccionas ninguno, nadie tendrá acceso.
                            </small>
                        </div>

                        <button type="submit" class="btn btn-primary  px-4">
                            <i class="fa-solid fa-floppy-disk me-2"></i>
                            Guardar
                        </button>
                    </form>

                </div>
            </div>
                </div>
            </div>

        </div>
    </div>

</div>

@endsection

@section('scripts')
@include('partials.particulas-scripts')

<script>
(function () {
    function initChoices(select) {
        if (!select || typeof Choices === 'undefined' || select.dataset.choicesInitialized === '1') {
            return;
        }

        new Choices(select, {
            searchEnabled: true,
            searchPlaceholderValue: 'Buscar departamento...',
            itemSelectText: '',
            shouldSort: false,
            removeItemButton: true,
            placeholderValue: 'Selecciona departamentos...',
            placeholder: true
        });

        select.dataset.choicesInitialized = '1';
    }

    function initChoicesIn(container) {
        if (!container) {
            return;
        }

        container.querySelectorAll('select[multiple]').forEach(initChoices);
    }

    document.addEventListener('shown.mdb.tab', function (event) {
        var target = document.querySelector(event.target.getAttribute('href'));
        initChoicesIn(target);
    });

    window.addEventListener('load', function () {
        document.querySelectorAll('#config-tabs-content .tab-pane.show.active').forEach(initChoicesIn);
    });
})();
</script>

<script>
(function () {
    var contenedor = document.getElementById('particulas-preview');
    var boton = document.getElementById('particulas-probar');
    var instancia = null;
    var slimCargado = false;

    function valor(id) {
        var elemento = document.getElementById(id);
        return elemento ? elemento.value : '';
    }

    function actualizarEtiquetas() {
        ['cantidad', 'velocidad', 'tamano', 'opacidad'].forEach(function (nombre) {
            var entrada = document.getElementById('particulas_' + nombre);
            var etiqueta = document.getElementById('particulas_' + nombre + '_valor');

            if (entrada && etiqueta) {
                etiqueta.textContent = entrada.value;
                entrada.addEventListener('input', function () {
                    etiqueta.textContent = entrada.value;
                });
            }
        });
    }

    function obtenerEmojis() {
        var lista = valor('particulas_emojis').split(/[\s,]+/u).map(function (emoji) {
            return emoji.trim();
        }).filter(Boolean);

        return Array.from(new Set(lista)).slice(0, 20);
    }

    function opciones() {
        var cantidad = Math.min(200, Math.max(1, parseInt(valor('particulas_cantidad'), 10) || 40));
        var velocidad = Math.min(10, Math.max(0.1, parseFloat(valor('particulas_velocidad')) || 2));
        var tamano = Math.min(100, Math.max(5, parseInt(valor('particulas_tamano'), 10) || 35));
        var opacidad = Math.min(1, Math.max(0.05, parseFloat(valor('particulas_opacidad')) || 0.85));
        var direccion = valor('particulas_direccion') || 'bottom';
        var rotacion = document.getElementById('particulas_rotacion');

        return {
            fullScreen: { enable: false },
            background: { color: 'transparent' },
            detectRetina: true,
            particles: {
                number: { value: cantidad, density: { enable: false } },
                shape: {
                    type: 'emoji',
                    options: { emoji: { value: obtenerEmojis() } }
                },
                opacity: { value: { min: Math.min(opacidad, 0.25), max: opacidad } },
                size: { value: { min: Math.max(5, Math.round(tamano * 0.55)), max: tamano } },
                move: {
                    enable: true,
                    direction: direccion,
                    speed: velocidad,
                    straight: false,
                    outModes: { default: 'out' }
                },
                rotate: {
                    value: { min: 0, max: 360 },
                    animation: { enable: rotacion ? rotacion.checked : true, speed: 8 }
                }
            },
            interactivity: {
                events: {
                    onHover: { enable: false },
                    onClick: { enable: false }
                }
            }
        };
    }

    async function renderPreview() {
        if (!contenedor || typeof tsParticles === 'undefined' || typeof loadSlim === 'undefined') {
            return;
        }

        try {
            if (!slimCargado) {
                await loadSlim(tsParticles);
                slimCargado = true;
            }

            if (instancia) {
                instancia.destroy();
                instancia = null;
            }

            contenedor.innerHTML = '';
            instancia = await tsParticles.load({
                id: 'particulas-preview',
                options: opciones()
            });
        } catch (error) {
            console.warn('No se pudo iniciar la vista previa de partículas', error);
        }
    }

    actualizarEtiquetas();

    if (boton) {
        boton.addEventListener('click', renderPreview);
    }

    if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        document.addEventListener('DOMContentLoaded', renderPreview);
    }
})();
</script>
@endsection