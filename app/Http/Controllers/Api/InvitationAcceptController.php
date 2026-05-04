<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AcceptInvitationRequest;
use App\Http\Resources\UserResource;
use App\Services\InvitationService;
use Illuminate\Http\JsonResponse;

class InvitationAcceptController extends Controller
{
    public function __construct(
        private readonly InvitationService $invitationService,
    ) {
    }

    public function store(AcceptInvitationRequest $request): JsonResponse
    {
        $result = $this->invitationService->accept(
            $request->validated('token'),
            $request->validated('name'),
            $request->validated('password'),
            $request->ip(),
        );

        return response()->json([
            'data' => [
                'token' => $result['token'],
                'user' => UserResource::make($result['user'])->resolve(),
            ],
        ]);
    }
}
