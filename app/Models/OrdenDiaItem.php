<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenDiaItem extends Model
{
    protected $table = 'orden_dia_items';

    protected $fillable = [
        'id_orden_dia',
        'tipo',
        'id_referencia',
        'nombre',
        'posicion',
    ];

    protected $casts = [
        'id_referencia' => 'integer',
        'posicion' => 'integer',
    ];

    public function orden()
    {
        return $this->belongsTo(OrdenDia::class, 'id_orden_dia');
    }
}
