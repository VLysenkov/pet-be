<?php

namespace App\Services;

use App\Models\SkillMatrix;
use App\Models\User;
use App\Repositories\SlotRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class CandidateSlotService
{
    public function __construct(
        private readonly SlotRepository $slots,
    ) {
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public function availableSlots(User $candidate, SkillMatrix $skillMatrix): Collection
    {
        Gate::forUser($candidate)->authorize('viewAvailableSlots', $skillMatrix);

        $skillMatrix->loadMissing('department');

        $experts = $this->slots->expertsWithAvailableSlotsForDepartment($skillMatrix->department);

        return $experts->flatMap(function ($expert) {
            return $expert->expertSlots->map(function ($slot) use ($expert) {
                return [
                    'id' => $slot->id,
                    'starts_at' => $slot->starts_at?->toIso8601String(),
                    'ends_at' => $slot->ends_at?->toIso8601String(),
                    'expert' => [
                        'id' => $expert->id,
                        'name' => $expert->name,
                    ],
                ];
            });
        })->values();
    }
}
