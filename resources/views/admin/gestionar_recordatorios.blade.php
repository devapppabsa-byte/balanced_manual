@extends('plantilla')
@section('title', 'Gestionar Recordatorios')

@section('contenido')
@php
    $hoy = \Carbon\Carbon::now()->toDateString();
@endphp
<div class="container-fluid sticky-top">
    <div class="row bg-primary d-flex align-items-center">
        <div class="col-12 col-sm-12 col-md-6 col-lg-10  pt-2 text-white">
            <h3 class="mt-1 league-spartan">Recordatorios de la Empresa</h3>
            @if (session('success'))
                <div class="text-white fw-bold">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('success')}}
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
                            <i class="fa-solid fa-bell text-primary me-2"></i>
                            Recordatorios
                        </h2>
                        <p class="text-muted mb-0">
                            <small>Agenda de fechas importantes de la empresa</small>
                        </p>
                    </div>
                    <div class="mt-2 mt-md-0 d-flex gap-2">
                        <button class="btn btn-primary" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#agregar_recordatorio">
                            <i class="fa-solid fa-plus-circle me-2"></i>
                            Agregar Recordatorio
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

            @if (!$recordatorios->isEmpty())
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light border-bottom">
                                    <tr>
                                        <th class="ps-4" style="min-width: 220px;">
                                            <small class="text-muted fw-semibold text-uppercase">Título</small>
                                        </th>
                                        <th style="min-width: 250px;">
                                            <small class="text-muted fw-semibold text-uppercase">Descripción</small>
                                        </th>
                                        <th style="min-width: 130px;">
                                            <small class="text-muted fw-semibold text-uppercase">Fecha</small>
                                        </th>
                                        <th style="width: 140px;">
                                            <small class="text-muted fw-semibold text-uppercase">Estado</small>
                                        </th>
                                        <th class="text-center pe-4" style="width: 120px;">
                                            <small class="text-muted fw-semibold text-uppercase">Acciones</small>
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($recordatorios as $recordatorio)
                                        @php
                                            $fecha_recordatorio = $recordatorio->fecha->format('Y-m-d');
                                            $esHoy = $fecha_recordatorio === $hoy;
                                            $vencido = $fecha_recordatorio < $hoy;
                                        @endphp
                                        <tr class="border-bottom {{ $esHoy ? 'table-danger' : '' }}">
                                            <td class="ps-4">
                                                <div class="d-flex align-items-center">
                                                    <div class="flex-shrink-0 me-3">
                                                        <div class="avatar-sm bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center">
                                                            <i class="fa-solid fa-bell text-primary" style="font-size: 0.875rem;"></i>
                                                        </div>
                                                    </div>
                                                    <div class="flex-grow-1">
                                                        <span class="fw-semibold text-dark">{{$recordatorio->titulo}}</span>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <small class="text-muted">
                                                    {{ Str::limit($recordatorio->descripcion, 80) }}
                                                </small>
                                            </td>
                                            <td>
                                                <small class="fw-semibold text-dark">
                                                    {{ $recordatorio->fecha->format('d/m/Y') }}
                                                </small>
                                            </td>
                                            <td>
                                                @if ($esHoy)
                                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger fs-6 fw-semibold">
                                                        <i class="fa-solid fa-bell me-1"></i>
                                                        Hoy
                                                    </span>
                                                @elseif ($vencido)
                                                    <span class="badge bg-light text-muted border fs-6 fw-semibold">
                                                        <i class="fa-solid fa-clock me-1"></i>
                                                        Vencido
                                                    </span>
                                                @else
                                                    <span class="badge bg-success bg-opacity-10 text-success border border-success fs-6 fw-semibold">
                                                        <i class="fa-solid fa-calendar-check me-1"></i>
                                                        Próximo
                                                    </span>
                                                @endif
                                            </td>
                                            <td class="text-center pe-4">
                                                <div class="d-flex align-items-center justify-content-center gap-2">
                                                    <button class="btn btn-sm btn-outline-primary" 
                                                            data-mdb-tooltip-init 
                                                            title="Editar {{$recordatorio->titulo}}" 
                                                            data-mdb-ripple-init 
                                                            data-mdb-modal-init 
                                                            data-mdb-target="#edit_rec{{$recordatorio->id}}">
                                                        <i class="fa-solid fa-pen"></i>
                                                    </button>
                                                    <button class="btn btn-sm btn-outline-danger" 
                                                            data-mdb-tooltip-init 
                                                            title="Eliminar {{$recordatorio->titulo}}" 
                                                            data-mdb-ripple-init 
                                                            data-mdb-modal-init 
                                                            data-mdb-target="#del_rec{{$recordatorio->id}}">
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
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <div class="mb-4">
                            <i class="fa-solid fa-bell text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
                        </div>
                        <h5 class="text-muted mb-2">No hay recordatorios registrados</h5>
                        <p class="text-muted mb-4">
                            <small>Comienza agregando tu primer recordatorio al sistema.</small>
                        </p>
                        <button class="btn btn-primary" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#agregar_recordatorio">
                            <i class="fa-solid fa-plus-circle me-2"></i>
                            Agregar Recordatorio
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




