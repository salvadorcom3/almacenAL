<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'username')) {
                $table->string('username', 100)->nullable()->unique()->after('email');
            }
            if (!Schema::hasColumn('users', 'document_id')) {
                $table->string('document_id', 50)->nullable()->index()->after('username'); // DUI / Cédula / DNI
            }
            if (!Schema::hasColumn('users', 'file_number')) {
                $table->string('file_number', 50)->nullable()->index()->after('document_id'); // Carnet / Expediente
            }
            if (!Schema::hasColumn('users', 'department')) {
                $table->string('department', 255)->nullable()->after('file_number'); // Unidad / Dependencia
            }
            if (!Schema::hasColumn('users', 'role')) {
                $table->string('role', 50)->default('user')->after('department'); // admin, staff, operator, user
            }
            if (!Schema::hasColumn('users', 'is_active')) {
                $table->boolean('is_active')->default(true)->after('role');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(array_filter([
                Schema::hasColumn('users', 'username') ? 'username' : null,
                Schema::hasColumn('users', 'document_id') ? 'document_id' : null,
                Schema::hasColumn('users', 'file_number') ? 'file_number' : null,
                Schema::hasColumn('users', 'department') ? 'department' : null,
                Schema::hasColumn('users', 'role') ? 'role' : null,
                Schema::hasColumn('users', 'is_active') ? 'is_active' : null,
            ]));
        });
    }
};
