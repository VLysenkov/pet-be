<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RescheduleAssessmentRequest;
use App\Models\Assessment;
use App\Services\AssessmentLifecycleService;
use App\Services\AssessmentViewService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AssessmentLifecycleController extends Controller
{
    public function __construct(
        private readonly AssessmentLifecycleService $lifecycleService,
        private readonly AssessmentViewService $assessmentViewService,
    ) {}

    public function cancel(Request $request, Assessment $assessment): JsonResponse
    {
        $this->lifecycleService->cancel($request->user(), $assessment);

        return response()->json(['message' => 'Booking cancelled.']);
    }

    public function reschedule(RescheduleAssessmentRequest $request, Assessment $assessment): JsonResponse
    {
        $updated = $this->lifecycleService->reschedule(
            $request->user(),
            $assessment,
            (int) $request->validated('slot_id'),
        );

        $resource = $this->assessmentViewService->detail($request->user(), $updated);

        return $resource->response();
    }
}
