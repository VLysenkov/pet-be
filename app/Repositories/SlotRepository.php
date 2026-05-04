<?php

namespace App\Repositories;

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\Slot;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class SlotRepository
{
    public function forExpertOrdered(int $expertId): Collection
    {
        return Slot::query()
            ->where('expert_id', $expertId)
            ->orderBy('starts_at')
            ->get();
    }

    public function create(array $attributes): Slot
    {
        return Slot::query()->create($attributes);
    }

    /**
     * Unbooked, not in the past — same rules as slot listing. Row lock prevents double booking.
     */
    public function lockBookableSlotOrFail(int $slotId): Slot
    {
        return Slot::query()
            ->whereKey($slotId)
            ->where('is_booked', false)
            ->where('starts_at', '>=', now())
            ->lockForUpdate()
            ->firstOrFail();
    }

    /**
     * @return Collection<int, User>
     */
    public function expertsWithAvailableSlotsForDepartment(Department $department): Collection
    {
        return $department->users()
            ->where('role', UserRole::Expert)
            ->with(['expertSlots' => fn ($query) => $query
                ->where('is_booked', false)
                ->where('starts_at', '>=', now())
                ->orderBy('starts_at')])
            ->get();
    }
}
