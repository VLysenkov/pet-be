<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SkillMatrix extends Model
{
    protected $fillable = [
        'company_id',
        'department_id',
        'manager_id',
        'title',
        'grade',
        'description',
        'is_active',
        'self_assessment_deadline_at',
        'booking_deadline_at',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'self_assessment_deadline_at' => 'datetime',
            'booking_deadline_at' => 'datetime',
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

    public function manager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'manager_id');
    }

    public function topics(): HasMany
    {
        return $this->hasMany(Topic::class)->orderBy('position');
    }

    public function selfAssessmentResponses(): HasMany
    {
        return $this->hasMany(SelfAssessmentResponse::class);
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(Assessment::class);
    }
}
