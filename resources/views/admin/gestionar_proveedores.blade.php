@extends('plantilla')
@section('title', 'Gestionar Proveedores')

@section('contenido')
<div class="container-fluid sticky-top">
    <div class="row bg-primary d-flex align-items-center">
        <div class="col-12 col-sm-12 col-md-6 col-lg-10  pt-2 text-white">
            <h3 class="mt-1 league-spartan">Proveedores de la Empresa</h3>
            @if (session('success'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('success')}}
                </div>
            @endif
            @if (session('actualizado'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('actualizado')}}
                </div>
            @endif
            @if (session('editado'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('editado')}}
                </div>
            @endif
            @if (session('eliminado'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('eliminado')}}
                </div>
            @endif
            @if (session('error'))
                <div class="text-white fw-bold bad_notifications">
                    <i class="fa fa-xmark-circle mx-2"></i>
                    {{session('error')}}
                </div>
            @endif
            @if ($errors->any())
                <div class="text-white fw-bold bad_notifications">
                    <i class="fa fa-xmark-circle mx-2"></i>
                    {{$errors->first()}}
                </div>
            @endif
        </div>
        <div class="col-12 cl-sm-12 col-md-6 col-lg-2 text-center ">
            <form action="{{route('cerrar.session')}}" method="POST">
                @csrf 
                <button  class="btn btn-primary text-danger text-white fw-bold">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </div>
    @include('admin.assets.nav')

    <div class="row">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between flex-wrap">
                    <div>
                        <h2 class="mb-1 fw-bold">
                            <i class="fa-solid fa-truck text-primary me-2"></i>
                            Proveedores
                        </h2>
                        <p class="text-muted mb-0">
                            <small>Gestión y evaluación de proveedores de la empresa</small>
                        </p>
                    </div>
                    <div class="mt-2 mt-md-0 d-flex gap-2">
                        <button class="btn btn-outline-primary" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#gestionar_categorias">
                            <i class="fa-solid fa-tags me-2"></i>
                            Categorías
                        </button>
                        <button class="btn btn-danger" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#deleteAllProveedores">
                            <i class="fa-solid fa-trash me-2"></i>
                            Borrar todos
                        </button>
                        <button class="btn btn-primary" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#agregar_proveedor">
                            <i class="fa-solid fa-plus-circle me-2"></i>
                            Agregar Proveedor
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>


