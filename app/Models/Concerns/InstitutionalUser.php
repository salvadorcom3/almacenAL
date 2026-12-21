<?php

namespace App\Models\Concerns;

use App\Models\ActivityLog;
use App\Models\AppNotification;

/**
 * Rasgo del kit para el modelo User: roles, relaciones y accesores.
 * Se añade a cualquier User con una línea:   use \App\Models\Concerns\InstitutionalUser;
 * (el instalador lo hace solo). Fusiona sus propios $fillable y $casts vía initializeInstitutionalUser().
 */
trait InstitutionalUser
{
    public function initializeInstitutionalUser(): void
    {
        $this->mergeFillable(['username', 'document_id', 'file_number', 'department', 'role', 'is_active', 'auth_source']);
        $this->mergeCasts(['is_active' => 'boolean', 'last_login_at' => 'datetime']);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isStaff(): bool
    {
        return in_array($this->role, ['admin', 'staff', 'operator']);
    }

    public function hasRole(string|array $roles): bool
    {
        return in_array($this->role, (array) $roles);
    }

    public function appNotifications()
    {
        return $this->hasMany(AppNotification::class);
    }

    public function unreadAppNotifications()
    {
        return $this->hasMany(AppNotification::class)->whereNull('read_at');
    }

    public function activityLogs()
    {
        return $this->hasMany(ActivityLog::class);
    }

    public function getUnreadAppNotificationsCountAttribute(): int
    {
        return $this->unreadAppNotifications()->count();
    }

    /** Notificaciones no leídas / prioritarias SIEMPRE arriba, luego cronológico descendente. */
    public function getOrderedNotificationsAttribute()
    {
        return $this->appNotifications()
            ->orderByRaw('CASE WHEN read_at IS NULL THEN 0 ELSE 1 END')
            ->orderBy('priority_rank', 'asc')
            ->orderBy('created_at', 'desc')
            ->take(15)
            ->get();
    }
}
