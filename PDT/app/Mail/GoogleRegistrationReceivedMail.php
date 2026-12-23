<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class GoogleRegistrationReceivedMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;

    public string $grade;

    public function __construct(User $user, string $grade)
    {
        $this->user = $user;
        $this->grade = $grade;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'សំណើចុះឈ្មោះចូលប្រើប្រព័ន្ធកំពុងរង់ចាំការអនុញ្ញាត',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.google-registration-received',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}