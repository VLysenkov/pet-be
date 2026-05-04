<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use App\Models\Department;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInvitationRequest extends FormRequest
{
    public function authorize(): bool
    {
        $user = $this->user();
        if (! $user) {
            return false;
        }

        $department = Department::query()->find((int) $this->input('department_id'));
        if (! $department) {
            return false;
        }

        if ($user->hasRole(UserRole::Admin)) {
            return $user->belongsToCompany((int) $department->company_id);
        }

        if ($user->hasRole(UserRole::Manager)) {
            return $user->belongsToDepartment((int) $department->id);
        }

        return false;
    }

    public function rules(): array
    {
        return [
            'department_id' => ['required', 'integer', 'exists:departments,id'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'role' => ['required', 'string', Rule::in([UserRole::Expert->value, UserRole::Candidate->value])],
        ];
    }
}
