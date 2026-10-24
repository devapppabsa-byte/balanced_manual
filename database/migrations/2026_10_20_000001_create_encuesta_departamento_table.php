<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('encuesta_departamento', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_encuesta');
            $table->unsignedBigInteger('id_departamento');
            $table->timestamps();

            $table->unique(['id_encuesta', 'id_departamento']);

            $table->foreign('id_encuesta')->references('id')->on('encuestas')->cascadeOnDelete();
            $table->foreign('id_departamento')->references('id')->on('departamentos')->cascadeOnDelete();
        });

        DB::table('encuesta_departamento')->insertUsing(
            ['id_encuesta', 'id_departamento'],
            DB::table('encuestas')
                ->select('id', 'id_departamento')
                ->whereNotNull('id_departamento')
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('encuesta_departamento');
    }
};
