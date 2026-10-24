<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormatoReevaluacionUsuario extends Model
{
    protected $table = "formato_reevaluacion_usuarios";
    protected $fillable = [
        "id_formato",
        "id_user"
    ];

    public function formato()
    {
        return $this->belongsTo(FormatoReevaluacion::class, 'id_formato');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }
}