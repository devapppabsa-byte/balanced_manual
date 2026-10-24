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
        Schema::create('reevaluacion_detalles', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_reevaluacion');
            $table->foreign('id_reevaluacion')
                ->references('id')
                ->on('reevaluaciones_proveedores')
                ->onDelete('cascade');

            $table->unsignedBigInteger('id_criterio');
            $table->foreign('id_criterio')
                ->references('id')
                ->on('formato_reevaluacion_criterios')
                ->onDelete('cascade');

            $table->unsignedBigInteger('id_opcion')->nullable();
            $table->foreign('id_opcion')
                ->references('id')
                ->on('formato_reevaluacion_opciones')
                ->onDelete('cascade');

            $table->decimal('puntos_obtenidos', 8, 2)->default(0);
            $table->integer('numero_fila')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reevaluacion_detalles');
    }
};