
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Subject Management</title>
</head>
<body>
    <h1>Subject Management</h1>

    <p><a href="{{ route('dashboard') }}">Back to Dashboard</a></p>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    @if (auth()->user()->role === 'teacher')
        <a href="{{ route('subjects.create') }}">Add New Subject</a>
    @endif

    @if (auth()->user()->role === 'teacher')
        @include('subjects.partials.table', [
            'subjects' => $subjects,
            'group' => 'teacher',
            'emptyMessage' => 'No subjects found.',
        ])
    @else
        <h2>Enrolled Subjects</h2>
        @include('subjects.partials.table', [
            'subjects' => $enrolledSubjects,
            'group' => 'enrolled',
            'emptyMessage' => 'You are not enrolled in any subjects.',
        ])

        <h2>Request Enrollment</h2>
        @include('subjects.partials.table', [
            'subjects' => $requestSubjects,
            'group' => 'request',
            'emptyMessage' => 'No other subjects are available.',
        ])
    @endif
</body>
</html>
