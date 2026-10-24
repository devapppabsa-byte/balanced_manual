@extends('plantilla')
@section('title', 'Perfil del usuario')
@section('contenido')
<div class="container-fluid sticky-top ">
    <div class="row bg-primary d-flex align-items-center justify-content-start ">
        <div class="col-12 col-sm-12 col-md-6 col-lg-10  py-3">
            <h5 class="text-white">Balance General de {{Auth::user()->departamento->nombre}}</h5>
            {{-- <h6 class="text-white fw-bold" id="fecha"></h6> --}}
            <span class="cascadia-code text-white">Bienvenido(a):  {{ Auth::user()->name }} - {{ Auth::user()->puesto }}</span>
            @if (session('success'))
                <div class="text-white fw-bold ">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('success')}}
                </div>
            @endif

            @if (session('actualizado'))
                <div class="text-white fw-bold ">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('actualizado')}}
                </div>
            @endif

            @if (session('eliminado'))
                <div class="text-white fw-bold ">
                    <i class="fa fa-check-circle mx-2"></i>
                    {{session('eliminado')}}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-white  fw-bold p-2 rounded">
                    <i class="fa fa-xmark-circle mx-2  text-danger"></i>
                        No se agrego! <br> 
                    <i class="fa fa-exclamation-circle mx-2  text-danger"></i>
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

    @include('user.assets.nav')

</div>


