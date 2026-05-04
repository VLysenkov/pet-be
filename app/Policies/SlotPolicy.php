<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Slot;
use App\Models\User;

class SlotPolicy
{
    public function create(User $user): bool
    {
        return $user->hasRole(UserRole::Expert);
    }

    public function update(User $user, Slot $slot): bool
    {
        return $user->hasRole(UserRole::Expert)
            && (int) $slot->expert_id === (int) $user->id;
    }

    public function delete(User $user, Slot $slot): bool
    {
        return $user->hasRole(UserRole::Expert)
            && (int) $slot->expert_id === (int) $user->id
            && ! $slot->is_booked;
    }
}
