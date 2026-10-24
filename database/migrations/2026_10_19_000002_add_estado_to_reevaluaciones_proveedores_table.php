<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reevaluaciones_proveedores', function (Blueprint $table) {
            $table->enum('estado', ['abierto', 'completado'])->default('completado')->after('firma');
            $table->decimal('calificacion_total', 5, 2)->nullable()->default(null)->change();
            $table->enum('dictamen', ['aprobado', 'condicionado', 'no_aprobado'])->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('reevaluaciones_proveedores', function (Blueprint $table) {
            $table->dropColumn('estado');
            $table->decimal('calificacion_total', 5, 2)->default(0)->change();
            $table->enum('dictamen', ['aprobado', 'condicionado', 'no_aprobado'])->nullable(false)->change();
        });
    }
};
