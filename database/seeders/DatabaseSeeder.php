<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Database\Seeders\FletesMpPtSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            FormatosReevaluacionSeeder::class,
            ServicioMantenimientoSeeder::class,
            ListaVerificacionProveedoresSeeder::class,
            MantenimientoEquiposLaboratorioSeeder::class,
            ControlPlagasFumigacionSeeder::class,
            RecepcionMpEmpaquesSeeder::class,
            EvaluacionCapacitacionSeeder::class,
            OpcionesNoAplicaSeeder::class,
            ServicioLaboratorioSeeder::class,
        FletesMpPtSeeder::class,
        ]);
    }
}
