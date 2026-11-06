<?php

namespace Database\Seeders;

use App\Models\FormatoReevaluacion;
use App\Models\FormatoReevaluacionCriterio;
use App\Models\ProveedorCategoria;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ServicioLaboratorioSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $categoria = ProveedorCategoria::firstOrCreate([
                'nombre' => 'Servicio de Laboratorio',
            ]);

            $formato = FormatoReevaluacion::updateOrCreate(
                ['codigo' => 'FO/GP/CP/005/06'],
                [
                    'nombre' => 'Servicio de Laboratorio',
                    'id_categoria' => $categoria->id,
                    'version' => '05',
                    'vigencia' => 'Septiembre 2026',
                    'tipo_calculo' => 'puntos',
                    'umbral_aprobado' => 80,
                    'umbral_condicionado' => 60,
                    'pide_planta' => false,
                    'pide_departamento' => false,
                    'pide_producto' => true,
                    'activo' => true,
                ]
            );

            if ($formato->reevaluaciones()->exists()) {
                $this->command->warn("El formato FO/GP/CP/005/06 ya tiene reevaluaciones registradas. No se recrearán criterios.");
                $this->command->info("Categoría: {$categoria->nombre} (id: {$categoria->id}), Formato: {$formato->nombre} (FO/GP/CP/005/06, v{$formato->version}, {$formato->vigencia})");
                return;
            }

            $formato->criterios()->delete();

            FormatoReevaluacionCriterio::create([
                'id_formato' => $formato->id,
                'posicion' => 1,
                'concepto' => 'Precisión en el valor del resultado',
                'tipo_entrada' => 'numero',
                'peso' => 50,
                'id_departamento' => null,
            ]);

            FormatoReevaluacionCriterio::create([
                'id_formato' => $formato->id,
                'posicion' => 2,
                'concepto' => 'Tiempo de entrega',
                'tipo_entrada' => 'numero',
                'peso' => 50,
                'id_departamento' => null,
            ]);

            $this->command->info("Categoría: {$categoria->nombre} (id: {$categoria->id})");
            $this->command->info("Formato: {$formato->nombre} (FO/GP/CP/005/06), versión {$formato->version}, vigencia {$formato->vigencia}, tipo_calculo {$formato->tipo_calculo}");
            $this->command->info("Criterios creados: " . $formato->fresh()->criterios()->count());
        });
    }
}
