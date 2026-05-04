<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreInvitationRequest;
use App\Http\Resources\InvitationResource;
use App\Models\Invitation;
use App\Services\InvitationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InvitationController extends Controller
{
    public function __construct(
        private readonly InvitationService $invitationService,
    ) {
    }

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Invitation::class);

        $rows = $this->invitationService->listFor($request->user());

        return InvitationResource::collection($rows)->response();
    }

    public function store(StoreInvitationRequest $request): JsonResponse
    {
        $invitation = $this->invitationService->createAndSend(
            $request->user(),
            $request->validated(),
        );

        return InvitationResource::make($invitation)->response()->setStatusCode(201);
    }

    public function resend(Request $request, Invitation $invitation): JsonResponse
    {
        $this->authorize('resend', $invitation);

        $invitation = $this->invitationService->resend($request->user(), $invitation);

        return InvitationResource::make($invitation)->response();
    }

    public function destroy(Request $request, Invitation $invitation): JsonResponse
    {
        $this->authorize('delete', $invitation);

        $this->invitationService->revoke($request->user(), $invitation);

        return response()->json(['message' => 'Invitation revoked.']);
    }
}
