<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReevaluacionDetalle extends Model
{
    protected $table = "reevaluacion_detalles";
    protected $fillable = [
        "id_reevaluacion",
        "id_aporte",
        "id_criterio",
        "id_opcion",
        "puntos_obtenidos",
        "numero_fila",
        "datos"
    ];

    protected $casts = [
        'datos' => 'array',
    ];

    public function reevaluacion()
    {
        return $this->belongsTo(ReevaluacionProveedor::class, 'id_reevaluacion');
    }

    public function aporte()
    {
        return $this->belongsTo(ReevaluacionAporte::class, 'id_aporte');
    }

    public function criterio()
    {
        return $this->belongsTo(FormatoReevaluacionCriterio::class, 'id_criterio');
    }

    public function opcion()
    {
        return $this->belongsTo(FormatoReevaluacionOpcion::class, 'id_opcion');
    }
}