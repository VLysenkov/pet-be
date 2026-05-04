<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\SkillMatrix;
use App\Models\User;
use App\Repositories\DepartmentRepository;
use App\Repositories\SkillMatrixRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpFoundation\Response;

class SkillMatrixService
{
    public function __construct(
        private readonly SkillMatrixRepository $matrices,
        private readonly DepartmentRepository $departments,
        private readonly UserRepository $users,
        private readonly AuditLogService $auditLog,
    ) {
    }

    /**
     * @return Collection<int, SkillMatrix>
     */
    public function listFor(User $user): Collection
    {
        Gate::forUser($user)->authorize('viewAny', SkillMatrix::class);

        $query = $this->matrices->listingQuery();

        if ($user->hasRole(UserRole::Admin)) {
            $query->where('company_id', $user->company_id);
        } elseif ($user->hasRole(UserRole::Manager)) {
            $query->where('department_id', $user->department_id);
        } elseif ($user->hasRole(UserRole::Candidate, UserRole::Expert)) {
            $query->where('department_id', $user->department_id)->where('is_active', true);
        } else {
            $query->whereRaw('1 = 0');
        }

        return $query->get();
    }

    public function loadDetailFor(User $user, SkillMatrix $skillMatrix): SkillMatrix
    {
        if ($user->hasRole(UserRole::Admin, UserRole::Manager)) {
            Gate::forUser($user)->authorize('update', $skillMatrix);
        } elseif ($user->hasRole(UserRole::Expert)) {
            if (
                ! $user->belongsToCompany((int) $skillMatrix->company_id)
                || ! $user->belongsToDepartment((int) $skillMatrix->department_id)
                || ! $skillMatrix->is_active
            ) {
                abort(403);
            }
        } else {
            Gate::forUser($user)->authorize('viewSelfAssessment', $skillMatrix);
        }

        return $skillMatrix->load([
            'department',
            'manager',
            'topics' => fn ($q) => $q->orderBy('position'),
        ]);
    }

    public function create(User $user, array $validated): SkillMatrix
    {
        Gate::forUser($user)->authorize('create', SkillMatrix::class);

        $department = $this->departments->findOrFail((int) $validated['department_id']);

        if (! $user->belongsToCompany((int) $department->company_id)) {
            abort(Response::HTTP_FORBIDDEN);
        }

        if ($user->hasRole(UserRole::Manager) && (int) $department->id !== (int) $user->department_id) {
            abort(Response::HTTP_FORBIDDEN);
        }

        $managerId = $this->resolveManagerId($user, $department, $validated['manager_id'] ?? null);

        $matrix = $this->matrices->create([
            'company_id' => $department->company_id,
            'department_id' => $department->id,
            'manager_id' => $managerId,
            'title' => $validated['title'],
            'grade' => $validated['grade'],
            'description' => $validated['description'] ?? null,
            'is_active' => (bool) ($validated['is_active'] ?? true),
            'self_assessment_deadline_at' => $validated['self_assessment_deadline_at'] ?? null,
            'booking_deadline_at' => $validated['booking_deadline_at'] ?? null,
        ]);

        $this->auditLog->record($user, 'skill_matrix.created', $matrix, [
            'title' => $matrix->title,
        ]);

        return $matrix->load(['department', 'manager']);
    }

    public function update(User $user, SkillMatrix $skillMatrix, array $validated): SkillMatrix
    {
        Gate::forUser($user)->authorize('update', $skillMatrix);

        $patches = [];
        if (array_key_exists('title', $validated)) {
            $patches['title'] = $validated['title'];
        }
        if (array_key_exists('grade', $validated)) {
            $patches['grade'] = $validated['grade'];
        }
        if (array_key_exists('description', $validated)) {
            $patches['description'] = $validated['description'];
        }
        if (array_key_exists('is_active', $validated)) {
            $patches['is_active'] = (bool) $validated['is_active'];
        }
        if (array_key_exists('self_assessment_deadline_at', $validated)) {
            $patches['self_assessment_deadline_at'] = $validated['self_assessment_deadline_at'];
        }
        if (array_key_exists('booking_deadline_at', $validated)) {
            $patches['booking_deadline_at'] = $validated['booking_deadline_at'];
        }
        if ($patches !== []) {
            $skillMatrix->update($patches);
            $this->auditLog->record($user, 'skill_matrix.updated', $skillMatrix, [
                'changed' => array_keys($patches),
            ]);
        }

        return $skillMatrix->fresh()->load(['department', 'manager']);
    }

    public function delete(User $user, SkillMatrix $skillMatrix): void
    {
        Gate::forUser($user)->authorize('delete', $skillMatrix);
        $this->auditLog->record($user, 'skill_matrix.deleted', $skillMatrix, [
            'title' => $skillMatrix->title,
        ]);
        $skillMatrix->delete();
    }

    private function resolveManagerId(User $user, Department $department, mixed $requestedManagerId): int
    {
        if ($user->hasRole(UserRole::Manager)) {
            return (int) $user->id;
        }

        $managerId = $requestedManagerId !== null && $requestedManagerId !== ''
            ? (int) $requestedManagerId
            : (int) ($department->manager_id ?? 0);

        if ($managerId <= 0) {
            throw ValidationException::withMessages([
                'manager_id' => ['manager_id is required when the department has no manager.'],
            ]);
        }

        $manager = $this->users->findOrFail($managerId);

        if ((int) $manager->company_id !== (int) $department->company_id) {
            throw ValidationException::withMessages([
                'manager_id' => ['Manager must belong to the same company as the department.'],
            ]);
        }

        return $managerId;
    }
}
