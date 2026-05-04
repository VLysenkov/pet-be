<?php

namespace App\Services\Notifications;

use App\Models\Assessment;
use Illuminate\Support\Facades\Http;

class GoogleChatNotifier
{
    public function sendAssessmentBooked(Assessment $assessment): void
    {
        $webhookUrl = config('services.google_chat.webhook_url');

        if (! $webhookUrl) {
            return;
        }

        Http::post($webhookUrl, [
            'cardsV2' => [[
                'cardId' => 'assessment-booked',
                'card' => [
                    'header' => [
                        'title' => 'New SkillUp Assessment',
                        'subtitle' => $assessment->skillMatrix->title,
                    ],
                    'sections' => [[
                        'widgets' => [
                            [
                                'decoratedText' => [
                                    'startIcon' => ['knownIcon' => 'PERSON'],
                                    'topLabel' => 'Candidate',
                                    'text' => $assessment->candidate->name,
                                ],
                            ],
                            [
                                'decoratedText' => [
                                    'startIcon' => ['knownIcon' => 'MULTIPLE_PEOPLE'],
                                    'topLabel' => 'Expert',
                                    'text' => $assessment->expert->name,
                                ],
                            ],
                            [
                                'decoratedText' => [
                                    'startIcon' => ['knownIcon' => 'INVITE'],
                                    'topLabel' => 'Booked time',
                                    'text' => sprintf(
                                        '%s - %s',
                                        $assessment->slot->starts_at?->format('Y-m-d H:i'),
                                        $assessment->slot->ends_at?->format('H:i'),
                                    ),
                                ],
                            ],
                        ],
                    ]],
                ],
            ]],
        ])->throw();
    }

    public function sendAssessmentCancelled(Assessment $assessment): void
    {
        $webhookUrl = config('services.google_chat.webhook_url');

        if (! $webhookUrl) {
            return;
        }

        Http::post($webhookUrl, [
            'cardsV2' => [[
                'cardId' => 'assessment-cancelled',
                'card' => [
                    'header' => [
                        'title' => 'Assessment cancelled',
                        'subtitle' => $assessment->skillMatrix->title,
                    ],
                    'sections' => [[
                        'widgets' => [
                            [
                                'decoratedText' => [
                                    'startIcon' => ['knownIcon' => 'PERSON'],
                                    'topLabel' => 'Candidate',
                                    'text' => $assessment->candidate->name,
                                ],
                            ],
                        ],
                    ]],
                ],
            ]],
        ])->throw();
    }

    public function sendAssessmentReminder(Assessment $assessment): void
    {
        $webhookUrl = config('services.google_chat.webhook_url');

        if (! $webhookUrl) {
            return;
        }

        Http::post($webhookUrl, [
            'cardsV2' => [[
                'cardId' => 'assessment-reminder',
                'card' => [
                    'header' => [
                        'title' => 'Upcoming assessment (24h)',
                        'subtitle' => $assessment->skillMatrix->title,
                    ],
                    'sections' => [[
                        'widgets' => [
                            [
                                'decoratedText' => [
                                    'startIcon' => ['knownIcon' => 'INVITE'],
                                    'topLabel' => 'Starts',
                                    'text' => sprintf(
                                        '%s - %s',
                                        $assessment->slot->starts_at?->format('Y-m-d H:i'),
                                        $assessment->slot->ends_at?->format('H:i'),
                                    ),
                                ],
                            ],
                        ],
                    ]],
                ],
            ]],
        ])->throw();
    }
}
