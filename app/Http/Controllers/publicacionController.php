<?php

namespace App\Http\Controllers;

use App\Mail\NuevaPublicacionMail;
use App\Models\LogBalanced;
use App\Models\Publicacion;
use App\Models\PublicacionArchivo;
use App\Models\User;
use App\Notifications\NuevaPublicacionNotification;
use App\Support\PhpLimits;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Validator as LaravelValidator;

class publicacionController extends Controller
{
    private function extensionesPermitidas(): array
    {
        return [
            'pdf', 'doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx', 'txt', 'csv',
            'zip', 'rar', '7z', 'jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp',
            'mp4', 'webm', 'ogg', 'mp3', 'wav', 'm4a', 'aac', 'flac',
        ];
    }

    private function mimesPermitidos(): string
    {
        return implode(',', $this->extensionesPermitidas());
    }

    private function autorActual(): string
    {
        $admin = auth()->guard('admin')->user();

        return 'Id: ' . $admin->id . ' - ' . $admin->nombre . ' - ' . $admin->puesto;
    }

    private function limpiarCuerpo(?string $cuerpo): ?string
    {
        if ($cuerpo === null || trim($cuerpo) === '') {
            return null;
        }

        $config = \HTMLPurifier_Config::createDefault();
        $config->set('Cache.DefinitionImpl', null);
        $config->set('HTML.Allowed', 'p,br,strong,b,em,i,u,s,ul[style|class],ol[style|class],li[style|class],h1[style|class],h2[style|class],h3[style|class],h4[style|class],blockquote[style|class],pre,code,a[href|title|target|rel],span[style],div[style|class],p[style|class]');
        $config->set('Attr.AllowedFrameTargets', ['_blank']);
        $config->set('CSS.AllowedProperties', ['text-align', 'margin-left', 'padding-left']);
        $config->set('AutoFormat.AutoParagraph', false);
        $config->set('AutoFormat.Linkify', false);
        $config->set('URI.AllowedSchemes', ['http' => true, 'https' => true, 'mailto' => true]);

        $purifier = new \HTMLPurifier($config);
        return $purifier->purify($cuerpo);
    }

    public function index()
    {
        $publicaciones = Publicacion::with(['admin', 'archivos'])
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate(10);

        return view('admin.gestionar_publicaciones', compact('publicaciones'));
    }

    public function create()
    {
        return view('admin.publicaciones_form', [
            'publicacion' => null,
            'limites' => PhpLimits::summary(),
            'extensiones' => $this->extensionesPermitidas(),
        ]);
    }

    public function store(Request $request)
    {
        $autor = $this->autorActual();

        if ($respuesta = $this->validarLimitePost($request)) {
            return $respuesta;
        }

        $validator = $this->validarPublicacion($request);

        if ($validator->fails()) {
            $this->registrarValidacionFallida('crear', $validator);

            return back()->withErrors($validator)->withInput();
        }

        $rutasGuardadas = [];

        try {
            $publicacion = DB::transaction(function () use ($request, &$rutasGuardadas) {
                $publicacion = Publicacion::create([
                    'id_admin' => Auth::guard('admin')->id(),
                    'titulo' => $request->titulo,
                    'cuerpo' => $this->limpiarCuerpo($request->cuerpo),
                    'link' => $request->link,
                    'posicion' => $request->posicion,
                    'published_at' => now(),
                ]);

                $this->guardarArchivos($publicacion, $request->file('archivos', []), $rutasGuardadas);

                return $publicacion;
            });
        } catch (\Throwable $e) {
            $this->limpiarArchivosGuardados($rutasGuardadas);

            return $this->respuestaErrorTecnico($request, $e, 'crear', $autor);
        }

        $this->registrarLog(
            $autor,
            'add',
            "Se creó la publicación: {$publicacion->titulo} (ID: {$publicacion->id})"
        );

        $this->notificarUsuarios($request, $publicacion, $autor);

        return redirect()->route('publicaciones.index')->with('success', 'Publicación creada correctamente.');
    }

