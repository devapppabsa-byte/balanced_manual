<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class notificacionController extends Controller
{
    public function index()
    {
        $notificaciones = Auth::user()
            ->notifications()
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('user.notificaciones', compact('notificaciones'));
    }

    public function abrir($notificationId)
    {
        $notificacion = Auth::user()->notifications()->findOrFail($notificationId);
        if (is_null($notificacion->read_at)) {
            $notificacion->markAsRead();
        }

        $data = $notificacion->data;
        $publicacionId = $data['publicacion_id'] ?? null;

        if ($publicacionId) {
            return redirect(route('perfil.usuario') . '#publicacion-' . $publicacionId);
        }

        return redirect()->route('user.notificaciones.index');
    }

    public function leerTodas(Request $request)
    {
        Auth::user()->unreadNotifications()->update(['read_at' => now()]);

        return redirect()->route('user.notificaciones.index');
    }
}
