<?php

namespace App\Console\Commands;

use App\Mail\AssessmentReminderMail;
use App\Models\Assessment;
use App\Services\Notifications\GoogleChatNotifier;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendAssessmentReminders extends Command
{
    protected $signature = 'assessments:send-reminders';

    protected $description = 'Send email and Chat reminders for assessments starting within 24 hours';

    public function handle(GoogleChatNotifier $googleChatNotifier): int
    {
        $windowEnd = now()->addDay();

        $query = Assessment::query()
            ->where('status', 'booked')
            ->whereNull('reminded_at')
            ->whereHas('slot', function ($q) use ($windowEnd): void {
                $q->where('starts_at', '>', now())
                    ->where('starts_at', '<=', $windowEnd);
            })
            ->with(['candidate', 'expert', 'slot', 'skillMatrix']);

        $count = 0;
        $query->chunkById(50, function ($assessments) use ($googleChatNotifier, &$count): void {
            foreach ($assessments as $assessment) {
                Mail::to($assessment->candidate->email)->send(new AssessmentReminderMail($assessment));
                $googleChatNotifier->sendAssessmentReminder($assessment);
                $assessment->update(['reminded_at' => now()]);
                $count++;
            }
        });

        $this->info("Sent {$count} reminder(s).");

        return self::SUCCESS;
    }
}
