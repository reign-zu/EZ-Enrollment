
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/ez-enroll-ui.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Subject Details</title>
</head>
<body>

    <h1>Subject Details</h1>

    <p><strong>Subject Code:</strong> {{ $subject->subject_code }}</p>

    <p><strong>Subject Name:</strong> {{ $subject->subject_name }}</p>

    <p><strong>Description:</strong> {{ $subject->description }}</p>

    <a class="btn btn-secondary btn-back" href="{{ route('subjects.index') }}">Back to Subjects</a>

</body>
</html>
