@extends('plantilla')
@section('title', 'Perfil del usuario')
@section('contenido')
@php
    use App\Models\IndicadorLleno;
    use App\Models\CampoForaneoInformacion;
@endphp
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




<div class="container-fluid border-bottom pt-2 bg-white shadow shadow-sm ">
     <div class="row">
        <div class="col-12 ">
            <h6>Indicadores de {{Auth::user()->departamento->nombre}}</h6>
        </div>
     </div>

     {{-- esta es la row de llos indicadores --}}
    <div class="row">
      
      @if ($ponderacion == 100)
       
        {{--
        Aqui YACEN los ShortCuts de los antiguos ibndicadores
        @forelse ($indicadores_list as $indicador)
        @php

                $ultima_carga_indicador = IndicadorLleno::where('id_indicador', $indicador->id)->latest()->first();  
                $carga_indicador = $ultima_carga_indicador?->created_at?->format('Y-m') ?? '0000-00';
                $ahora = now()->format('Y-m');
        @endphp     

        @if ($carga_indicador === $ahora)

            @if ($carga_indicador === $ahora)
              <div class="col-auto m-2">
                
                <a href="{{route('show.indicador.user', $indicador->id)}}" class="btn btn-primary btn-sm">
                  <i class="fa fa-check"></i>  {{$indicador->nombre}}
                </a>
              </div>
            @endif


        @else
          <div class="col-auto m-2">
            <a href="{{route('show.indicador.user', $indicador->id)}}" class="btn btn-outline-primary btn-sm">
              {{$indicador->nombre}}
            </a>
          </div>
        @endif

        @empty
          <li>No hay datos </li>
        @endforelse --}}









        @forelse ($indicadores_list as $indicador)
        @php

                $periodo_llenado = now()->subMonth()->format('Y-m');
                $ya_llenado_periodo = IndicadorLleno::where('id_indicador', $indicador->id)
                    ->where('final', 'on')
                    ->whereRaw("DATE_FORMAT(fecha_periodo, '%Y-%m') = ?", [$periodo_llenado])
                    ->exists();
        @endphp

        @if ($ya_llenado_periodo)

            <div class="col-auto m-2">
                <a href="{{route('show.indicador.robusto.user', $indicador->id)}}" class="btn btn-primary btn-sm">
                    <i class="fa fa-check"></i>  {{$indicador->nombre}}
                </a>
            </div>

        @else
          <div class="col-auto m-2">
            <a href="{{route('show.indicador.robusto.user', $indicador->id)}}" class="btn btn-outline-primary btn-sm">
              {{$indicador->nombre}}
            </a>
          </div>
        @endif


        @empty
          <li>No hay datos </li>
        @endforelse





      @else

          <div class="alert alert-danger border border-2 border-danger">
            <i class="fa fa-info-circle"></i>
            La sumatoria de la ponderación no da 100%. Actualmente da <b>  {{$ponderacion}}%</b>
          </div>

      @endif
    </div>
   {{-- esta es la row de llos indicadores --}}




</div>


</div>


<div class="container-fluid py-3">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-7 col-xl-6">

            <div class="mb-3">
                <h5 class="fw-bold mb-0"><i class="fa-solid fa-newspaper text-primary me-2"></i>Publicaciones</h5>
                <small class="text-muted">Lo más reciente aparece primero</small>
            </div>

            <div id="feed-publicaciones">
                @forelse($publicaciones as $publicacion)
                    @include('user.partials.publicacion_card', ['publicacion' => $publicacion])
                @empty
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center py-5">
                            <i class="fa-solid fa-newspaper text-muted mb-3" style="font-size: 3rem; opacity: 0.3;"></i>
                            <h6 class="text-muted mb-0">Aún no hay publicaciones</h6>
                        </div>
                    </div>
                @endforelse
            </div>

            <div id="feed-loader" class="text-center py-4" style="display: none;">
                <div class="spinner-border text-primary" role="status"></div>
            </div>

            <div id="feed-sentinel"></div>

        </div>
    </div>
</div>

<style>
    .publicacion-cuerpo img { max-width: 100%; height: auto; border-radius: 12px; }
    .publicacion-cuerpo p { margin-bottom: 0.75rem; }
    .publicacion-cuerpo h1, .publicacion-cuerpo h2, .publicacion-cuerpo h3 { margin-top: 1rem; margin-bottom: 0.5rem; }
</style>


@endsection


@section('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sentinel = document.getElementById('feed-sentinel');
        const feed = document.getElementById('feed-publicaciones');
        const loader = document.getElementById('feed-loader');
        let page = 2;
        let loading = false;
        let hasMore = @json($publicaciones->hasMorePages());

        if (!hasMore || !sentinel) {
            return;
        }

        const observer = new IntersectionObserver(function(entries) {
            if (entries[0].isIntersecting && !loading && hasMore) {
                loading = true;
                loader.style.display = 'block';

                fetch("{{ route('perfil.usuario.publicaciones.feed') }}?page=" + page, {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.html) {
                        feed.insertAdjacentHTML('beforeend', data.html);
                    }
                    if (data.next_page) {
                        page = data.next_page + 1;
                        hasMore = true;
                    } else {
                        hasMore = false;
                        observer.disconnect();
                    }
                })
                .finally(() => {
                    loading = false;
                    loader.style.display = 'none';
                });
            }
        }, { rootMargin: '250px' });

        observer.observe(sentinel);
    });
</script>

@endsection