<!-- Modal Agregar Recordatorio -->
<div class="modal fade" id="agregar_recordatorio" tabindex="-1" aria-labelledby="agregarRecordatorioLabel" aria-hidden="true" data-mdb-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white border-0 py-3">
                <h5 class="modal-title fw-bold" id="agregarRecordatorioLabel">
                    <i class="fa-solid fa-plus-circle me-2"></i>
                    Agregar Recordatorio
                </h5>
                <button type="button" class="btn-close btn-close-white" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <form action="{{route('recordatorio.store')}}" method="post">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-outline" data-mdb-input-init>
                                <input type="text" 
                                       class="form-control {{ $errors->first('titulo_recordatorio') ? 'is-invalid' : '' }}" 
                                       id="titulo_recordatorio" 
                                       name="titulo_recordatorio" 
                                       value="{{ old('titulo_recordatorio') }}"
                                       required>
                                <label class="form-label" for="titulo_recordatorio">
                                    Título del Recordatorio
                                    <span class="text-danger">*</span>
                                </label>
                                @if ($errors->first('titulo_recordatorio'))
                                    <div class="invalid-feedback">
                                        {{ $errors->first('titulo_recordatorio') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-outline" data-mdb-input-init>
                                <textarea class="form-control {{ $errors->first('descripcion_recordatorio') ? 'is-invalid' : '' }}" 
                                          id="descripcion_recordatorio" 
                                          name="descripcion_recordatorio" 
                                          rows="4"
                                          required>{{ old('descripcion_recordatorio') }}</textarea>
                                <label class="form-label" for="descripcion_recordatorio">
                                    Descripción
                                    <span class="text-danger">*</span>
                                </label>
                                @if ($errors->first('descripcion_recordatorio'))
                                    <div class="invalid-feedback">
                                        {{ $errors->first('descripcion_recordatorio') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-outline" data-mdb-input-init>
                                <input type="date" 
                                       class="form-control {{ $errors->first('fecha_recordatorio') ? 'is-invalid' : '' }}" 
                                       id="fecha_recordatorio" 
                                       name="fecha_recordatorio" 
                                       value="{{ old('fecha_recordatorio') }}"
                                       required>
                                <label class="form-label" for="fecha_recordatorio">
                                    Fecha
                                    <span class="text-danger">*</span>
                                </label>
                                @if ($errors->first('fecha_recordatorio'))
                                    <div class="invalid-feedback">
                                        {{ $errors->first('fecha_recordatorio') }}
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-4">
                        <button type="button" class="btn btn-outline-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">
                            Cancelar
                        </button>
                        <button type="submit" class="btn btn-primary" data-mdb-ripple-init>
                            <i class="fa-solid fa-save me-2"></i>
                            Guardar Recordatorio
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>




{{-- Modales de Edición --}}
@foreach ($recordatorios as $recordatorio)
    <div class="modal fade" id="edit_rec{{$recordatorio->id}}" tabindex="-1" aria-labelledby="editarRecordatorioLabel{{$recordatorio->id}}" aria-hidden="true" data-mdb-backdrop="static">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-primary text-white border-0 py-3">
                    <h5 class="modal-title fw-bold" id="editarRecordatorioLabel{{$recordatorio->id}}">
                        <i class="fa-solid fa-pen me-2"></i>
                        Editar Recordatorio
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <form action="{{route('recordatorio.update', $recordatorio->id)}}" method="POST">
                        @csrf
                        @method('PATCH')
                        <div class="row g-3">
                            <div class="col-12">
                                <div class="form-outline" data-mdb-input-init>
                                    <input type="text" 
                                           class="form-control" 
                                           id="titulo_recordatorio{{$recordatorio->id}}" 
                                           name="titulo_recordatorio" 
                                           value="{{ $recordatorio->titulo }}"
                                           required>
                                    <label class="form-label" for="titulo_recordatorio{{$recordatorio->id}}">
                                        Título del Recordatorio
                                        <span class="text-danger">*</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-outline" data-mdb-input-init>
                                    <textarea class="form-control" 
                                              id="descripcion_recordatorio{{$recordatorio->id}}" 
                                              name="descripcion_recordatorio" 
                                              rows="4"
                                              required>{{ $recordatorio->descripcion }}</textarea>
                                    <label class="form-label" for="descripcion_recordatorio{{$recordatorio->id}}">
                                        Descripción
                                        <span class="text-danger">*</span>
                                    </label>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="form-outline" data-mdb-input-init>
                                    <input type="date" 
                                           class="form-control" 
                                           id="fecha_recordatorio{{$recordatorio->id}}" 
                                           name="fecha_recordatorio" 
                                           value="{{ $recordatorio->fecha->format('Y-m-d') }}"
                                           required>
                                    <label class="form-label" for="fecha_recordatorio{{$recordatorio->id}}">
                                        Fecha
                                        <span class="text-danger">*</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer border-0 pt-4">
                            <button type="button" class="btn btn-outline-secondary" data-mdb-ripple-init data-mdb-dismiss="modal">
                                Cancelar
                            </button>
                            <button type="submit" class="btn btn-primary" data-mdb-ripple-init>
                                <i class="fa-solid fa-save me-2"></i>
                                Actualizar Recordatorio
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endforeach




{{-- Modales de Eliminación --}}
@foreach ($recordatorios as $recordatorio)
    <div class="modal fade" id="del_rec{{$recordatorio->id}}" tabindex="-1" aria-labelledby="eliminarRecordatorioLabel{{$recordatorio->id}}" aria-hidden="true" data-mdb-backdrop="static">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-danger text-white border-0 py-3">
                    <h5 class="modal-title fw-bold" id="eliminarRecordatorioLabel{{$recordatorio->id}}">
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
                        <h6 class="fw-semibold">¿Estás seguro de eliminar este recordatorio?</h6>
                        <p class="text-muted mb-0">
                            <strong>{{$recordatorio->titulo}}</strong>
                        </p>
                        <small class="text-muted d-block mt-2">
                            Esta acción no se puede deshacer.
                        </small>
                    </div>
                    <form action="{{route('recordatorio.delete', $recordatorio->id)}}" method="POST">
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

@endsection