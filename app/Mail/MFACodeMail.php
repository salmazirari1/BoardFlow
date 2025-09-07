<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MFACodeMail extends Mailable
{
    use Queueable, SerializesModels;

    public $mfaCode;
    public $userName;
    public $qrCodeUrl;
    public $secret;

    /**
     * Create a new message instance.
     */
    public function __construct($mfaCode, $userName, $qrCodeUrl = null, $secret = null)
    {
        $this->mfaCode = $mfaCode;
        $this->userName = $userName;
        $this->qrCodeUrl = $qrCodeUrl;
        $this->secret = $secret;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Code de vérification MFA - Plateforme ANEP',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.mfa-code',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
} 