<?php

namespace Database\Seeders;

use App\Models\FormatoReevaluacion;
use App\Models\FormatoReevaluacionCriterio;
use App\Models\FormatoReevaluacionOpcion;
use Illuminate\Database\Seeder;

class OpcionesNoAplicaSeeder extends Seeder
{
    public function run(): void
    {
        $codigos = [
            'FO/GP/CP/005/11',
            'FO/GP/CP/005/15',
            'FO/GP/CP/005/17',
        ];

        $formatos = FormatoReevaluacion::whereIn('codigo', $codigos)
            ->with('criterios.opciones')
            ->get();

        foreach ($formatos as $formato) {
            $this->command->info("Procesando N/A para {$formato->codigo} - {$formato->nombre}");

            foreach ($formato->criterios as $criterio) {
                if ($criterio->tipo_entrada !== 'radio') {
                    continue;
                }

                $opcionExistente = $criterio->opciones()
                    ->where(function ($q) {
                        $q->where('es_no_aplica', true)
                            ->orWhere('etiqueta', 'N/A')
                            ->orWhere('etiqueta', 'No aplica');
                    })
                    ->first();

                if ($opcionExistente) {
                    $opcionExistente->update([
                        'etiqueta' => 'N/A',
                        'valor' => 0,
                        'es_no_aplica' => true,
                    ]);
                    continue;
                }

                $maxPosicion = $criterio->opciones()->max('posicion') ?? 0;

                FormatoReevaluacionOpcion::create([
                    'id_criterio' => $criterio->id,
                    'posicion' => $maxPosicion + 1,
                    'etiqueta' => 'N/A',
                    'valor' => 0,
                    'es_no_aplica' => true,
                ]);
            }
        }

        $this->command->info('Opciones N/A agregadas/actualizadas correctamente.');
    }
}
