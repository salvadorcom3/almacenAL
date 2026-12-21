<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('app_notifications')) {
            Schema::create('app_notifications', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
                $table->string('title', 255);
                $table->text('message');
                $table->string('type', 50)->default('info'); // info, success, warning, urgent
                $table->string('badge', 50)->nullable();    // Texto para la etiqueta (ej: 'Vencido', 'Aprobado')
                $table->string('badge_class', 100)->nullable(); // Clases CSS Tailwind
                $table->string('action_url', 500)->nullable();
                $table->unsignedTinyInteger('priority_rank')->default(10); // 1 = Máxima urgencia
                $table->timestamp('read_at')->nullable()->index();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('app_notifications');
    }
};
