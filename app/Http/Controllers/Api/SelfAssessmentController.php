<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSelfAssessmentRequest;
use App\Http\Resources\SelfAssessmentMatrixResource;
use App\Models\SkillMatrix;
use App\Services\SelfAssessmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SelfAssessmentController extends Controller
{
    public function __construct(
        private readonly SelfAssessmentService $selfAssessmentService,
    ) {
    }

    public function show(Request $request, SkillMatrix $skillMatrix): JsonResponse
    {
        $matrix = $this->selfAssessmentService->show($request->user(), $skillMatrix);

        return SelfAssessmentMatrixResource::make($matrix)->response();
    }

    public function store(StoreSelfAssessmentRequest $request, SkillMatrix $skillMatrix): JsonResponse
    {
        $this->selfAssessmentService->store($request->user(), $skillMatrix, $request->validated());

        return response()->json([
            'message' => 'Self-assessment saved.',
        ]);
    }
}
