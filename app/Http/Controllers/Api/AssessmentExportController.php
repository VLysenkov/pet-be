<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\SelfAssessmentResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssessmentExportController extends Controller
{
    public function csv(Request $request, Assessment $assessment): StreamedResponse
    {
        Gate::forUser($request->user())->authorize('view', $assessment);

        $assessment->load(['candidate', 'expert', 'skillMatrix.topics', 'results.topic', 'slot']);

        $selfScores = SelfAssessmentResponse::query()
            ->where('candidate_id', $assessment->candidate_id)
            ->where('skill_matrix_id', $assessment->skill_matrix_id)
            ->get()
            ->keyBy('topic_id');

        $filename = 'assessment-'.$assessment->id.'.csv';

        return response()->streamDownload(function () use ($assessment, $selfScores): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['topic', 'self_score', 'expert_score', 'feedback']);

            foreach ($assessment->skillMatrix->topics as $topic) {
                $result = $assessment->results->firstWhere('topic_id', $topic->id);
                $self = $selfScores->get($topic->id);

                fputcsv($out, [
                    $topic->title,
                    $result?->self_score ?? $self?->self_score,
                    $result?->expert_score,
                    $result?->feedback,
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
