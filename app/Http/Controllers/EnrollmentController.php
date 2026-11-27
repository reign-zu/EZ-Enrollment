<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use Illuminate\Http\Request;

class EnrollmentController
{
    //
=======
use App\Domain\Enrollment\EnrollmentException;
use App\Enums\EnrollmentStatus;
use App\Models\Enrollment;
use App\Models\Subject;
use App\Models\User;
use App\Services\DropService;
use App\Services\EnrollmentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function pending(Request $request): View
    {
        $teacher = $this->authenticatedUser($request);
        $enrollments = Enrollment::query()
            ->with(['student', 'subject'])
            ->where('status', EnrollmentStatus::Pending)
            ->whereHas('subject', fn ($query) => $query->where('teacher_id', $teacher->id))
            ->latest('requested_at')
            ->paginate(10);

        return view('enrollments.pending', compact('enrollments'));
    }

    public function store(
        Request $request,
        Subject $subject,
        EnrollmentService $enrollmentService,
    ): RedirectResponse {
        $student = $this->authenticatedUser($request);

        try {
            $enrollmentService->request($student, $subject);
        } catch (EnrollmentException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Enrollment request submitted.');
    }

    public function destroy(
        Request $request,
        Enrollment $enrollment,
        DropService $dropService,
    ): RedirectResponse {
        $student = $this->authenticatedUser($request);

        try {
            $wasCancelled = $dropService->drop($student, $enrollment);
        } catch (EnrollmentException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with(
            'success',
            $wasCancelled ? 'Enrollment request cancelled.' : 'Subject dropped successfully.',
        );
    }

    public function teacherDrop(
        Request $request,
        Enrollment $enrollment,
        DropService $dropService,
    ): RedirectResponse {
        $teacher = $this->authenticatedUser($request);
        $attributes = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        try {
            $dropService->drop($teacher, $enrollment, $attributes['reason']);
        } catch (EnrollmentException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Student dropped from the subject.');
    }

    public function decide(
        Request $request,
        Enrollment $enrollment,
        EnrollmentService $enrollmentService,
    ): RedirectResponse {
        $teacher = $this->authenticatedUser($request);
        $attributes = $request->validate([
            'decision' => ['required', Rule::in([
                EnrollmentStatus::Enrolled->value,
                EnrollmentStatus::Rejected->value,
            ])],
        ]);

        try {
            $enrollmentService->decide(
                $teacher,
                $enrollment,
                EnrollmentStatus::from($attributes['decision']),
            );
        } catch (EnrollmentException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        return back()->with('success', 'Enrollment request updated.');
    }

    private function authenticatedUser(Request $request): User
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        return $user;
    }
>>>>>>> main
}
