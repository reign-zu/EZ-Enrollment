<?php

namespace App\Domain\Enrollment\Rules;

use App\Domain\Enrollment\EnrollmentException;
use App\Domain\Enrollment\EnrollmentRule;
use App\Enums\EnrollmentStatus;
use App\Models\Enrollment;
use App\Models\Subject;
use App\Models\User;

class DuplicateEnrollmentRule extends EnrollmentRule
{
    protected function checkRule(User $student, Subject $subject): void
    {
        $hasExistingEnrollment = Enrollment::query()
            ->where('student_id', $student->id)
            ->where('subject_id', $subject->id)
            ->whereIn('status', [
                EnrollmentStatus::Pending->value,
                EnrollmentStatus::Enrolled->value,
            ])
            ->exists();

        if ($hasExistingEnrollment) {
            throw new EnrollmentException('You already have a pending or active enrollment for this subject.');
        }
    }
}
