<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Log</title>

    <style>
    :root {
        --g-50:  #f0fdf4;
        --g-100: #dcfce7;
        --g-200: #bbf7d0;
        --g-500: #22c55e;
        --g-600: #16a34a;
        --g-700: #15803d;
        --g-900: #14532d;
        --ink:   #17321f;
        --muted: #5b7a66;
        --line:  #d7eadc;
        --card:  #ffffff;
        --bg:    #f4faf6;
    }

    * { box-sizing: border-box; }

    body {
        margin: 0;
        min-height: 100vh;
        display: flex;
        align-items: flex-start;
        justify-content: center;
        padding: 2rem 1.5rem;
        font-family: "Instrument Sans", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
        color: var(--ink);
        background:
            radial-gradient(circle at 10% 0%, var(--g-200) 0, transparent 35%),
            radial-gradient(circle at 95% 100%, var(--g-100) 0, transparent 40%),
            var(--bg);
        background-attachment: fixed;
        -webkit-font-smoothing: antialiased;
    }

    main {
        width: 100%;
        max-width: 80rem;
        background: var(--card);
        border: 1px solid var(--line);
        border-top: 5px solid var(--g-600);
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 12px 36px rgba(22, 101, 52, .12);
    }

    main h1 {
        margin: 0 0 1rem;
        font-size: 1.85rem;
        font-weight: 700;
        letter-spacing: -.02em;
        color: var(--g-900);
    }

    main h2 {
        margin: 2.25rem 0 1rem;
        padding-left: .75rem;
        border-left: 4px solid var(--g-500);
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--g-700);
    }

    /* Link rows (Back to Dashboard / My subjects) become pills */
    main > p:has(> a) {
        display: inline-block;
        margin: 0 .5rem .5rem 0;
    }
    main > p:has(> a) a {
        display: inline-block;
        padding: .45rem 1rem;
        font-size: .875rem;
        font-weight: 600;
        color: var(--g-700);
        background: var(--g-50);
        border: 1px solid var(--g-200);
        border-radius: 999px;
        text-decoration: none;
        transition: background .15s, color .15s, border-color .15s;
    }
    main > p:has(> a) a:hover {
        background: var(--g-600);
        border-color: var(--g-600);
        color: #fff;
    }

    /* Empty states */
    main > p:not(:has(a)) {
        margin: 0;
        padding: 1.5rem 1rem;
        text-align: center;
        color: var(--muted);
        font-size: .9rem;
        background: var(--g-50);
        border: 1px dashed var(--g-200);
        border-radius: 12px;
    }

    /* Tables */
    main table {
        width: 100%;
        border: 1px solid var(--line);
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 12px;
        overflow: hidden;
        font-size: .85rem;
    }
    main th {
        padding: .8rem 1rem;
        text-align: left;
        font-size: .75rem;
        font-weight: 600;
        letter-spacing: .04em;
        text-transform: uppercase;
        white-space: nowrap;
        color: #fff;
        background: var(--g-600);
        border: 0;
    }
    main td {
        padding: .8rem 1rem;
        vertical-align: top;
        border: 0;
        border-top: 1px solid var(--line);
    }
    main tbody tr:nth-child(even) td { background: var(--g-50); }
    main tbody tr:hover td { background: var(--g-100); }

    /* Pagination (Laravel's default view relies on Tailwind, which isn't loaded here) */
    nav[role="navigation"] {
        margin: 1.25rem 0 0;
        font-size: .85rem;
        color: var(--muted);
    }
    nav[role="navigation"] svg {
        width: 1.1rem;
        height: 1.1rem;
        display: block;
    }
    nav[role="navigation"] > div:first-child {
        display: flex;
        justify-content: space-between;
        gap: .5rem;
    }
    nav[role="navigation"] > div:last-child {
        display: none;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }
    nav[role="navigation"] p { margin: 0; }
    nav[role="navigation"] span { display: inline-flex; }
    nav[role="navigation"] a,
    nav[role="navigation"] span[aria-current="page"] > span,
    nav[role="navigation"] span[aria-disabled="true"] > span,
    nav[role="navigation"] > div:first-child > span {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 2.1rem;
        height: 2.1rem;
        padding: 0 .7rem;
        margin: 0 .1rem;
        border: 1px solid var(--line);
        border-radius: 8px;
        color: var(--g-700);
        background: var(--card);
        font-weight: 600;
        text-decoration: none;
        transition: background .15s, color .15s;
    }
    nav[role="navigation"] a:hover {
        background: var(--g-100);
    }
    nav[role="navigation"] span[aria-current="page"] > span {
        background: var(--g-600);
        border-color: var(--g-600);
        color: #fff;
    }
    nav[role="navigation"] span[aria-disabled="true"] > span,
    nav[role="navigation"] > div:first-child > span {
        color: var(--muted);
        opacity: .55;
    }
    @media (min-width: 640px) {
        nav[role="navigation"] > div:first-child { display: none; }
        nav[role="navigation"] > div:last-child  { display: flex; }
    }

    /* Mobile: scroll wide tables sideways */
    @media (max-width: 900px) {
        main { padding: 1.25rem; }
        main table { display: block; overflow-x: auto; }
        main td { white-space: nowrap; }
    }

    @media (prefers-color-scheme: dark) {
        :root {
            --card: #11231a;
            --bg:   #08130d;
            --ink:  #e3f3e8;
            --muted:#8fb09b;
            --line: #1f3a2a;
            --g-50: #0d1c14;
            --g-100:#183222;
            --g-200:#1f4630;
        }
        main h1 { color: #bbf7d0; }
        main h2, main > p:has(> a) a, nav[role="navigation"] a { color: #4ade80; }
        main > p:has(> a) a:hover { color: #fff; }
    }
</style>

</head>
<body>
    <main>
        <h1>Log</h1>
        <p><a href="{{ route('dashboard') }}">Back to Dashboard</a></p>

        @if (auth()->user()->role === 'teacher')
            <p><a href="{{ route('subjects.index') }}">My subjects</a></p>
        @endif

        <h2>Enrollment Approvals</h2>
        @if ($approvals->count() > 0)
            <table border="1" cellpadding="10">
                <thead>
                    <tr>
                        <th>Student</th>
                        <th>Course</th>
                        <th>Subject</th>
                        <th>Approved By</th>
                        <th>Approved At</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($approvals as $approval)
                        <tr>
                            <td>{{ $approval->enrollment?->student?->name ?? 'Unknown student' }}</td>
                            <td>{{ $approval->enrollment?->student?->course ?? 'Not specified' }}</td>
                            <td>
                                {{ $approval->enrollment?->subject?->subject_code ?? 'Unknown subject' }}
                                — {{ $approval->enrollment?->subject?->subject_name ?? '' }}
                            </td>
                            <td>{{ $approval->user?->name ?? 'Deleted user' }}</td>
                            <td>{{ $approval->created_at?->toDayDateTimeString() ?? 'Not recorded' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $approvals->links() }}
        @else
            <p>No approved enrollment requests have been recorded.</p>
        @endif

        <h2>Drop History</h2>
        @if ($dropLogs->count() > 0)
            <table border="1" cellpadding="10">
                <thead>
                    <tr>
                        <th>Enrolled Student</th>
                        <th>Course</th>
                        <th>Subject</th>
                        <th>Enrolled At</th>
                        <th>Dropped By</th>
                        <th>Actor Role</th>
                        <th>Dropped At</th>
                        <th>Reason</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($dropLogs as $dropLog)
                        <tr>
                            <td>{{ $dropLog->student->name }}</td>
                            <td>{{ $dropLog->student->course ?? 'Not specified' }}</td>
                            <td>{{ $dropLog->subject->subject_code }} — {{ $dropLog->subject->subject_name }}</td>
                            <td>{{ $dropLog->enrollment->enrolled_at?->toDayDateTimeString() ?? 'Not recorded' }}</td>
                            <td>{{ $dropLog->droppedBy?->name ?? 'Deleted user' }}</td>
                            <td>{{ ucfirst($dropLog->dropped_by_role) }}</td>
                            <td>{{ $dropLog->dropped_at->toDayDateTimeString() }}</td>
                            <td>{{ $dropLog->reason ?? 'No reason recorded' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $dropLogs->links() }}
        @else
            <p>No dropped subjects have been recorded.</p>
        @endif
    </main>
</body>
</html>
