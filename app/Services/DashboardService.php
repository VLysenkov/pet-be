<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\Assessment;
use App\Models\SkillMatrix;
use App\Models\User;
use App\Repositories\SelfAssessmentResponseRepository;

class DashboardService
{
    public function __construct(
        private readonly SelfAssessmentResponseRepository $responses,
    ) {}

    /**
     * @return array{role: string, items: array<int, array{label: string, href: string, kind: string, done?: bool}>}
     */
    public function for(User $user): array
    {
        $role = $user->role instanceof \BackedEnum ? $user->role->value : (string) $user->role;

        if ($user->hasRole(UserRole::Candidate)) {
            return [
                'role' => $role,
                'items' => $this->candidateItems($user),
            ];
        }

        if ($user->hasRole(UserRole::Expert)) {
            return [
                'role' => $role,
                'items' => $this->expertItems($user),
            ];
        }

        if ($user->hasRole(UserRole::Manager)) {
            return [
                'role' => $role,
                'items' => $this->managerItems($user),
            ];
        }

        if ($user->hasRole(UserRole::Admin)) {
            return [
                'role' => $role,
                'items' => $this->adminItems($user),
            ];
        }

        return ['role' => $role, 'items' => []];
    }

    /**
     * @return array<int, array{label: string, href: string, kind: string, done?: bool}>
     */
    private function candidateItems(User $user): array
    {
        $items = [];

        if (! $user->department_id) {
            return $items;
        }

        $matrices = SkillMatrix::query()
            ->where('department_id', $user->department_id)
            ->where('is_active', true)
            ->orderBy('title')
            ->get();

        foreach ($matrices as $matrix) {
            $done = $this->responses->hasSelectedTopics((int) $user->id, (int) $matrix->id);
            $items[] = [
                'label' => 'Self-assessment: '.$matrix->title,
                'href' => '/self-assessment?skillMatrixId='.(string) $matrix->id,
                'kind' => 'self_assessment',
                'done' => $done,
            ];
        }

        $booking = Assessment::query()
            ->where('candidate_id', $user->id)
            ->where('status', 'booked')
            ->with('skillMatrix')
            ->orderByDesc('booked_at')
            ->first();

        if ($booking) {
            $items[] = [
                'label' => 'Upcoming assessment: '.$booking->skillMatrix->title,
                'href' => '/matrices/'.(string) $booking->skill_matrix_id,
                'kind' => 'booking',
                'done' => true,
            ];
        } else {
            $items[] = [
                'label' => 'Book an expert slot (after self-assessment)',
                'href' => '/matrices',
                'kind' => 'book_slot',
                'done' => false,
            ];
        }

        return $items;
    }

    /**
     * @return array<int, array{label: string, href: string, kind: string}>
     */
    private function expertItems(User $user): array
    {
        $pending = Assessment::query()
            ->where('expert_id', $user->id)
            ->where('status', 'booked')
            ->count();

        return [
            [
                'label' => $pending > 0 ? "Open assessments ({$pending})" : 'No upcoming assessments',
                'href' => '/expert/assessments',
                'kind' => 'assessments',
            ],
            [
                'label' => 'Manage availability',
                'href' => '/expert/slots',
                'kind' => 'slots',
            ],
        ];
    }

    /**
     * @return array<int, array{label: string, href: string, kind: string}>
     */
    private function managerItems(User $user): array
    {
        return [
            [
                'label' => 'Team assessments & deadlines',
                'href' => '/manager/assessments',
                'kind' => 'assessments',
            ],
            [
                'label' => 'Skill matrices',
                'href' => '/matrices',
                'kind' => 'matrices',
            ],
            [
                'label' => 'Invitations',
                'href' => '/invitations',
                'kind' => 'invitations',
            ],
        ];
    }

    /**
     * @return array<int, array{label: string, href: string, kind: string}>
     */
    private function adminItems(User $user): array
    {
        return [
            [
                'label' => 'Company settings (email domain)',
                'href' => '/settings/company',
                'kind' => 'company',
            ],
            [
                'label' => 'All users',
                'href' => '/users',
                'kind' => 'users',
            ],
            [
                'label' => 'Audit log',
                'href' => '/audit-log',
                'kind' => 'audit',
            ],
            ...$this->managerItems($user),
        ];
    }
}
