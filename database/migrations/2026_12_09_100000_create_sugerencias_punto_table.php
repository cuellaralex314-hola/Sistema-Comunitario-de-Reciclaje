<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Sugerencias de nuevos puntos verdes que envían los usuarios desde el mapa.
 * El admin las revisa y, si corresponde, crea el punto a partir de ellas.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sugerencias_punto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('nombre', 100);
            $table->string('direccion', 150);
            $table->string('materiales', 255);
            $table->string('horarios', 120)->nullable();
            $table->string('estado', 20)->default('pendiente')->index();
            $table->timestamp('revisada_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sugerencias_punto');
    }
};
