<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SelfAssessmentMatrixResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $matrix = $this->resource;

        return [
            'id' => $matrix->id,
            'title' => $matrix->title,
            'grade' => $matrix->grade,
            'topics' => $matrix->topics->map(function ($topic) use ($matrix) {
                $response = $matrix->selfAssessmentResponses->firstWhere('topic_id', $topic->id);

                return [
                    'id' => $topic->id,
                    'title' => $topic->title,
                    'description' => $topic->description,
                    'grade_level' => $topic->grade_level,
                    'is_required' => $topic->is_required,
                    'is_selected' => (bool) ($response?->is_selected ?? false),
                    'self_score' => $response?->self_score,
                ];
            }),
        ];
    }
}
