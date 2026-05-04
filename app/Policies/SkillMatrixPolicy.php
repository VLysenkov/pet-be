<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\SkillMatrix;
use App\Models\User;

class SkillMatrixPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(
            UserRole::Admin,
            UserRole::Manager,
            UserRole::Expert,
            UserRole::Candidate,
        );
    }

    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Manager);
    }

    public function update(User $user, SkillMatrix $skillMatrix): bool
    {
        if ($user->hasRole(UserRole::Admin)) {
            return $user->belongsToCompany((int) $skillMatrix->company_id);
        }

        if ($user->hasRole(UserRole::Manager)) {
            return $user->belongsToDepartment((int) $skillMatrix->department_id);
        }

        return false;
    }

    public function delete(User $user, SkillMatrix $skillMatrix): bool
    {
        return $this->update($user, $skillMatrix);
    }

    public function viewSelfAssessment(User $user, SkillMatrix $skillMatrix): bool
    {
        return $user->hasRole(UserRole::Candidate)
            && $user->belongsToCompany($skillMatrix->company_id)
            && $user->belongsToDepartment($skillMatrix->department_id)
            && $skillMatrix->is_active;
    }

    public function submitSelfAssessment(User $user, SkillMatrix $skillMatrix): bool
    {
        return $this->viewSelfAssessment($user, $skillMatrix);
    }

    public function viewAvailableSlots(User $user, SkillMatrix $skillMatrix): bool
    {
        return $this->viewSelfAssessment($user, $skillMatrix);
    }
}
