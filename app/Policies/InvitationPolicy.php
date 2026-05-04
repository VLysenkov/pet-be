<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Invitation;
use App\Models\User;

class InvitationPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole(UserRole::Admin, UserRole::Manager);
    }

    public function view(User $user, Invitation $invitation): bool
    {
        if ($user->hasRole(UserRole::Admin)) {
            return $user->belongsToCompany((int) $invitation->company_id);
        }

        if ($user->hasRole(UserRole::Manager)) {
            return $user->belongsToDepartment((int) $invitation->department_id);
        }

        return false;
    }

    public function resend(User $user, Invitation $invitation): bool
    {
        return $this->view($user, $invitation) && $invitation->isPending();
    }

    public function delete(User $user, Invitation $invitation): bool
    {
        return $this->view($user, $invitation)
            && $invitation->accepted_at === null
            && $invitation->revoked_at === null;
    }
}
