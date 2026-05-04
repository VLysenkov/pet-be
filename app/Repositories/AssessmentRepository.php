<?php

namespace App\Repositories;

use App\Enums\UserRole;
use App\Models\Assessment;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class AssessmentRepository
{
    /**
     * @return Collection<int, Assessment>
     */
    public function forExpert(int $expertId, int $limit = 200): Collection
    {
        return Assessment::query()
            ->where('expert_id', $expertId)
            ->with(['candidate', 'skillMatrix', 'slot'])
            ->orderByDesc('booked_at')
            ->limit($limit)
            ->get();
    }

    /**
     * @return Collection<int, Assessment>
     */
    public function forManagerOrAdmin(User $user, int $limit = 200): Collection
    {
        $query = Assessment::query()
            ->with(['candidate', 'expert', 'skillMatrix', 'slot'])
            ->orderByDesc('booked_at');

        if ($user->hasRole(UserRole::Manager)) {
            $query->whereHas('skillMatrix', fn ($q) => $q->where('department_id', $user->department_id));
        } else {
            $query->whereHas('skillMatrix', fn ($q) => $q->where('company_id', $user->company_id));
        }

        return $query->limit($limit)->get();
    }
}
