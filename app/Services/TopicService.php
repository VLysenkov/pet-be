<?php

namespace App\Services;

use App\Models\SkillMatrix;
use App\Models\Topic;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class TopicService
{
    public function __construct(
        private readonly AuditLogService $auditLog,
    ) {
    }

    public function create(SkillMatrix $skillMatrix, array $validated): Topic
    {
        Gate::authorize('update', $skillMatrix);

        $position = $validated['position'] ?? (int) ($skillMatrix->topics()->max('position') + 1);

        $topic = $skillMatrix->topics()->create([
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'grade_level' => $validated['grade_level'] ?? null,
            'position' => $position,
            'is_required' => (bool) ($validated['is_required'] ?? false),
        ]);

        $this->auditLog->record(Auth::user(), 'topic.created', $topic, [
            'skill_matrix_id' => $skillMatrix->id,
            'title' => $topic->title,
        ]);

        return $topic;
    }

    public function update(Topic $topic, array $validated): Topic
    {
        $topic->loadMissing('skillMatrix');
        Gate::authorize('update', $topic);

        $patches = [];
        foreach (['title', 'description', 'grade_level', 'position', 'is_required'] as $key) {
            if (array_key_exists($key, $validated)) {
                $patches[$key] = $key === 'is_required' ? (bool) $validated[$key] : $validated[$key];
            }
        }
        if ($patches !== []) {
            $topic->update($patches);
            $this->auditLog->record(Auth::user(), 'topic.updated', $topic, [
                'changed' => array_keys($patches),
            ]);
        }

        return $topic->fresh();
    }

    public function delete(Topic $topic): void
    {
        $topic->loadMissing('skillMatrix');
        Gate::authorize('delete', $topic);
        $this->auditLog->record(Auth::user(), 'topic.deleted', $topic, [
            'skill_matrix_id' => $topic->skill_matrix_id,
            'title' => $topic->title,
        ]);
        $topic->delete();
    }
}
