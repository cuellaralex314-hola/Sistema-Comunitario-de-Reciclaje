<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Nota opcional que el vecino agrega a su publicación para aclarar algo
 * ("están en la vereda", "son pesadas"). Máximo 140 caracteres.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('materiales', function (Blueprint $table) {
            $table->string('nota', 140)->nullable()->after('foto_path');
        });
    }

    public function down(): void
    {
        Schema::table('materiales', function (Blueprint $table) {
            $table->dropColumn('nota');
        });
    }
};
