
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/ez-enroll-ui.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Edit Academic Term</title>
</head>
<body>
    <main>
        <h1>Edit Academic Term</h1>
        <p><a class="btn btn-secondary btn-back" href="{{ route('academic-terms.index') }}">Back to Academic Terms</a></p>
        @if ($errors->any())
            <div role="alert">
                <strong>Please correct the following:</strong>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('academic-terms.update', $academicTerm) }}" method="POST">
            @csrf
            @method('PUT')
            <div>
                <label for="academic_year">Academic Year</label>
                <input id="academic_year" name="academic_year" type="text" maxlength="20" value="{{ old('academic_year', $academicTerm->academic_year) }}" required>
            </div>
            <div>
                <label for="semester">Semester</label>
                <input id="semester" name="semester" type="text" maxlength="50" value="{{ old('semester', $academicTerm->semester) }}" required>
            </div>
            <div>
                <label for="start_date">Enrollment Opens</label>
                <input id="start_date" name="start_date" type="date" value="{{ old('start_date', $academicTerm->start_date->toDateString()) }}" required>
            </div>
            <div>
                <label for="end_date">Enrollment Closes</label>
                <input id="end_date" name="end_date" type="date" value="{{ old('end_date', $academicTerm->end_date->toDateString()) }}" required>
            </div>
            <div>
                <label><input name="is_active" type="checkbox" value="1" @checked(old('is_active', $academicTerm->is_active))> Active term</label>
            </div>
            <button type="submit">Save Changes</button>
        </form>
    </main>
</body>
</html>
