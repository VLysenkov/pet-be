<?php

namespace App\Services;

use App\Http\Resources\AssessmentDetailResource;
use App\Models\Assessment;
use App\Models\SelfAssessmentResponse;
use App\Models\User;
use Illuminate\Support\Facades\Gate;

class AssessmentViewService
{
    public function detail(User $user, Assessment $assessment): AssessmentDetailResource
    {
        $assessment->loadMissing(['candidate', 'expert', 'skillMatrix']);
        Gate::forUser($user)->authorize('view', $assessment);

        $assessment->load(['candidate', 'expert', 'skillMatrix.topics', 'results.topic']);

        $selfScores = SelfAssessmentResponse::query()
            ->where('candidate_id', $assessment->candidate_id)
            ->where('skill_matrix_id', $assessment->skill_matrix_id)
            ->get()
            ->keyBy('topic_id');

        return new AssessmentDetailResource($assessment, $selfScores);
    }
}
