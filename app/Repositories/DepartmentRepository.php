<?php

namespace App\Repositories;

use App\Models\Department;
use Illuminate\Database\Eloquent\Collection;

class DepartmentRepository
{
    public function forCompanyOrdered(int $companyId): Collection
    {
        return Department::query()
            ->where('company_id', $companyId)
            ->orderBy('name')
            ->get();
    }

    public function forIdsOrdered(array $ids): Collection
    {
        if ($ids === []) {
            return new Collection;
        }

        return Department::query()
            ->whereIn('id', $ids)
            ->orderBy('name')
            ->get();
    }

    public function findOrFail(int $id): Department
    {
        return Department::query()->findOrFail($id);
    }
}
