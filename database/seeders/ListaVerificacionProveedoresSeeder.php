<?php

namespace Database\Seeders;

use App\Models\FormatoReevaluacion;
use App\Models\FormatoReevaluacionCriterio;
use App\Models\FormatoReevaluacionOpcion;
use App\Models\ProveedorCategoria;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ListaVerificacionProveedoresSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $categoria = ProveedorCategoria::firstOrCreate([
                'nombre' => 'Reactivos, Medios y Soluciones',
            ]);

            $formato = FormatoReevaluacion::updateOrCreate(
                ['nombre' => 'Proveedores de Reactivos, Medios y Soluciones'],
                [
                    'codigo' => 'FO/GP/CP/005/10',
                    'version' => '05',
                    'vigencia' => 'Abril 2028',
                    'tipo_calculo' => 'ponderado',
                    'umbral_aprobado' => 80,
                    'umbral_condicionado' => 60,
                    'pide_planta' => false,
                    'pide_departamento' => false,
                    'pide_producto' => false,
                    'id_categoria' => $categoria->id,
                    'activo' => true,
                ]
            );

            if ($formato->reevaluaciones()->exists()) {
                $this->command->warn("El formato ya tiene reevaluaciones registradas. No se recrearán criterios.");
                $this->command->info("Categoría: {$categoria->nombre} (id: {$categoria->id}), Formato: {$formato->nombre} (v{$formato->version}, {$formato->vigencia})");
                return;
            }

            $formato->criterios()->delete();

            $criterios = [
                [
                    'concepto' => 'Bien preservado (30%)',
                    'peso' => 30,
                    'posicion' => 1,
                    'opciones' => [
                        ['nombre' => 'Sí', 'valor_puntos' => 100, 'posicion' => 1],
                        ['nombre' => 'No', 'valor_puntos' => 0, 'posicion' => 2],
                    ],
                ],
                [
                    'concepto' => 'Tiempo de entrega (15%)',
                    'peso' => 15,
                    'posicion' => 2,
                    'opciones' => [
                        ['nombre' => 'Cumple en el día comprometido', 'valor_puntos' => 100, 'posicion' => 1],
                        ['nombre' => 'Desfase no mayor a dos días', 'valor_puntos' => 80, 'posicion' => 2],
                        ['nombre' => 'Desfase mayor a dos días', 'valor_puntos' => 60, 'posicion' => 3],
                    ],
                ],
                [
                    'concepto' => 'Documentación completa y correcta (30%) - Certificado / Hoja de seguridad',
                    'peso' => 15,
                    'posicion' => 3,
                    'opciones' => [
                        ['nombre' => 'Certificado / Hoja de seguridad', 'valor_puntos' => 100, 'posicion' => 1],
                        ['nombre' => 'No cumple', 'valor_puntos' => 0, 'posicion' => 2],
                    ],
                ],
                [
                    'concepto' => 'Documentación completa y correcta (30%) - Factura del producto',
                    'peso' => 15,
                    'posicion' => 4,
                    'opciones' => [
                        ['nombre' => 'Factura del producto', 'valor_puntos' => 100, 'posicion' => 1],
                        ['nombre' => 'No cumple', 'valor_puntos' => 0, 'posicion' => 2],
                    ],
                ],
                [
                    'concepto' => 'Respetar precio pactado (25%)',
                    'peso' => 25,
                    'posicion' => 5,
                    'opciones' => [
                        ['nombre' => 'Cumple', 'valor_puntos' => 100, 'posicion' => 1],
                        ['nombre' => 'No cumple', 'valor_puntos' => 0, 'posicion' => 2],
                    ],
                ],
            ];

            $pesoTotal = collect($criterios)->sum('peso');
            if (abs($pesoTotal - 100) > 0.01) {
                throw new \RuntimeException("La suma de pesos es {$pesoTotal}, debe ser 100.");
            }

            foreach ($criterios as $criterioData) {
                $opciones = $criterioData['opciones'] ?? [];
                unset($criterioData['opciones']);

                $criterio = FormatoReevaluacionCriterio::create(array_merge($criterioData, [
                    'id_formato' => $formato->id,
                    'id_departamento' => null,
                    'tipo_entrada' => 'radio',
                ]));

                foreach ($opciones as $opcionData) {
                    FormatoReevaluacionOpcion::create([
                        'id_criterio' => $criterio->id,
                        'posicion' => $opcionData['posicion'] ?? 1,
                        'etiqueta' => $opcionData['nombre'] ?? $opcionData['etiqueta'] ?? '',
                        'valor' => $opcionData['valor_puntos'] ?? $opcionData['valor'] ?? 0,
                    ]);
                }
            }

            $this->command->info("Categoría: {$categoria->nombre} (id: {$categoria->id})");
            $this->command->info("Formato: {$formato->nombre} (FO/GP/CP/005/10), versión {$formato->version}, vigencia {$formato->vigencia}");
            $this->command->info("Criterios creados: " . $formato->fresh()->criterios()->count());
            $this->command->info("Peso total: {$pesoTotal}%");
        });
    }
}
