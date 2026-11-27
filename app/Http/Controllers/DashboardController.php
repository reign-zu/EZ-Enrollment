<?php

namespace App\Http\Controllers;

use App\Enums\EnrollmentStatus;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        $enrolledSubjects = $user->role === 'student'
            ? $user->enrollments()
                ->with('subject')
                ->where('status', EnrollmentStatus::Enrolled->value)
                ->latest('enrolled_at')
                ->get()
            : collect();

        $managedEnrollments = $user->role === 'teacher'
            ? Enrollment::query()
                ->with(['subject', 'student'])
                ->where('status', EnrollmentStatus::Enrolled->value)
                ->whereHas('subject', fn ($query) => $query->where('teacher_id', $user->id))
                ->latest('enrolled_at')
                ->get()
            : collect();

        return view('welcome', compact('enrolledSubjects', 'managedEnrollments'));
    }
}
