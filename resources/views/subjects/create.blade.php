
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/ez-enroll-ui.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Add New Subject</title>
</head>
<body>

    <h1>Add New Subject</h1>

    <a class="btn btn-secondary btn-back" href="{{ route('subjects.index') }}">Back to Subjects</a>
    <p><a class="btn btn-secondary" href="{{ route('academic-terms.index') }}">Manage Academic Terms</a></p>

    @if ($errors->any())
        <div style="color: red;" role="alert">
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
            <label for="units">Units:</label>
            <input id="units" name="units" type="number" min="1" max="255" value="{{ old('units', 3) }}" required>
        </div>

        <br>

        <div>
            <label for="capacity">Capacity:</label>
            <input id="capacity" name="capacity" type="number" min="1" max="65535" value="{{ old('capacity', 30) }}" required>
        </div>

        <br>

        <div>
            <label for="schedule_day">Schedule Day:</label>
            <input id="schedule_day" name="schedule_day" type="text" value="{{ old('schedule_day') }}" required>
        </div>

        <br>

        <div>
            <label for="start_time">Start Time:</label>
            <input id="start_time" name="start_time" type="time" value="{{ old('start_time') }}" required>
        </div>

        <br>

        <div>
            <label for="end_time">End Time:</label>
            <input id="end_time" name="end_time" type="time" value="{{ old('end_time') }}" required>
        </div>

        <br>

        <div>
            <label for="academic_term_id">Academic Term:</label>
            <select id="academic_term_id" name="academic_term_id" required>
                <option value="">Select a term</option>
                @foreach ($terms as $term)
                    <option value="{{ $term->id }}" @selected(old('academic_term_id') == $term->id)>
                        {{ $term->academic_year }} — {{ $term->semester }}
                        ({{ $term->start_date->format('M d, Y') }} to {{ $term->end_date->format('M d, Y') }})
                    </option>
                @endforeach
            </select>
            @if ($terms->isEmpty())
                <p>No academic terms exist yet. <a href="{{ route('academic-terms.create') }}">Create a term first.</a></p>
            @endif
        </div>

        <br>

        <div>
            <label>
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', true))>
                Subject is active
            </label>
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
