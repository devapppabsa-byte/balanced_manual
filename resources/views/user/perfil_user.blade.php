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


@php
    $hayPublicaciones = isset($publicaciones) && $publicaciones && $publicaciones->isNotEmpty();
    $porPosicion = $hayPublicaciones ? $publicaciones->getCollection()->groupBy(function($p) {
        $pos = $p->posicion ?? 'centro';
        return in_array($pos, ['centro', 'derecha'], true) ? $pos : 'centro';
    }) : collect();
@endphp

<div class="container-fluid px-3 px-lg-4 py-4 publicaciones-feed-wrap">
    
    <div class="row mb-3">
        <div class="col-12">
            <h5 class="fw-bold mb-0"><i class="fa-solid fa-newspaper text-primary me-2"></i>Publicaciones</h5>
        </div>
    </div>

    @if($hayPublicaciones)
        <div class="row g-3 g-lg-4 publicaciones-grid">
            <div class="col-12 col-lg-8 order-1 feed-col feed-centro" id="feed-centro">
                @foreach($porPosicion->get('centro', collect()) as $publicacion)
                    @include('user.partials.publicacion_card', ['publicacion' => $publicacion])
                @endforeach
            </div>
            <div class="col-12 col-lg-4 order-2 feed-col feed-derecha" id="feed-derecha">
                @foreach($porPosicion->get('derecha', collect()) as $publicacion)
                    @include('user.partials.publicacion_card', ['publicacion' => $publicacion])
                @endforeach
            </div>
        </div>
    @else
        <div class="row">
            <div class="col-12">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center py-5">
                        <i class="fa-solid fa-newspaper text-muted mb-3" style="font-size: 3rem; opacity: 0.3;"></i>
                        <h6 class="text-muted mb-0">Aún no hay publicaciones</h6>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <div id="feed-loader" class="text-center py-4" style="display: none;">
        <div class="spinner-border text-primary" role="status"></div>
    </div>
    <div id="feed-sentinel"></div>
</div>

