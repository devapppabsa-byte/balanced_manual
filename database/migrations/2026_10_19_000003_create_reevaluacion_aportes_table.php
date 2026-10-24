<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reevaluacion_aportes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_reevaluacion');
            $table->foreign('id_reevaluacion')
                ->references('id')
                ->on('reevaluaciones_proveedores')
                ->onDelete('cascade');

            $table->unsignedBigInteger('id_user');
            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->onDelete('restrict');

            $table->unsignedBigInteger('id_departamento')->nullable();
            $table->foreign('id_departamento')
                ->references('id')
                ->on('departamentos')
                ->onDelete('set null');

            $table->string('firma', 255)->nullable();
            $table->text('observaciones')->nullable();
            $table->timestamps();

            $table->unique(['id_reevaluacion', 'id_departamento'], 'aporte_folio_departamento_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reevaluacion_aportes');
    }
};
