<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReevaluacionProveedor extends Model
{
    protected $table = "reevaluaciones_proveedores";
    protected $fillable = [
        "id_formato",
        "id_user",
        "id_proveedor",
        "proveedor_nombre",
        "departamento",
        "planta",
        "producto",
        "firma",
        "estado",
        "fecha_evaluacion",
        "calificacion_total",
        "dictamen",
        "observaciones"
    ];

    public function folioCodigo(): string
    {
        return str_pad((string) $this->id, 5, '0', STR_PAD_LEFT);
    }

    protected $casts = [
        'fecha_evaluacion' => 'date',
    ];

    public function formato()
    {
        return $this->belongsTo(FormatoReevaluacion::class, 'id_formato');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'id_proveedor');
    }

    public function detalles()
    {
        return $this->hasMany(ReevaluacionDetalle::class, 'id_reevaluacion');
    }

    public function aportes()
    {
        return $this->hasMany(ReevaluacionAporte::class, 'id_reevaluacion');
    }

    public function estaCompleto()
    {
        return $this->estado === 'completado';
    }

    public function departamentosInvolucrados()
    {
        return $this->formato->criterios
            ->pluck('departamento')
            ->filter()
            ->unique('id')
            ->values();
    }

    public function departamentosCompletados()
    {
        return $this->aportes->pluck('id_departamento')->unique()->values();
    }
}