<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Assessment extends Model
{
    protected $fillable = [
        'skill_matrix_id',
        'slot_id',
        'candidate_id',
        'expert_id',
        'status',
        'booked_at',
        'self_assessment_completed_at',
        'reminded_at',
    ];

    protected function casts(): array
    {
        return [
            'booked_at' => 'datetime',
            'self_assessment_completed_at' => 'datetime',
            'reminded_at' => 'datetime',
        ];
    }

    public function skillMatrix(): BelongsTo
    {
        return $this->belongsTo(SkillMatrix::class);
    }

    public function slot(): BelongsTo
    {
        return $this->belongsTo(Slot::class);
    }

    public function candidate(): BelongsTo
    {
        return $this->belongsTo(User::class, 'candidate_id');
    }

    public function expert(): BelongsTo
    {
        return $this->belongsTo(User::class, 'expert_id');
    }

    public function results(): HasMany
    {
        return $this->hasMany(AssessmentResult::class);
    }
}
