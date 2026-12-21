<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('activity_logs')) {
            Schema::create('activity_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
                $table->string('user_name', 150)->nullable();   // Instantánea del usuario
                $table->string('user_email', 150)->nullable();
                $table->string('user_role', 50)->nullable();
                $table->string('module', 50)->default('sistema')->index();
                $table->string('action', 100)->index();
                $table->text('description');
                $table->json('properties')->nullable();
                $table->nullableMorphs('subject');
                $table->string('ip_address', 45)->nullable();
                $table->string('user_agent', 255)->nullable();
                $table->timestamps();
                $table->index('created_at');
            });
            return;
        }

        // Proyectos con la versión anterior del kit: añadir columnas faltantes.
        Schema::table('activity_logs', function (Blueprint $table) {
            foreach ([
                'user_name' => fn () => $table->string('user_name', 150)->nullable(),
                'user_email' => fn () => $table->string('user_email', 150)->nullable(),
                'user_role' => fn () => $table->string('user_role', 50)->nullable(),
                'module' => fn () => $table->string('module', 50)->default('sistema')->index(),
                'properties' => fn () => $table->json('properties')->nullable(),
            ] as $column => $add) {
                if (!Schema::hasColumn('activity_logs', $column)) {
                    $add();
                }
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
