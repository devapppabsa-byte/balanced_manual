<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reevaluaciones_proveedores', function (Blueprint $table) {
            $table->string('firma', 255)->nullable()->after('producto');
        });
    }

    public function down(): void
    {
        Schema::table('reevaluaciones_proveedores', function (Blueprint $table) {
            $table->dropColumn('firma');
        });
    }
};