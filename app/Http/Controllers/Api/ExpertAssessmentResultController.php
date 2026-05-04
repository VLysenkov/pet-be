<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAssessmentFeedbackRequest;
use App\Models\Assessment;
use App\Services\ExpertFeedbackService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExpertAssessmentResultController extends Controller
{
    public function __construct(
        private readonly ExpertFeedbackService $expertFeedbackService,
    ) {
    }

    public function store(StoreAssessmentFeedbackRequest $request, Assessment $assessment): JsonResponse
    {
        $this->expertFeedbackService->store($request->user(), $assessment, $request->validated());

        return response()->json([
            'message' => 'Assessment feedback saved.',
        ]);
    }
}
