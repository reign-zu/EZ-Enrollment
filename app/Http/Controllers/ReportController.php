<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
use Illuminate\Http\Request;

class ReportController
{
    //
=======
use App\Models\User;
use App\Services\ReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController
{
    public function index(Request $request, ReportService $reportService): View
    {
        $teacher = $request->user();
        abort_unless($teacher instanceof User && $teacher->role === 'teacher', 403);

        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $subjects = $reportService->enrollmentPerSubject($teacher);
        $drops = $reportService->dropsByDateRange(
            $teacher,
            $filters['from'] ?? null,
            $filters['to'] ?? null,
        );

        return view('reports.index', compact('drops', 'filters', 'subjects'));
    }
>>>>>>> main
}
