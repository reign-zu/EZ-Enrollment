<?php

namespace App\Domain\Enrollment\Rules;

use App\Domain\Enrollment\EnrollmentRule;
use App\Domain\Enrollment\SeatCounter;
use App\Enums\EnrollmentStatus;
use App\Models\Enrollment;
use App\Models\Subject;
use App\Models\User;

class CapacityRule extends EnrollmentRule
{
    public function check(User $student, Subject $subject): void
    {
        $enrolledCount = Enrollment::query()
            ->where('subject_id', $subject->id)
            ->where('status', EnrollmentStatus::Enrolled->value)
            ->count();

        (new SeatCounter($subject->capacity, $enrolledCount))->reserveSeat();
    }
}
