
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <title>Subject Management</title>
=======
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Subject Management</title>
>>>>>>> main
</head>
<body>
    <h1>Subject Management</h1>

<<<<<<< HEAD
=======
    <p><a href="{{ route('dashboard') }}">Back to Dashboard</a></p>

>>>>>>> main
    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

<<<<<<< HEAD
    <a href="{{ route('subjects.create') }}">Add New Subject</a>

    @if ($subjects->count() > 0)
        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>Subject Code</th>
                    <th>Subject Name</th>
                    <th>Description</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($subjects as $subject)
                    <tr>
                        <td>{{ $subject->subject_code }}</td>
                        <td>{{ $subject->subject_name }}</td>
                        <td>{{ $subject->description }}</td>
                        
<td>
    <a href="{{ route('subjects.show', $subject) }}">View</a>
    |
    <a href="{{ route('subjects.edit', $subject) }}">Edit</a>
    |
    <form action="{{ route('subjects.destroy', $subject) }}" method="POST" style="display: inline;">
        @csrf
        @method('DELETE')

        <button type="submit" onclick="return confirm('Are you sure you want to delete this subject?')">
            Delete
        </button>
    </form>
</td>

                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $subjects->links() }}
    @else
        <p>No subjects found.</p>
=======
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
>>>>>>> main
    @endif
</body>
</html>
