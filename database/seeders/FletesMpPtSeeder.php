<?php

namespace Database\Seeders;

use App\Models\Departamento;
use App\Models\FormatoReevaluacion;
use App\Models\FormatoReevaluacionCriterio;
use App\Models\FormatoReevaluacionOpcion;
use App\Models\FormatoReevaluacionUsuario;
use App\Models\ProveedorCategoria;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FletesMpPtSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $categoria = ProveedorCategoria::firstOrCreate([
                'nombre' => 'Fletes',
            ]);

            // Ensure departments exist
            $deptoVentas = Departamento::firstOrCreate(
                ['nombre' => 'Ventas'],
                ['planta' => '3']
            );

            $deptoCcPl1 = Departamento::firstOrCreate(
                ['nombre' => 'Control de Calidad PL1'],
                ['planta' => '1']
            );
            $deptoCcPl2 = Departamento::firstOrCreate(
                ['nombre' => 'Control de Calidad PL2'],
                ['planta' => '2']
            );
            $deptoCcPl3 = Departamento::firstOrCreate(
                ['nombre' => 'Control de Calidad PL3'],
                ['planta' => '3']
            );

            $deptoPedidosPecuarios = Departamento::firstOrCreate(
                ['nombre' => 'Pedidos Pecuarios'],
                ['planta' => '1']
            );
            $deptoPedidosMascotas = Departamento::firstOrCreate(
                ['nombre' => 'Pedidos Mascotas'],
                ['planta' => '2,3']
            );

            // Convert existing format 23 to Fletes MP
            $formatoMp = FormatoReevaluacion::find(23);
            if (!$formatoMp) {
                $this->command->warn('No se encontró el formato con ID 23. Se intentará localizarlo por código.');
                $formatoMp = FormatoReevaluacion::where('codigo', 'FO/GP/CP/005/12')->first();
            }

            if ($formatoMp) {
                $formatoMp->update([
                    'nombre' => 'Fletes MP',
                    'codigo' => 'FO/GP/CP/005/12',
                    'version' => '03',
                    'vigencia' => 'Octubre 2027',
                    'tipo_calculo' => 'puntos',
                    'umbral_aprobado' => 80,
                    'umbral_condicionado' => null,
                    'pide_planta' => false,
                    'pide_departamento' => false,
                    'pide_producto' => true,
                    'id_categoria' => $categoria->id,
                    'activo' => true,
                ]);

                $criterio1 = FormatoReevaluacionCriterio::where('id_formato', $formatoMp->id)
                    ->where('posicion', 1)
                    ->first();
                if ($criterio1) {
                    $criterio1->update(['concepto' => 'Entrega completa de Materia Prima (MP)']);
                }

                $criterio2 = FormatoReevaluacionCriterio::where('id_formato', $formatoMp->id)
                    ->where('posicion', 2)
                    ->first();
                if ($criterio2) {
                    $criterio2->update(['concepto' => 'Entrega sin daños de Materia Prima (MP)']);
                }

                $this->command->info("Formato 23 actualizado a: {$formatoMp->nombre} ({$formatoMp->codigo} v{$formatoMp->version})");
            } else {
                $this->command->error('No se pudo localizar el formato FO/GP/CP/005/12 para convertirlo a Fletes MP');
            }

            // Find existing PT base
            $formatoPtBase = FormatoReevaluacion::where('nombre', 'Fletes PT')->first();
            if ($formatoPtBase && $formatoPtBase->id == 39) {
                $this->command->info("Se reutilizará el formato ID {$formatoPtBase->id} como Fletes PT - Planta 1");
            }

            // Create/Update three PT formats by plant
            $plantas = [
                1 => [
                    'nombre' => 'Fletes PT - Planta 1',
                    'cc' => $deptoCcPl1->id,
                    'pedidos' => $deptoPedidosPecuarios->id,
                ],
                2 => [
                    'nombre' => 'Fletes PT - Planta 2',
                    'cc' => $deptoCcPl2->id,
                    'pedidos' => $deptoPedidosMascotas->id,
                ],
                3 => [
                    'nombre' => 'Fletes PT - Planta 3',
                    'cc' => $deptoCcPl3->id,
                    'pedidos' => $deptoPedidosMascotas->id,
                ],
            ];

            $idsPt = [];

            foreach ($plantas as $planta => $cfg) {
                if ($planta == 1 && $formatoPtBase) {
                    $formatoPt = $formatoPtBase;
                    $formatoPt->update([
                        'nombre' => $cfg['nombre'],
                        'codigo' => 'FO/GP/CP/005/12',
                        'version' => '03',
                        'vigencia' => 'Octubre 2027',
                        'tipo_calculo' => 'puntos',
                        'umbral_aprobado' => 80,
                        'umbral_condicionado' => null,
                        'pide_planta' => false,
                        'pide_departamento' => false,
                        'pide_producto' => true,
                        'id_categoria' => $categoria->id,
                        'activo' => true,
                    ]);
                } else {
                    $formatoPt = FormatoReevaluacion::updateOrCreate(
                        ['nombre' => $cfg['nombre']],
                        [
                            'nombre' => $cfg['nombre'],
                            'codigo' => 'FO/GP/CP/005/12',
                            'version' => '03',
                            'vigencia' => 'Octubre 2027',
                            'tipo_calculo' => 'puntos',
                            'umbral_aprobado' => 80,
                            'umbral_condicionado' => null,
                            'pide_planta' => false,
                            'pide_departamento' => false,
                            'pide_producto' => true,
                            'id_categoria' => $categoria->id,
                            'activo' => true,
                        ]
                    );
                }

                $idsPt[] = $formatoPt->id;

                if ($formatoPt->reevaluaciones()->exists()) {
                    $this->command->warn("{$formatoPt->nombre} ya tiene reevaluaciones. No se recrearán criterios/opciones.");
                } else {
                    foreach ($formatoPt->criterios as $criterio) {
                        $criterio->opciones()->delete();
                        $criterio->delete();
                    }

                    $criterios = [
                        [
                            'concepto' => 'Entrega completa de Producto Terminado (PT)',
                            'peso' => 20,
                            'posicion' => 1,
                            'id_departamento' => $deptoVentas->id,
                            'opciones' => [
                                ['nombre' => 'Completa', 'valor' => 20],
                                ['nombre' => 'Parcial', 'valor' => 10],
                                ['nombre' => 'Incompleta', 'valor' => 0],
                            ],
                        ],
                        [
                            'concepto' => 'Entrega sin daños de Producto Terminado (PT)',
                            'peso' => 20,
                            'posicion' => 2,
                            'id_departamento' => $deptoVentas->id,
                            'opciones' => [
                                ['nombre' => 'Sin daños', 'valor' => 20],
                                ['nombre' => 'Daños menores', 'valor' => 10],
                                ['nombre' => 'Con daños', 'valor' => 0],
                            ],
                        ],
                        [
                            'concepto' => 'Buenas condiciones de la unidad',
                            'peso' => 15,
                            'posicion' => 3,
                            'id_departamento' => $cfg['cc'],
                            'opciones' => [
                                ['nombre' => 'Buen estado', 'valor' => 15],
                                ['nombre' => 'Mal estado', 'valor' => 0],
                            ],
                        ],
                        [
                            'concepto' => 'Unidad limpia',
                            'peso' => 15,
                            'posicion' => 4,
                            'id_departamento' => $cfg['cc'],
                            'opciones' => [
                                ['nombre' => 'Limpia', 'valor' => 15],
                                ['nombre' => 'Sucia', 'valor' => 0],
                            ],
                        ],
                        [
                            'concepto' => 'Disponibilidad de unidades cuando se requieran',
                            'peso' => 15,
                            'posicion' => 5,
                            'id_departamento' => $cfg['pedidos'],
                            'opciones' => [
                                ['nombre' => 'Siempre disponible', 'valor' => 15],
                                ['nombre' => 'Disponible con previo aviso', 'valor' => 8],
                                ['nombre' => 'No disponible', 'valor' => 0],
                            ],
                        ],
                        [
                            'concepto' => 'Presentarse en tiempo para la carga',
                            'peso' => 15,
                            'posicion' => 6,
                            'id_departamento' => $cfg['pedidos'],
                            'opciones' => [
                                ['nombre' => 'A tiempo', 'valor' => 15],
                                ['nombre' => 'Retraso menor', 'valor' => 8],
                                ['nombre' => 'Retraso mayor', 'valor' => 0],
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
                            'id_formato' => $formatoPt->id,
                            'tipo_entrada' => 'radio',
                        ]));

                        foreach ($opciones as $i => $opcionData) {
                            FormatoReevaluacionOpcion::create([
                                'id_criterio' => $criterio->id,
                                'posicion' => $i + 1,
                                'etiqueta' => $opcionData['nombre'],
                                'valor' => $opcionData['valor'],
                            ]);
                        }
                    }

                    $this->command->info("{$formatoPt->nombre} creado/actualizado (ID: {$formatoPt->id}), criterios: " . $formatoPt->fresh()->criterios()->count());
                }
            }

            // Remove individual assignments for PT formats
            if (!empty($idsPt)) {
                $eliminadas = FormatoReevaluacionUsuario::whereIn('id_formato', $idsPt)->delete();
                if ($eliminadas > 0) {
                    $this->command->info("Asignaciones individuales eliminadas de formatos PT: {$eliminadas}");
                } else {
                    $this->command->info('Sin asignaciones individuales para eliminar en formatos PT.');
                }
            }

            $this->command->info('Categoría: ' . $categoria->nombre);
            $this->command->info('Departamentos creados/actualizados: Ventas, CC PL1, CC PL2, CC PL3, Pedidos Pecuarios, Pedidos Mascotas');
        });
    }
}
