<?php

use App\Support\BitacoraCadena;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('activity_logs', 'hash')) {
            Schema::table('activity_logs', function (Blueprint $t) {
                $t->string('hash_prev', 64)->nullable();
                $t->string('hash', 64)->nullable();
            });
        }

        // Sella los registros que ya existían
        $prev = null;
        foreach (DB::table('activity_logs')->orderBy('id')->lazy() as $row) {
            $hash = $row->hash ?: BitacoraCadena::sello((array) $row, $prev);
            if (!$row->hash) {
                DB::table('activity_logs')->where('id', $row->id)->update(['hash_prev' => $prev, 'hash' => $hash]);
            }
            $prev = $hash;
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('activity_logs', 'hash')) {
            Schema::table('activity_logs', fn (Blueprint $t) => $t->dropColumn(['hash_prev', 'hash']));
        }
    }
};
