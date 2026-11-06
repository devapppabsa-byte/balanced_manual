<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FormatoReevaluacion;
use App\Models\FormatoReevaluacionCriterio;
use App\Models\FormatoReevaluacionOpcion;
use App\Models\ProveedorCategoria;
use Illuminate\Support\Facades\DB;

class EvaluacionCapacitacionSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $categoria = ProveedorCategoria::firstOrCreate([
                'nombre' => 'Capacitación',
            ]);

            $formato = FormatoReevaluacion::updateOrCreate(
                ['codigo' => 'FO/GP/CP/005/18'],
                [
                    'nombre' => 'Evaluación de Proveedores de Capacitación',
                    'codigo' => 'FO/GP/CP/005/18',
                    'version' => '01',
                    'vigencia' => 'Por definir',
                    'tipo_calculo' => 'ponderado',
                    'umbral_aprobado' => 80,
                    'umbral_condicionado' => 60,
                    'pide_planta' => false,
                    'pide_departamento' => false,
                    'pide_producto' => true,
                    'id_categoria' => $categoria->id,
                    'activo' => true,
                ]
            );

            if ($formato->reevaluaciones()->exists()) {
                $this->command->warn("El formato ya tiene reevaluaciones registradas. No se recrearán criterios.");
                $this->command->info("Categoría: {$categoria->nombre} (id: {$categoria->id}), Formato: {$formato->nombre} (FO/GP/CP/005/18, v{$formato->version}, {$formato->vigencia})");
                return;
            }

            foreach ($formato->criterios as $criterio) {
                $criterio->opciones()->delete();
                $criterio->delete();
            }

            $criterio1 = FormatoReevaluacionCriterio::create([
                'id_formato' => $formato->id,
                'concepto' => 'Promedio de la calificación del curso por los participantes',
                'peso' => 80,
                'tipo_entrada' => 'numero',
                'posicion' => 1,
            ]);

            $criterio2 = FormatoReevaluacionCriterio::create([
                'id_formato' => $formato->id,
                'concepto' => 'Aplicación de examen a los participantes',
                'peso' => 20,
                'tipo_entrada' => 'radio',
                'posicion' => 2,
            ]);

            FormatoReevaluacionOpcion::create([
                'id_criterio' => $criterio2->id,
                'etiqueta' => 'Sí',
                'valor' => 100,
                'posicion' => 1,
            ]);

            FormatoReevaluacionOpcion::create([
                'id_criterio' => $criterio2->id,
                'etiqueta' => 'No',
                'valor' => 0,
                'posicion' => 2,
            ]);

            $this->command->info("Categoría: {$categoria->nombre} (id: {$categoria->id})");
            $this->command->info("Formato: {$formato->nombre} (FO/GP/CP/005/18), versión {$formato->version}, vigencia {$formato->vigencia}, tipo_calculo {$formato->tipo_calculo}");
            $this->command->info("Criterios creados: " . $formato->fresh()->criterios()->count());
            $this->command->info("Peso total: " . $formato->fresh()->ponderacionTotal() . "%");
        });
    }
}
