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
        Schema::create('orden_dia_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_orden_dia')->constrained('ordenes_dia')->cascadeOnDelete();
            $table->string('tipo', 20);
            $table->unsignedBigInteger('id_referencia');
            $table->string('nombre');
            $table->unsignedInteger('posicion');
            $table->timestamps();

            $table->unique(['id_orden_dia', 'tipo', 'id_referencia']);
            $table->index(['tipo', 'id_referencia']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orden_dia_items');
    }
};
