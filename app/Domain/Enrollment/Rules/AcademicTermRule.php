<?php

namespace App\Domain\Enrollment\Rules;

use App\Domain\Enrollment\EnrollmentException;
use App\Domain\Enrollment\EnrollmentRule;
use App\Models\Subject;
use App\Models\User;

class AcademicTermRule extends EnrollmentRule
{
    protected function checkRule(User $student, Subject $subject): void
    {
        if (! $subject->academicTerm?->isEnrollmentOpen()) {
            throw new EnrollmentException('Enrollment for this subject is not currently open.');
        }
    }
}
