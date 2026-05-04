<?php

namespace App\Repositories;

use App\Models\Invitation;
use Illuminate\Database\Eloquent\Collection;

class InvitationRepository
{
    public function findPendingByEmailAndDepartment(string $email, int $departmentId): ?Invitation
    {
        return Invitation::query()
            ->where('department_id', $departmentId)
            ->where('email', $email)
            ->whereNull('accepted_at')
            ->whereNull('revoked_at')
            ->where('expires_at', '>', now())
            ->first();
    }

    public function findByToken(string $token): ?Invitation
    {
        return Invitation::query()->where('token', $token)->first();
    }

    /**
     * @return Collection<int, Invitation>
     */
    public function forCompanyOrdered(int $companyId): Collection
    {
        return Invitation::query()
            ->where('company_id', $companyId)
            ->with(['department', 'inviter'])
            ->orderByDesc('created_at')
            ->get();
    }

    /**
     * @return Collection<int, Invitation>
     */
    public function forDepartmentOrdered(int $departmentId): Collection
    {
        return Invitation::query()
            ->where('department_id', $departmentId)
            ->with(['department', 'inviter'])
            ->orderByDesc('created_at')
            ->get();
    }
}
