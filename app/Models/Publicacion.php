<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Publicacion extends Model
{
    protected $table = 'publicaciones';

    protected $fillable = [
        'id_admin',
        'titulo',
        'cuerpo',
        'link',
        'posicion',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }

    public function archivos()
    {
        return $this->hasMany(PublicacionArchivo::class, 'id_publicacion');
    }

    public function reacciones()
    {
        return $this->hasMany(PublicacionReaccion::class, 'id_publicacion');
    }

    public function embedUrl(): ?string
    {
        if (!$this->link) {
            return null;
        }

        $url = trim($this->link);

        if (preg_match('~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~i', $url, $m)) {
            return 'https://www.youtube-nocookie.com/embed/'.$m[1];
        }

        if (preg_match('~vimeo\.com/(?:video/)?(\d+)~i', $url, $m)) {
            return 'https://player.vimeo.com/video/'.$m[1];
        }

        return null;
    }
}
