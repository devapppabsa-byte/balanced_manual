<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FormatoReevaluacion;
use App\Models\FormatoReevaluacionCriterio;
use App\Models\FormatoReevaluacionOpcion;
use App\Models\ProveedorCategoria;
use Illuminate\Support\Facades\DB;

class ServicioCalibracionSeeder extends Seeder
{
    public function run()
    {
        DB::transaction(function () {
            // Crear o obtener categoría de calibración
            $categoria = ProveedorCategoria::firstOrCreate(
                ['nombre' => 'Calibración']
            );

            // Crear o actualizar formato de Servicio de Calibración
            $formato = FormatoReevaluacion::updateOrCreate(
                ['codigo' => 'FO/GP/CP/005/05'],
                [
                    'nombre' => 'Servicio de Calibración',
                    'codigo' => 'FO/GP/CP/005/05',
                    'version' => '03',
                    'vigencia' => 'Septiembre 2026',
                    'tipo_calculo' => 'puntos',
                    'umbral_aprobado' => 80,
                    'umbral_condicionado' => 60,
                    'pide_planta' => false,
                    'pide_departamento' => true,
                    'pide_producto' => false,
                    'id_categoria' => $categoria->id,
                    'activo' => true,
                ]
            );

            // Eliminar criterios y opciones existentes para recrearlos
            foreach ($formato->criterios as $criterio) {
                $criterio->opciones()->delete();
                $criterio->delete();
            }

            // Criterio 1: Cumplimiento a fechas programadas
            $criterio1 = FormatoReevaluacionCriterio::create([
                'id_formato' => $formato->id,
                'concepto' => 'Cumplimiento a fechas programadas para la entrega de certificados.',
                'peso' => 25,
                'tipo_entrada' => 'radio',
                'posicion' => 1,
            ]);
            FormatoReevaluacionOpcion::create([
                'id_criterio' => $criterio1->id,
                'etiqueta' => 'Dentro de 30 días hábiles a partir de su calibración',
                'valor' => 25,
                'posicion' => 1,
            ]);
            FormatoReevaluacionOpcion::create([
                'id_criterio' => $criterio1->id,
                'etiqueta' => 'Dentro de 40 días hábiles a partir de su calibración',
                'valor' => 15,
                'posicion' => 2,
            ]);
            FormatoReevaluacionOpcion::create([
                'id_criterio' => $criterio1->id,
                'etiqueta' => 'Más de 40 días hábiles a partir de su calibración',
                'valor' => 0,
                'posicion' => 3,
            ]);

            // Criterio 2: Número de equipos calibrados
            $criterio2 = FormatoReevaluacionCriterio::create([
                'id_formato' => $formato->id,
                'concepto' => 'Número de equipos calibrados.',
                'peso' => 35,
                'tipo_entrada' => 'radio',
                'posicion' => 2,
            ]);
            FormatoReevaluacionOpcion::create([
                'id_criterio' => $criterio2->id,
                'etiqueta' => 'Cumple',
                'valor' => 35,
                'posicion' => 1,
            ]);
            FormatoReevaluacionOpcion::create([
                'id_criterio' => $criterio2->id,
                'etiqueta' => 'No cumple',
                'valor' => 0,
                'posicion' => 2,
            ]);

            // Criterio 3: Envío de los certificados de calibración
            $criterio3 = FormatoReevaluacionCriterio::create([
                'id_formato' => $formato->id,
                'concepto' => 'Envío de los certificados de calibración.',
                'peso' => 40,
                'tipo_entrada' => 'radio',
                'posicion' => 3,
            ]);
            FormatoReevaluacionOpcion::create([
                'id_criterio' => $criterio3->id,
                'etiqueta' => 'Más del 90% Completos y correctos',
                'valor' => 40,
                'posicion' => 1,
            ]);
            FormatoReevaluacionOpcion::create([
                'id_criterio' => $criterio3->id,
                'etiqueta' => 'Del 90 al 80% Completos y correctos',
                'valor' => 30,
                'posicion' => 2,
            ]);
            FormatoReevaluacionOpcion::create([
                'id_criterio' => $criterio3->id,
                'etiqueta' => 'Menos del 80% Completos y correctos',
                'valor' => 0,
                'posicion' => 3,
            ]);

            $this->command->info('Formato Servicio de Calibración (FO/GP/CP/005/05) creado/actualizado correctamente.');
        });
    }
}
