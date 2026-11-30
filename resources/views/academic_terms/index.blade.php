
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/ez-enroll-ui.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Academic Terms</title>
</head>
<body>
    <main>
        <h1>Academic Terms</h1>
        <p><a class="btn btn-secondary btn-back" href="{{ route('dashboard') }}">Back to Dashboard</a></p>
        <p><a class="btn btn-secondary btn-back" href="{{ route('subjects.index') }}">Back to Subjects</a></p>
        <p><a class="btn btn-primary btn-add" href="{{ route('academic-terms.create') }}">Add Academic Term</a></p>

        @if (session('success'))
            <p role="status">{{ session('success') }}</p>
        @endif
        @if (session('error'))
            <p role="alert">{{ session('error') }}</p>
        @endif

        @if ($academicTerms->isEmpty())
            <p>No academic terms have been created.</p>
        @else
            <table border="1" cellpadding="8">
                <thead>
                    <tr>
                        <th>Academic Year</th>
                        <th>Semester</th>
                        <th>Enrollment Dates</th>
                        <th>Status</th>
                        <th>Assigned Subjects</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($academicTerms as $term)
                        <tr>
                            <td>{{ $term->academic_year }}</td>
                            <td>{{ $term->semester }}</td>
                            <td>{{ $term->start_date->format('M d, Y') }} – {{ $term->end_date->format('M d, Y') }}</td>
                            <td>
                                @if ($term->isEnrollmentOpen())
                                    Open for enrollment
                                @else
                                    {{ $term->enrollmentAvailabilityMessage() }}
                                @endif
                            </td>
                            <td>{{ $term->subjects_count }}</td>
                            <td>
                                <a class="btn btn-secondary btn-sm" href="{{ route('academic-terms.edit', $term) }}">Edit</a>
                                <form action="{{ route('academic-terms.destroy', $term) }}" method="POST" style="display:inline" onsubmit="return confirm('Delete this academic term?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            {{ $academicTerms->links() }}
        @endif
    </main>
</body>
</html>
