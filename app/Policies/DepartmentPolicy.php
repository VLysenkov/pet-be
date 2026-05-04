<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\User;

class DepartmentPolicy
{
    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Admin);
    }

    public function update(User $user, Department $department): bool
    {
        return $user->hasRole(UserRole::Admin)
            && $user->belongsToCompany((int) $department->company_id);
    }
}
