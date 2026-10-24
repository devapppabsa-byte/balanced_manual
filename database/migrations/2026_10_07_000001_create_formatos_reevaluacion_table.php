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
        Schema::create('formatos_reevaluacion', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('subtitulo')->nullable();
            $table->string('codigo')->nullable();
            $table->string('version')->nullable();
            $table->string('vigencia')->nullable();
            $table->enum('tipo_calculo', ['ponderado', 'puntos'])->default('puntos');
            $table->decimal('umbral_aprobado', 5, 2)->default(80);
            $table->decimal('umbral_condicionado', 5, 2)->nullable();
            $table->boolean('pide_planta')->default(false);
            $table->boolean('pide_departamento')->default(false);
            $table->boolean('pide_producto')->default(false);
            $table->boolean('activo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formatos_reevaluacion');
    }
};