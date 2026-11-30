<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/ez-enroll-ui.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Reports</title>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                margin: 0;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th,
            td {
                border: 1px solid #000;
                padding: 4px;
            }
        }
    </style>
</head>
<body>
    <main>
        <h1>Reports</h1>

        <div class="no-print">
            <p><a class="btn btn-secondary btn-back" href="{{ route('dashboard') }}">Back to Dashboard</a></p>
            <button type="button" onclick="window.print()">Print Reports</button>
        </div>

        <form class="no-print" action="{{ route('reports.index') }}" method="GET">
            <p>The selected dates filter current enrollments by enrollment date and drops by drop date.</p>
            <div>
                <label for="from">From</label>
                <input id="from" name="from" type="date" value="{{ $filters['from'] ?? '' }}">
                @error('from')
                    <p role="alert">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="to">To</label>
                <input id="to" name="to" type="date" value="{{ $filters['to'] ?? '' }}">
                @error('to')
                    <p role="alert">{{ $message }}</p>
                @enderror
            </div>
            <button type="submit">Apply Date Filter</button>
            <a class="btn btn-secondary" href="{{ route('reports.index') }}">Clear Dates</a>
        </form>

        <section>
            <h2>Enrollment Per Subject</h2>
            <p>Students currently enrolled, filtered by when their enrollment began, compared with each subject's capacity.</p>

            @if ($subjects->isNotEmpty())
                <table border="1" cellpadding="8">
                    <thead>
                        <tr>
                            <th>Subject Code</th>
                            <th>Subject</th>
                            <th>Currently Enrolled</th>
                            <th>Capacity</th>
                            <th>Seats Remaining</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($subjects as $subject)
                            <tr>
                                <td>{{ $subject->subject_code }}</td>
                                <td>{{ $subject->subject_name }}</td>
                                <td>{{ $subject->enrolled_count }}</td>
                                <td>{{ $subject->capacity }}</td>
                                <td>{{ $subject->capacity - $subject->enrolled_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>You do not have subjects to report.</p>
            @endif
        </section>

        <section>
            <h2>Drops by Date Range</h2>
            @if ($drops->isNotEmpty())
                <table border="1" cellpadding="8">
                    <thead>
                        <tr>
                            <th>Dropped At</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Subject</th>
                            <th>Dropped By</th>
                            <th>Actor Role</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($drops as $drop)
                            <tr>
                                <td>{{ $drop->dropped_at->toDayDateTimeString() }}</td>
                                <td>{{ $drop->student?->name ?? 'Deleted user' }}</td>
                                <td>{{ $drop->student?->course ?? 'Not specified' }}</td>
                                <td>{{ $drop->subject->subject_code }} — {{ $drop->subject->subject_name }}</td>
                                <td>{{ $drop->droppedBy?->name ?? 'Deleted user' }}</td>
                                <td>{{ ucfirst($drop->dropped_by_role) }}</td>
                                <td>{{ $drop->reason ?? 'No reason recorded' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No drops were found for the selected date range.</p>
            @endif
        </section>
    </main>
</body>
</html>
