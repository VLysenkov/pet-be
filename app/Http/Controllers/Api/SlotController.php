<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SkillMatrix;
use App\Services\CandidateSlotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SlotController extends Controller
{
    public function __construct(
        private readonly CandidateSlotService $candidateSlotService,
    ) {
    }

    public function index(Request $request, SkillMatrix $skillMatrix): JsonResponse
    {
        $slots = $this->candidateSlotService->availableSlots($request->user(), $skillMatrix);

        return response()->json([
            'data' => $slots,
        ]);
    }
}
