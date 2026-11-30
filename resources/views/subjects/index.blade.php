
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

    <p><a class="btn btn-secondary btn-back" href="{{ route('dashboard') }}">Back to Dashboard</a></p>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if (session('error'))
        <p role="alert">{{ session('error') }}</p>
    @endif

    <form method="GET" action="{{ route('subjects.index') }}">
        <label for="search">Search subjects</label>
        <input id="search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="Code, name, or description">

        <label for="academic_term_id">Academic term</label>
        <select id="academic_term_id" name="academic_term_id">
            <option value="">All terms</option>
            @foreach ($terms as $term)
                <option value="{{ $term->id }}" @selected(($filters['academic_term_id'] ?? '') == $term->id)>
                    {{ $term->academic_year }} — {{ $term->semester }}
                </option>
            @endforeach
        </select>

        @if (auth()->user()->role === 'student')
            <label for="availability">Availability</label>
            <select id="availability" name="availability">
                <option value="">All availability</option>
                <option value="available" @selected(($filters['availability'] ?? '') === 'available')>Available now</option>
                <option value="not_available" @selected(($filters['availability'] ?? '') === 'not_available')>Not available yet</option>
            </select>
        @endif

        <button type="submit">Search / Filter</button>
        <a class="btn btn-secondary" href="{{ route('subjects.index') }}">Clear filters</a>
        @error('search')<p role="alert">{{ $message }}</p>@enderror
        @error('academic_term_id')<p role="alert">{{ $message }}</p>@enderror
        @error('availability')<p role="alert">{{ $message }}</p>@enderror
    </form>

    @if (auth()->user()->role === 'teacher')
        <a class="btn btn-primary btn-add" href="{{ route('subjects.create') }}">Add New Subject</a>
        <a class="btn btn-secondary" href="{{ route('academic-terms.index') }}">Manage Academic Terms</a>
    @endif

    @if (auth()->user()->role === 'teacher')
        @include('subjects.partials.table', [
            'subjects' => $subjects,
            'group' => 'teacher',
            'emptyMessage' => 'No subjects found.',
        ])
    @else
        <h2>Enrolled Subjects</h2>
        @include('subjects.partials.table', [
            'subjects' => $enrolledSubjects,
            'group' => 'enrolled',
            'emptyMessage' => 'You are not enrolled in any subjects.',
        ])

        <h2>Request Enrollment</h2>
        @include('subjects.partials.table', [
            'subjects' => $requestSubjects,
            'group' => 'request',
            'emptyMessage' => 'No other subjects are available.',
        ])
    @endif
</body>
</html>