</div>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-11">

            @if (!$proveedores->isEmpty())
                <!-- Proveedores Table -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light border-bottom">
                                    <tr>
                                        <th class="ps-4" style="min-width: 250px;">
                                            <small class="text-muted fw-semibold text-uppercase">Proveedor</small>
                                        </th>
                                        <th style="min-width: 200px;">
                                            <small class="text-muted fw-semibold text-uppercase">Descripción</small>
                                        </th>
                                        <th style="min-width: 160px;">
                                            <small class="text-muted fw-semibold text-uppercase">Categoría</small>
                                        </th>
                                        <th class="text-center pe-4" style="width: 120px;">
                                            <small class="text-muted fw-semibold text-uppercase">Acciones</small>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($proveedores as $proveedor)
                                        <tr class="border-bottom">
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0 me-3">
                                                        <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                                                            <i class="fa-solid fa-building text-primary" style="font-size: 0.875rem;"></i>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <a class="fw-semibold text-dark text-decoration-none" 
                                                           href="{{ route('detalle.evaluacion.proveedor', $proveedor->id) }}"
                                                           data-mdb-tooltip-init 
                                                           title="Ver detalles de {{$proveedor->nombre}}">
                                                            {{$proveedor->nombre}}
                                                        </a>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ Str::limit($proveedor->descripcion, 80) }}
                                                </small>
                                            </td>
                                            <td>
                                                @if ($proveedor->categoria)
                                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">
                                                        <i class="fa-solid fa-tag me-1"></i>{{ $proveedor->categoria->nombre }}
                                                    </span>
                                                @else
                                                    <span class="badge bg-light text-muted border">
                                                        Sin categoría
                                                    </span>
                                                @endif
                                            </td>

                                            {{-- <td class="text-center">
                                                @if (!$proveedor->evaluacion_proveedores->isEmpty())
                                                    @php
                                                        $contador = 0;
                                                        $suma = 0; 
                                                    @endphp
                                                    @foreach ($proveedor->evaluacion_proveedores as $evaluacion)
                                                        @php
                                                            $suma = $suma + $evaluacion->calificacion;
                                                            $contador++;
                                                        @endphp
                                                    @endforeach
                                                    @php
                                                        $promedio = round($suma/$contador, 2);
                                                        $esBajo = $promedio < 80;
                                                    @endphp
                                                    <span class="badge fs-6 border border-2 fw-semibold 
                                                        {{ $esBajo ? 'bg-danger bg-opacity-10 text-danger border-danger' : 'bg-success bg-opacity-10 text-success border-success' }}" 
                                                        data-mdb-tooltip-init 
                                                        title="Promedio: {{ $promedio }}%">
                                                        <i class="fa-solid {{ $esBajo ? 'fa-triangle-exclamation' : 'fa-check-circle' }} me-1"></i>
                                                        {{ $promedio }}%
                                                    </span>
                                                @else
                                                    <span class="badge bg-light text-muted border">
                                                        <i class="fa-solid fa-minus me-1"></i>
                                                        Sin evaluaciones
                                                    </span>
                                                @endif
                                            </td> --}}
                                            
                                            <td class="text-center pe-4">
                                                <div class="d-flex align-items-center justify-content-center gap-2">
                                                    <button class="btn btn-sm btn-outline-primary"
                                                            data-mdb-tooltip-init
                                                            title="Editar {{$proveedor->nombre}}"
                                                            data-mdb-ripple-init
                                                            data-mdb-modal-init
                                                            data-mdb-target="#edit_pro{{$proveedor->id}}">
                                                        <i class="fa-solid fa-pen-to-square"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger" 
                                                            data-mdb-tooltip-init 
                                                            title="Eliminar {{$proveedor->nombre}}" 
                                                            data-mdb-ripple-init 
                                                            data-mdb-modal-init 
                                                            data-mdb-target="#del_pro{{$proveedor->id}}">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @else
                <!-- Empty State -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <div class="mb-4">
                            <i class="fa-solid fa-truck text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                        </div>
                        <h5 class="text-muted mb-2">No hay proveedores registrados</h5>
                        <p class="text-muted mb-4">
                            <small>Comienza agregando tu primer proveedor al sistema.</small>
                        </p>
                        <button class="btn btn-primary" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#agregar_proveedor">
                            <i class="fa-solid fa-plus-circle me-2"></i>
                            Agregar Proveedor
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    .avatar-sm {
        width: 40px;
        height: 40px;
    }
    
    .table tbody tr {
        transition: background-color 0.2s ease;
    }
    
    .table tbody tr:hover {
        background-color: #f8f9fa !important;
    }
    
    .badge {
        font-size: 0.875rem;
        padding: 0.4rem 0.75rem;
    }
    
    .btn-sm {
        padding: 0.35rem 0.65rem;
    }
    
    @media (max-width: 768px) {
        .table-responsive {
            font-size: 0.875rem;
        }
        
        .avatar-sm {
            width: 32px;
            height: 32px;
        }
    }
</style>






