<?php

namespace App\Repositories;

use App\Models\SkillMatrix;
use Illuminate\Database\Eloquent\Builder;

class SkillMatrixRepository
{
    public function listingQuery(): Builder
    {
        return SkillMatrix::query()
            ->with(['department', 'manager'])
            ->orderByDesc('is_active')
            ->orderBy('title');
    }

    public function create(array $attributes): SkillMatrix
    {
        return SkillMatrix::query()->create($attributes);
    }
}
