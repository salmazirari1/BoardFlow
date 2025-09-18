<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class UserMessageMail extends Mailable
{
    use Queueable, SerializesModels;

    public string $subjectLine;
    public string $content;
    public ?string $senderName;
    public ?string $committee;

    public function __construct(string $subjectLine, string $content, ?string $senderName = null, ?string $committee = null)
    {
        $this->subjectLine = $subjectLine;
        $this->content = $content;
        $this->senderName = $senderName;
        $this->committee = $committee;
    }

    public function build()
    {
        return $this->subject($this->subjectLine)
            ->view('emails.user-message')
            ->with([
                'subjectLine' => $this->subjectLine,
                'content' => $this->content,
                'senderName' => $this->senderName,
                'committee' => $this->committee,
            ]);
    }
}
