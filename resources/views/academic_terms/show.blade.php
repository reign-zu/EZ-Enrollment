
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/ez-enroll-ui.css') }}">
    <title>View Academic Term</title>
</head>
<body>

    <h1>Academic Term Details</h1>

    <a class="btn btn-secondary btn-back" href="{{ route('academic-terms.index') }}">Back to Academic Terms</a>

    <hr>

    <p><strong>Academic Year:</strong> {{ $academicTerm->academic_year }}</p>

    <p><strong>Semester:</strong> {{ $academicTerm->semester }}</p>

    <p><strong>Start Date:</strong> {{ $academicTerm->start_date->format('Y-m-d') }}</p>

    <p><strong>End Date:</strong> {{ $academicTerm->end_date->format('Y-m-d') }}</p>

    <p><strong>Active:</strong> {{ $academicTerm->is_active ? 'Yes' : 'No' }}</p>

    <p><strong>Created At:</strong> {{ $academicTerm->created_at->format('Y-m-d H:i:s') }}</p>

    <p><strong>Updated At:</strong> {{ $academicTerm->updated_at->format('Y-m-d H:i:s') }}</p>

    <hr>

    <a class="btn btn-secondary" href="{{ route('academic-terms.edit', $academicTerm->id) }}">Edit Academic Term</a>

</body>
</html>
