<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SkillMatrixSummaryResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'grade' => $this->grade,
            'description' => $this->description,
            'is_active' => $this->is_active,
            'self_assessment_deadline_at' => $this->self_assessment_deadline_at?->toIso8601String(),
            'booking_deadline_at' => $this->booking_deadline_at?->toIso8601String(),
            'department' => $this->when(
                $this->relationLoaded('department') && $this->department,
                fn () => [
                    'id' => $this->department->id,
                    'name' => $this->department->name,
                ]
            ),
            'manager' => $this->when(
                $this->relationLoaded('manager') && $this->manager,
                fn () => [
                    'id' => $this->manager->id,
                    'name' => $this->manager->name,
                ]
            ),
        ];
    }
}
