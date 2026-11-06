@extends('plantilla')
@section('title', $publicacion ? 'Editar publicación' : 'Nueva publicación')

@section('contenido')

@php
    $extensionesPermitidas = $extensiones ?? [];
    $limitesServidor = $limites ?? [];
    $uploadMaxLabel = $limitesServidor['upload_max_filesize'] ?? 'desconocido';
    $postMaxLabel = $limitesServidor['post_max_size'] ?? 'desconocido';
    $maxArchivos = (int) ($limitesServidor['max_file_uploads'] ?? 0);
    $maxArchivosLabel = $maxArchivos > 0 ? $maxArchivos : 'sin límite';
    $erroresArchivos = collect($errors->getMessages())
        ->filter(fn ($mensajes, $clave) => $clave === 'archivos' || str_starts_with($clave, 'archivos.'))
        ->flatten()
        ->values();
    $erroresGenerales = collect($errors->getMessages())
        ->reject(fn ($mensajes, $clave) => $clave === 'archivos' || str_starts_with($clave, 'archivos.'))
        ->flatten()
        ->values();
    $tieneErrorArchivos = $erroresArchivos->isNotEmpty();
@endphp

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
                    <h5 class="fw-bold mb-2">
                        <i class="fa-solid fa-triangle-exclamation me-2"></i>
                        No se pudo {{ $publicacion ? 'actualizar' : 'crear' }} la publicación
                    </h5>

                    @if ($erroresGenerales->isNotEmpty())
                        <p class="mb-2">Corrige los siguientes puntos:</p>
                        <ul class="mb-2 ps-3">
                            @foreach ($erroresGenerales as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif

                    @if ($tieneErrorArchivos)
                        <p class="mb-0">Revisa los archivos adjuntos en la sección correspondiente.</p>
                        <div class="small mt-2">Si habías seleccionado archivos, vuelve a seleccionarlos después de corregir el error.</div>
                    @endif
                </div>
            @endif

            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    @php
                        $posicionActual = old('posicion', $publicacion->posicion ?? 'centro');
                        if (!in_array($posicionActual, ['centro', 'derecha'], true)) {
                            $posicionActual = 'centro';
                        }
                    @endphp

                    <form id="publicacionForm" action="{{ $publicacion ? route('publicaciones.update', $publicacion) : route('publicaciones.store') }}" method="POST" enctype="multipart/form-data" novalidate>
                        @csrf
                        @if($publicacion) @method('PUT') @endif

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Título <span class="text-danger">*</span></label>
                            <input type="text" name="titulo" class="form-control @error('titulo') is-invalid @enderror" value="{{ old('titulo', $publicacion->titulo ?? '') }}" required>
                            @error('titulo')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Posición en el muro <span class="text-danger">*</span></label>
                            <div class="row g-2">
                                <div class="col-12 col-md-6">
                                    <div class="form-check border rounded-3 p-3 h-100 @error('posicion') border-danger @enderror">
                                        <input class="form-check-input" type="radio" name="posicion" id="posicion_centro" value="centro" {{ $posicionActual === 'centro' ? 'checked' : '' }} required>
                                        <label class="form-check-label w-100" for="posicion_centro">
                                            <span class="fw-semibold"><i class="fa-solid fa-align-center me-2"></i>Centro</span>
                                            <small class="d-block text-muted">Columna principal (col-8)</small>
                                        </label>
                                    </div>
                                </div>
                                <div class="col-12 col-md-6">
                                    <div class="form-check border rounded-3 p-3 h-100 @error('posicion') border-danger @enderror">
                                        <input class="form-check-input" type="radio" name="posicion" id="posicion_derecha" value="derecha" {{ $posicionActual === 'derecha' ? 'checked' : '' }} required>
                                        <label class="form-check-label w-100" for="posicion_derecha">
                                            <span class="fw-semibold"><i class="fa-solid fa-align-right me-2"></i>Derecha</span>
                                            <small class="d-block text-muted">Columna lateral (col-4)</small>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            @error('posicion')
                                <div class="text-danger small mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        @if(!$publicacion)
                            <div class="mb-4">
                                <label class="form-label fw-semibold">Notificación</label>
                                <div class="form-check form-switch">
                                    <input class="form-check-input @error('notificar_usuarios') is-invalid @enderror" type="checkbox" role="switch" id="notificar_usuarios" name="notificar_usuarios" value="1" {{ old('notificar_usuarios') ? 'checked' : '' }}>
                                    <label class="form-check-label" for="notificar_usuarios">Notificar a todos los usuarios registrados</label>
                                </div>
                                @error('notificar_usuarios')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Se enviará notificación interna y correo a todos los usuarios.</small>
                            </div>
                        @endif

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Contenido</label>
                            <div id="editor" style="height: 280px;">{!! old('cuerpo', $publicacion->cuerpo ?? '') !!}</div>
                            <input type="hidden" name="cuerpo" id="cuerpo_input">
                            @error('cuerpo')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Link (opcional, YouTube/Vimeo se muestra embebido)</label>
                            <input type="url" name="link" class="form-control @error('link') is-invalid @enderror" placeholder="https://..." value="{{ old('link', $publicacion->link ?? '') }}">
                            @error('link')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Archivos adjuntos (PDF, Word, Excel, PowerPoint, imágenes, video, audio, ZIP)</label>
                            <input type="file" name="archivos[]" id="archivos" class="form-control @if ($tieneErrorArchivos) is-invalid @endif" multiple accept="{{ collect($extensionesPermitidas)->map(fn ($extension) => '.' . $extension)->implode(',') }}">
                            <small class="text-muted d-block mt-1">
                                Límite de la aplicación: 100 MB por archivo.
                                Límite actual del servidor: {{ $uploadMaxLabel }} por archivo y {{ $postMaxLabel }} por envío.
                                Máximo {{ $maxArchivosLabel }} archivos.
                            </small>

                            @if ($tieneErrorArchivos)
                                <div class="alert alert-danger mt-2 mb-0">
                                    <div class="fw-semibold mb-1">
                                        <i class="fa-solid fa-file-circle-exclamation me-1"></i>
                                        Errores en los archivos adjuntos
                                    </div>
                                    <ul class="mb-0 ps-3">
                                        @foreach ($erroresArchivos as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <div id="archivosErrores" class="alert alert-danger d-none mt-2 mb-0" role="alert"></div>

                            <div class="alert alert-info mt-2 mb-0 small">
                                <div class="fw-semibold mb-1">
                                    <i class="fa-solid fa-circle-info me-1"></i>
                                    Límites actuales del servidor
                                </div>
                                <ul class="mb-1 ps-3">
                                    <li>Por archivo: <strong>{{ $uploadMaxLabel }}</strong> (upload_max_filesize)</li>
                                    <li>Total por envío: <strong>{{ $postMaxLabel }}</strong> (post_max_size)</li>
                                    <li>Máximo de archivos: <strong>{{ $maxArchivosLabel }}</strong> (max_file_uploads)</li>
                                </ul>
                                <div>La aplicación permite hasta 100 MB por archivo, pero el servidor limita cada archivo a {{ $uploadMaxLabel }} y el envío total a {{ $postMaxLabel }}.</div>
                            </div>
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
                                            <button type="submit" form="archivoEliminar{{ $archivo->id }}" class="btn btn-sm btn-outline-danger" onclick="return confirm('¿Eliminar este archivo?');">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endif

                        <div class="d-flex gap-2">
                            <button type="submit" form="publicacionForm" class="btn btn-primary" id="btnGuardar">
                                <i class="fa-solid fa-floppy-disk me-2"></i>
                                Guardar publicación
                            </button>
                            <a href="{{ route('publicaciones.index') }}" class="btn btn-outline-secondary">Cancelar</a>
                        </div>
                    </form>

                    @if($publicacion && $publicacion->archivos->count())
                        @foreach($publicacion->archivos as $archivo)
                            <form id="archivoEliminar{{ $archivo->id }}" action="{{ route('publicaciones.archivo.destroy', $archivo) }}" method="POST" class="d-none">
                                @csrf
                                @method('DELETE')
                            </form>
                        @endforeach
                    @endif
                </div>
            </div>

        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        var form = document.getElementById('publicacionForm');
        var editorEl = document.getElementById('editor');
        var cuerpoInput = document.getElementById('cuerpo_input');

        if (typeof Quill !== 'undefined' && editorEl) {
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

            if (form) {
                form.addEventListener('submit', function() {
                    var html = quill.root.innerHTML;
                    if (html === '<p><br></p>') html = '';
                    if (cuerpoInput) cuerpoInput.value = html;
                });
            }
        } else if (form && editorEl && cuerpoInput) {
            form.addEventListener('submit', function() {
                cuerpoInput.value = editorEl.innerHTML;
            });
        }
    });
