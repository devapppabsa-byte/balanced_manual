<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reevaluacion_detalles', function (Blueprint $table) {
            $table->unsignedBigInteger('id_aporte')->nullable()->after('id_reevaluacion');
            $table->foreign('id_aporte')
                ->references('id')
                ->on('reevaluacion_aportes')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('reevaluacion_detalles', function (Blueprint $table) {
            $table->dropForeign(['id_aporte']);
            $table->dropColumn('id_aporte');
        });
    }
};