<!-- Modal Agregar Proveedor -->
<div class="modal fade" id="agregar_proveedor" tabindex="-1" aria-labelledby="agregarProveedorLabel" aria-hidden="true" data-mdb-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white border-0 py-3">
                <h5 class="modal-title fw-bold" id="agregarProveedorLabel">
                    <i class="fa-solid fa-plus-circle me-2"></i>
                    Agregar Proveedor
                </h5>
                <button type="button" class="btn-close btn-close-white" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <form action="{{route('proveedor.store')}}" method="post">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-outline" data-mdb-input-init>
                                <input type="text" 
                                       class="form-control {{ $errors->first('nombre_proveedor') ? 'is-invalid' : '' }}" 
                                       id="nombre_proveedor" 
                                       name="nombre_proveedor" 
                                       value="{{ old('nombre_proveedor') }}"
                                       required>
                                <label class="form-label" for="nombre_proveedor">
                                    Nombre del Proveedor
                                    <span class="text-danger">*</span>
                                </label>
                                @if ($errors->first('nombre_proveedor'))
                                    <div class="invalid-feedback">
                                        {{ $errors->first('nombre_proveedor') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-outline" data-mdb-input-init>
                                <textarea class="form-control {{ $errors->first('descripcion_proveedor') ? 'is-invalid' : '' }}" 
                                          id="descripcion_proveedor" 
                                          name="descripcion_proveedor" 
                                          rows="4"
                                          required>{{ old('descripcion_proveedor') }}</textarea>
                                <label class="form-label" for="descripcion_proveedor">
                                    Descripción
                                    <span class="text-danger">*</span>
                                </label>
                                @if ($errors->first('descripcion_proveedor'))
                                    <div class="invalid-feedback">
                                        {{ $errors->first('descripcion_proveedor') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-semibold" for="categoria_proveedor">
                                Categoría
                                <span class="text-danger">*</span>
                            </label>
                            <select class="form-select {{ $errors->first('categoria_proveedor') ? 'is-invalid' : '' }}"
                                    id="categoria_proveedor"
                                    name="categoria_proveedor"
                                    required>
                                <option value="">Seleccione una categoría...</option>
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" @selected(old('categoria_proveedor') == $categoria->id)>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>
                            @if ($errors->first('categoria_proveedor'))
                                <div class="invalid-feedback d-block">
                                    {{ $errors->first('categoria_proveedor') }}
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-4">
                        <button type="button" class="btn btn-outline-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary" data-mdb-ripple-init>
                            <i class="fa-solid fa-save me-2"></i>
                            Guardar Proveedor
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>




{{-- Modales de Eliminación --}}
@foreach ($proveedores as $proveedor)
    <div class="modal fade" id="del_pro{{$proveedor->id}}" tabindex="-1" aria-labelledby="eliminarProveedorLabel{{$proveedor->id}}" aria-hidden="true" data-mdb-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-danger text-white border-0 py-3">
                    <h5 class="modal-title fw-bold" id="eliminarProveedorLabel{{$proveedor->id}}">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>
                        Confirmar Eliminación
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <i class="fa-solid fa-trash text-danger" style="font-size: 3rem;"></i>
                        </div>
                        <h6 class="fw-semibold">¿Estás seguro de eliminar este proveedor?</h6>
                        <p class="text-muted mb-0">
                            <strong>{{$proveedor->nombre}}</strong>
                        </p>
                        <small class="text-muted d-block mt-2">
                            Esta acción no se puede deshacer.
                        </small>
                    </div>
                    <form action="{{route('proveedor.delete', $proveedor->id)}}" method="POST">
                        @csrf 
                        @method('DELETE')
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-secondary flex-fill" data-mdb-ripple-init data-mdb-dismiss="modal">
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-danger flex-fill" data-mdb-ripple-init>
                                <i class="fa-solid fa-trash me-2"></i>
                                Eliminar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

<div class="modal fade" id="deleteAllProveedores" tabindex="-1" aria-labelledby="deleteAllProveedoresLabel" aria-hidden="true" data-mdb-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-danger text-white border-0 py-3">
                <h5 class="modal-title fw-bold" id="deleteAllProveedoresLabel">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                    Eliminar todos los proveedores
                </h5>
                <button type="button" class="btn-close btn-close-white" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <div class="text-center mb-4">
                    <div class="mb-3">
                        <i class="fa-solid fa-trash text-danger" style="font-size: 3rem;"></i>
                    </div>
                    <h6 class="fw-semibold">¿Estás seguro de eliminar todos los proveedores?</h6>
                    <small class="text-muted d-block mt-2">
                        Esta acción eliminará todos los proveedores y sus evaluaciones, no se puede deshacer.
                    </small>
                </div>
                <form action="{{route('proveedor.delete.all')}}" method="POST">
                    @csrf @method('DELETE')
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary flex-fill" data-mdb-ripple-init data-mdb-dismiss="modal">
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-danger flex-fill" data-mdb-ripple-init>
                            <i class="fa-solid fa-trash me-2"></i>
                            Eliminar todo
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Modales de Edición --}}
@foreach ($proveedores as $proveedor)
    <div class="modal fade" id="edit_pro{{$proveedor->id}}" tabindex="-1" aria-labelledby="editarProveedorLabel{{$proveedor->id}}" aria-hidden="true" data-mdb-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white border-0 py-3">
                    <h5 class="modal-title fw-bold" id="editarProveedorLabel{{$proveedor->id}}">
                        <i class="fa-solid fa-pen-to-square me-2"></i>
                        Editar Proveedor
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <form action="{{ route('proveedor.update', $proveedor->id) }}" method="post">
                        @csrf
                        @method('PATCH')
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="form-outline" data-mdb-input-init>
                                    <input type="text"
                                           class="form-control"
                                           id="edit_nombre_proveedor{{$proveedor->id}}"
                                           name="nombre_proveedor"
                                           value="{{ $proveedor->nombre }}"
                                           required>
                                    <label class="form-label" for="edit_nombre_proveedor{{$proveedor->id}}">
                                        Nombre del Proveedor <span class="text-danger">*</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-outline" data-mdb-input-init>
                                    <textarea class="form-control"
                                              id="edit_descripcion_proveedor{{$proveedor->id}}"
                                              name="descripcion_proveedor"
                                              rows="4"
                                              required>{{ $proveedor->descripcion }}</textarea>
                                    <label class="form-label" for="edit_descripcion_proveedor{{$proveedor->id}}">
                                        Descripción <span class="text-danger">*</span>
                                    </label>
                                </div>
                            </div>
                            <div class="col-12">
                                <label class="form-label fw-semibold" for="edit_categoria_proveedor{{$proveedor->id}}">
                                    Categoría <span class="text-danger">*</span>
                                </label>
                                <select class="form-select"
                                        id="edit_categoria_proveedor{{$proveedor->id}}"
                                        name="categoria_proveedor"
                                        required>
                                    <option value="">Seleccione una categoría...</option>
                                    @foreach ($categorias as $categoria)
                                        <option value="{{ $categoria->id }}" @selected($proveedor->id_categoria == $categoria->id)>
                                            {{ $categoria->nombre }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-4">
                            <button type="button" class="btn btn-outline-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary" data-mdb-ripple-init>
                                <i class="fa-solid fa-save me-2"></i>
                                Guardar cambios
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach

{{-- Modal Gestionar Categorías --}}
<div class="modal fade" id="gestionar_categorias" tabindex="-1" aria-labelledby="gestionarCategoriasLabel" aria-hidden="true" data-mdb-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white border-0 py-3">
                <h5 class="modal-title fw-bold" id="gestionarCategoriasLabel">
                    <i class="fa-solid fa-tags me-2"></i>
                    Gestionar categorías de proveedores
                </h5>
                <button type="button" class="btn-close btn-close-white" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <form action="{{ route('categoria.store') }}" method="post" class="row g-2 align-items-end mb-4">
                    @csrf
                    <div class="col-12 col-md-8">
                        <label class="form-label fw-semibold">Nueva categoría <span class="text-danger">*</span></label>
                        <input type="text" name="nombre_categoria" class="form-control" maxlength="255" placeholder="Ej. Fletes, Insumos, Servicios..." required>
                    </div>
                    <div class="col-12 col-md-4">
                        <button type="submit" class="btn btn-primary w-100" data-mdb-ripple-init>
                            <i class="fa-solid fa-plus me-1"></i>Agregar categoría
                        </button>
                    </div>
                </form>

                <hr>

                @if ($categorias->isEmpty())
                    <p class="text-muted text-center mb-0">
                        <i class="fa-solid fa-tags d-block mb-2" style="font-size: 2rem; opacity: 0.3;"></i>
                        Aún no hay categorías registradas.
                    </p>
                @else
                    <div class="list-group list-group-flush">
                        @foreach ($categorias as $categoria)
                            <div class="list-group-item px-0 py-3">
                                <div class="d-flex align-items-center justify-content-between gap-2 flex-wrap">
                                    <form action="{{ route('categoria.update', $categoria->id) }}" method="post" class="d-flex align-items-center gap-2 flex-grow-1">
                                        @csrf
                                        @method('PATCH')
                                        <input type="text" name="nombre_categoria" class="form-control form-control-sm" style="max-width: 280px;" value="{{ $categoria->nombre }}" required>
                                        <button type="submit" class="btn btn-sm btn-outline-primary" data-mdb-tooltip-init title="Guardar nombre">
                                            <i class="fa-solid fa-floppy-disk"></i>
                                        </button>
                                    </form>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border">
                                            {{ $categoria->proveedores_count }} proveedor{{ $categoria->proveedores_count == 1 ? '' : 'es' }}
                                        </span>
                                        <form action="{{ route('categoria.delete', $categoria->id) }}" method="post" class="d-inline"
                                              onsubmit="return confirm('¿Eliminar la categoría \'{{ $categoria->nombre }}\'?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger" data-mdb-tooltip-init title="Eliminar categoría">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection