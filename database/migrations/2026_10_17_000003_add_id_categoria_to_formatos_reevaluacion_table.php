<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('formatos_reevaluacion', function (Blueprint $table) {
            $table->unsignedBigInteger('id_categoria')->nullable()->after('nombre');
            $table->foreign('id_categoria')
                ->references('id')
                ->on('proveedor_categorias')
                ->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::table('formatos_reevaluacion', function (Blueprint $table) {
            $table->dropForeign(['id_categoria']);
            $table->dropColumn('id_categoria');
        });
    }
};
