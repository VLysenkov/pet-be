<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSkillMatrixRequest;
use App\Http\Requests\UpdateSkillMatrixRequest;
use App\Http\Resources\SkillMatrixDetailResource;
use App\Http\Resources\SkillMatrixSummaryResource;
use App\Models\SkillMatrix;
use App\Services\SkillMatrixService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SkillMatrixAdminController extends Controller
{
    public function __construct(
        private readonly SkillMatrixService $skillMatrixService,
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $items = $this->skillMatrixService->listFor($request->user());

        return SkillMatrixSummaryResource::collection($items)->response();
    }

    public function show(Request $request, SkillMatrix $skillMatrix): JsonResponse
    {
        $matrix = $this->skillMatrixService->loadDetailFor($request->user(), $skillMatrix);

        return SkillMatrixDetailResource::make($matrix)->response();
    }

    public function store(StoreSkillMatrixRequest $request): JsonResponse
    {
        $matrix = $this->skillMatrixService->create($request->user(), $request->validated());

        return SkillMatrixSummaryResource::make($matrix)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function update(UpdateSkillMatrixRequest $request, SkillMatrix $skillMatrix): JsonResponse
    {
        $matrix = $this->skillMatrixService->update($request->user(), $skillMatrix, $request->validated());

        return SkillMatrixSummaryResource::make($matrix)->response();
    }

    public function destroy(Request $request, SkillMatrix $skillMatrix): JsonResponse
    {
        $this->skillMatrixService->delete($request->user(), $skillMatrix);

        return response()->json(['message' => 'Skill matrix deleted.']);
    }
}
