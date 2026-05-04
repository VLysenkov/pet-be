<?php

namespace App\Repositories;

use App\Models\User;

class UserRepository
{
    public function findByEmail(string $email): ?User
    {
        return User::query()->where('email', $email)->first();
    }

    public function findOrFail(int $id): User
    {
        return User::query()->findOrFail($id);
    }
}
