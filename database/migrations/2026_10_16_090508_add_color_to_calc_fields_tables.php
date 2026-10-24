<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('input_calculado', function (Blueprint $table) {
            $table->string('color', 7)->nullable()->after('unidad_medida');
        });

        Schema::table('input_vacio', function (Blueprint $table) {
            $table->string('color', 7)->nullable()->after('unidad_medida');
        });
    }

    public function down(): void
    {
        Schema::table('input_calculado', function (Blueprint $table) {
            $table->dropColumn('color');
        });

        Schema::table('input_vacio', function (Blueprint $table) {
            $table->dropColumn('color');
        });
    }
};
