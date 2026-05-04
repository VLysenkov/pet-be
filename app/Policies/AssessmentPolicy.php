<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Assessment;
use App\Models\User;

class AssessmentPolicy
{
    public function book(User $user, int $skillMatrixCompanyId): bool
    {
        return $user->hasRole(UserRole::Candidate)
            && $user->belongsToCompany($skillMatrixCompanyId);
    }

    public function view(User $user, Assessment $assessment): bool
    {
        if ($user->hasRole(UserRole::Admin)) {
            return $user->belongsToCompany((int) $assessment->candidate->company_id);
        }

        if ($user->hasRole(UserRole::Candidate)) {
            return (int) $assessment->candidate_id === (int) $user->id;
        }

        if ($user->hasRole(UserRole::Expert)) {
            return (int) $assessment->expert_id === (int) $user->id;
        }

        if ($user->hasRole(UserRole::Manager)) {
            return $user->belongsToDepartment((int) $assessment->skillMatrix->department_id);
        }

        return false;
    }

    public function storeFeedback(User $user, Assessment $assessment): bool
    {
        return $user->hasRole(UserRole::Expert)
            && (int) $assessment->expert_id === (int) $user->id
            && $assessment->status !== 'completed';
    }

    public function cancel(User $user, Assessment $assessment): bool
    {
        if ($assessment->status !== 'booked') {
            return false;
        }

        return $this->canManageActiveBooking($user, $assessment);
    }

    public function reschedule(User $user, Assessment $assessment): bool
    {
        if ($assessment->status !== 'booked') {
            return false;
        }

        return $this->canManageActiveBooking($user, $assessment);
    }

    private function canManageActiveBooking(User $user, Assessment $assessment): bool
    {
        $assessment->loadMissing('skillMatrix');

        if ($user->hasRole(UserRole::Candidate)) {
            return (int) $assessment->candidate_id === (int) $user->id;
        }

        if ($user->hasRole(UserRole::Manager)) {
            return $user->belongsToDepartment((int) $assessment->skillMatrix->department_id);
        }

        if ($user->hasRole(UserRole::Admin)) {
            return $user->belongsToCompany((int) $assessment->skillMatrix->company_id);
        }

        return false;
    }
}
