<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    // Display all subjects
    public function index()
    {
        $subjects = Subject::latest()->paginate(10);

        return view('subjects.index', compact('subjects'));
    }

    // Show the form for creating a subject
    public function create()
=======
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
>>>>>>> main
    {
        return view('subjects.create');
    }

<<<<<<< HEAD
    // Save a new subject
    public function store(Request $request)
=======
    public function store(Request $request): RedirectResponse
>>>>>>> main
    {
        $validated = $request->validate([
            'subject_code' => 'required|string|max:50|unique:subjects,subject_code',
            'subject_name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

<<<<<<< HEAD
        Subject::create($validated);
=======
        $user = $this->authenticatedUser($request);
        Subject::create([
            ...$validated,
            'teacher_id' => $user->id,
        ]);
>>>>>>> main

        return redirect()->route('subjects.index')
            ->with('success', 'Subject created successfully.');
    }

<<<<<<< HEAD
    // Display a specific subject
    public function show(Subject $subject)
=======
    public function show(Subject $subject): View
>>>>>>> main
    {
        return view('subjects.show', compact('subject'));
    }

<<<<<<< HEAD
    // Show the form for editing a subject
    public function edit(Subject $subject)
=======
    public function edit(Subject $subject): View
>>>>>>> main
    {
        return view('subjects.edit', compact('subject'));
    }

<<<<<<< HEAD
    // Update an existing subject
    public function update(Request $request, Subject $subject)
    {
        $validated = $request->validate([
            'subject_code' => 'required|string|max:50|unique:subjects,subject_code,' . $subject->id,
=======
    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $validated = $request->validate([
            'subject_code' => 'required|string|max:50|unique:subjects,subject_code,'.$subject->id,
>>>>>>> main
            'subject_name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $subject->update($validated);

        return redirect()->route('subjects.index')
            ->with('success', 'Subject updated successfully.');
    }

<<<<<<< HEAD
    // Delete a subject
    public function destroy(Subject $subject)
=======
    public function destroy(Subject $subject): RedirectResponse
>>>>>>> main
    {
        $subject->delete();

        return redirect()->route('subjects.index')
            ->with('success', 'Subject deleted successfully.');
    }
<<<<<<< HEAD
=======

    private function authenticatedUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        return $user;
    }
>>>>>>> main
}
