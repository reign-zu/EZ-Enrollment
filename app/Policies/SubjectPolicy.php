<?php

namespace App\Policies;

use App\Models\Subject;
use App\Models\User;

class SubjectPolicy
{
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['student', 'teacher'], true);
    }

    public function view(User $user, Subject $subject): bool
    {
        return $user->role === 'teacher'
            ? $subject->teacher_id === $user->id
            : $user->role === 'student'
                && $subject->is_active
                && $subject->teacher?->role === 'teacher';
    }

    public function create(User $user): bool
    {
        return $user->role === 'teacher';
    }

    public function update(User $user, Subject $subject): bool
    {
        return $user->role === 'teacher' && $subject->teacher_id === $user->id;
    }

    public function delete(User $user, Subject $subject): bool
    {
        return $user->role === 'teacher' && $subject->teacher_id === $user->id;
    }
}
