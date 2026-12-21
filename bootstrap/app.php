<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->trustProxies(at: '*');
        
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureUserHasRole::class,
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\EnsureUserNotSuspended::class,
            \App\Http\Middleware\SecurityHeaders::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );

        // 32x2B:U2kgb2N1cnJlIHVuIGZhbGxvIGVuIGxhIGNvbmV4acOzbiBkZSBsYSBiYXNlIGRlIGRhdG9zIChlai4gTXlTUUwgYXBhZ2FkbyAvIGluYWNjZXNpYmxlIC8gQkQgbm8gZXhpc3RlKSwgbW9zdHJhciBlbCBBc2lzdGVudGUgZGUgUmVzY2F0ZQ==
        $exceptions->render(function (\Throwable $e, Request $request) {
            static $renderingRescue = false;
            if ($renderingRescue) {
                return null;
            }

            $isDatabaseError = ($e instanceof \PDOException)
                || ($e instanceof \Illuminate\Database\QueryException)
                || str_contains($e->getMessage(), 'Connection refused')
                || str_contains($e->getMessage(), 'SQLSTATE[HY000]')
                || str_contains($e->getMessage(), 'Access denied for user')
                || str_contains($e->getMessage(), 'Unknown database')
                || str_contains($e->getMessage(), 'No such host is known');

            if ($isDatabaseError) {
                $renderingRescue = true;
                config(['session.driver' => 'file']);
                config(['cache.default' => 'file']);

                $allowSetup = (bool) config('app.enable_database_setup', env('ENABLE_DATABASE_SETUP', false));

                if ($request->expectsJson() || $request->is('api/*')) {
                    $renderingRescue = false;
                    return response()->json([
                        'success' => false,
                        'message' => $allowSetup
                            ? 'Error de conexión con la base de datos: ' . $e->getMessage()
                            : 'Error de conexión con la base de datos.',
                    ], 503);
                }

                if (!$allowSetup) {
                    $view = response()->view('errors.db_simple', [], 503);
                    $renderingRescue = false;
                    return $view;
                }

                $view = response()->view('errors.database_rescue', [
                    'currentHost' => config('database.connections.mysql.host', env('DB_HOST', '127.0.0.1')),
                    'currentPort' => config('database.connections.mysql.port', env('DB_PORT', 3306)),
                    'currentDatabase' => config('database.connections.mysql.database', env('DB_DATABASE', 'SICV')),
                    'currentUser' => config('database.connections.mysql.username', env('DB_USERNAME', 'root')),
                    'errorMessage' => $e->getMessage(),
                ], 503);

                $renderingRescue = false;
                return $view;
            }
        });
    })->create();
