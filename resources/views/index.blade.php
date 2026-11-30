
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/ez-enroll-ui.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Subject Management</title>
</head>
<body>
    <h1>Subject Management</h1>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    <a class="btn btn-primary btn-add" href="{{ route('subjects.create') }}">Add New Subject</a>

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
                            <a class="btn btn-secondary btn-sm" href="{{ route('subjects.show', $subject) }}">View</a>
                            <a class="btn btn-secondary btn-sm" href="{{ route('subjects.edit', $subject) }}">Edit</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $subjects->links() }}
    @else
        <p>No subjects found.</p>
    @endif
</body>
</html>
