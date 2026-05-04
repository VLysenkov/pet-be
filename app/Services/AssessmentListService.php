<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\User;
use App\Repositories\AssessmentRepository;
use Illuminate\Database\Eloquent\Collection;

class AssessmentListService
{
    public function __construct(
        private readonly AssessmentRepository $assessments,
    ) {
    }

    /**
     * @return Collection<int, \App\Models\Assessment>
     */
    public function forExpert(User $user): Collection
    {
        if (! $user->hasRole(UserRole::Expert)) {
            abort(403);
        }

        return $this->assessments->forExpert((int) $user->id);
    }

    /**
     * @return Collection<int, \App\Models\Assessment>
     */
    public function forManagerOrAdmin(User $user): Collection
    {
        if (! $user->hasRole(UserRole::Manager, UserRole::Admin)) {
            abort(403);
        }

        return $this->assessments->forManagerOrAdmin($user);
    }
}
