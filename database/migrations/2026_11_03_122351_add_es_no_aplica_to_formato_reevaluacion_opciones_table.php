<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('formato_reevaluacion_opciones', function (Blueprint $table) {
            $table->boolean('es_no_aplica')->default(false)->after('valor');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('formato_reevaluacion_opciones', function (Blueprint $table) {
            $table->dropColumn('es_no_aplica');
        });
    }
};