</script>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var form = document.getElementById('publicacionForm');
        var archivosInput = document.getElementById('archivos');
        var archivosErrores = document.getElementById('archivosErrores');
        var limites = @json($limitesServidor);
        var extensiones = @json($extensionesPermitidas);
        var appMaxBytes = Number(limites.app_max_bytes || 104857600);
        var maxBytesPorArchivo = Number(limites.effective_max_file_bytes || appMaxBytes);
        var postMaxBytes = Number(limites.post_max_bytes || 0);
        var maxArchivos = Number(limites.max_file_uploads || 0);

        function escapeHtml(valor) {
            return String(valor)
                .replaceAll('&', '&amp;')
                .replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;')
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#039;');
        }

        function formatBytes(bytes) {
            if (bytes >= 1024 * 1024 * 1024) {
                return (bytes / (1024 * 1024 * 1024)).toFixed(2) + ' GB';
            }

            if (bytes >= 1024 * 1024) {
                return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
            }

            if (bytes >= 1024) {
                return (bytes / 1024).toFixed(2) + ' KB';
            }

            return bytes + ' B';
        }

        function validarArchivos() {
            if (!archivosInput || !archivosErrores) {
                return true;
            }

            var errores = [];
            var archivos = Array.from(archivosInput.files || []);
            var total = 0;

            if (maxArchivos > 0 && archivos.length > maxArchivos) {
                errores.push('Seleccionaste ' + archivos.length + ' archivos. El máximo permitido es ' + maxArchivos + '.');
            }

            archivos.forEach(function (archivo) {
                total += archivo.size;

                var partes = archivo.name.split('.');
                var extension = partes.length > 1 ? partes.pop().toLowerCase() : '';

                if (extensiones.length && !extensiones.includes(extension)) {
                    errores.push('El archivo "' + archivo.name + '" tiene una extensión no permitida' + (extension ? ' (.' + extension + ')' : '') + '.');
                }

                if (maxBytesPorArchivo > 0 && archivo.size > maxBytesPorArchivo) {
                    errores.push('El archivo "' + archivo.name + '" pesa ' + formatBytes(archivo.size) + ' y el límite por archivo es ' + formatBytes(maxBytesPorArchivo) + '.');
                }

                if (archivo.size === 0) {
                    errores.push('El archivo "' + archivo.name + '" está vacío.');
                }
            });

            if (postMaxBytes > 0 && total > postMaxBytes) {
                errores.push('La suma de los archivos es ' + formatBytes(total) + ' y el límite total por envío es ' + formatBytes(postMaxBytes) + '.');
            }

            if (errores.length) {
                archivosErrores.classList.remove('d-none');
                archivosErrores.innerHTML = '<div class="fw-semibold mb-1">Revisa los archivos adjuntos:</div><ul class="mb-0 ps-3">' + errores.map(function (error) {
                    return '<li>' + escapeHtml(error) + '</li>';
                }).join('') + '</ul>';

                return false;
            }

            archivosErrores.classList.add('d-none');
            archivosErrores.innerHTML = '';

            return true;
        }

        if (archivosInput) {
            archivosInput.addEventListener('change', validarArchivos);
        }

        if (form) {
            form.addEventListener('submit', function (evento) {
                if (validarArchivos()) {
                    return;
                }

                evento.preventDefault();
                evento.stopImmediatePropagation();

                var boton = form.querySelector('button[type="submit"]');

                if (boton) {
                    boton.disabled = false;
                }

                form.classList.remove('loading');

                setTimeout(function () {
                    if (boton) {
                        boton.disabled = false;
                    }

                    form.classList.remove('loading');
                }, 0);

                if (archivosInput) {
                    archivosInput.focus();
                }
            });
        }
    });
</script>
@endsection
