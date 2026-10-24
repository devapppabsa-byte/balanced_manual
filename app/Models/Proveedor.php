<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';
    protected $fillable= ['nombre', 'descripcion', 'id_categoria'];


    public function evaluacion_proveedores(){
        return $this->hasMany(EvaluacionProveedor::class, 'id_proveedor');
    }

    public function categoria(){
        return $this->belongsTo(ProveedorCategoria::class, 'id_categoria');
    }



}
