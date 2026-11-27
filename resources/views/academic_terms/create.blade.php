
<!DOCTYPE html>
<html>
<head>
    <title>Add Academic Term</title>
</head>
<body>

    <h1>Add Academic Term</h1>

    <a href="{{ route('academic-terms.index') }}">Back to Academic Terms</a>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('academic-terms.store') }}" method="POST">
        @csrf

        <label>Academic Year:</label><br>
        <input type="text" name="academic_year" value="{{ old('academic_year') }}" placeholder="e.g. 2026-2027" required>
        <br><br>

        <label>Semester:</label><br>
        <select name="semester" required>
            <option value="">Select Semester</option>
            <option value="1st Semester">1st Semester</option>
            <option value="2nd Semester">2nd Semester</option>
            <option value="Summer">Summer</option>
        </select>
        <br><br>

        <label>Start Date:</label><br>
        <input type="date" name="start_date" value="{{ old('start_date') }}" required>
        <br><br>

        <label>End Date:</label><br>
        <input type="date" name="end_date" value="{{ old('end_date') }}" required>
        <br><br>

        <label>
            <input type="checkbox" name="is_active" value="1" {{ old('is_active') ? 'checked' : '' }}>
            Set as Active Academic Term
        </label>
        <br><br>

        <button type="submit">Save Academic Term</button>
    </form>

</body>
</html>
