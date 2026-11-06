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
        Schema::create('publicacion_reacciones', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_publicacion');
            $table->unsignedBigInteger('id_user');
            $table->string('tipo', 10);
            $table->timestamps();

            $table->foreign('id_publicacion')
                ->references('id')
                ->on('publicaciones')
                ->cascadeOnDelete();

            $table->foreign('id_user')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->unique(['id_publicacion', 'id_user']);
            $table->index(['id_publicacion', 'tipo']);
            $table->index('id_user');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('publicacion_reacciones');
    }
};
