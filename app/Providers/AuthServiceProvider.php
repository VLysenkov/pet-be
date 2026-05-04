<?php

namespace App\Providers;

use App\Models\Assessment;
use App\Models\Company;
use App\Models\Department;
use App\Models\Invitation;
use App\Models\SkillMatrix;
use App\Models\Slot;
use App\Models\Topic;
use App\Policies\AssessmentPolicy;
use App\Policies\CompanyPolicy;
use App\Policies\DepartmentPolicy;
use App\Policies\InvitationPolicy;
use App\Policies\SkillMatrixPolicy;
use App\Policies\SlotPolicy;
use App\Policies\TopicPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    protected $policies = [
        Assessment::class => AssessmentPolicy::class,
        Company::class => CompanyPolicy::class,
        Department::class => DepartmentPolicy::class,
        Invitation::class => InvitationPolicy::class,
        SkillMatrix::class => SkillMatrixPolicy::class,
        Slot::class => SlotPolicy::class,
        Topic::class => TopicPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();
    }
}
