<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Meeting;
use App\Models\MeetingParticipant;
use App\Models\MeetingInvitation;

class MeetingInvitationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $meeting;
    public $participant;
    public $invitation;

    /**
     * Create a new message instance.
     */
    public function __construct(Meeting $meeting, MeetingParticipant $participant, MeetingInvitation $invitation)
    {
        $this->meeting = $meeting;
        $this->participant = $participant;
        $this->invitation = $invitation;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Invitation à la réunion : ' . $this->meeting->title,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        $acceptUrl = url("/meetings/invitations/{$this->invitation->token}/accept");
        $declineUrl = url("/meetings/invitations/{$this->invitation->token}/decline");
        
        return new Content(
            view: 'emails.meeting-invitation',
            with: [
                'meeting' => $this->meeting,
                'participant' => $this->participant,
                'acceptUrl' => $acceptUrl,
                'declineUrl' => $declineUrl,
            ],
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
