
<!DOCTYPE html>
<html>
<head>
    <title>View Academic Term</title>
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
            radial-gradient(circle at 12% 0%, var(--g-200) 0, transparent 38%),
            radial-gradient(circle at 95% 100%, var(--g-100) 0, transparent 42%),
            var(--bg);
        background-attachment: fixed;
    }

    /* The body is the card */
    body {
        max-width: 36rem;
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
        margin: 0 0 1rem;
        font-size: 1.75rem;
        font-weight: 700;
        letter-spacing: -.02em;
        color: var(--g-900);
    }

    /* The <hr> dividers become plain spacing; the detail rows draw the lines */
    body > hr {
        height: 0;
        margin: .5rem 0;
        border: 0;
    }

    /* Back to Academic Terms pill (first link) */
    body > a:first-of-type {
        display: inline-block;
        padding: .4rem .95rem;
        font-size: .8rem;
        font-weight: 600;
        color: var(--g-700);
        background: var(--g-50);
        border: 1px solid var(--g-200);
        border-radius: 999px;
        text-decoration: none;
        transition: background .15s, color .15s, border-color .15s;
    }
    body > a:first-of-type:hover {
        background: var(--g-600);
        border-color: var(--g-600);
        color: #fff;
    }

    /* Detail rows: label on the left, value on the right */
    body > p {
        display: grid;
        grid-template-columns: 9.5rem 1fr;
        gap: .75rem;
        margin: 0;
        padding: .85rem 0;
        font-size: .95rem;
        line-height: 1.55;
        border-bottom: 1px solid var(--line);
        overflow-wrap: anywhere;
    }
    body > hr + p { border-top: 1px solid var(--line); }
    body > p strong {
        font-size: .75rem;
        font-weight: 600;
        letter-spacing: .04em;
        text-transform: uppercase;
        color: var(--g-700);
        padding-top: .15rem;
    }

    /* Edit Academic Term button (last link) */
    body > a:last-of-type {
        display: inline-block;
        margin-top: .75rem;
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
    body > a:last-of-type:hover  { background: var(--g-700); }
    body > a:last-of-type:active { transform: translateY(1px); }

    @media (max-width: 560px) {
        body { margin: 1rem; padding: 1.25rem; }
        body > p { grid-template-columns: 1fr; gap: .15rem; }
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
        body > p strong, body > a:first-of-type { color: #4ade80; }
        body > a:first-of-type:hover { color: #fff; }
    }
</style>

</head>
<body>

    <h1>Academic Term Details</h1>

    <a href="{{ route('academic-terms.index') }}">Back to Academic Terms</a>

    <hr>

    <p><strong>Academic Year:</strong> {{ $academicTerm->academic_year }}</p>

    <p><strong>Semester:</strong> {{ $academicTerm->semester }}</p>

    <p><strong>Start Date:</strong> {{ $academicTerm->start_date->format('Y-m-d') }}</p>

    <p><strong>End Date:</strong> {{ $academicTerm->end_date->format('Y-m-d') }}</p>

    <p><strong>Active:</strong> {{ $academicTerm->is_active ? 'Yes' : 'No' }}</p>

    <p><strong>Created At:</strong> {{ $academicTerm->created_at->format('Y-m-d H:i:s') }}</p>

    <p><strong>Updated At:</strong> {{ $academicTerm->updated_at->format('Y-m-d H:i:s') }}</p>

    <hr>

    <a href="{{ route('academic-terms.edit', $academicTerm->id) }}">Edit Academic Term</a>

</body>
</html>
