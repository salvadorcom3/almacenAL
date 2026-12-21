<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class InstitutionalGenericMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $emailSubject;
    public string $heading;
    public array $paragraphs;
    public ?string $actionText;
    public ?string $actionUrl;

    public function __construct(
        string $emailSubject,
        string $heading,
        array $paragraphs = [],
        ?string $actionText = null,
        ?string $actionUrl = null
    ) {
        $this->emailSubject = $emailSubject;
        $this->heading = $heading;
        $this->paragraphs = $paragraphs;
        $this->actionText = $actionText;
        $this->actionUrl = $actionUrl;
    }

    public function build()
    {
        return $this->subject($this->emailSubject)
                    ->view('emails.institutional_notification');
    }
}
