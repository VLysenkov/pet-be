<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BookAssessmentRequest;
use App\Http\Resources\AssessmentListItemResource;
use App\Services\AssessmentBookingService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class SlotBookingController extends Controller
{
    public function __construct(
        private readonly AssessmentBookingService $assessmentBookingService,
    ) {
    }

    public function store(BookAssessmentRequest $request): JsonResponse
    {
        $assessment = $this->assessmentBookingService->book($request->user(), $request->validated());

        return response()->json([
            'message' => 'Assessment booked.',
            'data' => AssessmentListItemResource::make($assessment)->resolve(),
        ], Response::HTTP_CREATED);
    }
}
