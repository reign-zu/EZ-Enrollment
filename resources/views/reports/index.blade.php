<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Reports</title>

    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                margin: 0;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            th,
            td {
                border: 1px solid #000;
                padding: 4px;
            }
        }
    </style>
    <style>
@media screen {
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

    /* Toolbar: Back to Dashboard + Print Reports */
    main > div.no-print {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: .6rem;
        margin-bottom: .5rem;
    }
    main > div.no-print p { margin: 0; }
    main > div.no-print p a {
        display: inline-block;
        padding: .5rem 1rem;
        font-size: .875rem;
        font-weight: 600;
        color: var(--g-700);
        background: var(--g-50);
        border: 1px solid var(--g-200);
        border-radius: 999px;
        text-decoration: none;
        transition: background .15s, color .15s, border-color .15s;
    }
    main > div.no-print p a:hover {
        background: var(--g-100);
        border-color: var(--g-500);
    }
    button[type="button"] {
        padding: .5rem 1.1rem;
        font: inherit;
        font-size: .875rem;
        font-weight: 600;
        color: #fff;
        background: var(--g-600);
        border: 0;
        border-radius: 999px;
        cursor: pointer;
        box-shadow: 0 3px 10px rgba(22, 163, 74, .28);
        transition: background .15s, transform .05s;
    }
    button[type="button"]:hover  { background: var(--g-700); }
    button[type="button"]:active { transform: translateY(1px); }

    /* Sections */
    main section {
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid var(--line);
    }
    main section h2 {
        margin: 0 0 .35rem;
        padding-left: .75rem;
        border-left: 4px solid var(--g-500);
        font-size: 1.15rem;
        font-weight: 600;
        color: var(--g-700);
    }

    /* Description line under each heading */
    main section > p:first-of-type {
        margin: 0 0 1rem .95rem;
        font-size: .875rem;
        color: var(--muted);
    }

    /* Empty states */
    main section > p:nth-of-type(2) {
        margin: 0;
        padding: 1.5rem 1rem;
        text-align: center;
        font-size: .9rem;
        color: var(--muted);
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
        font-size: .875rem;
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
    /* Seats Remaining column in the first table */
    main section:first-of-type td:last-child {
        font-weight: 700;
        color: var(--g-700);
    }

    /* Date filter form */
    form.no-print {
        display: flex;
        flex-wrap: wrap;
        align-items: flex-end;
        gap: .9rem;
        margin: 0 0 1.25rem;
        padding: 1rem 1.1rem;
        background: var(--g-50);
        border: 1px solid var(--g-200);
        border-radius: 12px;
    }
    form.no-print > div {
        display: flex;
        flex-direction: column;
        gap: .3rem;
    }
    label {
        font-size: .8rem;
        font-weight: 600;
        color: var(--g-900);
    }
    input[type="date"] {
        padding: .6rem .8rem;
        font: inherit;
        font-size: .9rem;
        color: var(--ink);
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 10px;
        transition: border-color .15s, box-shadow .15s;
    }
    input[type="date"]:focus {
        outline: none;
        border-color: var(--g-500);
        box-shadow: 0 0 0 4px rgba(34, 197, 94, .22);
    }
    form.no-print p[role="alert"] {
        margin: 0;
        font-size: .8rem;
        font-weight: 500;
        color: #b91c1c;
    }
    button[type="submit"] {
        padding: .65rem 1.2rem;
        font: inherit;
        font-size: .9rem;
        font-weight: 600;
        color: #fff;
        background: var(--g-600);
        border: 0;
        border-radius: 10px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(22, 163, 74, .3);
        transition: background .15s, transform .05s;
    }
    button[type="submit"]:hover  { background: var(--g-700); }
    button[type="submit"]:active { transform: translateY(1px); }
    form.no-print > a {
        align-self: center;
        padding: .4rem .2rem;
        font-size: .875rem;
        font-weight: 600;
        color: var(--g-700);
        text-decoration: none;
        border-bottom: 1px solid transparent;
    }
    form.no-print > a:hover { color: var(--g-600); border-bottom-color: currentColor; }

    /* Narrow screens: scroll wide tables sideways */
    @media (max-width: 900px) {
        body { padding: 1rem; }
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
        main h1, label { color: #bbf7d0; }
        main section h2,
        main > div.no-print p a,
        form.no-print > a,
        main section:first-of-type td:last-child { color: #4ade80; }
        input[type="date"] { background: #0b1a12; color-scheme: dark; }
        form.no-print p[role="alert"] { color: #fca5a5; }
    }
}
</style>

</head>
<body>
    <main>
        <h1>Reports</h1>

        <div class="no-print">
            <p><a href="{{ route('dashboard') }}">Back to Dashboard</a></p>
            <button type="button" onclick="window.print()">Print Reports</button>
        </div>

        <section>
            <h2>Enrollment Per Subject</h2>
            <p>Current enrolled students compared with each subject's capacity.</p>

            @if ($subjects->isNotEmpty())
                <table border="1" cellpadding="8">
                    <thead>
                        <tr>
                            <th>Subject Code</th>
                            <th>Subject</th>
                            <th>Currently Enrolled</th>
                            <th>Capacity</th>
                            <th>Seats Remaining</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($subjects as $subject)
                            <tr>
                                <td>{{ $subject->subject_code }}</td>
                                <td>{{ $subject->subject_name }}</td>
                                <td>{{ $subject->enrolled_count }}</td>
                                <td>{{ $subject->capacity }}</td>
                                <td>{{ $subject->capacity - $subject->enrolled_count }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>You do not have subjects to report.</p>
            @endif
        </section>

        <section>
            <h2>Drops by Date Range</h2>
            <p>Leave either date blank to include all available history in that direction.</p>

            <form class="no-print" action="{{ route('reports.index') }}" method="GET">
                <div>
                    <label for="from">From</label>
                    <input id="from" name="from" type="date" value="{{ $filters['from'] ?? '' }}">
                    @error('from')
                        <p role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="to">To</label>
                    <input id="to" name="to" type="date" value="{{ $filters['to'] ?? '' }}">
                    @error('to')
                        <p role="alert">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit">Apply Date Filter</button>
                <a href="{{ route('reports.index') }}">Clear Dates</a>
            </form>

            @if ($drops->isNotEmpty())
                <table border="1" cellpadding="8">
                    <thead>
                        <tr>
                            <th>Dropped At</th>
                            <th>Student</th>
                            <th>Course</th>
                            <th>Subject</th>
                            <th>Dropped By</th>
                            <th>Actor Role</th>
                            <th>Reason</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($drops as $drop)
                            <tr>
                                <td>{{ $drop->dropped_at->toDayDateTimeString() }}</td>
                                <td>{{ $drop->student?->name ?? 'Deleted user' }}</td>
                                <td>{{ $drop->student?->course ?? 'Not specified' }}</td>
                                <td>{{ $drop->subject->subject_code }} — {{ $drop->subject->subject_name }}</td>
                                <td>{{ $drop->droppedBy?->name ?? 'Deleted user' }}</td>
                                <td>{{ ucfirst($drop->dropped_by_role) }}</td>
                                <td>{{ $drop->reason ?? 'No reason recorded' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p>No drops were found for the selected date range.</p>
            @endif
        </section>
    </main>
</body>
</html>
