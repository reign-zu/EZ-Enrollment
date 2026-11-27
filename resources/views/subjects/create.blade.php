
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< HEAD
    <title>Add New Subject</title>
=======
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Add New Subject</title>
>>>>>>> main
</head>
<body>

    <h1>Add New Subject</h1>

    <a href="{{ route('subjects.index') }}">Back to Subjects</a>

    @if ($errors->any())
        <div style="color: red;">
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('subjects.store') }}" method="POST">
        @csrf

        <div>
            <label for="subject_code">Subject Code:</label>
            <input
                type="text"
                id="subject_code"
                name="subject_code"
                value="{{ old('subject_code') }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="subject_name">Subject Name:</label>
            <input
                type="text"
                id="subject_name"
                name="subject_name"
                value="{{ old('subject_name') }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="description">Description:</label>
            <textarea
                id="description"
                name="description"
                rows="4"
            >{{ old('description') }}</textarea>
        </div>

        <br>

        <button type="submit">Save Subject</button>

    </form>

</body>
</html>
