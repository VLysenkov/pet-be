<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role->value,
            'company_id' => $this->company_id,
            'department_id' => $this->department_id,
            'company' => $this->when(
                $this->relationLoaded('company') && $this->company,
                fn () => [
                    'id' => $this->company->id,
                    'name' => $this->company->name,
                ]
            ),
            'department' => $this->when(
                $this->relationLoaded('department') && $this->department,
                fn () => [
                    'id' => $this->department->id,
                    'name' => $this->department->name,
                ]
            ),
        ];
    }
}
