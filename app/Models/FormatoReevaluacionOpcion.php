<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormatoReevaluacionOpcion extends Model
{
    protected $table = "formato_reevaluacion_opciones";
    protected $fillable = [
        "id_criterio",
        "posicion",
        "etiqueta",
        "valor"
    ];

    public function criterio()
    {
        return $this->belongsTo(FormatoReevaluacionCriterio::class, 'id_criterio');
    }
}