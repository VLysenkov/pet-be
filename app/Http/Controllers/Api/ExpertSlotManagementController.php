<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreExpertSlotRequest;
use App\Http\Resources\ExpertSlotResource;
use App\Models\Slot;
use App\Services\ExpertSlotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ExpertSlotManagementController extends Controller
{
    public function __construct(
        private readonly ExpertSlotService $expertSlotService,
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $slots = $this->expertSlotService->listFor($request->user());

        return ExpertSlotResource::collection($slots)->response();
    }

    public function store(StoreExpertSlotRequest $request): JsonResponse
    {
        $slot = $this->expertSlotService->create($request->user(), $request->validated());

        return ExpertSlotResource::make($slot)
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function destroy(Request $request, Slot $slot): JsonResponse
    {
        $this->expertSlotService->delete($request->user(), $slot);

        return response()->json(['message' => 'Slot deleted.']);
    }
}
