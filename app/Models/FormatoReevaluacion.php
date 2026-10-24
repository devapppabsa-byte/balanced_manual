<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormatoReevaluacion extends Model
{
    protected $table = "formatos_reevaluacion";
    protected $fillable = [
        "nombre",
        "id_categoria",
        "codigo",
        "version",
        "vigencia",
        "tipo_calculo",
        "umbral_aprobado",
        "umbral_condicionado",
        "pide_planta",
        "pide_departamento",
        "pide_producto",
        "activo",
    ];

    public function categoria()
    {
        return $this->belongsTo(ProveedorCategoria::class, 'id_categoria');
    }

    public function criterios()
    {
        return $this->hasMany(FormatoReevaluacionCriterio::class, 'id_formato')->orderBy('posicion');
    }

    public function usuarios()
    {
        return $this->hasMany(FormatoReevaluacionUsuario::class, 'id_formato');
    }

    public function reevaluaciones()
    {
        return $this->hasMany(ReevaluacionProveedor::class, 'id_formato');
    }

    public function esPorArea(): bool
    {
        if ($this->relationLoaded('criterios')) {
            return $this->criterios->contains(fn ($criterio) => $criterio->id_departamento !== null);
        }

        return $this->criterios()->whereNotNull('id_departamento')->exists();
    }

    public function departamentosParticipantes()
    {
        return $this->criterios()
            ->whereNotNull('id_departamento')
            ->distinct()
            ->pluck('id_departamento');
    }

    public function ponderacionTotal()
    {
        $pesos = $this->criterios()->where('tipo_entrada', 'radio')->pluck('peso');
        $pesoNumero = $this->criterios()->where('tipo_entrada', 'numero')->get()
            ->sum(fn ($c) => $c->peso);

        return $pesos->sum() + $pesoNumero;
    }
}