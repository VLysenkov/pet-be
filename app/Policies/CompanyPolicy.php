<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Company;
use App\Models\User;

class CompanyPolicy
{
    public function view(User $user, Company $company): bool
    {
        return $user->belongsToCompany((int) $company->id);
    }

    public function update(User $user, Company $company): bool
    {
        return $user->hasRole(UserRole::Admin)
            && $user->belongsToCompany((int) $company->id);
    }
}
