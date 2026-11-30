
<!DOCTYPE html>
<html>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/ez-enroll-ui.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Edit Subject</title>
</head>
<body>

    <h1>Edit Subject</h1>
    <a class="btn btn-secondary btn-back" href="{{ route('subjects.index') }}">Back to Subjects</a>
    <p><a class="btn btn-secondary" href="{{ route('academic-terms.index') }}">Manage Academic Terms</a></p>

    <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="subject_code">Subject Code:</label><br>
        <input id="subject_code" type="text" name="subject_code" value="{{ old('subject_code', $subject->subject_code) }}" required>
        @error('subject_code')
            <p style="color:red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label for="subject_name">Subject Name:</label><br>
        <input id="subject_name" type="text" name="subject_name" value="{{ old('subject_name', $subject->subject_name) }}" required>
        @error('subject_name')
            <p style="color:red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label for="description">Description:</label><br>
        <textarea id="description" name="description">{{ old('description', $subject->description) }}</textarea>
        @error('description')
            <p style="color:red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label for="units">Units:</label><br>
        <input id="units" type="number" name="units" min="1" max="255" value="{{ old('units', $subject->units) }}" required>
        @error('units')<p role="alert">{{ $message }}</p>@enderror
        <br><br>

        <label for="capacity">Capacity:</label><br>
        <input id="capacity" type="number" name="capacity" min="1" max="65535" value="{{ old('capacity', $subject->capacity) }}" required>
        @error('capacity')<p role="alert">{{ $message }}</p>@enderror
        <br><br>

        <label for="schedule_day">Schedule Day:</label><br>
        <input id="schedule_day" type="text" name="schedule_day" value="{{ old('schedule_day', $subject->schedule_day) }}" required>
        @error('schedule_day')<p role="alert">{{ $message }}</p>@enderror
        <br><br>

        <label for="start_time">Start Time:</label><br>
        <input id="start_time" type="time" name="start_time" value="{{ old('start_time', $subject->start_time ? substr($subject->start_time, 0, 5) : '') }}" required>
        @error('start_time')<p role="alert">{{ $message }}</p>@enderror
        <br><br>

        <label for="end_time">End Time:</label><br>
        <input id="end_time" type="time" name="end_time" value="{{ old('end_time', $subject->end_time ? substr($subject->end_time, 0, 5) : '') }}" required>
        @error('end_time')<p role="alert">{{ $message }}</p>@enderror
        <br><br>

        <label for="academic_term_id">Academic Term:</label><br>
        <select id="academic_term_id" name="academic_term_id" required>
            <option value="">Select a term</option>
            @foreach ($terms as $term)
                <option value="{{ $term->id }}" @selected(old('academic_term_id', $subject->academic_term_id) == $term->id)>
                    {{ $term->academic_year }} — {{ $term->semester }}
                    ({{ $term->start_date->format('M d, Y') }} to {{ $term->end_date->format('M d, Y') }})
                </option>
            @endforeach
        </select>
        @error('academic_term_id')<p role="alert">{{ $message }}</p>@enderror
        <br><br>

        <label>
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $subject->is_active))>
            Subject is active
        </label>
        @error('is_active')<p role="alert">{{ $message }}</p>@enderror
        <br><br>

        <button type="submit">Update Subject</button>
    </form>

</body>
</html>
