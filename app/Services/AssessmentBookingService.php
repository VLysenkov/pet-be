<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\Assessment;
use App\Models\SkillMatrix;
use App\Models\Slot;
use App\Models\User;
use App\Repositories\SelfAssessmentResponseRepository;
use App\Repositories\SlotRepository;
use App\Services\Notifications\GoogleChatNotifier;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class AssessmentBookingService
{
    public function __construct(
        private readonly SelfAssessmentResponseRepository $responses,
        private readonly SlotRepository $slots,
        private readonly GoogleChatNotifier $googleChatNotifier,
    ) {
    }

    public function book(User $candidate, array $validated): Assessment
    {
        $skillMatrixId = (int) $validated['skill_matrix_id'];
        $slotId = (int) $validated['slot_id'];

        $assessment = DB::transaction(function () use ($candidate, $skillMatrixId, $slotId) {
            $skillMatrix = SkillMatrix::query()
                ->whereKey($skillMatrixId)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $skillMatrix->is_active) {
                throw ValidationException::withMessages([
                    'skill_matrix_id' => ['This skill matrix is not available for booking.'],
                ]);
            }

            Gate::forUser($candidate)->authorize('book', [Assessment::class, (int) $skillMatrix->company_id]);

            $this->assertCandidateMatchesMatrix($candidate, $skillMatrix);

            if ($skillMatrix->booking_deadline_at && now()->isAfter($skillMatrix->booking_deadline_at)) {
                throw ValidationException::withMessages([
                    'skill_matrix_id' => ['The booking deadline for this matrix has passed.'],
                ]);
            }

            if (! $this->responses->hasSelectedTopics((int) $candidate->id, (int) $skillMatrix->id)) {
                throw ValidationException::withMessages([
                    'slot_id' => ['Complete self-assessment before booking a slot.'],
                ]);
            }

            $slot = $this->slots->lockBookableSlotOrFail($slotId);

            $slot->load('expert');
            $this->assertSlotMatchesMatrix($slot, $skillMatrix);

            $slot->update(['is_booked' => true]);

            return Assessment::query()->create([
                'skill_matrix_id' => $skillMatrix->id,
                'slot_id' => $slot->id,
                'candidate_id' => $candidate->id,
                'expert_id' => $slot->expert_id,
                'status' => 'booked',
                'booked_at' => now(),
                'self_assessment_completed_at' => now(),
            ]);
        });

        $assessment->load(['candidate', 'expert', 'slot', 'skillMatrix']);
        $this->googleChatNotifier->sendAssessmentBooked($assessment);

        return $assessment;
    }

    private function assertCandidateMatchesMatrix(User $candidate, SkillMatrix $matrix): void
    {
        if (! $candidate->hasRole(UserRole::Candidate)) {
            abort(403);
        }

        if (! $candidate->belongsToCompany((int) $matrix->company_id)) {
            abort(403);
        }

        if (! $candidate->belongsToDepartment((int) $matrix->department_id)) {
            throw ValidationException::withMessages([
                'skill_matrix_id' => ['You can only book matrices in your department.'],
            ]);
        }
    }

    private function assertSlotMatchesMatrix(Slot $slot, SkillMatrix $matrix): void
    {
        $expert = $slot->expert;

        if ($expert === null) {
            throw ValidationException::withMessages([
                'slot_id' => ['Invalid slot.'],
            ]);
        }

        if (! $expert->hasRole(UserRole::Expert)) {
            throw ValidationException::withMessages([
                'slot_id' => ['This slot is not available for this skill matrix.'],
            ]);
        }

        if ((int) $expert->company_id !== (int) $matrix->company_id
            || (int) $expert->department_id !== (int) $matrix->department_id) {
            throw ValidationException::withMessages([
                'slot_id' => ['This slot is not available for this skill matrix.'],
            ]);
        }
    }
}
