<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AssessmentListItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'booked_at' => $this->booked_at?->toIso8601String(),
            'candidate' => [
                'id' => $this->candidate->id,
                'name' => $this->candidate->name,
            ],
            'expert' => $this->when(
                $this->relationLoaded('expert') && $this->expert !== null,
                fn () => [
                    'id' => $this->expert->id,
                    'name' => $this->expert->name,
                ]
            ),
            'skill_matrix' => [
                'id' => $this->skillMatrix->id,
                'title' => $this->skillMatrix->title,
                'self_assessment_deadline_at' => $this->skillMatrix->self_assessment_deadline_at?->toIso8601String(),
                'booking_deadline_at' => $this->skillMatrix->booking_deadline_at?->toIso8601String(),
            ],
            'deadline_flags' => [
                'booking_deadline_passed' => $this->skillMatrix->booking_deadline_at !== null
                    && now()->isAfter($this->skillMatrix->booking_deadline_at)
                    && $this->status === 'booked',
            ],
            'slot' => [
                'starts_at' => $this->slot->starts_at?->toIso8601String(),
                'ends_at' => $this->slot->ends_at?->toIso8601String(),
            ],
        ];
    }
}
