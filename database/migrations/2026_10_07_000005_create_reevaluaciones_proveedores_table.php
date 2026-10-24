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
        Schema::create('reevaluaciones_proveedores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_formato');
            $table->foreign('id_formato')
                ->references('id')
                ->on('formatos_reevaluacion')
                ->onDelete('restrict');

            $table->unsignedBigInteger('id_user');
            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->onDelete('restrict');

            $table->unsignedBigInteger('id_proveedor')->nullable();
            $table->foreign('id_proveedor')
                ->references('id')
                ->on('proveedores')
                ->onDelete('restrict');

            $table->string('proveedor_nombre')->nullable();
            $table->string('departamento')->nullable();
            $table->string('planta')->nullable();
            $table->string('producto')->nullable();
            $table->date('fecha_evaluacion');
            $table->decimal('calificacion_total', 5, 2)->default(0);
            $table->enum('dictamen', ['aprobado', 'condicionado', 'no_aprobado']);
            $table->text('observaciones')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reevaluaciones_proveedores');
    }
};