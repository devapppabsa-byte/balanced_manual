<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuraciones';

    protected $fillable = ['clave', 'valor'];

    public static function valor(string $clave, $default = null)
    {
        $configuracion = static::where('clave', $clave)->first();

        return $configuracion ? $configuracion->valor : $default;
    }

    public static function departamentoConAccesoEstadisticas($idDepartamento): bool
    {
        $lista = json_decode(static::valor('estadisticas_reevaluacion_departamentos', '[]'), true) ?? [];
        $lista = array_map('intval', $lista);

        return in_array((int) $idDepartamento, $lista);
    }
}