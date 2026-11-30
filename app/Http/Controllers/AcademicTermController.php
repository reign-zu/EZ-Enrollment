<?php

namespace App\Http\Controllers;

use App\Models\AcademicTerm;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AcademicTermController extends Controller
{
    public function index(): View
    {
        $academicTerms = AcademicTerm::query()
            ->withCount('subjects')
            ->orderByDesc('start_date')
            ->paginate(10);

        return view('academic_terms.index', compact('academicTerms'));
    }

    public function create(): View
    {
        return view('academic_terms.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'semester' => ['required', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_active' => ['sometimes', 'boolean'],
            'academic_year' => [
                'required',
                'string',
                'max:20',
                Rule::unique('academic_terms')->where(
                    fn (QueryBuilder $query): QueryBuilder => $query->where('semester', $request->input('semester')),
                ),
            ],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        AcademicTerm::create($validated);

        return redirect()->route('academic-terms.index')
            ->with('success', 'Academic term created successfully.');
    }

    public function edit(AcademicTerm $academicTerm): View
    {
        return view('academic_terms.edit', compact('academicTerm'));
    }

    public function update(Request $request, AcademicTerm $academicTerm): RedirectResponse
    {
        $validated = $request->validate([
            'academic_year' => [
                'required',
                'string',
                'max:20',
                Rule::unique('academic_terms')
                    ->ignore($academicTerm->id)
                    ->where(
                        fn (QueryBuilder $query): QueryBuilder => $query->where('semester', $request->input('semester')),
                    ),
            ],
            'semester' => ['required', 'string', 'max:50'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $academicTerm->update($validated);

        return redirect()->route('academic-terms.index')
            ->with('success', 'Academic term updated successfully.');
    }

    public function destroy(AcademicTerm $academicTerm): RedirectResponse
    {
        if ($academicTerm->subjects()->exists()) {
            return redirect()->route('academic-terms.index')
                ->with('error', 'This term is assigned to subjects and cannot be deleted.');
        }

        $academicTerm->delete();

        return redirect()->route('academic-terms.index')
            ->with('success', 'Academic term deleted successfully.');
    }
}
