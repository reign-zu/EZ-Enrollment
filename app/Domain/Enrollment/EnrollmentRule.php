<?php

namespace App\Domain\Enrollment;

use App\Models\Subject;
use App\Models\User;

abstract class EnrollmentRule implements EnrollmentRuleInterface
{
    final public function check(User $student, Subject $subject): void
    {
        if ($student->role !== 'student') {
            throw new EnrollmentException('Only students can be checked for enrollment eligibility.');
        }

        $this->checkRule($student, $subject);
    }

    abstract protected function checkRule(User $student, Subject $subject): void;
}