    public function edit(Publicacion $publicacion)
    {
        $publicacion->load('archivos');

        return view('admin.publicaciones_form', [
            'publicacion' => $publicacion,
            'limites' => PhpLimits::summary(),
            'extensiones' => $this->extensionesPermitidas(),
        ]);
    }

    public function update(Request $request, Publicacion $publicacion)
    {
        $autor = $this->autorActual();

        if ($respuesta = $this->validarLimitePost($request)) {
            return $respuesta;
        }

        $validator = $this->validarPublicacion($request);

        if ($validator->fails()) {
            $this->registrarValidacionFallida('actualizar', $validator);

            return back()->withErrors($validator)->withInput();
        }

        $rutasGuardadas = [];

        try {
            DB::transaction(function () use ($request, $publicacion, &$rutasGuardadas) {
                $publicacion->update([
                    'titulo' => $request->titulo,
                    'cuerpo' => $this->limpiarCuerpo($request->cuerpo),
                    'link' => $request->link,
                    'posicion' => $request->posicion,
                ]);

                $this->guardarArchivos($publicacion, $request->file('archivos', []), $rutasGuardadas);
            });
        } catch (\Throwable $e) {
            $this->limpiarArchivosGuardados($rutasGuardadas);

            return $this->respuestaErrorTecnico($request, $e, 'actualizar', $autor);
        }

        $this->registrarLog(
            $autor,
            'update',
            "Se actualizó la publicación: {$publicacion->titulo} (ID: {$publicacion->id})"
        );

        return redirect()->route('publicaciones.index')->with('success', 'Publicación actualizada correctamente.');
    }

    public function destroy(Publicacion $publicacion)
    {
        $autor = $this->autorActual();

        $publicacion->load('archivos');
        foreach ($publicacion->archivos as $archivo) {
            if ($archivo->ruta && Storage::disk('local')->exists($archivo->ruta)) {
                Storage::disk('local')->delete($archivo->ruta);
            }
        }

        $titulo = $publicacion->titulo;
        $id = $publicacion->id;
        $publicacion->delete();

        $this->registrarLog(
            $autor,
            'deleted',
            "Se eliminó la publicación: {$titulo} (ID: {$id})"
        );

        return back()->with('eliminado', 'Publicación eliminada correctamente.');
    }

    public function destroyArchivo(PublicacionArchivo $archivo)
    {
        $autor = $this->autorActual();

        if ($archivo->ruta && Storage::disk('local')->exists($archivo->ruta)) {
            Storage::disk('local')->delete($archivo->ruta);
        }

        $archivo->delete();

        $this->registrarLog(
            $autor,
            'deleted',
            "Se eliminó un archivo adjunto de publicación (Archivo ID: {$archivo->id})"
        );

        return back()->with('success', 'Archivo eliminado correctamente.');
    }

