@php
    $embedUrl = method_exists($publicacion, 'embedUrl') ? $publicacion->embedUrl() : null;
@endphp

<div id="publicacion-{{ $publicacion->id }}" class="card border-0 shadow-sm mb-3 publicacion-card">
    <div class="card-body">
        <div class="d-flex align-items-start gap-3 mb-3">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                <span class="fw-bold">{{ strtoupper(substr($publicacion->admin->nombre ?? 'A', 0, 1)) }}</span>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <div class="fw-semibold">{{ $publicacion->admin->nombre ?? 'Administración' }}</div>
                        <small class="text-muted">{{ $publicacion->admin->puesto ?? '' }} • {{ $publicacion->published_at ? $publicacion->published_at->diffForHumans() : ($publicacion->created_at ? $publicacion->created_at->diffForHumans() : '') }}</small>
                    </div>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mb-2 publicacion-titulo">{{ $publicacion->titulo }}</h5>

        @if($publicacion->cuerpo)
            <div class="publicacion-cuerpo mb-3">
                {!! $publicacion->cuerpo !!}
            </div>
        @endif

        @if($embedUrl)
            <div class="publicacion-embed mb-3">
                <iframe src="{{ $embedUrl }}" title="{{ $publicacion->titulo }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>
            </div>
        @elseif($publicacion->link)
            <div class="mb-3">
                <a href="{{ $publicacion->link }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary btn-sm">
                    <i class="fa-solid fa-link me-2"></i>Ver enlace
                </a>
            </div>
        @endif

        @if($publicacion->archivos->count())
            <div class="publicacion-adjuntos">
                @foreach($publicacion->archivos as $archivo)
                    @if($archivo->esImagen())
                        <a href="{{ route('publicaciones.archivo.ver', $archivo) }}" target="_blank" rel="noopener" class="d-block mb-2">
                            <img src="{{ route('publicaciones.archivo.ver', $archivo) }}" alt="{{ $archivo->nombre_archivo }}" class="img-fluid rounded-3 publicacion-media publicacion-media-img" loading="lazy">
                        </a>
                    @elseif($archivo->esVideo())
                        <div class="mb-2">
                            <video src="{{ route('publicaciones.archivo.ver', $archivo) }}" controls preload="metadata" class="w-100 rounded-3 publicacion-media publicacion-media-video"></video>
                            <div class="d-flex flex-wrap gap-2 mt-2">
                                <a href="{{ route('publicaciones.archivo.ver', $archivo) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                                    <i class="fa-solid fa-up-right-from-square me-1"></i> Abrir
                                </a>
                                <a href="{{ route('publicaciones.archivo.descargar', $archivo) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="fa-solid fa-download me-1"></i> Descargar
                                </a>
                            </div>
                        </div>
                    @elseif($archivo->esAudio())
                        <div class="mb-2">
                            <audio src="{{ route('publicaciones.archivo.ver', $archivo) }}" controls class="w-100"></audio>
                            <small class="text-muted">{{ $archivo->nombre_archivo }}</small>
                        </div>
                    @elseif($archivo->esPdf())
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2 p-2 border rounded-3 bg-white">
                            <i class="fa-solid fa-file-pdf text-danger fs-5"></i>
                            <div class="flex-grow-1" style="min-width:0;">
                                <div class="fw-semibold small text-truncate" title="{{ $archivo->nombre_archivo }}">{{ $archivo->nombre_archivo }}</div>
                                <small class="text-muted">{{ $archivo->tamanoLegible() ?? 'PDF' }}</small>
                            </div>
                            <div class="d-flex flex-wrap gap-2">
                                <a href="{{ route('publicaciones.archivo.ver', $archivo) }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                                    <i class="fa-solid fa-eye me-1"></i> Visualizar
                                </a>
                                <a href="{{ route('publicaciones.archivo.descargar', $archivo) }}" class="btn btn-sm btn-outline-secondary">
                                    <i class="fa-solid fa-download me-1"></i> Descargar
                                </a>
                            </div>
                        </div>
                    @else
                        <a href="{{ route('publicaciones.archivo.descargar', $archivo) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2 mb-2 rounded-3">
                            <i class="fa-solid {{ $archivo->icono() }} text-primary"></i>
                            <div class="flex-grow-1">
                                <div class="fw-semibold small">{{ $archivo->nombre_archivo }}</div>
                                <small class="text-muted">{{ $archivo->tamanoLegible() ?? 'Archivo' }}</small>
                            </div>
                            <i class="fa-solid fa-download text-muted"></i>
                        </a>
                    @endif
                @endforeach
            </div>
        @endif

        @php
            $reacciones = $publicacion->reacciones ?? collect();
            $likes = $reacciones->where('tipo', 'like');
            $dislikes = $reacciones->where('tipo', 'dislike');
            $miReaccion = $reacciones->firstWhere('id_user', auth()->id())?->tipo;
            $likesCount = $likes->count();
            $dislikesCount = $dislikes->count();
            $likesNames = $likes->pluck('user.name')->filter()->sort()->values();
            $dislikesNames = $dislikes->pluck('user.name')->filter()->sort()->values();
            $likesResumen = $likesNames->take(3)->implode(', ');
            $dislikesResumen = $dislikesNames->take(3)->implode(', ');
            $likesMas = $likesNames->count() > 3 ? ($likesNames->count() - 3) : 0;
            $dislikesMas = $dislikesNames->count() > 3 ? ($dislikesNames->count() - 3) : 0;
            $totalReacciones = $likesCount + $dislikesCount;
        @endphp
        <div class="publicacion-reacciones mt-3 pt-3 border-top" data-url="{{ route('perfil.usuario.publicaciones.reaccion', $publicacion) }}">
            <div class="d-flex align-items-center gap-2">
                <button type="button" class="btn btn-sm reaccion-btn {{ $miReaccion === 'like' ? 'active' : '' }}" data-tipo="like" aria-pressed="{{ $miReaccion === 'like' ? 'true' : 'false' }}" aria-label="Me gusta">
                    <i class="fa-solid fa-thumbs-up me-1"></i>
                    <span class="reaccion-count" data-count="like">{{ $likesCount }}</span>
                </button>
                <button type="button" class="btn btn-sm reaccion-btn {{ $miReaccion === 'dislike' ? 'active' : '' }}" data-tipo="dislike" aria-pressed="{{ $miReaccion === 'dislike' ? 'true' : 'false' }}" aria-label="No me gusta">
                    <i class="fa-solid fa-thumbs-down me-1"></i>
                    <span class="reaccion-count" data-count="dislike">{{ $dislikesCount }}</span>
                </button>
            </div>
            <div class="reaccion-nombres mt-2 small text-muted {{ $likesCount === 0 ? 'd-none' : '' }}" data-tipo="like">
                <span class="fw-semibold">Les gusta:</span>
                <span class="reaccion-resumen">{{ $likesResumen }}@if($likesMas > 0) y {{ $likesMas }} más @endif</span>
            </div>
            <div class="reaccion-nombres mt-2 small text-muted {{ $dislikesCount === 0 ? 'd-none' : '' }}" data-tipo="dislike">
                <span class="fw-semibold">No les gusta:</span>
                <span class="reaccion-resumen">{{ $dislikesResumen }}@if($dislikesMas > 0) y {{ $dislikesMas }} más @endif</span>
            </div>
            <details class="mt-2 small text-muted {{ $totalReacciones === 0 ? 'd-none' : '' }}" data-reaccion-detalle>
                <summary>Ver todos los nombres ({{ $totalReacciones }})</summary>
                <div class="mt-2">
                    @if($likesCount > 0)
                        <div class="fw-semibold">Les gusta</div>
                        <ul class="mb-2 ps-3 reaccion-lista" data-tipo="like">
                            @foreach($likesNames as $nombre)
                                <li>{{ $nombre }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @if($dislikesCount > 0)
                        <div class="fw-semibold">No les gusta</div>
                        <ul class="mb-0 ps-3 reaccion-lista" data-tipo="dislike">
                            @foreach($dislikesNames as $nombre)
                                <li>{{ $nombre }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </details>
        </div>
    </div>
</div>
