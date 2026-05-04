<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\Slot;
use App\Models\User;
use App\Repositories\SlotRepository;
use Illuminate\Support\Facades\Gate;

class ExpertSlotService
{
    public function __construct(
        private readonly SlotRepository $slots,
    ) {
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, Slot>
     */
    public function listFor(User $user)
    {
        if (! $user->hasRole(UserRole::Expert)) {
            abort(403);
        }

        return $this->slots->forExpertOrdered((int) $user->id);
    }

    public function create(User $user, array $validated): Slot
    {
        Gate::forUser($user)->authorize('create', Slot::class);

        return $this->slots->create([
            'expert_id' => $user->id,
            'starts_at' => $validated['starts_at'],
            'ends_at' => $validated['ends_at'],
            'is_booked' => false,
        ]);
    }

    public function delete(User $user, Slot $slot): void
    {
        Gate::forUser($user)->authorize('delete', $slot);
        $slot->delete();
    }
}
