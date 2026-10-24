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
        Schema::create('formato_reevaluacion_criterios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_formato');
            $table->foreign('id_formato')
                ->references('id')
                ->on('formatos_reevaluacion')
                ->onDelete('cascade');

            $table->integer('posicion');
            $table->string('concepto');
            $table->enum('tipo_entrada', ['radio', 'numero'])->default('radio');
            $table->decimal('peso', 8, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formato_reevaluacion_criterios');
    }
};