<?php

namespace App\Domain\Enrollment\Rules;

use App\Domain\Enrollment\EnrollmentException;
use App\Domain\Enrollment\EnrollmentRule;
use App\Enums\EnrollmentStatus;
use App\Models\Enrollment;
use App\Models\Subject;
use App\Models\User;

class ScheduleConflictRule extends EnrollmentRule
{
    protected function checkRule(User $student, Subject $subject): void
    {
        if (! $subject->schedule_day || ! $subject->start_time || ! $subject->end_time) {
            return;
        }

        $hasConflict = Enrollment::query()
            ->where('student_id', $student->id)
            ->where('status', EnrollmentStatus::Enrolled->value)
            ->where('subject_id', '!=', $subject->id)
            ->whereHas('subject', function ($query) use ($subject): void {
                $query->where('schedule_day', $subject->schedule_day)
                    ->where('start_time', '<', $subject->end_time)
                    ->where('end_time', '>', $subject->start_time);
            })
            ->exists();

        if ($hasConflict) {
            throw new EnrollmentException('This subject overlaps with another subject in your schedule.');
        }
    }
}
