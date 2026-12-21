<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AdminNotificationEmail extends Mailable
{
    use Queueable, SerializesModels;

    public string $subjectLine;
    public string $heading;
    public string $summary;
    public array $details;
    public ?string $actionUrl;
    public ?string $actionLabel;

    /**
     * Create a new admin notification message instance.
     */
    public function __construct(
        string $subjectLine,
        string $heading,
        string $summary,
        array $details = [],
        ?string $actionUrl = null,
        ?string $actionLabel = null
    ) {
        $this->subjectLine = $subjectLine;
        $this->heading = $heading;
        $this->summary = $summary;
        $this->details = $details;
        $this->actionUrl = $actionUrl;
        $this->actionLabel = $actionLabel;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Eventio Admin] ' . $this->subjectLine,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.admin-notification',
        );
    }
}
