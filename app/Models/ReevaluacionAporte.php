<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReevaluacionAporte extends Model
{
    protected $table = "reevaluacion_aportes";
    protected $fillable = [
        "id_reevaluacion",
        "id_user",
        "id_departamento",
        "firma",
        "observaciones",
    ];

    public function reevaluacion()
    {
        return $this->belongsTo(ReevaluacionProveedor::class, 'id_reevaluacion');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function departamento()
    {
        return $this->belongsTo(Departamento::class, 'id_departamento');
    }

    public function detalles()
    {
        return $this->hasMany(ReevaluacionDetalle::class, 'id_aporte');
    }
}
