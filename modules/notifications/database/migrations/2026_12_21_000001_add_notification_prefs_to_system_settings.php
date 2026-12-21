<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('system_settings') && !Schema::hasColumn('system_settings', 'notification_prefs')) {
            Schema::table('system_settings', fn (Blueprint $t) => $t->text('notification_prefs')->nullable());
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('system_settings', 'notification_prefs')) {
            Schema::table('system_settings', fn (Blueprint $t) => $t->dropColumn('notification_prefs'));
        }
    }
};
