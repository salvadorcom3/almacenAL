<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

/**
 * Parámetros editables desde el Panel de Control (una sola fila).
 * Por defecto toma los valores del .env; al guardar en el panel, la BD manda.
 * La contraseña SMTP se almacena cifrada con APP_KEY.
 */
class SystemSetting extends Model
{
    protected $table = 'system_settings';

    protected static ?self $cachedCurrent = null;

    protected $fillable = [
        'institution', 'system_name', 'phone', 'email',
        'mail_mailer', 'mail_host', 'mail_port', 'mail_username', 'mail_password',
        'mail_encryption', 'mail_from_address', 'mail_from_name',
    ];

    protected $casts = ['mail_port' => 'integer'];

    protected static function booted(): void
    {
        static::saved(fn () => static::$cachedCurrent = null);
        static::deleted(fn () => static::$cachedCurrent = null);
    }

    public function getMailPasswordAttribute($value): ?string
    {
        if (empty($value)) {
            return null;
        }
        try {
            return Crypt::decryptString($value);
        } catch (\Throwable) {
            return $value; // compatibilidad con texto plano previo
        }
    }

    public function setMailPasswordAttribute($value): void
    {
        $this->attributes['mail_password'] = empty($value) ? null : Crypt::encryptString($value);
    }

    public static function current(): self
    {
        return static::$cachedCurrent ??= static::firstOrCreate([], [
            'institution' => config('institutional.organization'),
            'system_name' => config('institutional.name'),
            'mail_mailer' => config('mail.default', 'smtp'),
            'mail_host' => config('mail.mailers.smtp.host'),
            'mail_port' => config('mail.mailers.smtp.port', 587),
            'mail_username' => config('mail.mailers.smtp.username'),
            'mail_password' => config('mail.mailers.smtp.password'),
            'mail_encryption' => config('mail.mailers.smtp.encryption', 'tls') ?: 'none',
            'mail_from_address' => config('mail.from.address'),
            'mail_from_name' => config('mail.from.name') ?: config('institutional.name'),
        ]);
    }

    /** Aplica la configuración de correo guardada al runtime (SafeMailService la invoca antes de enviar). */
    public static function applyMailConfig(): void
    {
        try {
            $s = static::current();
            $map = [
                'mail.default' => $s->mail_mailer,
                'mail.mailers.smtp.host' => $s->mail_host,
                'mail.mailers.smtp.port' => $s->mail_port ? (int) $s->mail_port : null,
                'mail.mailers.smtp.username' => $s->mail_username,
                'mail.mailers.smtp.password' => $s->mail_password,
                'mail.mailers.smtp.encryption' => $s->mail_encryption === 'none' ? null : $s->mail_encryption,
                'mail.from.address' => $s->mail_from_address,
                'mail.from.name' => $s->mail_from_name,
            ];
            foreach ($map as $key => $value) {
                if (!empty($value)) {
                    config([$key => $value]);
                }
            }
        } catch (\Throwable) {
            // La tabla puede no existir aún (antes de migrar).
        }
    }
}
