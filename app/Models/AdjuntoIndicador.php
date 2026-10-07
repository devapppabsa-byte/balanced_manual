<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AdjuntoIndicador extends Model
{

    protected $table = 'adjuntos_indicadores';
    protected $fillable = ['nombre_archivo', 'evidencia', 'id_movimiento', 'id_indicador'];


    public function indicador(){

        return $this->belongsTo(Indicador::class, 'id_indicador');
   
    }



}