<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormatoReevaluacionOpcion extends Model
{
    protected $table = "formato_reevaluacion_opciones";
    public $timestamps = false;

    protected $fillable = [
        "id_criterio",
        "posicion",
        "etiqueta",
        "valor",
        "es_no_aplica",
    ];

    protected $casts = [
        'es_no_aplica' => 'boolean',
    ];

    public function criterio()
    {
        return $this->belongsTo(FormatoReevaluacionCriterio::class, 'id_criterio');
    }
}