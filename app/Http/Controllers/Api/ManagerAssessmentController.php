<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AssessmentListItemResource;
use App\Services\AssessmentListService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ManagerAssessmentController extends Controller
{
    public function __construct(
        private readonly AssessmentListService $assessmentListService,
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $items = $this->assessmentListService->forManagerOrAdmin($request->user());

        return AssessmentListItemResource::collection($items)->response();
    }
}
