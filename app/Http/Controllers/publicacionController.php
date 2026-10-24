<?php

namespace App\Http\Controllers;

use App\Models\LogBalanced;
use App\Models\Publicacion;
use App\Models\PublicacionArchivo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class publicacionController extends Controller
{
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
        return view('admin.publicaciones_form', ['publicacion' => null]);
    }

    public function store(Request $request)
    {
        $autor = 'Id: ' . auth()->guard('admin')->user()->id . ' - ' . auth()->guard('admin')->user()->nombre . ' - ' . auth()->guard('admin')->user()->puesto;

        $request->validate([
            'titulo' => 'required|string|max:255',
            'cuerpo' => 'nullable|string',
            'link' => 'nullable|url|max:500',
            'archivos.*' => 'nullable|file|max:51200',
        ]);

        $publicacion = Publicacion::create([
            'id_admin' => Auth::guard('admin')->id(),
            'titulo' => $request->titulo,
            'cuerpo' => $request->cuerpo,
            'link' => $request->link,
            'published_at' => now(),
        ]);

        if ($request->hasFile('archivos')) {
            foreach ($request->file('archivos') as $archivo) {
                if ($archivo && $archivo->isValid()) {
                    $ruta = $archivo->store('publicaciones', 'public');
                    PublicacionArchivo::create([
                        'id_publicacion' => $publicacion->id,
                        'nombre_archivo' => $archivo->getClientOriginalName(),
                        'ruta' => $ruta,
                        'mime' => $archivo->getMimeType(),
                        'tamano' => $archivo->getSize(),
                    ]);
                }
            }
        }

        LogBalanced::create([
            'autor' => $autor,
            'accion' => 'add',
            'descripcion' => "Se creó la publicación: {$publicacion->titulo} (ID: {$publicacion->id})",
            'ip' => request()->ip(),
        ]);

        return redirect()->route('publicaciones.index')->with('success', 'Publicación creada correctamente.');
    }

    public function edit(Publicacion $publicacion)
    {
        $publicacion->load('archivos');
        return view('admin.publicaciones_form', compact('publicacion'));
    }

    public function update(Request $request, Publicacion $publicacion)
    {
        $autor = 'Id: ' . auth()->guard('admin')->user()->id . ' - ' . auth()->guard('admin')->user()->nombre . ' - ' . auth()->guard('admin')->user()->puesto;

        $request->validate([
            'titulo' => 'required|string|max:255',
            'cuerpo' => 'nullable|string',
            'link' => 'nullable|url|max:500',
            'archivos.*' => 'nullable|file|max:51200',
        ]);

        $publicacion->update([
            'titulo' => $request->titulo,
            'cuerpo' => $request->cuerpo,
            'link' => $request->link,
        ]);

        if ($request->hasFile('archivos')) {
            foreach ($request->file('archivos') as $archivo) {
                if ($archivo && $archivo->isValid()) {
                    $ruta = $archivo->store('publicaciones', 'public');
                    PublicacionArchivo::create([
                        'id_publicacion' => $publicacion->id,
                        'nombre_archivo' => $archivo->getClientOriginalName(),
                        'ruta' => $ruta,
                        'mime' => $archivo->getMimeType(),
                        'tamano' => $archivo->getSize(),
                    ]);
                }
            }
        }

        LogBalanced::create([
            'autor' => $autor,
            'accion' => 'update',
            'descripcion' => "Se actualizó la publicación: {$publicacion->titulo} (ID: {$publicacion->id})",
            'ip' => request()->ip(),
        ]);

        return redirect()->route('publicaciones.index')->with('success', 'Publicación actualizada correctamente.');
    }

    public function destroy(Publicacion $publicacion)
    {
        $autor = 'Id: ' . auth()->guard('admin')->user()->id . ' - ' . auth()->guard('admin')->user()->nombre . ' - ' . auth()->guard('admin')->user()->puesto;

        $publicacion->load('archivos');
        foreach ($publicacion->archivos as $archivo) {
            if ($archivo->ruta && Storage::disk('public')->exists($archivo->ruta)) {
                Storage::disk('public')->delete($archivo->ruta);
            }
        }

        $titulo = $publicacion->titulo;
        $id = $publicacion->id;
        $publicacion->delete();

        LogBalanced::create([
            'autor' => $autor,
            'accion' => 'deleted',
            'descripcion' => "Se eliminó la publicación: {$titulo} (ID: {$id})",
            'ip' => request()->ip(),
        ]);

        return back()->with('eliminado', 'Publicación eliminada correctamente.');
    }

    public function destroyArchivo(PublicacionArchivo $archivo)
    {
        $autor = 'Id: ' . auth()->guard('admin')->user()->id . ' - ' . auth()->guard('admin')->user()->nombre . ' - ' . auth()->guard('admin')->user()->puesto;

        if ($archivo->ruta && Storage::disk('public')->exists($archivo->ruta)) {
            Storage::disk('public')->delete($archivo->ruta);
        }

        $archivo->delete();

        LogBalanced::create([
            'autor' => $autor,
            'accion' => 'deleted',
            'descripcion' => "Se eliminó un archivo adjunto de publicación (Archivo ID: {$archivo->id})",
            'ip' => request()->ip(),
        ]);

        return back()->with('success', 'Archivo eliminado correctamente.');
    }
}