<style>
    .publicaciones-feed-wrap { background: #f0f2f5; }
    .publicaciones-grid { align-items: flex-start; }
    .feed-col { min-width: 0; }
    .feed-col .publicacion-card { border-radius: 0; transition: transform .15s ease, box-shadow .15s ease; }
    .feed-col .publicacion-card:hover { transform: translateY(-2px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.08) !important; }
    .feed-centro .publicacion-card .card-body { padding: 1.5rem; }
    .feed-derecha .publicacion-card .card-body { padding: 1rem; }
    .feed-centro .publicacion-titulo { font-size: 1.35rem; }
    .feed-derecha .publicacion-titulo { font-size: 1.05rem; }
    .feed-derecha .publicacion-cuerpo { font-size: .9rem; }
    .publicacion-cuerpo img { max-width: 100%; height: auto; border-radius: 12px; }
    .publicacion-cuerpo p { margin-bottom: 0.75rem; }
    .publicacion-cuerpo h1, .publicacion-cuerpo h2, .publicacion-cuerpo h3 { margin-top: 1rem; margin-bottom: 0.5rem; }
    .publicacion-cuerpo ul { list-style: disc; padding-left: 1.5rem; }
    .publicacion-cuerpo ol { list-style: decimal; padding-left: 1.5rem; }
    .publicacion-cuerpo li { margin-bottom: 0.25rem; }
    .publicacion-cuerpo blockquote { border-left: 4px solid #dee2e6; padding-left: 1rem; color: #6c757d; }
    .publicacion-cuerpo pre { background: #f8f9fa; padding: 1rem; border-radius: 8px; overflow-x: auto; }
    .publicacion-embed { position: relative; width: 100%; padding-bottom: 56.25%; height: 0; overflow: hidden; border-radius: 12px; background: #000; }
    .publicacion-embed iframe { position: absolute; top: 0; left: 0; width: 100%; height: 100%; border: 0; }
    .publicacion-media { width: 100%; object-fit: cover; }
    .publicacion-media-img { max-height: 420px; }
    .publicacion-media-video { max-height: 420px; object-fit: contain; background: #000; }
    .feed-derecha .publicacion-media-img { max-height: 240px; }
    .feed-derecha .publicacion-media-video { max-height: 240px; }
    .feed-centro .publicacion-media-img { max-height: 520px; }
    .feed-centro .publicacion-media-video { max-height: 520px; }
    .publicacion-reacciones .reaccion-btn {
        border: 0;
        background: transparent;
        box-shadow: none;
        color: #6c757d;
        padding: .125rem .25rem;
    }
    .publicacion-reacciones .reaccion-btn:hover,
    .publicacion-reacciones .reaccion-btn:focus,
    .publicacion-reacciones .reaccion-btn:focus-visible,
    .publicacion-reacciones .reaccion-btn:active {
        border: 0;
        background: transparent;
        box-shadow: none;
        outline: 0;
    }
    .publicacion-reacciones .reaccion-btn[data-tipo="like"].active { color: #0d6efd; }
    .publicacion-reacciones .reaccion-btn[data-tipo="dislike"].active { color: #dc3545; }
    .publicacion-reacciones summary { cursor: pointer; }
</style>


@endsection


@section('scripts')

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const sentinel = document.getElementById('feed-sentinel');
        const loader = document.getElementById('feed-loader');
        const columns = {
            centro: document.getElementById('feed-centro'),
            derecha: document.getElementById('feed-derecha'),
        };
        let page = 2;
        let loading = false;
        let hasMore = @json(isset($publicaciones) && $publicaciones ? $publicaciones->hasMorePages() : false);

        function actualizarBloqueNombres(contenedor, tipo, nombres) {
            const bloque = contenedor.querySelector(`.reaccion-nombres[data-tipo="${tipo}"]`);
            const resumen = bloque ? bloque.querySelector('.reaccion-resumen') : null;
            if (bloque) {
                if (!Array.isArray(nombres) || nombres.length === 0) {
                    bloque.classList.add('d-none');
                    if (resumen) resumen.textContent = '';
                } else {
                    bloque.classList.remove('d-none');
                    if (resumen) {
                        const primeros = nombres.slice(0, 3).join(', ');
                        const mas = nombres.length > 3 ? ` y ${nombres.length - 3} más` : '';
                        resumen.textContent = primeros + mas;
                    }
                }
            }
            const lista = contenedor.querySelector(`.reaccion-lista[data-tipo="${tipo}"]`);
            if (lista) {
                lista.innerHTML = '';
                if (Array.isArray(nombres)) {
                    nombres.forEach(function (nombre) {
                        const li = document.createElement('li');
                        li.textContent = nombre;
                        lista.appendChild(li);
                    });
                }
            }
        }

        document.addEventListener('click', function (event) {
            const boton = event.target.closest('.reaccion-btn');
            if (!boton) return;
            event.preventDefault();
            const contenedor = boton.closest('.publicacion-reacciones');
            if (!contenedor || boton.disabled) return;
            const url = contenedor.dataset.url;
            const tipo = boton.dataset.tipo;
            if (!url || !tipo) return;
            const botones = contenedor.querySelectorAll('.reaccion-btn');
            botones.forEach(function (b) { b.disabled = true; });

            fetch(url, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin',
                body: JSON.stringify({ tipo: tipo })
            })
            .then(function (response) {
                return response.json().catch(function () { return {}; }).then(function (data) {
                    if (!response.ok) {
                        throw new Error(data.message || 'No se pudo registrar la reacción.');
                    }
                    return data;
                });
            })
            .then(function (data) {
                const likeCount = contenedor.querySelector('[data-count="like"]');
                const dislikeCount = contenedor.querySelector('[data-count="dislike"]');
                if (likeCount) likeCount.textContent = data.likes || 0;
                if (dislikeCount) dislikeCount.textContent = data.dislikes || 0;
                botones.forEach(function (b) {
                    const activo = data.reaccion === b.dataset.tipo;
                    b.classList.toggle('active', activo);
                    b.setAttribute('aria-pressed', activo ? 'true' : 'false');
                });
                const likesNames = Array.isArray(data.likes_names) ? data.likes_names : [];
                const dislikesNames = Array.isArray(data.dislikes_names) ? data.dislikes_names : [];
                actualizarBloqueNombres(contenedor, 'like', likesNames);
                actualizarBloqueNombres(contenedor, 'dislike', dislikesNames);
                const detalles = contenedor.querySelector('[data-reaccion-detalle]');
                const total = (data.likes || 0) + (data.dislikes || 0);
                if (detalles) {
                    detalles.classList.toggle('d-none', total === 0);
                    const summary = detalles.querySelector('summary');
                    if (summary) summary.textContent = 'Ver todos los nombres (' + total + ')';
                }
            })
            .catch(function (error) {
                if (window.toastr) {
                    toastr.error(error.message, 'Error');
                }
            })
            .finally(function () {
                botones.forEach(function (b) { b.disabled = false; });
            });
        });

        if (hasMore && sentinel) {
            const observer = new IntersectionObserver(function(entries) {
                if (entries[0].isIntersecting && !loading && hasMore) {
                    loading = true;
                    if (loader) loader.style.display = 'block';

                    fetch("{{ route('perfil.usuario.publicaciones.feed') }}?page=" + page, {
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        credentials: 'same-origin'
                    })
                    .then(response => response.json())
                    .then(data => {
                        ['centro', 'derecha'].forEach(function(pos) {
                            if (data[pos] && columns[pos]) {
                                columns[pos].insertAdjacentHTML('beforeend', data[pos]);
                            }
                        });
                        if (data.next_page) {
                            page = data.next_page;
                            hasMore = true;
                        } else {
                            hasMore = false;
                            observer.disconnect();
                        }
                    })
                    .finally(() => {
                        loading = false;
                        if (loader) loader.style.display = 'none';
                    });
                }
            }, { rootMargin: '250px' });

            observer.observe(sentinel);
        }
    });
</script>

@endsection
