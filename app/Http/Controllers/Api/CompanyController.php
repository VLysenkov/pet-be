<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateCompanyRequest;
use App\Http\Resources\CompanyResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CompanyController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $company = $request->user()->company()->firstOrFail();
        $this->authorize('view', $company);

        return CompanyResource::make($company)->response();
    }

    public function update(UpdateCompanyRequest $request): JsonResponse
    {
        $company = $request->user()->company()->firstOrFail();
        $this->authorize('update', $company);

        $company->update($request->validated());

        return CompanyResource::make($company->fresh())->response();
    }
}
