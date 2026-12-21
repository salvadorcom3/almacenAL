<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Bitácora de auditoría (patrón VisitasAL / ParqueoAL).
 *
 * Dos formas de uso:
 *   ActivityLog::record('login', 'Inicio de sesión de Ana', $user);                   // forma corta
 *   ActivityLog::record('seguridad', 'session_takeover', 'Descripción', ['ip' => ..]); // módulo + acción
 * El módulo de la forma corta se infiere de config('institutional.audit.infer').
 * Guarda una instantánea del usuario (nombre, correo, rol) para que el historial sobreviva a su eliminación.
 */
class ActivityLog extends Model
{
    protected $fillable = [
        'user_id', 'user_name', 'user_email', 'user_role',
        'module', 'action', 'description', 'properties',
        'subject_type', 'subject_id', 'ip_address', 'user_agent',
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    // Sello encadenado (modules/integrity): cada registro firma al anterior
    protected static function booted(): void
    {
        static::creating(function (self $log) {
            if (!class_exists(\App\Support\BitacoraCadena::class) || !\App\Support\BitacoraCadena::activa()) {
                return;
            }
            \App\Support\BitacoraCadena::bloquear();
            $log->created_at = $log->created_at ?: now();
            $log->hash_prev = \App\Support\BitacoraCadena::ultimoSello();
            $log->hash = \App\Support\BitacoraCadena::sello($log->getAttributes(), $log->hash_prev);
        });
        static::created(function () {
            if (class_exists(\App\Support\BitacoraCadena::class) && \App\Support\BitacoraCadena::activa()) {
                \App\Support\BitacoraCadena::liberar();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subject()
    {
        return $this->morphTo();
    }

    public static function record(string $arg1, string $arg2 = '', mixed $arg3 = null, mixed $arg4 = null, ?User $arg5 = null): ?self
    {
        $subject = null;

        if (is_string($arg3)) {
            // record(módulo, acción, descripción, propiedades[], usuario)
            [$module, $action, $description] = [strtolower($arg1), $arg2, $arg3];
            $properties = is_array($arg4) ? $arg4 : [];
            $user = $arg5 ?? ($arg4 instanceof User ? $arg4 : null);
        } else {
            // record(acción, descripción, sujeto|usuario|propiedades[])
            [$action, $description] = [$arg1, $arg2];
            $properties = [];
            $user = null;

            if ($arg3 instanceof User) {
                $user = $arg3;
            } elseif (is_array($arg3)) {
                $properties = $arg3;
            } elseif ($arg3 instanceof Model) {
                $subject = $arg3;
                $properties = ['entity' => class_basename($arg3), 'id' => $arg3->getKey()];
            }
            if ($arg4 instanceof User) {
                $user = $arg4;
            }
            $module = static::inferModule($action);
        }

        $user ??= auth()->user();
        $request = request();

        try {
            return static::create([
                'user_id' => $user?->id,
                'user_name' => $user ? ($user->name ?? $user->username) : 'Sistema',
                'user_email' => $user?->email,
                'user_role' => $user?->role,
                'module' => $module,
                'action' => $action,
                'description' => $description,
                'properties' => $properties ?: null,
                'subject_type' => $subject ? get_class($subject) : null,
                'subject_id' => $subject?->getKey(),
                'ip_address' => $request?->ip(),
                'user_agent' => substr((string) $request?->userAgent(), 0, 255),
            ]);
        } catch (\Throwable $e) {
            // La bitácora nunca debe romper la acción del usuario.
            \Log::warning('[ActivityLog] No se pudo registrar: ' . $e->getMessage());
            return null;
        }
    }

    protected static function inferModule(string $action): string
    {
        if (in_array($action, ['login', 'logout', 'quick_login'], true)) {
            return 'seguridad';
        }
        foreach (config('institutional.audit.infer', ['usuario' => 'usuarios', 'report' => 'reportes', 'correo' => 'comunicacion']) as $needle => $module) {
            if (str_contains($action, $needle)) {
                return $module;
            }
        }
        return 'sistema';
    }

    public function getModuleLabelAttribute(): string
    {
        return config("institutional.audit.modules.{$this->module}")
            ?? ucwords(str_replace('_', ' ', (string) $this->module));
    }

    public function getActionLabelAttribute(): string
    {
        return config("institutional.audit.actions.{$this->action}")
            ?? ucwords(str_replace('_', ' ', (string) $this->action));
    }
}