<div class="container-fluid">

    <div class="row justify-content-center ">
        <div class="col-8 bg-white p-4 mt-2 rounded-4">
            <h4>
                <i class="fa fa-users"></i>
                Contestar como:
            </h4>
            <div class="select-cliente-wrap position-relative">
                <select class="form-select" name="cliente" form="encuesta" id="select_cliente">
                    <option value="" selected disabled>Selecciona un cliente</option>
                    @forelse ($clientes as $index => $cliente)
                        <option value="{{ $cliente->id }}" {{ session('nuevo_cliente_id') == $cliente->id ? 'selected' : '' }}>{{ $index + 1 }}.- {{ $cliente->nombre }}</option>
                    @empty

                    @endforelse
                </select>
                <style>
                    .select-cliente-wrap { z-index: 30; }
                    .select-cliente-wrap .choices__list--dropdown { z-index: 31; }
                </style>
            </div>
            <div class="d-flex align-items-center justify-content-between mt-2">
                <small class="text-muted">Si no aparece el cliente que buscas puedes agregarlo.</small>
                <button type="button" class="btn btn-outline-primary btn-sm" data-mdb-ripple-init data-mdb-modal-init data-mdb-target="#agregar_cliente_user">
                    <i class="fa-solid fa-user-plus me-1"></i>
                    Nuevo cliente
                </button>
            </div>
            <div class="d-flex flex-wrap align-items-end gap-3 border-top pt-3 mt-3">
                <div>
                    <span class="fw-bold d-block mb-1">Fecha de registro:</span>
                    <label class="form-check form-check-inline mb-0">
                        <input type="radio" class="form-check-input" name="modo_fecha" value="hoy" form="encuesta" checked>
                        <span class="form-check-label">Hoy ({{ now()->format('d/m/Y') }})</span>
                    </label>
                    <label class="form-check form-check-inline mb-0">
                        <input type="radio" class="form-check-input" name="modo_fecha" value="elegir" form="encuesta">
                        <span class="form-check-label">Elegir fecha</span>
                    </label>
                </div>
                <div>
                    <input type="date" name="fecha_respuesta" id="fecha_respuesta" class="form-control datepicker" form="encuesta" max="{{ now()->format('Y-m-d') }}" placeholder="Selecciona fecha" disabled>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center mt-3">
        @if (!$encuesta->preguntas->isEmpty())
            <div class="col-8 p-4 bg-white border shadow-sm rounded-5">
                <div class="row mb-1">
                    <div class="col-12 text-center my-2 border-bottom">
                        <h4>
                            <i class="fa fa-exclamation-circle"></i>
                            {{$encuesta->nombre}}
                        </h4>
                    </div>  
                </div>
                <form action="{{route('contestando.encuesta.user', $encuesta->id)}}" id="encuesta" method="POST" class="row d-flex  justify-content-around">
                    @csrf
                        @php
                            $contador_preguntas = 0;
                        @endphp
                    @forelse ($encuesta->preguntas as $index_pregunta => $pregunta) 
                    @php
                        $contador_preguntas ++;
                    @endphp
                        <div class="col-5  p-2 gap-2 my-1">
                            <div class="row">
                                <div class="col-12">
                                    <span class="fw-bold">{{ $index_pregunta + 1 }}.- {{$pregunta->pregunta}}</span>
                                </div>
                                @if ($pregunta->cuantificable)
                                    <div class="col-9">
                                        <select name="respuestas[]" class="form-select" id="" required>
                                            <option value="" disabled selected>Calificación del 1 al 10</option>
                                            <option value="0" >0 Puntos</option>
                                            <option value="1" >1 Puntos</option>
                                            <option value="2" >2 Puntos</option>
                                            <option value="3" >3 Puntos</option>
                                            <option value="4" >4 Puntos</option>
                                            <option value="5" >5 Puntos</option>
                                            <option value="6" >6 Puntos</option>
                                            <option value="7" >7 Puntos</option>
                                            <option value="8" >8 Puntos</option>
                                            <option value="9" >9 Puntos</option>
                                            <option value="10" >10 Puntos</option>
                                        </select>
                                    </div>
                                @endif
                                @if(!$pregunta->cuantificable)
                                    <div class="col-9">
                                        <input type="text" value="{{old($contador_preguntas)}}" name="respuestas[]" placeholder="Por favor anote su respuesta" class="form-control" name="{{$pregunta->id}}" required>
                                    </div>
                                @endif
                                    <input type="hidden" name="id[]" value="{{$pregunta->id}}">
                            </div>            
                        </div>
                    @empty
                        
                    @endforelse
                        <div class="col-4 text-center mt-5">
                            <button type="submit" class="btn btn-primary btn-lg py-3">
                                <i class=" fa fa-paper-plane"></i>
                                Enviar
                            </button>
                        </div>
                </form>

                <script>
                    (function () {
                        var radios = document.querySelectorAll('input[name="modo_fecha"]');
                        var fecha = document.getElementById('fecha_respuesta');
                        if (!radios.length || !fecha) return;
                        radios.forEach(function (r) {
                            r.addEventListener('change', function () {
                                var elegir = document.querySelector('input[name="modo_fecha"]:checked').value === 'elegir';
                                fecha.disabled = !elegir;
                                fecha.required = elegir;
                                if (fecha._flatpickr && fecha._flatpickr.altInput) {
                                    fecha._flatpickr.altInput.disabled = !elegir;
                                }
                            });
                        });
                    })();
                </script>

                <script>
                    document.addEventListener("DOMContentLoaded", function () {
                        var sel = document.getElementById('select_cliente');
                        if (sel && typeof Choices !== "undefined") {
                            new Choices(sel, {
                                searchEnabled: true,
                                searchPlaceholderValue: "Buscar cliente...",
                                placeholderValue: "Selecciona un cliente",
                                itemSelectText: "",
                                shouldSort: false
                            });
                        }
                    });
                </script>
            </div>
        @else
            <div class="col-12">
                <div class="row justify-content-center p-5 ">
                    <div class="col-10 border text-center p-5 border-2 rounded-7 bg-white">
                        <img src="{{asset('/img/empty.svg')}}" class="img-fluid w-50" alt="">
                        <h5> <i class="fa fa-exclamation-circle text-danger"></i> Aún no se agregan preguntas a esta encuesta.</h5>
                    </div>
                </div>
            </div>
        @endif


    </div>


</div>

