<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/ez-enroll-ui.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Log</title>
</head>
<body>
    <main>
        <h1>Log</h1>
        <p><a class="btn btn-secondary btn-back" href="{{ route('dashboard') }}">Back to Dashboard</a></p>

        @if (auth()->user()->role === 'teacher')
            <p><a class="btn btn-secondary btn-back" href="{{ route('subjects.index') }}">My subjects</a></p>
        @endif

        <h2>Enrollment Approvals</h2>
        @if ($approvals->count() > 0)
            <table border="1" cellpadding="10">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Subject</th>
                        <th>Approved By</th>
                        <th>Approved At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($approvals as $approval)
                        <tr>
                            <td>{{ $approval->enrollment?->student?->name ?? 'Unknown student' }}</td>
                            <td>{{ $approval->enrollment?->student?->course ?? 'Not specified' }}</td>
                            <td>
                                {{ $approval->enrollment?->subject?->subject_code ?? 'Unknown subject' }}
                                — {{ $approval->enrollment?->subject?->subject_name ?? '' }}
                            </td>
                            <td>{{ $approval->user?->name ?? 'Deleted user' }}</td>
                            <td>{{ $approval->created_at?->toDayDateTimeString() ?? 'Not recorded' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $approvals->links() }}
        @else
            <p>No approved enrollment requests have been recorded.</p>
        @endif

        <h2>Drop History</h2>
        @if ($dropLogs->count() > 0)
            <table border="1" cellpadding="10">
                <thead>
                    <tr>
                        <th>Enrolled Student</th>
                        <th>Course</th>
                        <th>Subject</th>
                        <th>Enrolled At</th>
                        <th>Dropped By</th>
                        <th>Actor Role</th>
                        <th>Dropped At</th>
                        <th>Reason</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dropLogs as $dropLog)
                        <tr>
                            <td>{{ $dropLog->student->name }}</td>
                            <td>{{ $dropLog->student->course ?? 'Not specified' }}</td>
                            <td>{{ $dropLog->subject->subject_code }} — {{ $dropLog->subject->subject_name }}</td>
                            <td>{{ $dropLog->enrollment->enrolled_at?->toDayDateTimeString() ?? 'Not recorded' }}</td>
                            <td>{{ $dropLog->droppedBy?->name ?? 'Deleted user' }}</td>
                            <td>{{ ucfirst($dropLog->dropped_by_role) }}</td>
                            <td>{{ $dropLog->dropped_at->toDayDateTimeString() }}</td>
                            <td>{{ $dropLog->reason ?? 'No reason recorded' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $dropLogs->links() }}
        @else
            <p>No dropped subjects have been recorded.</p>
        @endif
    </main>
</body>
</html>
