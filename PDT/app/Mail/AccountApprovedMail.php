<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AccountApprovedMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $recipientName;
    public string $accountEmail;
    public ?string $plainPassword;
    public string $loginUrl;
    public string $roleLabel;
    public ?string $referenceId;

    public function __construct(
        string $recipientName,
        string $accountEmail,
        ?string $plainPassword,
        string $loginUrl,
        string $roleLabel,
        ?string $referenceId = null
    ) {
        $this->recipientName = $recipientName;
        $this->accountEmail = $accountEmail;
        $this->plainPassword = $plainPassword;
        $this->loginUrl = $loginUrl;
        $this->roleLabel = $roleLabel;
        $this->referenceId = $referenceId;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'ការអនុម័តគណនីជោគជ័យ - សាលារៀន ជំនាន់ថ្មី',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.account-approved',
        );
    }

    public function attachments(): array
    {
        return [];
    }
}
