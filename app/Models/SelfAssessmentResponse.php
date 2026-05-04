<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SelfAssessmentResponse extends Model
{
    protected $fillable = [
        'skill_matrix_id',
        'topic_id',
        'candidate_id',
        'is_selected',
        'self_score',
    ];

    protected function casts(): array
    {
        return [
            'is_selected' => 'boolean',
        ];
    }

    public function skillMatrix(): BelongsTo
    {
        return $this->belongsTo(SkillMatrix::class);
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }
}
