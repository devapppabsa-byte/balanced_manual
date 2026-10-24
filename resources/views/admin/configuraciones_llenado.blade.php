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
        z-index: 30;
    }
    .deptos-wrap .choices__list--dropdown {
        z-index: 31;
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

<div class="container-fluid mt-4">

    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">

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

                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="fa-solid fa-floppy-disk me-2"></i>
                            Guardar
                        </button>
                    </form>

                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mt-4">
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

                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="fa-solid fa-floppy-disk me-2"></i>
                            Guardar
                        </button>
                    </form>

                </div>
            </div>

            <div class="card border-0 shadow-sm rounded-4 mt-4">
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

                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            <i class="fa-solid fa-floppy-disk me-2"></i>
                            Guardar
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>

</div>

@endsection

@section('scripts')
<script>
(function () {
    function initChoices(id) {
        var el = document.getElementById(id);
        if (el && typeof Choices !== 'undefined') {
            new Choices(el, {
                searchEnabled: true,
                searchPlaceholderValue: 'Buscar departamento...',
                itemSelectText: '',
                shouldSort: false,
                removeItemButton: true,
                placeholderValue: 'Selecciona departamentos...',
                placeholder: true
            });
        }
    }
    initChoices('select_deptos_manual');
    initChoices('select_deptos_estadisticas');
})();
</script>
@endsection