<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Topic extends Model
{
    protected $fillable = [
        'skill_matrix_id',
        'title',
        'description',
        'grade_level',
        'position',
        'is_required',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
        ];
    }

    public function skillMatrix(): BelongsTo
    {
        return $this->belongsTo(SkillMatrix::class);
    }

    public function selfAssessmentResponses(): HasMany
    {
        return $this->hasMany(SelfAssessmentResponse::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(AssessmentResult::class);
    }
}
