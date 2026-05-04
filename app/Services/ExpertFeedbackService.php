<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\AssessmentResult;
use App\Models\SelfAssessmentResponse;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ExpertFeedbackService
{
    public function store(User $user, Assessment $assessment, array $validated): void
    {
        $assessment->loadMissing('skillMatrix');
        Gate::forUser($user)->authorize('storeFeedback', $assessment);

        $selfScores = SelfAssessmentResponse::query()
            ->where('candidate_id', $assessment->candidate_id)
            ->where('skill_matrix_id', $assessment->skill_matrix_id)
            ->get()
            ->keyBy('topic_id');

        DB::transaction(function () use ($assessment, $validated, $selfScores) {
            foreach ($validated['results'] as $result) {
                AssessmentResult::query()->updateOrCreate(
                    [
                        'assessment_id' => $assessment->id,
                        'topic_id' => $result['topic_id'],
                    ],
                    [
                        'self_score' => $selfScores[$result['topic_id']]?->self_score,
                        'expert_score' => $result['expert_score'],
                        'feedback' => $result['feedback'] ?? null,
                    ],
                );
            }

            $assessment->update(['status' => 'completed']);
        });
    }
}
