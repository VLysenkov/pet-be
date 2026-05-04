<?php

namespace App\Mail;

use App\Models\Assessment;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class AssessmentReminderMail extends Mailable implements ShouldQueue
{
    use Queueable;
    use SerializesModels;

    public function __construct(public Assessment $assessment)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Reminder: assessment '.$this->assessment->skillMatrix->title,
        );
    }

    public function content(): Content
    {
        $a = $this->assessment;

        return new Content(
            view: 'emails.assessment-reminder',
            with: [
                'candidateName' => $a->candidate->name,
                'matrixTitle' => $a->skillMatrix->title,
                'startsAt' => $a->slot->starts_at?->format('Y-m-d H:i e'),
                'endsAt' => $a->slot->ends_at?->format('H:i'),
                'expertName' => $a->expert->name,
            ],
        );
    }
}
