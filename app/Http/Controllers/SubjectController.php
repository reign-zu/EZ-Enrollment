<?php

namespace App\Http\Controllers;

use App\Enums\EnrollmentStatus;
use App\Models\AcademicTerm;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubjectController extends Controller
{
    public function index(Request $request): View
    {
        $user = $this->authenticatedUser($request);
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'academic_term_id' => ['nullable', 'integer', Rule::exists('academic_terms', 'id')],
            'availability' => ['nullable', Rule::in(['available', 'not_available'])],
        ]);
        $terms = AcademicTerm::query()
            ->orderByDesc('start_date')
            ->get();
        $search = trim($filters['search'] ?? '');
        $termId = $filters['academic_term_id'] ?? null;

        if ($user->role === 'teacher') {
            $subjectsQuery = Subject::query()
                ->where('teacher_id', $user->id)
                ->with('academicTerm');
            $this->applySearch($subjectsQuery, $search);
            $this->applyTermFilter($subjectsQuery, $termId);
            $subjects = $subjectsQuery->latest()->paginate(10)->withQueryString();

            return view('subjects.index', compact('filters', 'subjects', 'terms'));
        }

        $enrolledQuery = Subject::query()
            ->whereHas('enrollments', fn ($query) => $query
                ->where('student_id', $user->id)
                ->where('status', EnrollmentStatus::Enrolled->value))
            ->with([
                'teacher',
                'academicTerm',
                'enrollments' => fn ($query) => $query
                    ->where('student_id', $user->id)
                    ->where('status', EnrollmentStatus::Enrolled->value),
            ])
            ->latest();
        $this->applySearch($enrolledQuery, $search);
        $this->applyTermFilter($enrolledQuery, $termId);
        $enrolledSubjects = $enrolledQuery
            ->paginate(10, ['*'], 'enrolledPage')
            ->withQueryString();

        $requestQuery = Subject::query()
            ->where('is_active', true)
            ->whereHas('teacher', fn ($query) => $query->where('role', 'teacher'))
            ->whereDoesntHave('enrollments', fn ($query) => $query
                ->where('student_id', $user->id)
                ->where('status', EnrollmentStatus::Enrolled->value))
            ->with([
                'teacher',
                'academicTerm',
                'enrollments' => fn ($query) => $query
                    ->where('student_id', $user->id)
                    ->where('status', EnrollmentStatus::Pending->value),
            ])
            ->latest();
        $this->applySearch($requestQuery, $search);
        $this->applyTermFilter($requestQuery, $termId);
        $this->applyAvailabilityFilter($requestQuery, $filters['availability'] ?? null);
        $requestSubjects = $requestQuery
            ->paginate(10, ['*'], 'requestPage')
            ->withQueryString();

        return view('subjects.index', compact('enrolledSubjects', 'filters', 'requestSubjects', 'terms'));
    }

    public function create(): View
    {
        $terms = AcademicTerm::query()->orderByDesc('start_date')->get();

        return view('subjects.create', compact('terms'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'subject_code' => 'required|string|max:50|unique:subjects,subject_code',
            'subject_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'units' => ['required', 'integer', 'min:1', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:65535'],
            'schedule_day' => ['required', 'string', 'max:50'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'academic_term_id' => ['required', 'integer', Rule::exists('academic_terms', 'id')],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $user = $this->authenticatedUser($request);
        Subject::create([
            ...$validated,
            'teacher_id' => $user->id,
            'is_active' => $request->boolean('is_active'),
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
        $terms = AcademicTerm::query()->orderByDesc('start_date')->get();

        return view('subjects.edit', compact('subject', 'terms'));
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $validated = $request->validate([
            'subject_code' => 'required|string|max:50|unique:subjects,subject_code,'.$subject->id,
            'subject_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'units' => ['required', 'integer', 'min:1', 'max:255'],
            'capacity' => ['required', 'integer', 'min:1', 'max:65535'],
            'schedule_day' => ['required', 'string', 'max:50'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'academic_term_id' => ['required', 'integer', Rule::exists('academic_terms', 'id')],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $subject->update([
            ...$validated,
            'is_active' => $request->boolean('is_active'),
        ]);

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

    /**
     * @param  Builder<Subject>  $query
     */
    private function applySearch(Builder $query, string $search): void
    {
        if ($search === '') {
            return;
        }

        $query->where(function (Builder $subjectQuery) use ($search): void {
            $subjectQuery
                ->where('subject_code', 'like', '%'.$search.'%')
                ->orWhere('subject_name', 'like', '%'.$search.'%')
                ->orWhere('description', 'like', '%'.$search.'%');
        });
    }

    /**
     * @param  Builder<Subject>  $query
     */
    private function applyTermFilter(Builder $query, ?string $termId): void
    {
        if ($termId !== null) {
            $query->where('academic_term_id', $termId);
        }
    }

    /**
     * @param  Builder<Subject>  $query
     */
    private function applyAvailabilityFilter(Builder $query, ?string $availability): void
    {
        if ($availability === null) {
            return;
        }

        $today = today()->toDateString();
        $termQuery = static fn (Builder $termQuery): Builder => $termQuery
            ->where('is_active', true)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today);

        if ($availability === 'available') {
            $query->whereHas('academicTerm', $termQuery);

            return;
        }

        $query->whereDoesntHave('academicTerm', $termQuery);
    }
}
