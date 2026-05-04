<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDepartmentRequest;
use App\Http\Requests\UpdateDepartmentRequest;
use App\Http\Resources\DepartmentResource;
use App\Models\Department;
use App\Services\DepartmentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function __construct(
        private readonly DepartmentService $departmentService,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $rows = $this->departmentService->listFor($request->user());

        return DepartmentResource::collection($rows)->response();
    }

    public function store(StoreDepartmentRequest $request): JsonResponse
    {
        $department = $this->departmentService->createForAdmin($request->user(), $request->validated());

        return DepartmentResource::make($department)->response()->setStatusCode(201);
    }

    public function update(UpdateDepartmentRequest $request, Department $department): JsonResponse
    {
        $department = $this->departmentService->updateForAdmin($request->user(), $department, $request->validated());

        return DepartmentResource::make($department)->response();
    }
}
