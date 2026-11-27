<?php

namespace App\Policies;

use App\Enums\EnrollmentStatus;
use App\Models\Enrollment;
use App\Models\User;

class EnrollmentPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->role === 'student';
    }

    public function drop(User $user, Enrollment $enrollment): bool
    {
        return $user->role === 'student'
            && $enrollment->student_id === $user->id
            && in_array($enrollment->status, [EnrollmentStatus::Pending, EnrollmentStatus::Enrolled], true);
    }

    public function dropAsTeacher(User $user, Enrollment $enrollment): bool
    {
        return $user->role === 'teacher'
            && $enrollment->subject?->teacher_id === $user->id
            && $enrollment->status === EnrollmentStatus::Enrolled;
    }

    public function decide(User $user, Enrollment $enrollment): bool
    {
        return $user->role === 'teacher'
            && $enrollment->subject?->teacher_id === $user->id
            && $enrollment->status === EnrollmentStatus::Pending;
    }
}
