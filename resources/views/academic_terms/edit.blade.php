
<!DOCTYPE html>
<html>
<head>
    <title>Edit Academic Term</title>
</head>
<body>

    <h1>Edit Academic Term</h1>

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

    <form action="{{ route('academic-terms.update', $academicTerm->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Academic Year:</label><br>
        <input type="text" name="academic_year"
               value="{{ old('academic_year', $academicTerm->academic_year) }}" required>
        <br><br>

        <label>Semester:</label><br>
        <select name="semester" required>
            <option value="1st Semester" {{ old('semester', $academicTerm->semester) == '1st Semester' ? 'selected' : '' }}>1st Semester</option>
            <option value="2nd Semester" {{ old('semester', $academicTerm->semester) == '2nd Semester' ? 'selected' : '' }}>2nd Semester</option>
            <option value="Summer" {{ old('semester', $academicTerm->semester) == 'Summer' ? 'selected' : '' }}>Summer</option>
        </select>
        <br><br>

        <label>Start Date:</label><br>
        <input type="date" name="start_date"
               value="{{ old('start_date', $academicTerm->start_date->format('Y-m-d')) }}" required>
        <br><br>

        <label>End Date:</label><br>
        <input type="date" name="end_date"
               value="{{ old('end_date', $academicTerm->end_date->format('Y-m-d')) }}" required>
        <br><br>

        <label>
            <input type="checkbox" name="is_active" value="1"
                {{ old('is_active', $academicTerm->is_active) ? 'checked' : '' }}>
            Set as Active Academic Term
        </label>
        <br><br>

        <button type="submit">Update Academic Term</button>
    </form>

</body>
</html>
