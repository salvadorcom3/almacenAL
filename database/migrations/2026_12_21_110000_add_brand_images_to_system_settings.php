<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Imágenes institucionales cargadas desde el Panel de control (ícono de la sidebar y hero del login). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('system_settings', function (Blueprint $table) {
            $table->string('logo_path')->nullable();
            $table->string('hero_path')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('system_settings', fn (Blueprint $t) => $t->dropColumn(['logo_path', 'hero_path']));
    }
};
