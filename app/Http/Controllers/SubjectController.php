<?php

namespace App\Http\Controllers;

use App\Enums\EnrollmentStatus;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->authenticatedUser($request);
        if ($user->role === 'teacher') {
            $subjects = Subject::query()
                ->where('teacher_id', $user->id)
                ->latest()
                ->paginate(10);

            return view('subjects.index', compact('subjects'));
        }

        $enrolledSubjects = Subject::query()
            ->whereHas('enrollments', fn ($query) => $query
                ->where('student_id', $user->id)
                ->where('status', EnrollmentStatus::Enrolled->value))
            ->with([
                'teacher',
                'enrollments' => fn ($query) => $query
                    ->where('student_id', $user->id)
                    ->where('status', EnrollmentStatus::Enrolled->value),
            ])
            ->latest()
            ->paginate(10, ['*'], 'enrolledPage');

        $requestSubjects = Subject::query()
            ->where('is_active', true)
            ->whereHas('teacher', fn ($query) => $query->where('role', 'teacher'))
            ->whereDoesntHave('enrollments', fn ($query) => $query
                ->where('student_id', $user->id)
                ->where('status', EnrollmentStatus::Enrolled->value))
            ->with([
                'teacher',
                'enrollments' => fn ($query) => $query
                    ->where('student_id', $user->id)
                    ->where('status', EnrollmentStatus::Pending->value),
            ])
            ->latest()
            ->paginate(10, ['*'], 'requestPage');

        return view('subjects.index', compact('enrolledSubjects', 'requestSubjects'));
    }

    public function create(): View
    {
        return view('subjects.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject_code' => 'required|string|max:50|unique:subjects,subject_code',
            'subject_name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $user = $this->authenticatedUser($request);
        Subject::create([
            ...$validated,
            'teacher_id' => $user->id,
        ]);

        return redirect()->route('subjects.index')
            ->with('success', 'Subject created successfully.');
    }

    public function show(Subject $subject): View
    {
        return view('subjects.show', compact('subject'));
    }

    public function edit(Subject $subject): View
    {
        return view('subjects.edit', compact('subject'));
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $validated = $request->validate([
            'subject_code' => 'required|string|max:50|unique:subjects,subject_code,'.$subject->id,
            'subject_name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $subject->update($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'Subject deleted successfully.');
    }

    private function authenticatedUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        return $user;
    }
}