    public function verArchivo(PublicacionArchivo $archivo)
    {
        if (!$archivo->publicacion) {
            abort(404);
        }

        $disk = Storage::disk('local');
        if (!$archivo->ruta || !$disk->exists($archivo->ruta)) {
            abort(404);
        }

        $path = $disk->path($archivo->ruta);
        $mime = $archivo->mime;
        if (!$mime || $mime === 'application/octet-stream') {
            $mime = $disk->mimeType($archivo->ruta) ?: 'application/octet-stream';
        }
        if (method_exists($archivo, 'esPdf') && $archivo->esPdf()) {
            $mime = 'application/pdf';
        }
        if (method_exists($archivo, 'esVideo') && $archivo->esVideo()) {
            if ($mime === 'application/octet-stream') {
                $mime = $disk->mimeType($archivo->ruta) ?: $mime;
            }
        }

        return response()->file($path, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline; filename="' . addslashes($archivo->nombre_archivo) . '"',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function descargarArchivo(PublicacionArchivo $archivo)
    {
        if (!$archivo->publicacion) {
            abort(404);
        }

        $disk = Storage::disk('local');
        if (!$archivo->ruta || !$disk->exists($archivo->ruta)) {
            abort(404);
        }

        $path = $disk->path($archivo->ruta);
        $mime = $archivo->mime ?: 'application/octet-stream';

        return response()->download($path, $archivo->nombre_archivo, [
            'Content-Type' => $mime,
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    private function reglasPublicacion(): array
    {
        $reglas = [
            'titulo' => 'required|string|max:255',
            'cuerpo' => 'nullable|string',
            'link' => 'nullable|url:http,https|max:500',
            'posicion' => 'required|in:centro,derecha',
            'archivos' => 'nullable|array',
            'archivos.*' => 'bail|nullable|file|max:' . (int) (PhpLimits::appMaxFileBytes() / 1024) . '|mimes:' . $this->mimesPermitidos() . '|extensions:' . $this->mimesPermitidos(),
            'notificar_usuarios' => 'nullable|boolean',
        ];

        $maxArchivos = PhpLimits::maxFileUploads();

        if ($maxArchivos > 0) {
            $reglas['archivos'] = 'nullable|array|max:' . $maxArchivos;
        }

        return $reglas;
    }

    private function mensajesPublicacion(): array
    {
        return [
            'titulo.required' => 'El título es obligatorio.',
            'titulo.string' => 'El título debe ser texto.',
            'titulo.max' => 'El título no puede superar los 255 caracteres.',
            'cuerpo.string' => 'El contenido debe ser texto válido.',
            'link.url' => 'El enlace debe ser una URL válida con http o https.',
            'link.max' => 'El enlace no puede superar los 500 caracteres.',
            'posicion.required' => 'Selecciona la posición de la publicación en el muro.',
            'posicion.in' => 'La posición seleccionada no es válida.',
            'archivos.array' => 'Los archivos adjuntos no tienen un formato válido.',
            'archivos.max' => 'Puedes adjuntar como máximo :max archivos.',
            'archivos.*.file' => 'El :attribute no es un archivo válido.',
            'archivos.*.uploaded' => 'El :attribute no se pudo subir. Revisa el tamaño y los límites del servidor.',
            'archivos.*.max' => 'El :attribute supera el máximo permitido de ' . PhpLimits::format(PhpLimits::appMaxFileBytes()) . '.',
            'archivos.*.mimes' => 'El :attribute tiene un tipo no permitido. Tipos permitidos: PDF, Word, Excel, PowerPoint, TXT, CSV, ZIP, RAR, 7Z, imágenes, video y audio.',
            'archivos.*.extensions' => 'El :attribute tiene una extensión no permitida. Extensiones permitidas: PDF, Word, Excel, PowerPoint, TXT, CSV, ZIP, RAR, 7Z, imágenes, video y audio.',
            'notificar_usuarios.boolean' => 'El valor de la notificación no es válido.',
        ];
    }

    private function atributosPublicacion(Request $request): array
    {
        $atributos = [
            'titulo' => 'título',
            'cuerpo' => 'contenido',
            'link' => 'enlace',
            'posicion' => 'posición',
            'archivos' => 'archivos adjuntos',
            'notificar_usuarios' => 'notificación',
        ];

        foreach ($this->archivosDeRequest($request) as $indice => $archivo) {
            $atributos['archivos.' . $indice] = 'archivo "' . $archivo->getClientOriginalName() . '"';
        }

        return $atributos;
    }

    private function validarPublicacion(Request $request): LaravelValidator
    {
        $validator = Validator::make(
            $request->all(),
            $this->reglasPublicacion(),
            $this->mensajesPublicacion(),
            $this->atributosPublicacion($request)
        );

        $validator->after(function (LaravelValidator $validator) use ($request) {
            foreach ($this->archivosDeRequest($request) as $indice => $archivo) {
                $error = $archivo->getError();

                if ($error === UPLOAD_ERR_OK) {
                    continue;
                }

                $clave = 'archivos.' . $indice;
                $validator->errors()->forget($clave);
                $validator->errors()->add($clave, $this->mensajeErrorSubida($error, $archivo->getClientOriginalName()));
            }
        });

        return $validator;
    }

    private function mensajeErrorSubida(int $error, string $nombre): string
    {
        $limite = PhpLimits::uploadMaxBytes() > 0
            ? PhpLimits::format(PhpLimits::uploadMaxBytes())
            : (ini_get('upload_max_filesize') ?: 'desconocido');

        return match ($error) {
            UPLOAD_ERR_INI_SIZE => "El archivo \"{$nombre}\" supera el límite del servidor de {$limite} por archivo (upload_max_filesize). Reduce el archivo o solicita aumentar el límite.",
            UPLOAD_ERR_FORM_SIZE => "El archivo \"{$nombre}\" supera el límite permitido por el formulario.",
            UPLOAD_ERR_PARTIAL => "El archivo \"{$nombre}\" se subió parcialmente. Intenta de nuevo.",
            UPLOAD_ERR_NO_FILE => "No se recibió el archivo \"{$nombre}\".",
            UPLOAD_ERR_NO_TMP_DIR => "El servidor no tiene una carpeta temporal configurada para subir \"{$nombre}\".",
            UPLOAD_ERR_CANT_WRITE => "El servidor no pudo escribir \"{$nombre}\" en el disco.",
            UPLOAD_ERR_EXTENSION => "Una extensión de PHP detuvo la subida de \"{$nombre}\".",
            default => "No se pudo subir \"{$nombre}\" (código de error {$error}).",
        };
    }

    private function validarLimitePost(Request $request): ?RedirectResponse
    {
        $contenidoLength = (int) $request->server('CONTENT_LENGTH', 0);
        $postMax = PhpLimits::postMaxBytes();

        if ($contenidoLength <= 0 || $postMax <= 0 || $contenidoLength <= $postMax) {
            return null;
        }

        Log::warning('Envío rechazado por post_max_size', [
            'admin_id' => Auth::guard('admin')->id(),
            'content_length' => $contenidoLength,
            'post_max_size' => ini_get('post_max_size'),
            'ip' => $request->ip(),
        ]);

        return back()->withErrors([
            'archivos' => 'El envío pesa ' . PhpLimits::format($contenidoLength) . ' y el servidor acepta máximo ' . (ini_get('post_max_size') ?: 'desconocido') . ' por envío (post_max_size). Reduce el tamaño total de los archivos o solicita aumentar el límite. Vuelve a seleccionar los archivos.',
        ])->withInput();
    }

    private function guardarArchivos(Publicacion $publicacion, mixed $archivos, array &$rutasGuardadas): void
    {
        foreach ($this->normalizarArchivos($archivos) as $archivo) {
            if (!$archivo->isValid()) {
                continue;
            }

            $ruta = $archivo->store('publicaciones', 'local');

            if (!$ruta) {
                throw new \RuntimeException('No se pudo guardar el archivo "' . $archivo->getClientOriginalName() . '" en el disco.');
            }

            $rutasGuardadas[] = $ruta;

            PublicacionArchivo::create([
                'id_publicacion' => $publicacion->id,
                'nombre_archivo' => $archivo->getClientOriginalName(),
                'ruta' => $ruta,
                'mime' => $archivo->getMimeType(),
                'tamano' => $archivo->getSize(),
            ]);
        }
    }

    private function limpiarArchivosGuardados(array $rutas): void
    {
        foreach (array_unique($rutas) as $ruta) {
            if ($ruta && Storage::disk('local')->exists($ruta)) {
                Storage::disk('local')->delete($ruta);
            }
        }
    }

    private function archivosDeRequest(Request $request): array
    {
        return $this->normalizarArchivos($request->file('archivos', []));
    }

    private function normalizarArchivos(mixed $archivos): array
    {
        if ($archivos instanceof UploadedFile) {
            return [$archivos];
        }

        return is_array($archivos)
            ? array_values(array_filter($archivos, fn ($archivo) => $archivo instanceof UploadedFile))
            : [];
    }

    private function notificarUsuarios(Request $request, Publicacion $publicacion, string $autor): void
    {
        if (!$request->boolean('notificar_usuarios')) {
            return;
        }

        $emails = collect();
        $totalUsuarios = 0;

        try {
            User::query()->whereNotNull('email')->where('email', '<>', '')->chunkById(500, function ($usuarios) use ($publicacion, &$emails, &$totalUsuarios) {
                $totalUsuarios += $usuarios->count();
                $emails = $emails->merge($usuarios->pluck('email'));
                Notification::send($usuarios, new NuevaPublicacionNotification($publicacion));
            });

            $this->registrarLog(
                $autor,
                'notify',
                "Se notificaron {$totalUsuarios} usuarios sobre la publicación: {$publicacion->titulo} (ID: {$publicacion->id})"
            );
        } catch (\Throwable $e) {
            report($e);
            Log::error('Error al crear notificaciones de publicación', [
                'publicacion_id' => $publicacion->id,
                'exception' => $e,
            ]);
        }

        $emails = $emails
            ->filter(fn ($email) => filter_var($email, FILTER_VALIDATE_EMAIL))
            ->map(fn ($email) => trim($email))
            ->unique(fn ($email) => strtolower($email))
            ->values();

        if ($emails->isEmpty()) {
            Log::warning('No hay correos válidos para enviar el correo de publicación', [
                'publicacion_id' => $publicacion->id,
            ]);
            return;
        }

        try {
            Mail::to($emails->all())->send(new NuevaPublicacionMail($publicacion));

            $this->registrarLog(
                $autor,
                'notify',
                "Se envió un correo único a {$emails->count()} destinatarios sobre la publicación: {$publicacion->titulo} (ID: {$publicacion->id})"
            );
        } catch (\Throwable $e) {
            report($e);
            Log::error('Error al enviar correo único de publicación', [
                'publicacion_id' => $publicacion->id,
                'destinatarios' => $emails->count(),
                'exception' => $e,
            ]);

            $this->registrarLog(
                $autor,
                'error_notify',
                "Error al enviar correo a {$emails->count()} destinatarios sobre la publicación: {$publicacion->titulo} (ID: {$publicacion->id})"
            );
        }
    }

    private function registrarLog(string $autor, string $accion, string $descripcion): void
    {
        try {
            LogBalanced::create([
                'autor' => $autor,
                'accion' => $accion,
                'descripcion' => $descripcion,
                'ip' => request()->ip(),
            ]);
        } catch (\Throwable $e) {
            Log::error('No se pudo registrar el log de publicación', [
                'accion' => $accion,
                'exception' => $e,
            ]);
        }
    }

    private function registrarValidacionFallida(string $accion, LaravelValidator $validator): void
    {
        Log::warning('Validación fallida al ' . $accion . ' publicación', [
            'admin_id' => Auth::guard('admin')->id(),
            'errores' => $validator->errors()->all(),
            'ip' => request()->ip(),
        ]);
    }

    private function respuestaErrorTecnico(Request $request, \Throwable $e, string $accion, string $autor): RedirectResponse
    {
        $referencia = 'PUB-' . strtoupper(Str::random(8));

        Log::error('Error al ' . $accion . ' publicación', [
            'referencia' => $referencia,
            'admin_id' => Auth::guard('admin')->id(),
            'titulo' => $request->input('titulo'),
            'archivos' => collect($this->archivosDeRequest($request))
                ->map(fn ($archivo) => $archivo->getClientOriginalName())
                ->values()
                ->all(),
            'exception' => $e,
        ]);

        $this->registrarLog(
            $autor,
            $accion === 'crear' ? 'error_add' : 'error_update',
            "Error al {$accion} publicación ({$referencia}): " . $e->getMessage()
        );

        return back()->withErrors([
            'general' => "No se pudo {$accion} la publicación. Código de referencia: {$referencia}. Revisa los archivos adjuntos o contacta al administrador.",
        ])->withInput();
    }
}
