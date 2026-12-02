<div class="row py-2" style="background-color: #6782AE ">

    @if (Auth::user()->tipo_usuario !== 'principal')
        <div class="col-12 text-center bg-outline-primary">
            <h6 class="mt-2 text-white">
                <i class="fa fa-book-open"></i>
                Perfil de solo lectura
            </h6>
        </div>
    @endif

    <div class="col-auto zoom_link {{ request()->routeIs('perfil.usuario') ? 'link_selected' : '' }}">
        <a href="{{route("perfil.usuario")}}" class="btn btn-transparent text-white text-decoration-none fw-bold">
            <i class="fa fa-chart-pie mx-1"></i>
            Indicadores
        </a>
    </div>

    {{-- <div class="col-auto zoom_link {{ request()->routeIs('evaluaciones.show.user') ? 'link_selected' : '' }}">
        <a href="{{route("evaluaciones.show.user")}}" class="btn btn-transparent text-white text-decoration-none fw-bold">
            <i class="fa-solid fa-user-check mx-1"></i>
            Evaluar Proveedor
        </a>
    </div> --}}

    <div class="col-auto  zoom_link {{ request()->routeIs('cumplimiento.normativo.user') ? 'link_selected' : '' }}">
        <a href="{{route("cumplimiento.normativo.user")}}" class="btn btn-transparent text-white text-decoration-none fw-bold ">
            <i class="fa-solid fa-list-check mx-1"></i>
            Cumplimiento Normativo 
        </a>
    </div>
    
   
    
    <div class="col-auto  zoom_link {{ request()->routeIs('indicadores.foraneos.user') ? 'link_selected' : '' }}">
        <a href="{{route("indicadores.foraneos.user")}}" class="btn btn-transparent text-white text-decoration-none fw-bold ">
            <i class="fa-solid fa-arrows-down-to-people mx-1"></i>
            Indicadores de otras Areas. 
        </a>
    </div>


    <div style="display:none"> 
         

        @if (\App\Models\Configuracion::departamentoConAccesoReevaluaciones(Auth::user()->id_departamento ?? 0))
            <div class="col-auto zoom_link {{ request()->routeIs('reevaluaciones.mis.formatos') || request()->routeIs('reevaluaciones.llenar.formato') || request()->routeIs('reevaluaciones.historial.user') || request()->routeIs('reevaluaciones.detalle.user') ? 'link_selected' : '' }}">
                <a href="{{route("reevaluaciones.mis.formatos")}}" class="btn btn-transparent text-white text-decoration-none fw-bold">
                    <i class="fa-solid fa-clipboard-check mx-1"></i>
                    Formatos de Reevaluación
                </a>
            </div>
    
            <div class="col-auto zoom_link {{ request()->routeIs('reevaluaciones.estadisticas.user') ? 'link_selected' : '' }}">
                <a href="{{route("reevaluaciones.estadisticas.user")}}" class="btn btn-transparent text-white text-decoration-none fw-bold">
                    <i class="fa-solid fa-chart-pie mx-1"></i>
                    Estadísticas de mis Reevaluaciones
                </a>
            </div>
    
            @if (\App\Models\Configuracion::departamentoConAccesoEstadisticas(Auth::user()->id_departamento ?? 0))
                <div class="col-auto zoom_link {{ request()->routeIs('reevaluaciones.estadisticas.todas') || request()->routeIs('reevaluaciones.detalle.todas') ? 'link_selected' : '' }}">
                    <a href="{{route("reevaluaciones.estadisticas.todas")}}" class="btn btn-transparent text-white text-decoration-none fw-bold">
                        <i class="fa-solid fa-chart-line mx-1"></i>
                        Estadísticas Generales de Reevaluación
                    </a>
                </div>
            @endif
        @endif

        
    </div>

    @if (Auth::user()->tipo_usuario === 'principal' && \App\Models\Configuracion::departamentoConAccesoAgregarUsuarios(Auth::user()->id_departamento ?? 0))
        <div class="col-auto zoom_link {{ request()->routeIs('perfil.usuario.agregar.*') ? 'link_selected' : '' }}">
            <a href="{{route('perfil.usuario.agregar.index')}}" class="btn btn-transparent text-white text-decoration-none fw-bold">
                <i class="fa-solid fa-user-plus mx-1"></i>
                Agregar Usuario
            </a>
        </div>
    @endif

    @if (\App\Models\Configuracion::departamentoConAccesoAsignarReevaluaciones(Auth::user()->id_departamento ?? 0))
        <div class="col-auto zoom_link {{ request()->routeIs('reevaluaciones.usuario.*') ? 'link_selected' : '' }}">
            <a href="{{route('reevaluaciones.usuario.asignacion.formatos')}}" class="btn btn-transparent text-white text-decoration-none fw-bold">
                <i class="fa-solid fa-user-check mx-1"></i>
                Asignar Formatos
            </a>
        </div>
    @endif



    {{-- Esto e mostrara solo para ventas... --}}
    {{-- ponerla solo visible para atencio al clientes --}}
    <div class="col-auto  zoom_link {{ request()->routeIs('encuesta.clientes.user') ? 'link_selected' : '' }}">
        <a href="{{route("encuesta.clientes.user")}}" class="btn btn-transparent text-white text-decoration-none fw-bold ">
            <i class="fa-solid fa-users mx-1"></i>
            Resultados Encuestas a Clientes 
        </a>
    </div>
    @if (Auth::user()->departamento->nombre == "Ventas")
    
        <div class="col-auto  zoom_link {{ request()->routeIs('ver.encuestas.user') ? 'link_selected' : '' }}">
            <a href="{{route("ver.encuestas.user")}}" class="btn btn-transparent text-white text-decoration-none fw-bold ">
                <i class="fa-solid fa-list-check"></i>
                Rellenar Encuestas de los Clientes 
            </a>
        </div>

    @endif
    {{-- Esto e mostrara solo para ventas... --}}

    @auth
    <div class="col-auto ms-auto zoom_link {{ request()->routeIs('user.notificaciones.index') ? 'link_selected' : '' }}">
        <a href="{{ route('user.notificaciones.index') }}" class="btn btn-transparent text-white text-decoration-none fw-bold position-relative">
            <i class="bi bi-bell"></i>
            Notificaciones
            @php($unread = Auth::user()->unreadNotifications()->count())
            @if($unread > 0)
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                    {{ $unread > 99 ? '99+' : $unread }}
                </span>
            @endif
        </a>
    </div>
    @endauth
</div>
