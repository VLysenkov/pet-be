<?php

namespace App\Services;

use App\Models\SkillMatrix;
use App\Models\User;
use App\Repositories\SelfAssessmentResponseRepository;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class SelfAssessmentService
{
    public function __construct(
        private readonly SelfAssessmentResponseRepository $responses,
    ) {
    }

    public function show(User $candidate, SkillMatrix $skillMatrix): SkillMatrix
    {
        Gate::forUser($candidate)->authorize('viewSelfAssessment', $skillMatrix);

        return $skillMatrix->load([
            'topics',
            'selfAssessmentResponses' => fn ($query) => $query->where('candidate_id', $candidate->id),
        ]);
    }

    public function store(User $candidate, SkillMatrix $skillMatrix, array $validated): void
    {
        Gate::forUser($candidate)->authorize('submitSelfAssessment', $skillMatrix);

        $skillMatrix->loadMissing('topics');

        if ($skillMatrix->self_assessment_deadline_at && now()->isAfter($skillMatrix->self_assessment_deadline_at)) {
            throw ValidationException::withMessages([
                'topics' => ['The self-assessment deadline for this matrix has passed.'],
            ]);
        }
        $payload = collect($validated['topics'])->keyBy('topic_id');

        $this->responses->syncTopicsForMatrix($candidate, $skillMatrix, $payload);
    }
}
