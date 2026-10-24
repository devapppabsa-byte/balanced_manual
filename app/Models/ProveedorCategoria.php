<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProveedorCategoria extends Model
{
    protected $table = 'proveedor_categorias';
    protected $fillable = ['nombre'];

    public function proveedores()
    {
        return $this->hasMany(Proveedor::class, 'id_categoria');
    }
}
