<?php

namespace App\Http\Controllers;

use App\Models\AcademicTerm;
use Illuminate\Http\Request;

class AcademicTermController extends Controller
{
    public function index()
    {
        $academicTerms = AcademicTerm::latest()->paginate(10);

        return view('academic_terms.index', compact('academicTerms'));
    }

    public function create()
    {
        return view('academic_terms.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_year' => 'required|string|max:255',
            'semester' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        AcademicTerm::create($validated);

        return redirect()->route('academic-terms.index')
            ->with('success', 'Academic term created successfully.');
    }

    public function show(AcademicTerm $academicTerm)
    {
        return view('academic_terms.show', compact('academicTerm'));
    }

    public function edit(AcademicTerm $academicTerm)
    {
        return view('academic_terms.edit', compact('academicTerm'));
    }

    public function update(Request $request, AcademicTerm $academicTerm)
    {
        $validated = $request->validate([
            'academic_year' => 'required|string|max:255',
            'semester' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'is_active' => 'nullable|boolean',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $academicTerm->update($validated);

        return redirect()->route('academic-terms.index')
            ->with('success', 'Academic term updated successfully.');
    }

    public function destroy(AcademicTerm $academicTerm)
    {
        $academicTerm->delete();

        return redirect()->route('academic-terms.index')
            ->with('success', 'Academic term deleted successfully.');
    }
}
