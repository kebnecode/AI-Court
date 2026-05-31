<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\CaseModel;

class CaseFiledNotification extends Mailable
{
    use Queueable, SerializesModels;

    public $case;
    public $user;

    public function __construct(CaseModel $case, $user)
    {
        $this->case = $case;
        $this->user = $user;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New Case Filed - ' . $this->case->case_number,
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.case-filed',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
