<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('system_settings')) {
            Schema::create('system_settings', function (Blueprint $table) {
                $table->id();
                $table->string('institution')->nullable();
                $table->string('system_name')->nullable();
                $table->string('phone', 50)->nullable();
                $table->string('email')->nullable();
                $table->string('mail_mailer', 20)->default('smtp');
                $table->string('mail_host', 150)->nullable();
                $table->unsignedInteger('mail_port')->nullable();
                $table->string('mail_username', 150)->nullable();
                $table->text('mail_password')->nullable();   // cifrada
                $table->string('mail_encryption', 10)->nullable();
                $table->string('mail_from_address', 150)->nullable();
                $table->string('mail_from_name', 150)->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
