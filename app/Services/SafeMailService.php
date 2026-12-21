<?php

namespace App\Services;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Models\User;

/**
 * Servicio Centralizado para el Envío Seguro y No Bloqueante de Notificaciones por Correo.
 * 
 * Si ocurre cualquier anomalía (correo vacío, formato inválido, servidor SMTP caído o error de credenciales),
 * nunca detiene la ejecución de la aplicación ni genera un Error 500. En su lugar:
 * 1. Registra el aviso en los logs del sistema.
 * 2. Emite una alerta de sesión flash 'mail_error' visible para el usuario operador.
 * 3. Retorna false de forma segura.
 */
class SafeMailService
{
    /**
     * Despacha un correo de forma protegida.
     *
     * @param mixed $recipient Instancia de User, objeto con email/name o string con la dirección
     * @param mixed $mailable Instancia Mailable de Laravel
     * @param string $actionContext Descripción en español (ej. "el alta de usuario", "la alerta de trámite")
     * @param string|null $switchKey Interruptor opcional (patrón BibliotecaAL): si config('institutional.mail.switches.<clave>') es false, no envía
     * @return bool True si se envió exitosamente, False si ocurrió alguna contingencia
     */
    public static function send(mixed $recipient, mixed $mailable, string $actionContext = 'la notificación', ?string $switchKey = null): bool
    {
        if ($switchKey !== null && !config("institutional.mail.switches.{$switchKey}", true)) {
            Log::info("[SafeMailService] Envío de {$actionContext} omitido: el interruptor '{$switchKey}' está desactivado.");
            return true;
        }

        // Credenciales SMTP guardadas desde el Panel de Control (módulo mail-settings), si está instalado
        if (class_exists(\App\Models\SystemSetting::class)) {
            \App\Models\SystemSetting::applyMailConfig();
        }

        $email = null;
        $userName = 'Usuario';

        if ($recipient instanceof User) {
            $email = trim($recipient->email ?? '');
            $userName = $recipient->name ?: ('Usuario #' . $recipient->id);
        } elseif (is_object($recipient)) {
            $email = trim($recipient->email ?? '');
            $userName = $recipient->name ?? ($recipient->user->name ?? 'Usuario');
        } elseif (is_string($recipient)) {
            $email = trim($recipient);
            $userName = $recipient;
        }

        // 1. Validar presencia de dirección de correo
        if (empty($email)) {
            $msg = "Aviso: La acción se completó en el sistema, pero no se pudo enviar el correo de {$actionContext} porque '{$userName}' no tiene una dirección de correo registrada.";
            Log::warning("[SafeMailService] {$msg}");
            session()->flash('mail_error', $msg);
            return false;
        }

        // 2. Validar formato de correo electrónico
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $msg = "Aviso: La acción se completó en el sistema, pero no se pudo enviar el correo de {$actionContext} porque la dirección '{$email}' asignada a '{$userName}' es inválida.";
            Log::warning("[SafeMailService] {$msg}");
            session()->flash('mail_error', $msg);
            return false;
        }

        // 3. Comprobación rápida de socket SMTP (0.4s timeout) si el driver activo es SMTP
        $defaultMailer = config('mail.default', 'smtp');
        if ($defaultMailer === 'smtp') {
            $mailHost = config('mail.mailers.smtp.host', '127.0.0.1');
            $mailPort = (int) config('mail.mailers.smtp.port', 587);
            $timeout = (float) config('institutional.mail.socket_timeout', 0.4);

            $connection = @fsockopen($mailHost, $mailPort, $errno, $errstr, $timeout);
            if (!$connection) {
                $msg = "Aviso: La acción se completó en el sistema, pero no se pudo despachar el correo de {$actionContext} a {$email}. El servidor de correo saliente ({$mailHost}:{$mailPort}) no responde o se encuentra fuera de línea.";
                Log::warning("[SafeMailService] {$msg} [Error: {$errstr} ({$errno})]");
                session()->flash('mail_error', $msg);
                return false;
            }
            if (is_resource($connection)) {
                @fclose($connection);
            }
        }

        // 4. Intentar despacho protegido
        try {
            Mail::to($email)->send($mailable);
            return true;
        } catch (\Throwable $e) {
            $detail = $e->getMessage();
            if (str_contains($detail, '535') || str_contains(strtolower($detail), 'authentication')) {
                $detail = 'El servidor de correo rechazó las credenciales de autenticación (Error 535).';
            } elseif (str_contains(strtolower($detail), 'connection could not be established')) {
                $detail = 'No se pudo establecer enlace con el servidor de correo saliente.';
            }

            $msg = "Aviso: La acción se completó en el sistema, pero ocurrió un problema al enviar el correo de {$actionContext} a {$email}. Detalle: {$detail}";
            Log::warning("[SafeMailService] {$msg}");
            session()->flash('mail_error', $msg);
            return false;
        }
    }
}
