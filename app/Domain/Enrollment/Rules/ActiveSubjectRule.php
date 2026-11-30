<?php

namespace App\Domain\Enrollment\Rules;

use App\Domain\Enrollment\EnrollmentException;
use App\Domain\Enrollment\EnrollmentRule;
use App\Models\Subject;
use App\Models\User;

class ActiveSubjectRule extends EnrollmentRule
{
    protected function checkRule(User $student, Subject $subject): void
    {
        if (! $subject->is_active || $subject->teacher?->role !== 'teacher') {
            throw new EnrollmentException('This subject is not available for enrollment.');
        }
    }
}
