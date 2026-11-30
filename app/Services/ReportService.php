<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Models\DropLog;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class ReportService
{
    /**
     * @return Collection<int, Subject>
     */
    public function enrollmentPerSubject(User $teacher, ?string $from, ?string $to): Collection
    {
        return Subject::query()
            ->where('teacher_id', $teacher->id)
            ->withCount([
                'enrollments as enrolled_count' => static function (Builder $query) use ($from, $to): Builder {
                    $query->where('status', EnrollmentStatus::Enrolled->value);

                    if ($from !== null) {
                        $query->whereDate('enrolled_at', '>=', $from);
                    }

                    if ($to !== null) {
                        $query->whereDate('enrolled_at', '<=', $to);
                    }

                    return $query;
                },
            ])
            ->orderBy('subject_code')
            ->get();
    }

    /**
     * @return Collection<int, DropLog>
     */
    public function dropsByDateRange(User $teacher, ?string $from, ?string $to): Collection
    {
        $query = DropLog::query()
            ->with(['student', 'subject', 'droppedBy'])
            ->whereHas('subject', fn (Builder $subjectQuery): Builder => $subjectQuery
                ->where('teacher_id', $teacher->id));

        if ($from !== null) {
            $query->whereDate('dropped_at', '>=', $from);
        }

        if ($to !== null) {
            $query->whereDate('dropped_at', '<=', $to);
        }

        return $query->orderByDesc('dropped_at')->get();
    }
}
