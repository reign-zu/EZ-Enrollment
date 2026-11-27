<?php

namespace App\Services;

use App\Domain\Enrollment\EnrollmentException;
use App\Domain\Enrollment\SeatCounter;
use App\Enums\EnrollmentStatus;
use App\Models\AuditLog;
use App\Models\DropLog;
use App\Models\Enrollment;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DropService
{
    public function drop(User $actor, Enrollment $enrollment, ?string $reason = null): bool
    {
        if (! in_array($actor->role, ['student', 'teacher'], true)) {
            throw new EnrollmentException('Only students and teachers can drop enrollments.');
        }

        return DB::transaction(function () use ($actor, $enrollment, $reason): bool {
            $enrollment = Enrollment::query()->lockForUpdate()->findOrFail($enrollment->id);
            $subject = Subject::query()->lockForUpdate()->findOrFail($enrollment->subject_id);

            if ($actor->role === 'student' && $enrollment->student_id !== $actor->id) {
                throw new EnrollmentException('You can only drop your own enrollment.');
            }

            if ($actor->role === 'teacher' && $subject->teacher_id !== $actor->id) {
                throw new EnrollmentException('You can only drop students from your own subjects.');
            }

            if ($actor->role === 'student' && $enrollment->status === EnrollmentStatus::Pending) {
                AuditLog::create([
                    'user_id' => $actor->id,
                    'action' => 'enrollment.cancelled',
                    'entity_type' => 'enrollment',
                    'entity_id' => $enrollment->id,
                    'details' => ['subject_id' => $enrollment->subject_id],
                ]);

                $enrollment->delete();

                return true;
            }

            if ($enrollment->status !== EnrollmentStatus::Enrolled) {
                throw new EnrollmentException('Only enrolled subjects or pending requests can be dropped.');
            }

            $occupiedSeats = Enrollment::query()
                ->where('subject_id', $subject->id)
                ->where('status', EnrollmentStatus::Enrolled->value)
                ->count();

            (new SeatCounter($subject->capacity, $occupiedSeats))->releaseSeat();

            $enrollment->forceFill([
                'status' => EnrollmentStatus::Dropped,
            ])->save();

            DropLog::create([
                'enrollment_id' => $enrollment->id,
                'student_id' => $enrollment->student_id,
                'subject_id' => $enrollment->subject_id,
                'dropped_by' => $actor->id,
                'dropped_by_role' => $actor->role,
                'reason' => $reason,
                'dropped_at' => now(),
            ]);

            AuditLog::create([
                'user_id' => $actor->id,
                'action' => 'enrollment.dropped',
                'entity_type' => 'enrollment',
                'entity_id' => $enrollment->id,
                'details' => [
                    'student_id' => $enrollment->student_id,
                    'subject_id' => $enrollment->subject_id,
                    'dropped_by_role' => $actor->role,
                ],
            ]);

            return false;
        });
    }
}
