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
        Schema::create('formato_reevaluacion_usuarios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_formato');
            $table->foreign('id_formato')
                ->references('id')
                ->on('formatos_reevaluacion')
                ->onDelete('cascade');

            $table->unsignedBigInteger('id_user');
            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->onDelete('cascade');

            $table->unique(['id_formato', 'id_user']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formato_reevaluacion_usuarios');
    }
};