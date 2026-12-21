<?php

namespace App\Mail;

use App\Models\SystemSetting;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class TestSmtpMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public array $diagnostics, public ?SystemSetting $setting = null)
    {
        $this->setting ??= SystemSetting::current();
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            from: new Address($this->setting->mail_from_address ?: config('mail.from.address'), $this->setting->mail_from_name ?: config('institutional.name')),
            subject: '✅ [Prueba Exitosa] Verificación de Conexión SMTP - ' . config('institutional.name'),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'emails.test_smtp');
    }
}
