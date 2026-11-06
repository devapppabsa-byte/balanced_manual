<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PublicacionReaccion extends Model
{
    use HasFactory;

    protected $table = 'publicacion_reacciones';

    protected $fillable = [
        'id_publicacion',
        'id_user',
        'tipo',
    ];

    public function publicacion()
    {
        return $this->belongsTo(Publicacion::class, 'id_publicacion');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}
