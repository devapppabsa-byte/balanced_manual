@extends('plantilla')
@section('title', 'Agregar Usuario')

@section('contenido')
<div class="container-fluid">
    <div class="row bg-primary d-flex align-items-center">
        <div class="col-8 col-sm-8 col-md-6 col-lg-9 py-4">
            <h2 class="text-white">Agregar Usuario</h2>
            <h5 class="text-white fw-bold"><i class="fa-solid fa-user-plus me-1"></i> Registra usuarios para cualquier departamento</h5>
            @if (session('success'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{ session('success') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="bg-white fw-bold p-2 rounded">
                    <i class="fa fa-exclamation-circle mx-2 text-danger"></i>
                    {{ $errors->first() }}
                </div>
            @endif
        </div>
        <div class="col-4 col-sm-4 col-md-6 col-lg-3 text-end">
            <div class="d-flex justify-content-end align-items-center gap-2 flex-wrap">
                <button type="button"
                    class="btn btn-light text-primary fw-bold"
                    data-mdb-ripple-init
                    data-mdb-modal-init
                    data-mdb-target="#manual_agregar_usuario">
                    <i class="fa-solid fa-circle-question me-1"></i>
                    Manual
                </button>
                <form action="{{ route('cerrar.session') }}" method="POST">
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
        <div class="col-12 col-lg-8 col-xl-7">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body py-4 px-4">
                    <h4 class="mb-1 fw-bold">
                        <i class="fa-solid fa-user-plus text-primary me-2"></i>
                        Nuevo usuario
                    </h4>
                    <p class="text-muted mb-4">
                        Registra usuarios para cualquier departamento del sistema.
                    </p>

                    <form action="{{ route('perfil.usuario.agregar.store') }}" method="POST">
                        @csrf
                        <div class="row g-3">
                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold" for="nombre_usuario">
                                    Nombre
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control {{ $errors->first('nombre_usuario') ? 'is-invalid' : '' }}"
                                    id="nombre_usuario"
                                    name="nombre_usuario"
                                    value="{{ old('nombre_usuario') }}"
                                    required>
                                @if ($errors->first('nombre_usuario'))
                                    <div class="invalid-feedback">{{ $errors->first('nombre_usuario') }}</div>
                                @endif
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold" for="correo_usuario">
                                    Correo electrónico
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="email"
                                    class="form-control {{ $errors->first('correo_usuario') ? 'is-invalid' : '' }}"
                                    id="correo_usuario"
                                    name="correo_usuario"
                                    value="{{ old('correo_usuario') }}"
                                    required>
                                @if ($errors->first('correo_usuario'))
                                    <div class="invalid-feedback">{{ $errors->first('correo_usuario') }}</div>
                                @endif
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold" for="password_usuario">
                                    Contraseña
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="password"
                                    class="form-control {{ $errors->first('password_usuario') ? 'is-invalid' : '' }}"
                                    id="password_usuario"
                                    name="password_usuario"
                                    required>
                                @if ($errors->first('password_usuario'))
                                    <div class="invalid-feedback">{{ $errors->first('password_usuario') }}</div>
                                @endif
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold" for="puesto_usuario">
                                    Puesto
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                    class="form-control {{ $errors->first('puesto_usuario') ? 'is-invalid' : '' }}"
                                    id="puesto_usuario"
                                    name="puesto_usuario"
                                    value="{{ old('puesto_usuario') }}"
                                    required>
                                @if ($errors->first('puesto_usuario'))
                                    <div class="invalid-feedback">{{ $errors->first('puesto_usuario') }}</div>
                                @endif
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold" for="tipo_usuario">
                                    Tipo de usuario
                                    <span class="text-danger">*</span>
                                </label>
                                <select class="form-select {{ $errors->first('tipo_usuario') ? 'is-invalid' : '' }}"
                                    id="tipo_usuario"
                                    name="tipo_usuario"
                                    required>
                                    <option value="" disabled {{ old('tipo_usuario') ? '' : 'selected' }}>Selecciona el tipo</option>
                                    <option value="principal" {{ old('tipo_usuario') == 'principal' ? 'selected' : '' }}>Principal</option>
                                    <option value="lecura" {{ old('tipo_usuario') == 'lecura' ? 'selected' : '' }}>Solo lectura</option>
                                </select>
                                @if ($errors->first('tipo_usuario'))
                                    <div class="invalid-feedback d-block">{{ $errors->first('tipo_usuario') }}</div>
                                @endif
                            </div>

                            <div class="col-12 col-md-6">
                                <label class="form-label fw-semibold" for="departamentoSelect">
                                    Departamento
                                    <span class="text-danger">*</span>
                                </label>
                                <select id="departamentoSelect"
                                    name="departamento"
                                    class="form-select {{ $errors->first('departamento') ? 'is-invalid' : '' }}"
                                    data-mdb-select-init
                                    data-mdb-filter="true"
                                    data-mdb-clear-button="true"
                                    required>
                                    <option value="" disabled {{ old('departamento') ? '' : 'selected' }}>Selecciona el departamento</option>
                                    @foreach ($departamentos as $departamento)
                                        <option value="{{ $departamento->id }}" {{ (string) old('departamento') === (string) $departamento->id ? 'selected' : '' }}>
                                            {{ $departamento->nombre }} (Planta {{ $departamento->planta }})
                                        </option>
                                    @endforeach
                                </select>
                                @if ($errors->first('departamento'))
                                    <div class="invalid-feedback d-block">{{ $errors->first('departamento') }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('perfil.usuario') }}" class="btn btn-outline-secondary">
                                Cancelar
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fa-solid fa-save me-2"></i>
                                Guardar usuario
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="manual_agregar_usuario" tabindex="-1" aria-labelledby="manualAgregarUsuarioLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold" id="manualAgregarUsuarioLabel">
                    <i class="fa-solid fa-circle-question me-2"></i>
                    Manual de uso · Agregar Usuario
                </h5>
                <button type="button" class="btn-close btn-close-white" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="alert alert-primary border-0 mb-4">
                    <i class="fa-solid fa-circle-info me-2"></i>
                    Este módulo permite registrar nuevos usuarios en el sistema desde el perfil de usuario.
                </div>

                <h6 class="fw-bold mb-2"><i class="fa-solid fa-user-shield text-primary me-2"></i>¿Quién puede usar este módulo?</h6>
                <p class="text-muted mb-4">Solo los usuarios con tipo <strong>Principal</strong> cuyo departamento tenga permiso para agregar usuarios.</p>

                <h6 class="fw-bold mb-2"><i class="fa-solid fa-clipboard-list text-primary me-2"></i>Antes de empezar</h6>
                <p class="text-muted mb-2">Ten a la mano la siguiente información del usuario:</p>
                <ul class="text-muted mb-4">
                    <li>Nombre completo.</li>
                    <li>Correo electrónico.</li>
                    <li>Contraseña inicial.</li>
                    <li>Puesto.</li>
                    <li>Tipo de usuario: <strong>Principal</strong> o <strong>Solo lectura</strong>.</li>
                    <li>Departamento al que pertenecerá.</li>
                </ul>

                <h6 class="fw-bold mb-2"><i class="fa-solid fa-list-ol text-primary me-2"></i>Pasos para registrar un usuario</h6>
                <ol class="text-muted mb-4">
                    <li>Entra al menú <strong>Agregar Usuario</strong>.</li>
                    <li>Completa todos los campos obligatorios del formulario.</li>
                    <li>Selecciona el tipo de usuario según el nivel de acceso que necesite.</li>
                    <li>Elige el departamento donde quedará registrado el usuario. Puedes seleccionar cualquier departamento.</li>
                    <li>Pulsa <strong>Guardar usuario</strong>.</li>
                    <li>Si el registro fue correcto, verás un mensaje de confirmación.</li>
                </ol>

                <h6 class="fw-bold mb-2"><i class="fa-solid fa-triangle-exclamation text-warning me-2"></i>Validaciones importantes</h6>
                <ul class="text-muted mb-4">
                    <li>Todos los campos marcados con <span class="text-danger">*</span> son obligatorios.</li>
                    <li>El correo electrónico no debe estar registrado previamente.</li>
                    <li>La contraseña debe tener al menos 6 caracteres.</li>
                    <li>El departamento debe seleccionarse antes de guardar.</li>
                </ul>

                <h6 class="fw-bold mb-2"><i class="fa-solid fa-lightbulb text-success me-2"></i>Buenas prácticas</h6>
                <ul class="text-muted mb-0">
                    <li>Verifica el correo antes de guardar para evitar errores de acceso.</li>
                    <li>Asigna correctamente el departamento y el tipo de usuario.</li>
                    <li>Este módulo solo permite crear usuarios. Para editar o eliminar un usuario, solicita apoyo al administrador.</li>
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
@endsection
