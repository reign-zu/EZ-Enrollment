<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\DropLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DropLogController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        abort_unless($user instanceof User, 401);

        $query = DropLog::query()
            ->with(['student', 'subject', 'droppedBy', 'enrollment'])
            ->latest('dropped_at');
        $approvalQuery = AuditLog::query()
            ->where('action', 'enrollment.enrolled')
            ->where('entity_type', 'enrollment')
            ->with(['user', 'enrollment.student', 'enrollment.subject'])
            ->latest('created_at');

        if ($user->role === 'student') {
            $query->where('student_id', $user->id);
            $approvalQuery->whereHas('enrollment', fn ($enrollmentQuery) => $enrollmentQuery->where('student_id', $user->id));
        } elseif ($user->role !== 'teacher') {
            abort(403);
        }

        $dropLogs = $query->paginate(10);
        $approvals = $approvalQuery->paginate(10, ['*'], 'approvals_page');

        return view('drop_logs.index', compact('approvals', 'dropLogs'));
    }
}
