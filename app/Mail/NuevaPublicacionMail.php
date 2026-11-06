<?php

namespace App\Mail;

use App\Models\Publicacion;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Str;

class NuevaPublicacionMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Publicacion $publicacion)
    {
    }

    public function envelope(): Envelope
    {
        $fromAddress = config('mail.from.address');
        $fromName = config('mail.from.name') ?: 'Balanced';

        return new Envelope(
            from: new Address($fromAddress, $fromName),
            subject: 'Nueva publicación: ' . ($this->publicacion->titulo ?: 'Nueva publicación'),
        );
    }

    public function content(): Content
    {
        $url = rtrim(config('app.url'), '/') . '/perfil_usuario#publicacion-' . $this->publicacion->id;
        $appUrl = rtrim(config('app.url'), '/');
        $titulo = $this->publicacion->titulo ?: 'Nueva publicación';
        $mensaje = '';

        if (!empty($this->publicacion->cuerpo)) {
            $texto = html_entity_decode(strip_tags($this->publicacion->cuerpo), ENT_QUOTES, 'UTF-8');
            $texto = trim(preg_replace('/\s+/u', ' ', $texto));
            if ($texto !== '') {
                $mensaje = Str::limit($texto, 180);
            }
        }

        return new Content(
            view: 'emails.nueva-publicacion',
            with: [
                'nombre' => '',
                'titulo' => $titulo,
                'mensaje' => $mensaje,
                'url' => $url,
                'appUrl' => $appUrl,
                'anio' => now()->year,
            ],
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
