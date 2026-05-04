<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Services\AssessmentViewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssessmentController extends Controller
{
    public function __construct(
        private readonly AssessmentViewService $assessmentViewService,
    ) {
    }

    public function show(Request $request, Assessment $assessment): JsonResponse
    {
        $resource = $this->assessmentViewService->detail($request->user(), $assessment);

        return $resource->response();
    }
}
