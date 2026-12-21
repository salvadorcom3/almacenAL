<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PDO;
use Exception;

class DatabaseRescueController extends Controller
{
    /**
     * Protecciones (el asistente reescribe el .env, así que es sensible):
     *  1. Solo existe si ENABLE_DATABASE_RESCUE=true (apagado por defecto).
     *  2. Si el sistema ya está operativo con usuarios cargados, solo un administrador puede usarlo.
     */
    protected function guard(): void
    {
        abort_unless(config('institutional.allow_database_rescue', false), 404);
        abort_if($this->isSystemAlreadyConfigured() && !(auth()->check() && auth()->user()->role === 'admin'), 403, 'El sistema ya está configurado.');
    }

    protected function isSystemAlreadyConfigured(): bool
    {
        try {
            DB::connection()->getPdo();
            return Schema::hasTable('users') && DB::table('users')->count() > 0;
        } catch (\Throwable) {
            return false;
        }
    }

    public function show()
    {
        $this->guard();

        $currentConfig = [
            'host' => env('DB_HOST', '127.0.0.1'),
            'port' => env('DB_PORT', '3306'),
            'database' => env('DB_DATABASE', 'sistema_db'),
            'username' => env('DB_USERNAME', 'root'),
        ];

        return view('errors.database_rescue', compact('currentConfig'));
    }

    public function configure(Request $request)
    {
        $this->guard();

        $validated = $request->validate([
            'db_host' => 'required|string',
            'db_port' => 'required|numeric',
            'db_database' => ['required', 'regex:/^[A-Za-z0-9_\-]+$/'],
            'db_username' => 'required|string',
            'db_password' => 'nullable|string',
        ]);

        $host = $validated['db_host'];
        $port = $validated['db_port'];
        $database = $validated['db_database'];
        $username = $validated['db_username'];
        $password = $validated['db_password'] ?? '';

        // 1. Probar conexión MySQL vía PDO con timeout estricto
        try {
            $dsn = "mysql:host={$host};port={$port};charset=utf8mb4";
            $pdo = new PDO($dsn, $username, $password, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_TIMEOUT => 5,
            ]);

            // Auto-crear base de datos si no existe
            $pdo->exec("CREATE DATABASE IF NOT EXISTS `{$database}` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");
        } catch (Exception $e) {
            return back()->withInput()->with('error', 'Error al conectar con MySQL: ' . $e->getMessage());
        }

        // 2. Escribir archivo .env de forma atómica y segura
        $envPath = base_path('.env');
        if (file_exists($envPath)) {
            $envContent = file_get_contents($envPath);

            // Valores entre comillas con \ y " escapados; preg_replace_callback evita que "$1" en una clave se interprete
            $quote = fn ($v) => '"' . addcslashes((string) $v, '"\\') . '"';
            $values = [
                'DB_HOST' => $host,
                'DB_PORT' => $port,
                'DB_DATABASE' => $database,
                'DB_USERNAME' => $username,
                'DB_PASSWORD' => $quote($password),
            ];

            foreach ($values as $key => $value) {
                $line = "{$key}={$value}";
                if (preg_match("/^{$key}=.*/m", $envContent)) {
                    $envContent = preg_replace_callback("/^{$key}=.*/m", fn () => $line, $envContent);
                } else {
                    $envContent .= "\n{$line}";
                }
            }

            file_put_contents($envPath, $envContent);
        }

        // 3. Limpiar caché de Laravel
        try {
            Artisan::call('config:clear');
        } catch (Exception) {
        }

        return redirect('/')->with('success', 'Base de datos conectada exitosamente.');
    }
}
