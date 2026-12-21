<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\ActivityLog;

class ResetInstitutionalRootCommand extends Command
{
    protected $signature = 'institutional:root-reset {--password= : Contraseña personalizada para el usuario root}';
    protected $description = 'Restaura o genera las credenciales del usuario Superadministrador (Root) institucional';

    public function handle(): int
    {
        $password = $this->option('password') ?: Str::random(12);

        $root = User::where('username', 'root')
            ->orWhere('email', 'admin@gob.sv')
            ->orWhere('role', 'admin')
            ->first();

        if (!$root) {
            $root = User::create([
                'name' => 'Superadministrador Root',
                'username' => 'root',
                'email' => 'admin@gob.sv',
                'password' => Hash::make($password),
                'role' => 'admin',
                'is_active' => true,
                'department' => 'Dirección de TI',
            ]);
            $this->info("✨ Se ha creado el usuario Root institucional.");
        } else {
            $root->update([
                'username' => $root->username ?: 'root',
                'password' => Hash::make($password),
                'is_active' => true,
                'role' => 'admin',
                'current_session_id' => null,
            ]);
            $this->info("🔑 Contraseña y estado del usuario Root restaurados exitosamente.");
        }

        try {
            ActivityLog::record(
                'seguridad',
                'root_reset',
                "La clave del usuario root ({$root->email}) fue restablecida mediante la consola CLI."
            );
        } catch (\Throwable $e) {}

        $this->table(['Parámetro', 'Valor'], [
            ['Nombre', $root->name],
            ['Usuario', $root->username],
            ['Correo', $root->email],
            ['Nueva Contraseña', $password],
            ['Rol', $root->role],
            ['Estado', 'Activo (Sesión desvinculada)'],
        ]);

        $this->warn("⚠️  Guarda esta contraseña en un lugar seguro.");
        return Command::SUCCESS;
    }
}
