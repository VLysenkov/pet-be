<?php

namespace App\Repositories;

use App\Models\SelfAssessmentResponse;
use App\Models\SkillMatrix;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SelfAssessmentResponseRepository
{
    public function hasSelectedTopics(int $candidateId, int $skillMatrixId): bool
    {
        return SelfAssessmentResponse::query()
            ->where('candidate_id', $candidateId)
            ->where('skill_matrix_id', $skillMatrixId)
            ->where('is_selected', true)
            ->exists();
    }

    /**
     * @return Collection
     */
    public function keyedByTopicForCandidateMatrix(int $candidateId, int $skillMatrixId)
    {
        return SelfAssessmentResponse::query()
            ->where('candidate_id', $candidateId)
            ->where('skill_matrix_id', $skillMatrixId)
            ->get()
            ->keyBy('topic_id');
    }

    public function syncTopicsForMatrix(User $candidate, SkillMatrix $skillMatrix, Collection $topicsPayload): void
    {
        DB::transaction(function () use ($candidate, $skillMatrix, $topicsPayload) {
            foreach ($skillMatrix->topics as $topic) {
                $item = $topicsPayload->get($topic->id, [
                    'is_selected' => false,
                    'self_score' => null,
                ]);

                SelfAssessmentResponse::updateOrCreate(
                    [
                        'skill_matrix_id' => $skillMatrix->id,
                        'topic_id' => $topic->id,
                        'candidate_id' => $candidate->id,
                    ],
                    [
                        'is_selected' => $item['is_selected'],
                        'self_score' => $item['self_score'] ?? null,
                    ],
                );
            }
        });
    }
}
