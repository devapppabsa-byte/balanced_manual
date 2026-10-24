@extends('plantilla')
@section('title', $publicacion ? 'Editar publicación' : 'Nueva publicación')

@section('contenido')

<div class="container-fluid sticky-top">

    <div class="row bg-primary d-flex align-items-center">
        <div class="col-12 col-sm-12 col-md-6 col-lg-10 pt-2 text-white">
            <h3 class="mt-1 league-spartan mb-0">{{ $publicacion ? 'Editar publicación' : 'Nueva publicación' }}</h3>
            <span>Muro para usuarios</span>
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

    <div class="row">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex align-items-center justify-content-between flex-wrap">
                    <div>
                        <h2 class="mb-1 fw-bold">
                            <i class="fa-solid fa-newspaper text-primary me-2"></i>
                            {{ $publicacion ? 'Editar publicación' : 'Nueva publicación' }}
                        </h2>
                    </div>
                    <div class="mt-2 mt-md-0">
                        <a href="{{ route('publicaciones.index') }}" class="btn btn-outline-primary">
                            <i class="fa-solid fa-arrow-left me-2"></i>
                            Volver a publicaciones
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<div class="container-fluid py-4">
    <div class="row justify-content-center">
        <div class="col-12 col-xl-9">

            @if ($errors->any())
                <div class="alert alert-danger border border-2 border-danger">
                    <i class="fa fa-info-circle"></i> {{ $errors->first() }}
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ $publicacion ? route('publicaciones.update', $publicacion) : route('publicaciones.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @if($publicacion) @method('PUT') @endif

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Título <span class="text-danger">*</span></label>
                            <input type="text" name="titulo" class="form-control" value="{{ old('titulo', $publicacion->titulo ?? '') }}" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Contenido</label>
                            <div id="editor" style="height: 280px;">{!! old('cuerpo', $publicacion->cuerpo ?? '') !!}</div>
                            <input type="hidden" name="cuerpo" id="cuerpo_input">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Link (opcional)</label>
                            <input type="url" name="link" class="form-control" placeholder="https://..." value="{{ old('link', $publicacion->link ?? '') }}">
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Archivos adjuntos (PDF, Word, Excel, PowerPoint, imágenes, video, audio, ZIP)</label>
                            <input type="file" name="archivos[]" class="form-control" multiple accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt,.csv,.zip,.rar,.7z,.jpg,.jpeg,.png,.gif,.webp,.bmp,.svg,.mp4,.webm,.ogg,.mov,.avi,.mkv,.mp3,.wav,.m4a,.aac,.flac">
                            <small class="text-muted">Máximo 50MB por archivo</small>
                        </div>

                        @if($publicacion && $publicacion->archivos->count())
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Archivos actuales</label>
                                <div class="list-group">
                                    @foreach($publicacion->archivos as $archivo)
                                        <div class="list-group-item d-flex align-items-center justify-content-between">
                                            <div class="d-flex align-items-center gap-2">
                                                <i class="fa-solid {{ $archivo->icono() }} text-primary"></i>
                                                <div>
                                                    <div class="fw-semibold small">{{ $archivo->nombre_archivo }}</div>
                                                    <div class="text-muted small">{{ $archivo->tamanoLegible() ?? '' }}</div>
                                                </div>
                                            </div>
                                            <form action="{{ route('publicaciones.archivo.destroy', $archivo) }}" method="POST" onsubmit="return confirm('¿Eliminar este archivo?');">
                                                @csrf @method('DELETE')
                                                <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                            </form>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary" id="btnGuardar">
                                <i class="fa-solid fa-floppy-disk me-2"></i>
                                Guardar publicación
                            </button>
                            <a href="{{ route('publicaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        if (typeof Quill !== 'undefined') {
            var quill = new Quill('#editor', {
                theme: 'snow',
                modules: {
                    toolbar: [
                        [{ 'header': [1, 2, 3, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ 'list': 'ordered'}, { 'list': 'bullet' }],
                        [{ 'align': [] }],
                        ['link', 'blockquote', 'code-block'],
                        ['clean']
                    ]
                }
            });

            var form = document.querySelector('form');
            form.addEventListener('submit', function() {
                var html = quill.root.innerHTML;
                if (html === '<p><br></p>') html = '';
                document.getElementById('cuerpo_input').value = html;
            });
        }
    });
</script>
@endsection
