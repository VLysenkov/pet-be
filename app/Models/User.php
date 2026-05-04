<?php

namespace App\Models;

use App\Enums\UserRole;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens;
    use HasFactory;
    use Notifiable;

    protected $fillable = [
        'company_id',
        'department_id',
        'name',
        'email',
        'password',
        'role',
        'google_id',
        'avatar_url',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function managedDepartment(): HasMany
    {
        return $this->hasMany(Department::class, 'manager_id');
    }

    public function selfAssessmentResponses(): HasMany
    {
        return $this->hasMany(SelfAssessmentResponse::class, 'candidate_id');
    }

    public function expertSlots(): HasMany
    {
        return $this->hasMany(Slot::class, 'expert_id');
    }

    public function candidateAssessments(): HasMany
    {
        return $this->hasMany(Assessment::class, 'candidate_id');
    }

    public function expertAssessments(): HasMany
    {
        return $this->hasMany(Assessment::class, 'expert_id');
    }

    public function hasRole(UserRole|string ...$roles): bool
    {
        $currentRole = $this->role instanceof UserRole
            ? $this->role->value
            : (string) $this->role;

        foreach ($roles as $role) {
            $expectedRole = $role instanceof UserRole ? $role->value : $role;

            if ($currentRole === $expectedRole) {
                return true;
            }
        }

        return false;
    }

    public function belongsToCompany(int $companyId): bool
    {
        return (int) $this->company_id === $companyId;
    }

    public function belongsToDepartment(?int $departmentId): bool
    {
        return $departmentId !== null && (int) $this->department_id === $departmentId;
    }
}