<div class="modal fade" id="agregar_cliente_user" tabindex="-1" aria-labelledby="agregarClienteUserLabel" aria-hidden="true" data-mdb-backdrop="static">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-primary text-white border-0 py-3">
                <h5 class="modal-title fw-bold" id="agregarClienteUserLabel">
                    <i class="fa-solid fa-user-plus me-2"></i>
                    Registrar Nuevo Cliente
                </h5>
                <button type="button" class="btn-close btn-close-white" data-mdb-ripple-init data-mdb-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body py-4">
                <form action="{{route('agregar.cliente.user')}}" method="post" onkeydown="return event.key !='Enter';">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-6">
                            <div class="form-outline" data-mdb-input-init>
                                <input type="text"
                                       class="form-control {{ $errors->first('id_cliente') ? 'is-invalid' : '' }}"
                                       value="{{old('id_cliente')}}"
                                       id="id_cliente"
                                       name="id_cliente"
                                       required>
                                <label class="form-label" for="id_cliente">
                                    ID Interno
                                    <span class="text-danger">*</span>
                                </label>
                                @if ($errors->first('id_cliente'))
                                    <div class="invalid-feedback">
                                        {{ $errors->first('id_cliente') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-outline" data-mdb-input-init>
                                <input type="text"
                                       class="form-control {{ $errors->first('nombre_cliente') ? 'is-invalid' : '' }}"
                                       id="nombre_cliente"
                                       value="{{old('nombre_cliente')}}"
                                       name="nombre_cliente"
                                       required>
                                <label class="form-label" for="nombre_cliente">
                                    Nombre del Cliente
                                    <span class="text-danger">*</span>
                                </label>
                                @if ($errors->first('nombre_cliente'))
                                    <div class="invalid-feedback">
                                        {{ $errors->first('nombre_cliente') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        {{-- <div class="row">
                            <div class="col-12">
                                <div class="col-12-md">
                                    <h1>Something</h1>
                                </div>
                                <div class="card">
                                    <div class="card-header">
                                        Title of card
                                    </div>
                                    <div class="card-body">
                                        Lorem ipsum dolor sit amet consectetur, adipisicing elit. Optio corrupti minima architecto quis rerum tempore tempora porro quidem, veritatis provident nostrum, non aliquid rem repellendus! Id laboriosam iste voluptatibus qui.z
                                    </div>
                                    <div class="card-footer">
                                        footer card
                                    </div>
                                </div>
                            </div>
                        </div> --}}

                        
                        <div class="col-12 col-md-6">
                            <div class="form-outline" data-mdb-input-init>
                                <input type="email"
                                       class="form-control {{ $errors->first('correo_cliente') ? 'is-invalid' : '' }}"
                                       name="correo_cliente"
                                       value="{{old('correo_cliente')}}"
                                       required>
                                <label class="form-label" for="correo_cliente">
                                    Correo Electrónico
                                    <span class="text-danger">*</span>
                                </label>
                                @if ($errors->first('correo_cliente'))
                                    <div class="invalid-feedback">
                                        {{ $errors->first('correo_cliente') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-outline" data-mdb-input-init>
                                <input type="tel"
                                       class="form-control {{ $errors->first('telefono_cliente') ? 'is-invalid' : '' }}"
                                       name="telefono_cliente"
                                       value="{{old('telefono_cliente')}}"
                                       >
                                <label class="form-label" for="telefono_cliente">
                                    Teléfono
                                </label>
                                @if ($errors->first('telefono_cliente'))
                                    <div class="invalid-feedback">
                                        {{ $errors->first('telefono_cliente') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-outline" data-mdb-input-init>
                                <input type="password"
                                       class="form-control {{ $errors->first('password_cliente') ? 'is-invalid' : '' }}"
                                       name="password_cliente"
                                       value="{{old('password_cliente')}}"
                                       required>
                                <label class="form-label" for="password_cliente">
                                    Contraseña
                                    <span class="text-danger">*</span>
                                </label>
                                @if ($errors->first('password_cliente'))
                                    <div class="invalid-feedback">
                                        {{ $errors->first('password_cliente') }}
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="linea" class="form-label fw-semibold">
                                Línea
                                <span class="text-danger">*</span>
                            </label>
                            <select name="linea"
                                    class="form-select {{ $errors->first('linea') ? 'is-invalid' : '' }}"
                                    id="linea"
                                    required>
                                <option value="" disabled selected>Selecciona una línea</option>
                                <option value="Mascotas" {{old('linea') == 'Mascotas' ? 'selected' : ''}}>Mascotas</option>
                                <option value="Pecuarios" {{old('linea') == 'Pecuarios' ? 'selected' : ''}}>Pecuarios</option>
                                <option value="Pecuarios y Mascotas" {{old('linea') == 'Pecuarios y Mascotas' ? 'selected' : ''}}>Pecuarios y Mascotas</option>
                            </select>
                            @if ($errors->first('linea'))
                                <div class="invalid-feedback d-block">
                                    {{ $errors->first('linea') }}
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
                            Guardar Cliente
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
