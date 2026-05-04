<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Models\Assessment;
use App\Models\SkillMatrix;
use App\Models\Slot;
use App\Models\User;
use App\Repositories\SlotRepository;
use App\Services\Notifications\GoogleChatNotifier;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class AssessmentLifecycleService
{
    public function __construct(
        private readonly SlotRepository $slots,
        private readonly GoogleChatNotifier $googleChatNotifier,
    ) {}

    public function cancel(User $actor, Assessment $assessment): void
    {
        $assessment->loadMissing('skillMatrix');
        Gate::forUser($actor)->authorize('cancel', $assessment);

        DB::transaction(function () use ($assessment): void {
            $row = Assessment::query()->whereKey($assessment->id)->lockForUpdate()->firstOrFail();

            if ($row->status !== 'booked') {
                throw ValidationException::withMessages([
                    'assessment' => ['Only active bookings can be cancelled.'],
                ]);
            }

            $slot = Slot::query()->whereKey($row->slot_id)->lockForUpdate()->firstOrFail();
            $slot->update(['is_booked' => false]);

            $row->update(['status' => 'cancelled']);
        });

        $fresh = $assessment->fresh(['candidate', 'expert', 'slot', 'skillMatrix']);
        if ($fresh !== null) {
            $this->googleChatNotifier->sendAssessmentCancelled($fresh);
        }
    }

    public function reschedule(User $actor, Assessment $assessment, int $newSlotId): Assessment
    {
        $assessment->loadMissing(['skillMatrix', 'candidate']);
        Gate::forUser($actor)->authorize('reschedule', $assessment);

        $updated = DB::transaction(function () use ($actor, $assessment, $newSlotId): Assessment {
            $row = Assessment::query()->whereKey($assessment->id)->lockForUpdate()->firstOrFail();

            if ($row->status !== 'booked') {
                throw ValidationException::withMessages([
                    'assessment' => ['Only active bookings can be rescheduled.'],
                ]);
            }

            $skillMatrix = SkillMatrix::query()
                ->whereKey($row->skill_matrix_id)
                ->lockForUpdate()
                ->firstOrFail();

            if (! $skillMatrix->is_active) {
                throw ValidationException::withMessages([
                    'skill_matrix_id' => ['This skill matrix is not available for booking.'],
                ]);
            }

            $this->assertBookingDeadline($skillMatrix);

            if ($actor->hasRole(UserRole::Candidate)) {
                if ((int) $row->candidate_id !== (int) $actor->id) {
                    abort(403);
                }
                $this->assertCandidateMatchesMatrix($actor, $skillMatrix);
            }

            $oldSlot = Slot::query()->whereKey($row->slot_id)->lockForUpdate()->firstOrFail();
            $oldSlot->update(['is_booked' => false]);

            $newSlot = $this->slots->lockBookableSlotOrFail($newSlotId);
            $newSlot->load('expert');
            $this->assertSlotMatchesMatrix($newSlot, $skillMatrix);

            if ((int) $newSlot->id === (int) $oldSlot->id) {
                $oldSlot->update(['is_booked' => true]);

                return $row->fresh(['candidate', 'expert', 'slot', 'skillMatrix']);
            }

            $newSlot->update(['is_booked' => true]);

            $row->update([
                'slot_id' => $newSlot->id,
                'expert_id' => $newSlot->expert_id,
                'booked_at' => now(),
            ]);

            return $row->fresh(['candidate', 'expert', 'slot', 'skillMatrix']);
        });

        $this->googleChatNotifier->sendAssessmentBooked($updated);

        return $updated;
    }

    private function assertBookingDeadline(SkillMatrix $matrix): void
    {
        if ($matrix->booking_deadline_at && now()->isAfter($matrix->booking_deadline_at)) {
            throw ValidationException::withMessages([
                'slot_id' => ['The booking deadline for this matrix has passed.'],
            ]);
        }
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
