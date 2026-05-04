<?php

namespace App\Mail;

use App\Models\Invitation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InvitationMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public function __construct(public Invitation $invitation)
    {
    }

    public function envelope(): Envelope
    {
        $name = $this->invitation->department?->name ?? 'your team';

        return new Envelope(
            subject: 'Invitation: '.$name,
        );
    }

    public function content(): Content
    {
        $base = rtrim((string) config('app.frontend_url'), '/');
        $acceptUrl = $base.'/accept-invitation?token='.urlencode($this->invitation->token);

        return new Content(
            view: 'emails.invitation',
            with: [
                'acceptUrl' => $acceptUrl,
                'departmentName' => $this->invitation->department?->name ?? 'your team',
            ],
        );
    }
}
