<?php

namespace App\Notifications;

use App\Models\Publicacion;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NuevaPublicacionNotification extends Notification
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(public Publicacion $publicacion)
    {
        //
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $titulo = $this->publicacion->titulo ?: 'Nueva publicación';
        $mensaje = $this->publicacion->cuerpo ? Str::limit(strip_tags($this->publicacion->cuerpo), 140) : '';

        return [
            'publicacion_id' => $this->publicacion->id,
            'titulo' => $titulo,
            'mensaje' => $mensaje,
            'posicion' => $this->publicacion->posicion,
            'icono' => $this->publicacion->icono ?? null,
        ];
    }
}
