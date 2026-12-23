<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class GoogleAccountApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public string $recipientName,
        public string $accountEmail,
        public string $loginUrl
    ) {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'គណនីរបស់អ្នកត្រូវបានអនុម័តហើយ!',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.google-account-approved',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
