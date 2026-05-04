<?php

namespace App\Http\Controllers\Api;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserListItemResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserListController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user->hasRole(UserRole::Admin)) {
            $rows = User::query()
                ->where('company_id', $user->company_id)
                ->orderBy('name')
                ->limit(500)
                ->get();
        } elseif ($user->hasRole(UserRole::Manager)) {
            $rows = User::query()
                ->where('company_id', $user->company_id)
                ->where('department_id', $user->department_id)
                ->orderBy('name')
                ->limit(500)
                ->get();
        } else {
            abort(403);
        }

        return UserListItemResource::collection($rows)->response();
    }
}
