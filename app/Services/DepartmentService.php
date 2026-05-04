<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\Department;
use App\Models\User;
use App\Repositories\DepartmentRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;

class DepartmentService
{
    public function __construct(
        private readonly DepartmentRepository $departments,
    ) {}

    /**
     * @return Collection<int, Department>
     */
    public function listFor(User $user): Collection
    {
        if ($user->hasRole(UserRole::Admin)) {
            return $this->departments->forCompanyOrdered((int) $user->company_id)->load('manager');
        }

        if ($user->hasRole(UserRole::Manager)) {
            if (! $user->department_id) {
                return collect();
            }

            return $this->departments->forIdsOrdered([(int) $user->department_id])->load('manager');
        }

        abort(403);
    }

    public function createForAdmin(User $admin, array $data): Department
    {
        Gate::authorize('create', Department::class);

        $department = Department::query()->create([
            'company_id' => (int) $admin->company_id,
            'name' => $data['name'],
            'manager_id' => null,
        ]);

        if (! empty($data['manager_id'])) {
            $this->syncManager($department, (int) $data['manager_id']);
        }

        return $department->fresh(['manager']);
    }

    public function updateForAdmin(User $admin, Department $department, array $data): Department
    {
        Gate::authorize('update', $department);

        if (isset($data['name'])) {
            $department->name = $data['name'];
            $department->save();
        }

        if (array_key_exists('manager_id', $data)) {
            $this->syncManager($department, $data['manager_id']);
        }

        return $department->fresh(['manager']);
    }

    private function syncManager(Department $department, ?int $newManagerId): void
    {
        $department->refresh();

        $oldManagerId = $department->manager_id !== null ? (int) $department->manager_id : null;
        $nextId = $newManagerId !== null ? (int) $newManagerId : null;

        if ($oldManagerId === $nextId) {
            return;
        }

        if ($oldManagerId !== null) {
            $old = User::query()->find($oldManagerId);
            if ($old) {
                $old->update(['role' => UserRole::Expert]);
            }
        }

        if ($nextId !== null) {
            $manager = User::query()->findOrFail($nextId);
            if ((int) $manager->company_id !== (int) $department->company_id) {
                abort(422, 'Manager must belong to the same company.');
            }
            $manager->update([
                'department_id' => $department->id,
                'role' => UserRole::Manager,
            ]);
        }

        $department->update(['manager_id' => $nextId]);
    }
}
