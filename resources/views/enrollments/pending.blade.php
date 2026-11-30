<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/ez-enroll-ui.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Pending enrollment requests</title>
</head>
<body>
    <main>
        <h1>Pending enrollment requests</h1>

        @if (session('success'))
            <p>{{ session('success') }}</p>
        @endif

        @if (session('error'))
            <p>{{ session('error') }}</p>
        @endif

        <p><a class="btn btn-secondary btn-back" href="{{ route('dashboard') }}">Back to Dashboard</a></p>
        <p><a class="btn btn-secondary btn-back" href="{{ route('subjects.index') }}">Back to Subjects</a></p>

        @forelse ($enrollments as $enrollment)
            <section>
                <h2>{{ $enrollment->subject->subject_code }} — {{ $enrollment->subject->subject_name }}</h2>
                <p>Student: {{ $enrollment->student->name }} ({{ $enrollment->student->email }})</p>
                <p>Requested: {{ $enrollment->requested_at->toDayDateTimeString() }}</p>

                <form action="{{ route('teacher.enrollments.decide', $enrollment) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <button type="submit" name="decision" value="enrolled">Approve</button>
                    <button type="submit" name="decision" value="rejected">Reject</button>
                </form>
            </section>
        @empty
            <p>There are no pending requests for your subjects.</p>
        @endforelse

        {{ $enrollments->links() }}
    </main>
</body>
</html>
