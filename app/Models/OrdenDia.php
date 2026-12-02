<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrdenDia extends Model
{
    protected $table = 'ordenes_dia';

    protected $fillable = [
        'anio',
        'mes',
        'id_admin',
    ];

    protected $casts = [
        'anio' => 'integer',
        'mes' => 'integer',
    ];

    public function items()
    {
        return $this->hasMany(OrdenDiaItem::class, 'id_orden_dia')->orderBy('posicion');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin');
    }
}
