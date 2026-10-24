<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('formato_reevaluacion_criterios', function (Blueprint $table) {
            $table->unsignedBigInteger('id_departamento')->nullable()->after('peso');
            $table->foreign('id_departamento')
                ->references('id')
                ->on('departamentos')
                ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('formato_reevaluacion_criterios', function (Blueprint $table) {
            $table->dropForeign(['id_departamento']);
            $table->dropColumn('id_departamento');
        });
    }
};
