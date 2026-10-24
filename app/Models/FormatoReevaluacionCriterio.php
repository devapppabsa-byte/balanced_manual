<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormatoReevaluacionCriterio extends Model
{
    protected $table = "formato_reevaluacion_criterios";
    protected $fillable = [
        "id_formato",
        "posicion",
        "concepto",
        "tipo_entrada",
        "peso",
        "id_departamento"
    ];

    public function formato()
    {
        return $this->belongsTo(FormatoReevaluacion::class, 'id_formato');
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'id_departamento');
    }

    public function opciones()
    {
        return $this->hasMany(FormatoReevaluacionOpcion::class, 'id_criterio')->orderBy('posicion');
    }

    public function detalles()
    {
        return $this->hasMany(ReevaluacionDetalle::class, 'id_criterio');
    }

    public function getNombreAttribute()
    {
        return $this->concepto;
    }
}