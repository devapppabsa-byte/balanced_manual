<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FormatoReevaluacion;
use App\Models\FormatoReevaluacionCriterio;
use App\Models\FormatoReevaluacionOpcion;
use Illuminate\Support\Facades\DB;

class FormatosReevaluacionSeeder extends Seeder
{
    public function run(): void
    {
        $formatos = [
            [
                'nombre' => 'Proveedores de Reactivos, Medios y Soluciones',
                'subtitulo' => 'LISTA DE VERIFICACIÓN',
                'codigo' => 'FO/GP/CP/005/10',
                'version' => '04',
                'vigencia' => 'Abril 2026',
                'tipo_calculo' => 'ponderado',
                'umbral_aprobado' => 80,
                'umbral_condicionado' => 60,
                'pide_planta' => false,
                'pide_departamento' => false,
                'pide_producto' => false,
                'criterios' => [
                    ['concepto' => 'Bien preservado (30%)', 'peso' => 30, 'opciones' => [
                        ['etiqueta' => 'Si', 'valor' => 100],
                        ['etiqueta' => 'No', 'valor' => 0],
                    ]],
                    ['concepto' => 'Tiempo de entrega (15%)', 'peso' => 15, 'opciones' => [
                        ['etiqueta' => 'Cumple en el día comprometido', 'valor' => 100],
                        ['etiqueta' => 'Desfase no mayor a dos días', 'valor' => 80],
                        ['etiqueta' => 'Desfase mayor a dos días', 'valor' => 60],
                    ]],
                    ['concepto' => 'Documentación completa y correcta (30%) - Certificado / Hoja de seguridad', 'peso' => 15, 'opciones' => [
                        ['etiqueta' => 'Certificado / Hoja de seguridad', 'valor' => 50],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                    ['concepto' => 'Documentación completa y correcta (30%) - Factura del producto', 'peso' => 15, 'opciones' => [
                        ['etiqueta' => 'Factura del producto', 'valor' => 50],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                    ['concepto' => 'Respetar precio pactado (25%)', 'peso' => 25, 'opciones' => [
                        ['etiqueta' => 'Cumple', 'valor' => 100],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                ],
            ],
            [
                'nombre' => 'Proveedores de Detergentes y Desinfectantes',
                'subtitulo' => 'LISTA DE VERIFICACIÓN',
                'codigo' => 'FO/GP/CP/005/10',
                'version' => '04',
                'vigencia' => 'Abril 2026',
                'tipo_calculo' => 'ponderado',
                'umbral_aprobado' => 80,
                'umbral_condicionado' => 60,
                'pide_planta' => false,
                'pide_departamento' => false,
                'pide_producto' => false,
                'criterios' => [
                    ['concepto' => 'Bien preservado (30%)', 'peso' => 30, 'opciones' => [
                        ['etiqueta' => 'Si', 'valor' => 100],
                        ['etiqueta' => 'No', 'valor' => 0],
                    ]],
                    ['concepto' => 'Tiempo de entrega (15%)', 'peso' => 15, 'opciones' => [
                        ['etiqueta' => 'Cumple en el día comprometido', 'valor' => 100],
                        ['etiqueta' => 'Desfase no mayor a dos días', 'valor' => 80],
                        ['etiqueta' => 'Desfase mayor a dos días', 'valor' => 60],
                    ]],
                    ['concepto' => 'Documentación completa y correcta (30%) - Certificado / Hoja de seguridad', 'peso' => 15, 'opciones' => [
                        ['etiqueta' => 'Certificado / Hoja de seguridad', 'valor' => 50],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                    ['concepto' => 'Documentación completa y correcta (30%) - Factura del producto', 'peso' => 15, 'opciones' => [
                        ['etiqueta' => 'Factura del producto', 'valor' => 50],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                    ['concepto' => 'Respetar precio pactado (25%)', 'peso' => 25, 'opciones' => [
                        ['etiqueta' => 'Cumple', 'valor' => 100],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                ],
            ],
            [
                'nombre' => 'Control de Plagas',
                'subtitulo' => 'LISTA DE VERIFICACIÓN',
                'codigo' => 'FO/GP/CP/005/10',
                'version' => '04',
                'vigencia' => 'Abril 2026',
                'tipo_calculo' => 'ponderado',
                'umbral_aprobado' => 80,
                'umbral_condicionado' => 60,
                'pide_planta' => false,
                'pide_departamento' => false,
                'pide_producto' => false,
                'criterios' => [
                    ['concepto' => 'Bien preservado (30%)', 'peso' => 30, 'opciones' => [
                        ['etiqueta' => 'Si', 'valor' => 100],
                        ['etiqueta' => 'No', 'valor' => 0],
                    ]],
                    ['concepto' => 'Tiempo de entrega (15%)', 'peso' => 15, 'opciones' => [
                        ['etiqueta' => 'Cumple en el día comprometido', 'valor' => 100],
                        ['etiqueta' => 'Desfase no mayor a dos días', 'valor' => 80],
                        ['etiqueta' => 'Desfase mayor a dos días', 'valor' => 60],
                    ]],
                    ['concepto' => 'Documentación completa y correcta (30%) - Certificado / Hoja de seguridad', 'peso' => 15, 'opciones' => [
                        ['etiqueta' => 'Certificado / Hoja de seguridad', 'valor' => 50],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                    ['concepto' => 'Documentación completa y correcta (30%) - Factura del producto', 'peso' => 15, 'opciones' => [
                        ['etiqueta' => 'Factura del producto', 'valor' => 50],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                    ['concepto' => 'Respetar precio pactado (25%)', 'peso' => 25, 'opciones' => [
                        ['etiqueta' => 'Cumple', 'valor' => 100],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                ],
            ],
            [
                'nombre' => 'Control de Plagas (Fumigación)',
                'subtitulo' => 'Lista de Verificación',
                'codigo' => 'FO/GP/CP/005/17',
                'version' => '01',
                'vigencia' => 'Abril 2027',
                'tipo_calculo' => 'puntos',
                'umbral_aprobado' => 80,
                'umbral_condicionado' => 60,
                'pide_planta' => true,
                'pide_departamento' => false,
                'pide_producto' => false,
                'criterios' => [
                    ['concepto' => 'Entrega del reporte completo y en tiempo (30 pts)', 'peso' => 30, 'opciones' => [
                        ['etiqueta' => 'Completos (30)', 'valor' => 30],
                        ['etiqueta' => 'Incompletos (0)', 'valor' => 0],
                    ]],
                    ['concepto' => 'Dosis adecuada de producto a emplear (40 pts)', 'peso' => 40, 'opciones' => [
                        ['etiqueta' => 'Cumple (40)', 'valor' => 40],
                        ['etiqueta' => 'No cumple (0)', 'valor' => 0],
                    ]],
                    ['concepto' => 'Correcta cubicación y hermetizado (30 pts)', 'peso' => 30, 'opciones' => [
                        ['etiqueta' => 'Cumple (30)', 'valor' => 30],
                        ['etiqueta' => 'No cumple (0)', 'valor' => 0],
                    ]],
                ],
            ],
            [
                'nombre' => 'Control de Plagas (Programa de Visitas)',
                'subtitulo' => 'LISTA DE VERIFICACIÓN',
                'codigo' => 'FO/GP/CP/005/11',
                'version' => '04',
                'vigencia' => 'Abril 2028',
                'tipo_calculo' => 'puntos',
                'umbral_aprobado' => 80,
                'umbral_condicionado' => 60,
                'pide_planta' => true,
                'pide_departamento' => false,
                'pide_producto' => true,
                'criterios' => [
                    ['concepto' => 'Cumplimiento al programa de visitas (40 pts)', 'peso' => 40, 'opciones' => [
                        ['etiqueta' => 'Cumple (40)', 'valor' => 40],
                        ['etiqueta' => 'No cumple (0)', 'valor' => 0],
                    ]],
                    ['concepto' => 'Entrega del reporte completo y en tiempo (30 pts)', 'peso' => 30, 'opciones' => [
                        ['etiqueta' => 'Completos (30)', 'valor' => 30],
                        ['etiqueta' => 'Incompletos (0)', 'valor' => 0],
                    ]],
                    ['concepto' => 'Revisión de todas las trampas de acuerdo al croquis (30 pts)', 'peso' => 30, 'opciones' => [
                        ['etiqueta' => 'Cumple (30)', 'valor' => 30],
                        ['etiqueta' => 'No cumple (0)', 'valor' => 0],
                    ]],
                ],
            ],
            [
                'nombre' => 'Fletes',
                'subtitulo' => 'REEVALUACIÓN DE PROVEEDORES',
                'codigo' => 'FO/GP/CP/005/12',
                'version' => '03',
                'vigencia' => 'Octubre 2027',
                'tipo_calculo' => 'puntos',
                'umbral_aprobado' => 80,
                'umbral_condicionado' => null,
                'pide_planta' => false,
                'pide_departamento' => false,
                'pide_producto' => true,
                'criterios' => [
                    ['concepto' => 'Entrega completa la MP o PT (20 pts)', 'peso' => 20, 'opciones' => [
                        ['etiqueta' => 'Completa', 'valor' => 20],
                        ['etiqueta' => 'Parcial', 'valor' => 10],
                        ['etiqueta' => 'Incompleta', 'valor' => 0],
                    ]],
                    ['concepto' => 'Entrega sin daños la MP o PT (20 pts)', 'peso' => 20, 'opciones' => [
                        ['etiqueta' => 'Sin daños', 'valor' => 20],
                        ['etiqueta' => 'Daños menores', 'valor' => 10],
                        ['etiqueta' => 'Con daños', 'valor' => 0],
                    ]],
                    ['concepto' => 'Buenas condiciones de la unidad (15 pts)', 'peso' => 15, 'opciones' => [
                        ['etiqueta' => 'Buen estado', 'valor' => 15],
                        ['etiqueta' => 'Mal estado', 'valor' => 0],
                    ]],
                    ['concepto' => 'Unidad limpia (15 pts)', 'peso' => 15, 'opciones' => [
                        ['etiqueta' => 'Limpia', 'valor' => 15],
                        ['etiqueta' => 'Sucia', 'valor' => 0],
                    ]],
                    ['concepto' => 'Disponibilidad de unidades cuando se requieran (15 pts)', 'peso' => 15, 'opciones' => [
                        ['etiqueta' => 'Siempre disponible', 'valor' => 15],
                        ['etiqueta' => 'Disponible con previo aviso', 'valor' => 8],
                        ['etiqueta' => 'No disponible', 'valor' => 0],
                    ]],
                    ['concepto' => 'Presentarse en tiempo para la carga (15 pts)', 'peso' => 15, 'opciones' => [
                        ['etiqueta' => 'A tiempo', 'valor' => 15],
                        ['etiqueta' => 'Retraso menor', 'valor' => 8],
                        ['etiqueta' => 'Retraso mayor', 'valor' => 0],
                    ]],
                ],
            ],
            [
                'nombre' => 'Servicio de Calibración',
                'subtitulo' => 'REEVALUACIÓN DE PROVEEDORES',
                'codigo' => 'FO/GP/CP/005/05',
                'version' => '03',
                'vigencia' => 'Septiembre 2026',
                'tipo_calculo' => 'puntos',
                'umbral_aprobado' => 80,
                'umbral_condicionado' => 60,
                'pide_planta' => false,
                'pide_departamento' => true,
                'pide_producto' => false,
                'criterios' => [
                    ['concepto' => 'Cumplimiento a fechas programadas para la entrega de certificados. (25 pts)', 'peso' => 25, 'opciones' => [
                        ['etiqueta' => 'Dentro de 30 días hábiles', 'valor' => 25],
                        ['etiqueta' => 'Dentro de 40 días hábiles', 'valor' => 15],
                        ['etiqueta' => 'Más de 40 días hábiles', 'valor' => 0],
                    ]],
                    ['concepto' => 'Número de equipos calibrados. (35 pts)', 'peso' => 35, 'opciones' => [
                        ['etiqueta' => 'Cumple', 'valor' => 35],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                    ['concepto' => 'Envío de los certificados de calibración. (40 pts)', 'peso' => 40, 'opciones' => [
                        ['etiqueta' => 'Más del 90% completos y correctos', 'valor' => 40],
                        ['etiqueta' => 'Del 90 al 80% completos y correctos', 'valor' => 30],
                        ['etiqueta' => 'Menos del 80% completos y correctos', 'valor' => 0],
                    ]],
                ],
            ],
            [
                'nombre' => 'Servicio de Mantenimiento',
                'subtitulo' => 'LISTA DE VERIFICACIÓN',
                'codigo' => 'FO/GP/CP/005/09',
                'version' => '04',
                'vigencia' => 'Noviembre 2026',
                'tipo_calculo' => 'puntos',
                'umbral_aprobado' => 80,
                'umbral_condicionado' => 60,
                'pide_planta' => true,
                'pide_departamento' => false,
                'pide_producto' => true,
                'criterios' => [
                    ['concepto' => 'Calidad del servicio de mantenimiento realizado. (30 pts)', 'peso' => 30, 'opciones' => [
                        ['etiqueta' => 'Cumple', 'valor' => 30],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                    ['concepto' => 'Entrega de reportes del servicio de mantenimiento. (30 pts)', 'peso' => 30, 'opciones' => [
                        ['etiqueta' => 'Cumple', 'valor' => 30],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                    ['concepto' => 'Entrega de garantía del servicio realizado. (20 pts)', 'peso' => 20, 'opciones' => [
                        ['etiqueta' => 'Cumple', 'valor' => 20],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                    ['concepto' => 'Cumple con medidas de bioseguridad o deja el área limpia. (20 pts)', 'peso' => 20, 'opciones' => [
                        ['etiqueta' => 'Cumple', 'valor' => 20],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                ],
            ],
            [
                'nombre' => 'Servicio de Capacitación',
                'subtitulo' => 'LISTA DE VERIFICACIÓN',
                'codigo' => 'FO/GP/CP/005/08',
                'version' => '03',
                'vigencia' => 'Abril 2028',
                'tipo_calculo' => 'ponderado',
                'umbral_aprobado' => 80,
                'umbral_condicionado' => 60,
                'pide_planta' => false,
                'pide_departamento' => false,
                'pide_producto' => true,
                'criterios' => [
                    ['concepto' => 'Cumplió en tiempo (30%)', 'peso' => 30, 'opciones' => [
                        ['etiqueta' => 'Cumple en el día comprometido', 'valor' => 100],
                        ['etiqueta' => 'Desfase no mayor a dos días', 'valor' => 80],
                        ['etiqueta' => 'Desfase mayor a dos días', 'valor' => 60],
                    ]],
                    ['concepto' => 'Entrega de Reportes, dictámenes o estudios completos y correctos (40%)', 'peso' => 40, 'opciones' => [
                        ['etiqueta' => 'Cumple', 'valor' => 100],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                    ['concepto' => 'Cumplió medidas de seguridad y bioseguridad (30%)', 'peso' => 30, 'opciones' => [
                        ['etiqueta' => 'Cumple', 'valor' => 100],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                ],
            ],
            [
                'nombre' => 'Emisión de Dictámenes y Estudios',
                'subtitulo' => 'LISTA DE VERIFICACIÓN',
                'codigo' => 'FO/GP/CP/005/08',
                'version' => '03',
                'vigencia' => 'Abril 2028',
                'tipo_calculo' => 'ponderado',
                'umbral_aprobado' => 80,
                'umbral_condicionado' => 60,
                'pide_planta' => false,
                'pide_departamento' => false,
                'pide_producto' => true,
                'criterios' => [
                    ['concepto' => 'Cumplió en tiempo (30%)', 'peso' => 30, 'opciones' => [
                        ['etiqueta' => 'Cumple en el día comprometido', 'valor' => 100],
                        ['etiqueta' => 'Desfase no mayor a dos días', 'valor' => 80],
                        ['etiqueta' => 'Desfase mayor a dos días', 'valor' => 60],
                    ]],
                    ['concepto' => 'Entrega de Reportes, dictámenes o estudios completos y correctos (40%)', 'peso' => 40, 'opciones' => [
                        ['etiqueta' => 'Cumple', 'valor' => 100],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                    ['concepto' => 'Cumplió medidas de seguridad y bioseguridad (30%)', 'peso' => 30, 'opciones' => [
                        ['etiqueta' => 'Cumple', 'valor' => 100],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                ],
            ],
            [
                'nombre' => 'Servicio de Laboratorio',
                'subtitulo' => 'REEVALUACIÓN DE PROVEEDORES',
                'codigo' => 'FO/GP/CP/005/06',
                'version' => '05',
                'vigencia' => 'Septiembre 2026',
                'tipo_calculo' => 'puntos',
                'umbral_aprobado' => 80,
                'umbral_condicionado' => 60,
                'pide_planta' => false,
                'pide_departamento' => false,
                'pide_producto' => true,
                'criterios' => [
                    ['concepto' => 'Precisión en el valor del resultado (0 a 50, se promedia por análisis)', 'tipo_entrada' => 'numero', 'peso' => 50, 'opciones' => []],
                    ['concepto' => 'Tiempo de entrega (0 a 50, se promedia por entrega)', 'tipo_entrada' => 'numero', 'peso' => 50, 'opciones' => []],
                ],
            ],
            [
                'nombre' => 'Mantenimiento de Equipos de Laboratorio',
                'subtitulo' => 'REEVALUACIÓN DE PROVEEDORES',
                'codigo' => 'FO/GP/CP/005/05',
                'version' => '03',
                'vigencia' => 'Septiembre 2026',
                'tipo_calculo' => 'puntos',
                'umbral_aprobado' => 80,
                'umbral_condicionado' => 60,
                'pide_planta' => false,
                'pide_departamento' => true,
                'pide_producto' => false,
                'criterios' => [
                    ['concepto' => 'Cumplimiento a fechas programadas para la entrega de certificados. (25 pts)', 'peso' => 25, 'opciones' => [
                        ['etiqueta' => 'Dentro de 30 días hábiles', 'valor' => 25],
                        ['etiqueta' => 'Dentro de 40 días hábiles', 'valor' => 15],
                        ['etiqueta' => 'Más de 40 días hábiles', 'valor' => 0],
                    ]],
                    ['concepto' => 'Número de equipos calibrados. (35 pts)', 'peso' => 35, 'opciones' => [
                        ['etiqueta' => 'Cumple', 'valor' => 35],
                        ['etiqueta' => 'No cumple', 'valor' => 0],
                    ]],
                    ['concepto' => 'Envío de los certificados de calibración. (40 pts)', 'peso' => 40, 'opciones' => [
                        ['etiqueta' => 'Más del 90% completos y correctos', 'valor' => 40],
                        ['etiqueta' => 'Del 90 al 80% completos y correctos', 'valor' => 30],
                        ['etiqueta' => 'Menos del 80% completos y correctos', 'valor' => 0],
                    ]],
                ],
            ],
        ];

        DB::transaction(function () use ($formatos) {
            foreach ($formatos as $data) {
                $criterios = $data['criterios'];
                unset($data['criterios']);

                $formato = FormatoReevaluacion::updateOrCreate(
                    ['nombre' => $data['nombre']],
                    $data
                );

                $formato->criterios()->delete();

                $posicion = 1;
                foreach ($criterios as $criterioData) {
                    $opciones = $criterioData['opciones'] ?? [];
                    $tipoEntrada = $criterioData['tipo_entrada'] ?? 'radio';
                    unset($criterioData['opciones'], $criterioData['tipo_entrada']);

                    $criterio = FormatoReevaluacionCriterio::create([
                        'id_formato' => $formato->id,
                        'posicion' => $posicion,
                        'concepto' => $criterioData['concepto'],
                        'tipo_entrada' => $tipoEntrada,
                        'peso' => $criterioData['peso'],
                    ]);

                    foreach ($opciones as $i => $opcion) {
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