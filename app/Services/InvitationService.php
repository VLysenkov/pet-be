<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Mail\InvitationMail;
use App\Models\Department;
use App\Models\Invitation;
use App\Models\User;
use App\Repositories\InvitationRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class InvitationService
{
    public function __construct(
        private readonly InvitationRepository $invitations,
        private readonly UserRepository $users,
        private readonly AuditLogService $auditLog,
    ) {}

    /**
     * @return Collection<int, Invitation>
     */
    public function listFor(User $user): Collection
    {
        if ($user->hasRole(UserRole::Admin)) {
            return $this->invitations->forCompanyOrdered((int) $user->company_id);
        }

        if ($user->hasRole(UserRole::Manager)) {
            if (! $user->department_id) {
                return collect();
            }

            return $this->invitations->forDepartmentOrdered((int) $user->department_id);
        }

        abort(403);
    }

    public function createAndSend(User $inviter, array $data): Invitation
    {
        $department = Department::query()->findOrFail((int) $data['department_id']);

        if ($inviter->hasRole(UserRole::Admin)) {
            if (! $inviter->belongsToCompany((int) $department->company_id)) {
                abort(403);
            }
        } elseif ($inviter->hasRole(UserRole::Manager)) {
            if (! $inviter->belongsToDepartment((int) $department->id)) {
                abort(403);
            }
        } else {
            abort(403);
        }

        $company = $department->company;
        if (! $company->emailMatchesAllowedDomain($data['email'])) {
            throw ValidationException::withMessages([
                'email' => ['Email domain is not allowed for this company.'],
            ]);
        }

        if ($this->users->findByEmail($data['email'])) {
            throw ValidationException::withMessages([
                'email' => ['A user with this email already exists.'],
            ]);
        }

        if ($this->invitations->findPendingByEmailAndDepartment($data['email'], (int) $department->id)) {
            throw ValidationException::withMessages([
                'email' => ['A pending invitation already exists for this email and department.'],
            ]);
        }

        $role = UserRole::from($data['role']);

        $invitation = DB::transaction(function () use ($inviter, $department, $data, $role): Invitation {
            return Invitation::query()->create([
                'company_id' => $department->company_id,
                'department_id' => $department->id,
                'email' => $data['email'],
                'role' => $role,
                'invited_by' => $inviter->id,
                'token' => Str::random(64),
                'expires_at' => now()->addDays(7),
            ]);
        });

        $invitation->load(['department', 'company']);

        Mail::to($invitation->email)->send(new InvitationMail($invitation));

        $this->auditLog->record($inviter, 'invitation.created', $invitation, [
            'email' => $invitation->email,
            'department_id' => $invitation->department_id,
        ]);

        return $invitation;
    }

    public function resend(User $user, Invitation $invitation): Invitation
    {
        if (! $invitation->isPending()) {
            throw ValidationException::withMessages([
                'invitation' => ['Only pending invitations can be resent.'],
            ]);
        }

        $invitation->update([
            'token' => Str::random(64),
            'expires_at' => now()->addDays(7),
        ]);

        $invitation->load(['department', 'company']);
        Mail::to($invitation->email)->send(new InvitationMail($invitation));

        $this->auditLog->record($user, 'invitation.resent', $invitation, [
            'email' => $invitation->email,
        ]);

        return $invitation->fresh(['department', 'inviter']);
    }

    public function revoke(User $user, Invitation $invitation): void
    {
        if ($invitation->accepted_at !== null) {
            throw ValidationException::withMessages([
                'invitation' => ['Accepted invitations cannot be revoked.'],
            ]);
        }

        if ($invitation->revoked_at !== null) {
            return;
        }

        $invitation->update(['revoked_at' => now()]);

        $this->auditLog->record($user, 'invitation.revoked', $invitation, [
            'email' => $invitation->email,
        ]);
    }

    /**
     * @return array{token: string, user: User}
     */
    public function accept(string $token, string $name, string $password, ?string $ip): array
    {
        $invitation = $this->invitations->findByToken($token);

        if (! $invitation || $invitation->accepted_at !== null || $invitation->revoked_at !== null || ! $invitation->expires_at->isFuture()) {
            throw ValidationException::withMessages([
                'token' => ['This invitation is invalid or has expired.'],
            ]);
        }

        $invitation->load('company');
        if (! $invitation->company->emailMatchesAllowedDomain($invitation->email)) {
            throw ValidationException::withMessages([
                'email' => ['Email domain is not allowed for this company.'],
            ]);
        }

        if ($this->users->findByEmail($invitation->email)) {
            throw ValidationException::withMessages([
                'email' => ['A user with this email already exists.'],
            ]);
        }

        $user = DB::transaction(function () use ($invitation, $name, $password, $ip): User {
            $user = User::query()->create([
                'company_id' => $invitation->company_id,
                'department_id' => $invitation->department_id,
                'name' => $name,
                'email' => $invitation->email,
                'password' => $password,
                'role' => $invitation->role,
            ]);

            $invitation->update([
                'accepted_at' => now(),
                'accepted_ip' => $ip,
            ]);

            return $user;
        });

        $user->loadMissing('company', 'department');
        $plainToken = $user->createToken('spa')->plainTextToken;

        $this->auditLog->record($user, 'invitation.accepted', $invitation, [
            'email' => $user->email,
            'ip' => $ip,
        ]);

        return ['token' => $plainToken, 'user' => $user];
    }
}
