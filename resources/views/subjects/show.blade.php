
<!DOCTYPE html>
<html>
<head>
<<<<<<< HEAD
    <title>Subject Details</title>
=======
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Subject Details</title>
>>>>>>> main
</head>
<body>

    <h1>Subject Details</h1>

    <p><strong>Subject Code:</strong> {{ $subject->subject_code }}</p>

    <p><strong>Subject Name:</strong> {{ $subject->subject_name }}</p>

    <p><strong>Description:</strong> {{ $subject->description }}</p>

    <a href="{{ route('subjects.index') }}">Back to Subjects</a>

</body>
</html>
