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
}
