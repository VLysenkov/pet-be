<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Resources\AuditLogResource;
use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        if (! $request->user()->hasRole(UserRole::Admin)) {
            abort(403);
        }

        $rows = AuditLog::query()
            ->with('user')
            ->orderByDesc('id')
            ->limit(200)
            ->get();

        return AuditLogResource::collection($rows)->response();
    }
}
