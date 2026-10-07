<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recordatorio extends Model
{
    protected $table = 'recordatorios';
    protected $fillable = ['titulo', 'descripcion', 'fecha'];

    protected $casts = [
        'fecha' => 'datetime',
    ];
}