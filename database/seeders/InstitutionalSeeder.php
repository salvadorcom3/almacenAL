<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\ActivityLog;

class InstitutionalSeeder extends Seeder
{
    /**
     * Semilla institucional con el usuario superadmin / root y roles base.
     */
    public function run(): void
    {
        // 1. Crear o actualizar Usuario Superadmin / Root
        $rootUser = User::updateOrCreate(
            ['email' => 'admin@gob.sv'],
            [
                'name' => 'Administrador General (Root)',
                'username' => 'root',
                'password' => Hash::make('Admin1234!'),
                'role' => 'admin',
                'is_active' => true,
                'department' => 'Dirección de Tecnologías de la Información',
                'document_id' => '00000000-0',
                'file_number' => 'ADM-001',
                'email_verified_at' => now(),
            ]
        );

        // 2. Crear Operador / Staff Institucional de ejemplo
        $staffUser = User::updateOrCreate(
            ['email' => 'staff@gob.sv'],
            [
                'name' => 'Operador Institucional',
                'username' => 'operador',
                'password' => Hash::make('Staff1234!'),
                'role' => 'staff',
                'is_active' => true,
                'department' => 'Unidad Operativa',
                'document_id' => '00000000-1',
                'file_number' => 'OP-001',
                'email_verified_at' => now(),
            ]
        );

        // 3. Registrar en bitácora si la tabla existe
        try {
            ActivityLog::record(
                'sistema',
                'seeder',
                'Inicialización del sistema institucional completada con usuario root y roles base.'
            );
        } catch (\Throwable $e) {}

        $this->command?->info("✅ Seeder institucional ejecutado exitosamente.");
        $this->command?->line("   - Superadmin (Root): admin@gob.sv / usuario: 'root' / clave: 'Admin1234!'");
        $this->command?->line("   - Operador Staff: staff@gob.sv / usuario: 'operador' / clave: 'Staff1234!'");
    }
}
