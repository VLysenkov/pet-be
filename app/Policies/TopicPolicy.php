<?php

namespace App\Policies;

use App\Models\Topic;
use App\Models\User;

class TopicPolicy
{
    public function update(User $user, Topic $topic): bool
    {
        return (new SkillMatrixPolicy)->update($user, $topic->skillMatrix);
    }

    public function delete(User $user, Topic $topic): bool
    {
        return (new SkillMatrixPolicy)->update($user, $topic->skillMatrix);
    }
}
