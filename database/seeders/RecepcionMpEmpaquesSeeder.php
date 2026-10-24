<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FormatoReevaluacion;
use App\Models\FormatoReevaluacionCriterio;
use App\Models\FormatoReevaluacionOpcion;
use App\Models\ProveedorCategoria;
use Illuminate\Support\Facades\DB;

class RecepcionMpEmpaquesSeeder extends Seeder
{
    public function run(): void
    {
        $categoria = ProveedorCategoria::updateOrCreate(
            ['nombre' => 'Materias Primas y Empaques'],
            ['nombre' => 'Materias Primas y Empaques']
        );

        $criterios = [
            ['concepto' => 'Cumplimiento a especificaciones de calidad (40%)', 'peso' => 40, 'area' => 'calidad', 'opciones' => [
                ['etiqueta' => 'Cumple especificación', 'valor' => 100],
                ['etiqueta' => 'Cumple parcialmente', 'valor' => 80],
                ['etiqueta' => 'No cumple (rechazo)', 'valor' => 0],
            ]],
            ['concepto' => 'Precio pactado contra la factura (25%)', 'peso' => 25, 'area' => 'compras', 'opciones' => [
                ['etiqueta' => 'Cumple', 'valor' => 100],
                ['etiqueta' => 'No cumple', 'valor' => 0],
            ]],
            ['concepto' => 'Cumplimiento a tiempo pactado (25%)', 'peso' => 25, 'area' => 'compras', 'opciones' => [
                ['etiqueta' => 'Cumple en el día comprometido', 'valor' => 100],
                ['etiqueta' => 'Desfase no mayor a dos días', 'valor' => 80],
                ['etiqueta' => 'Desfase mayor a dos días', 'valor' => 60],
            ]],
            ['concepto' => 'Entrega correcta de la documentación (10%)', 'peso' => 10, 'area' => 'bascula', 'opciones' => [
                ['etiqueta' => 'Completa (Factura, Certificado, Fumigación)', 'valor' => 100],
                ['etiqueta' => 'Parcial (falta algún documento)', 'valor' => 60],
                ['etiqueta' => 'No entrega documentación', 'valor' => 0],
            ]],
        ];

        $variantes = [
            ['planta' => 1, 'calidad' => 13, 'compras' => 27, 'bascula' => 33],
            ['planta' => 2, 'calidad' => 14, 'compras' => 27, 'bascula' => 33],
            ['planta' => 3, 'calidad' => 15, 'compras' => 27, 'bascula' => 34],
        ];

        DB::transaction(function () use ($categoria, $criterios, $variantes) {
            foreach ($variantes as $variante) {
                $areas = [
                    'calidad' => $variante['calidad'],
                    'compras' => $variante['compras'],
                    'bascula' => $variante['bascula'],
                ];

                $formato = FormatoReevaluacion::updateOrCreate(
                    ['nombre' => 'Recepción de MP, Materiales y Empaques - Planta ' . $variante['planta']],
                    [
                        'id_categoria' => $categoria->id,
                        'codigo' => 'FO/GP/CP/005/03',
                        'version' => '07',
                        'vigencia' => 'Diciembre 2027',
                        'tipo_calculo' => 'ponderado',
                        'umbral_aprobado' => 80,
                        'umbral_condicionado' => 60,
                        'pide_planta' => false,
                        'pide_departamento' => false,
                        'pide_producto' => true,
                        'activo' => true,
                    ]
                );

                $formato->criterios()->delete();

                $posicion = 1;
                foreach ($criterios as $criterioData) {
                    $criterio = FormatoReevaluacionCriterio::create([
                        'id_formato' => $formato->id,
                        'posicion' => $posicion,
                        'concepto' => $criterioData['concepto'],
                        'tipo_entrada' => 'radio',
                        'peso' => $criterioData['peso'],
                        'id_departamento' => $areas[$criterioData['area']],
                    ]);

                    foreach ($criterioData['opciones'] as $i => $opcion) {
                        FormatoReevaluacionOpcion::create([
                            'id_criterio' => $criterio->id,
                            'posicion' => $i + 1,
                            'etiqueta' => $opcion['etiqueta'],
                            'valor' => $opcion['valor'],
                        ]);
                    }

                    $posicion++;
                }
            }
        });
    }
}
