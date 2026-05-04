<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\Assessment;
use App\Models\Company;
use App\Models\Department;
use App\Models\SelfAssessmentResponse;
use App\Models\SkillMatrix;
use App\Models\Slot;
use App\Models\Topic;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::query()->create([
            'name' => 'Acme Corp',
        ]);

        $department = Department::query()->create([
            'company_id' => $company->id,
            'name' => 'Engineering',
            'manager_id' => null,
        ]);

        $admin = User::query()->create([
            'company_id' => $company->id,
            'department_id' => null,
            'name' => 'Alex Admin',
            'email' => 'admin@acme.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Admin,
        ]);

        $manager = User::query()->create([
            'company_id' => $company->id,
            'department_id' => $department->id,
            'name' => 'Morgan Manager',
            'email' => 'manager@acme.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Manager,
        ]);

        $expert = User::query()->create([
            'company_id' => $company->id,
            'department_id' => $department->id,
            'name' => 'Ed Expert',
            'email' => 'expert@acme.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Expert,
        ]);

        $candidate = User::query()->create([
            'company_id' => $company->id,
            'department_id' => $department->id,
            'name' => 'Casey Candidate',
            'email' => 'candidate@acme.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Candidate,
        ]);

        $department->update(['manager_id' => $manager->id]);

        $matrix = SkillMatrix::query()->create([
            'company_id' => $company->id,
            'department_id' => $department->id,
            'manager_id' => $manager->id,
            'title' => 'Senior Backend Engineer',
            'grade' => 'Senior',
            'description' => 'Core backend competencies for product teams.',
            'is_active' => true,
        ]);

        $topics = [
            ['title' => 'PHP & Laravel', 'description' => 'Framework usage, Eloquent, queues.', 'position' => 0],
            ['title' => 'APIs & integrations', 'description' => 'REST design, HTTP, auth.', 'position' => 1],
            ['title' => 'Data & performance', 'description' => 'SQL, indexing, caching.', 'position' => 2],
        ];

        foreach ($topics as $t) {
            Topic::query()->create([
                'skill_matrix_id' => $matrix->id,
                'title' => $t['title'],
                'description' => $t['description'],
                'grade_level' => $matrix->grade,
                'position' => $t['position'],
                'is_required' => true,
            ]);
        }

        $matrix->load('topics');

        $starts = now()->addDays(3)->setTime(10, 0);
        $slot = Slot::query()->create([
            'expert_id' => $expert->id,
            'starts_at' => $starts,
            'ends_at' => (clone $starts)->addHour(),
            'is_booked' => false,
        ]);

        $slot2 = Slot::query()->create([
            'expert_id' => $expert->id,
            'starts_at' => (clone $starts)->addDays(1),
            'ends_at' => (clone $starts)->addDays(1)->addHour(),
            'is_booked' => false,
        ]);

        foreach ($matrix->topics as $topic) {
            SelfAssessmentResponse::query()->create([
                'skill_matrix_id' => $matrix->id,
                'topic_id' => $topic->id,
                'candidate_id' => $candidate->id,
                'is_selected' => true,
                'self_score' => 3,
            ]);
        }

        Assessment::query()->create([
            'skill_matrix_id' => $matrix->id,
            'slot_id' => $slot2->id,
            'candidate_id' => $candidate->id,
            'expert_id' => $expert->id,
            'status' => 'booked',
            'booked_at' => now()->subDay(),
            'self_assessment_completed_at' => now()->subDay(),
        ]);

        $slot2->update(['is_booked' => true]);
    }
}
