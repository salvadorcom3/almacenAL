<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'current_session_id')) {
                $table->string('current_session_id', 255)->nullable()->after('remember_token');
            }
            if (!Schema::hasColumn('users', 'auth_source')) {
                $table->string('auth_source', 50)->default('local')->after('current_session_id'); // local, ldap, saml
            }
            if (!Schema::hasColumn('users', 'last_login_at')) {
                $table->timestamp('last_login_at')->nullable()->after('auth_source');
            }
            if (!Schema::hasColumn('users', 'last_login_ip')) {
                $table->string('last_login_ip', 45)->nullable()->after('last_login_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(array_filter([
                Schema::hasColumn('users', 'current_session_id') ? 'current_session_id' : null,
                Schema::hasColumn('users', 'auth_source') ? 'auth_source' : null,
                Schema::hasColumn('users', 'last_login_at') ? 'last_login_at' : null,
                Schema::hasColumn('users', 'last_login_ip') ? 'last_login_ip' : null,
            ]));
        });
    }
};
