<?php

namespace App\Domain\Enrollment\Rules;

use App\Domain\Enrollment\EnrollmentException;
use App\Domain\Enrollment\EnrollmentRule;
use App\Enums\EnrollmentStatus;
use App\Models\Enrollment;
use App\Models\Subject;
use App\Models\User;

class PrerequisiteRule extends EnrollmentRule
{
    protected function checkRule(User $student, Subject $subject): void
    {
        $prerequisiteIds = $subject->prerequisites()->pluck('subjects.id');

        if ($prerequisiteIds->isEmpty()) {
            return;
        }

        $completedPrerequisiteCount = Enrollment::query()
            ->where('student_id', $student->id)
            ->where('status', EnrollmentStatus::Enrolled->value)
            ->whereIn('subject_id', $prerequisiteIds)
            ->distinct()
            ->count('subject_id');

        if ($completedPrerequisiteCount !== $prerequisiteIds->count()) {
            throw new EnrollmentException('You must complete the subject prerequisites first.');
        }
    }
}
