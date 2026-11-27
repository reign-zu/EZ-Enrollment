<?php

namespace App\Domain\Enrollment;

use App\Models\Subject;
use App\Models\User;

interface EnrollmentRuleInterface
{
    public function check(User $student, Subject $subject): void;
}
