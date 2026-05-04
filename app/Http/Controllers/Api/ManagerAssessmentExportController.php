<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\AssessmentListService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ManagerAssessmentExportController extends Controller
{
    public function __construct(
        private readonly AssessmentListService $assessmentListService,
    ) {
    }

    public function csv(Request $request): StreamedResponse
    {
        $items = $this->assessmentListService->forManagerOrAdmin($request->user());

        return response()->streamDownload(function () use ($items): void {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['assessment_id', 'status', 'candidate', 'expert', 'matrix', 'slot_start', 'slot_end']);

            foreach ($items as $a) {
                fputcsv($out, [
                    $a->id,
                    $a->status,
                    $a->candidate->name,
                    $a->expert->name,
                    $a->skillMatrix->title,
                    $a->slot->starts_at?->toIso8601String(),
                    $a->slot->ends_at?->toIso8601String(),
                ]);
            }

            fclose($out);
        }, 'team-assessments.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
