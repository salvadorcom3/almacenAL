<?php

namespace App\Jobs;

use App\Services\SafeMailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Mail\Mailable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Envío de correo en segundo plano (patrón VisitasAL): el usuario no espera al SMTP y un fallo
 * nunca interrumpe la operación. SendSafeMail::dispatch('a@b.com', $mailable);
 */
class SendSafeMail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $backoff = 60;

    public function __construct(public string $email, public Mailable $mailable, public string $context = 'la notificación')
    {
    }

    public function handle(): void
    {
        if (!SafeMailService::send($this->email, $this->mailable, $this->context) && $this->attempts() < $this->tries) {
            $this->release($this->backoff);
        }
    }
}
