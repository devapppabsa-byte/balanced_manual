<div class="card border-0 shadow-sm mb-3">
    <div class="card-body p-3 p-md-4">
        <div class="d-flex align-items-start gap-3 mb-3">
            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
                <span class="fw-bold">{{ strtoupper(substr($publicacion->admin->nombre ?? 'A', 0, 1)) }}</span>
            </div>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <div>
                        <div class="fw-semibold">{{ $publicacion->admin->nombre ?? 'Administración' }}</div>
                        <small class="text-muted">{{ $publicacion->admin->puesto ?? '' }} • {{ $publicacion->published_at ? $publicacion->published_at->diffForHumans() : $publicacion->created_at->diffForHumans() }}</small>
                    </div>
                </div>
            </div>
        </div>

        <h5 class="fw-bold mb-2">{{ $publicacion->titulo }}</h5>

        @if($publicacion->cuerpo)
            <div class="publicacion-cuerpo mb-3">
                {!! $publicacion->cuerpo !!}
            </div>
        @endif

        @if($publicacion->link)
            <div class="mb-3">
                <a href="{{ $publicacion->link }}" target="_blank" rel="noopener" class="btn btn-outline-primary btn-sm">
                    <i class="fa-solid fa-link me-2"></i>Ver enlace
                </a>
            </div>
        @endif

        @if($publicacion->archivos->count())
            <div class="publicacion-adjuntos">
                @foreach($publicacion->archivos as $archivo)
                    @if($archivo->esImagen())
                        <a href="{{ Storage::url($archivo->ruta) }}" target="_blank" class="d-block mb-2">
                            <img src="{{ Storage::url($archivo->ruta) }}" alt="{{ $archivo->nombre_archivo }}" class="img-fluid rounded-3" style="max-height: 420px; object-fit: cover;">
                        </a>
                    @elseif($archivo->esVideo())
                        <div class="mb-2">
                            <video src="{{ Storage::url($archivo->ruta) }}" controls class="w-100 rounded-3" style="max-height: 420px;"></video>
                        </div>
                    @elseif($archivo->esAudio())
                        <div class="mb-2">
                            <audio src="{{ Storage::url($archivo->ruta) }}" controls class="w-100"></audio>
                            <small class="text-muted">{{ $archivo->nombre_archivo }}</small>
                        </div>
                    @else
                        <a href="{{ Storage::url($archivo->ruta) }}" target="_blank" download class="list-group-item list-group-item-action d-flex align-items-center gap-2 mb-2 rounded-3">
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
    </div>
</div>
