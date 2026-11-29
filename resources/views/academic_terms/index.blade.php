
<!DOCTYPE html>
<html>
<head>
    <title>Academic Terms</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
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

    html {
        min-height: 100%;
        background:
            radial-gradient(circle at 10% 0%, var(--g-200) 0, transparent 35%),
            radial-gradient(circle at 95% 100%, var(--g-100) 0, transparent 40%),
            var(--bg);
        background-attachment: fixed;
    }

    /* The body is the card */
    body {
        max-width: 64rem;
        margin: 2rem auto;
        padding: 2rem;
        font-family: "Instrument Sans", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
        color: var(--ink);
        background: var(--card);
        border: 1px solid var(--line);
        border-top: 5px solid var(--g-600);
        border-radius: 16px;
        box-shadow: 0 12px 36px rgba(22, 101, 52, .12);
        -webkit-font-smoothing: antialiased;
    }

    body > h1 {
        margin: 0 0 1.25rem;
        font-size: 1.85rem;
        font-weight: 700;
        letter-spacing: -.02em;
        color: var(--g-900);
    }

    /* Add Academic Term button */
    body > a {
        display: inline-block;
        margin-bottom: 1.25rem;
        padding: .6rem 1.2rem;
        font-size: .9rem;
        font-weight: 600;
        color: #fff;
        background: var(--g-600);
        border-radius: 10px;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(22, 163, 74, .3);
        transition: background .15s, transform .05s;
    }
    body > a:hover  { background: var(--g-700); }
    body > a:active { transform: translateY(1px); }

    /* Success message (inline style color, so !important is needed) */
    body > p[style] {
        margin: 0 0 1.25rem;
        padding: .75rem 1rem;
        font-size: .9rem;
        font-weight: 500;
        color: var(--g-900) !important;
        background: var(--g-100);
        border: 1px solid var(--g-200);
        border-left: 4px solid var(--g-600);
        border-radius: 10px;
    }

    /* Empty state */
    body > p:not([style]) {
        margin: 0;
        padding: 1.75rem 1rem;
        text-align: center;
        font-size: .9rem;
        color: var(--muted);
        background: var(--g-50);
        border: 1px dashed var(--g-200);
        border-radius: 12px;
    }

    /* Table */
    table {
        width: 100%;
        border: 1px solid var(--line);
        border-collapse: separate;
        border-spacing: 0;
        border-radius: 12px;
        overflow: hidden;
        font-size: .9rem;
    }
    th {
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
    td {
        padding: .85rem 1rem;
        vertical-align: middle;
        border: 0;
        border-top: 1px solid var(--line);
    }
    tbody tr:nth-child(even) td { background: var(--g-50); }
    tbody tr:hover td { background: var(--g-100); }
    tbody td:first-child { font-weight: 700; color: var(--g-700); white-space: nowrap; }
    tbody td:nth-child(3), tbody td:nth-child(4) { white-space: nowrap; }

    /* Actions: font-size 0 hides the "|" separators; each piece sets its own size */
    td:last-child {
        font-size: 0;
        white-space: nowrap;
    }
    td:last-child a {
        display: inline-block;
        margin-right: .4rem;
        padding: .3rem .8rem;
        font-size: .8rem;
        font-weight: 600;
        color: var(--g-700);
        background: var(--g-50);
        border: 1px solid var(--g-200);
        border-radius: 999px;
        text-decoration: none;
        transition: background .15s, color .15s, border-color .15s;
    }
    td:last-child a:hover {
        background: var(--g-600);
        border-color: var(--g-600);
        color: #fff;
    }
    td:last-child form {
        display: inline-block !important;      /* overrides the inline style="display: inline;" */
        margin: 0;
    }
    td:last-child button {
        padding: .3rem .85rem;
        font: inherit;
        font-size: .8rem;
        font-weight: 600;
        color: #b91c1c;
        background: #fff;
        border: 1px solid #fecaca;
        border-radius: 999px;
        cursor: pointer;
        transition: background .15s, color .15s, border-color .15s, transform .05s;
    }
    td:last-child button:hover {
        color: #fff;
        background: #dc2626;
        border-color: #dc2626;
    }
    td:last-child button:active { transform: translateY(1px); }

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
    nav[role="navigation"] a:hover { background: var(--g-100); }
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

    /* Narrow screens: scroll the table sideways */
    @media (max-width: 800px) {
        body { margin: 1rem; padding: 1.25rem; }
        table { display: block; overflow-x: auto; }
        td { white-space: nowrap; }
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
        body > h1 { color: #bbf7d0; }
        body > p[style] { color: #bbf7d0 !important; }
        tbody td:first-child, td:last-child a, nav[role="navigation"] a { color: #4ade80; }
        td:last-child a:hover { color: #fff; }
        td:last-child button { color: #fca5a5; background: #1a0d0f; border-color: #5b2024; }
        td:last-child button:hover { color: #fff; background: #dc2626; }
    }
</style>

</head>
<body>

    <h1>Academic Terms</h1>

    <a href="{{ route('academic-terms.create') }}">Add Academic Term</a>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if ($academicTerms->count() > 0)
        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>Academic Year</th>
                    <th>Semester</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($academicTerms as $academicTerm)
                    <tr>
                        <td>{{ $academicTerm->academic_year }}</td>
                        <td>{{ $academicTerm->semester }}</td>
                        <td>{{ $academicTerm->start_date->format('Y-m-d') }}</td>
                        <td>{{ $academicTerm->end_date->format('Y-m-d') }}</td>
                        <td>{{ $academicTerm->is_active ? 'Yes' : 'No' }}</td>
                        <td>
                            <a href="{{ route('academic-terms.show', $academicTerm->id) }}">View</a>
                            |
                            <a href="{{ route('academic-terms.edit', $academicTerm->id) }}">Edit</a>
                            |
                            <form action="{{ route('academic-terms.destroy', $academicTerm->id) }}"
                                  method="POST"
                                  style="display: inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this academic term?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $academicTerms->links() }}
    @else
        <p>No academic terms found.</p>
    @endif

</body>
</html>
