<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppNotification extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'message',
        'type',          // info, success, warning, urgent
        'badge',          // Texto de la píldora
        'badge_class',    // Clases CSS Tailwind
        'action_url',
        'priority_rank',  // 1 = urgente, 5 = normal, 10 = bajo
        'read_at',
    ];

    protected $casts = [
        'read_at' => 'datetime',
        'priority_rank' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    public function getIsUnreadAttribute(): bool
    {
        return is_null($this->read_at);
    }

    public function markAsRead(): bool
    {
        return $this->update(['read_at' => now()]);
    }

    /**
     * Helper para despachar una notificación rápida a un usuario.
     */
    public static function notify(
        int $userId,
        string $title,
        string $message,
        string $type = 'info',
        ?string $badge = null,
        ?string $actionUrl = null,
        int $priorityRank = 5
    ): self {
        $badgeClasses = match($type) {
            'urgent', 'danger' => 'bg-rose-100 text-rose-800 border-rose-300',
            'warning' => 'bg-amber-100 text-amber-800 border-amber-300',
            'success' => 'bg-emerald-100 text-emerald-800 border-emerald-300',
            default => 'bg-blue-100 text-blue-800 border-blue-300',
        };

        return self::create([
            'user_id' => $userId,
            'title' => $title,
            'message' => $message,
            'type' => $type,
            'badge' => $badge ?? match($type) {
                'urgent', 'danger' => 'Urgente',
                'warning' => 'Aviso',
                'success' => 'Completado',
                default => 'Información',
            },
            'badge_class' => $badgeClasses,
            'action_url' => $actionUrl,
            'priority_rank' => $priorityRank,
        ]);
    }
}
