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
        Schema::create('formato_reevaluacion_opciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_criterio');
            $table->foreign('id_criterio')
                ->references('id')
                ->on('formato_reevaluacion_criterios')
                ->onDelete('cascade');

            $table->integer('posicion');
            $table->string('etiqueta');
            $table->decimal('valor', 8, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formato_reevaluacion_opciones');
    }
};