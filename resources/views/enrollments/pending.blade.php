<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Pending enrollment requests</title>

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
        --red-50:  #fef2f2;
        --red-200: #fecaca;
        --red-600: #dc2626;
        --red-700: #b91c1c;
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
        max-width: 48rem;
        background: var(--card);
        border: 1px solid var(--line);
        border-top: 5px solid var(--g-600);
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 12px 36px rgba(22, 101, 52, .12);
    }

    main h1 {
        margin: 0 0 1.25rem;
        font-size: 1.75rem;
        font-weight: 700;
        letter-spacing: -.02em;
        color: var(--g-900);
    }

    /* Success / error messages (plain paragraphs before the link pills) */
    main > p:not(:has(> a)) {
        margin: 0 0 1rem;
        padding: .75rem 1rem;
        font-size: .9rem;
        font-weight: 500;
        color: var(--g-900);
        background: var(--g-100);
        border: 1px solid var(--g-200);
        border-left: 4px solid var(--g-600);
        border-radius: 10px;
    }

    /* Back to Dashboard / Back to Subjects pills */
    main > p:has(> a) {
        display: inline-block;
        margin: 0 .5rem 1.25rem 0;
    }
    main > p:has(> a) a {
        display: inline-block;
        padding: .45rem 1rem;
        font-size: .85rem;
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

    /* Empty state (the paragraph that comes after the link pills) */
    main > p:has(> a) ~ p {
        display: block;
        margin: 0;
        padding: 1.75rem 1rem;
        text-align: center;
        font-size: .9rem;
        font-weight: 400;
        color: var(--muted);
        background: var(--g-50);
        border: 1px dashed var(--g-200);
        border-radius: 12px;
    }

    /* Request cards */
    main section {
        margin: 0 0 1rem;
        padding: 1.25rem 1.4rem;
        background: var(--g-50);
        border: 1px solid var(--g-200);
        border-left: 5px solid var(--g-500);
        border-radius: 12px;
        transition: box-shadow .15s, border-color .15s;
    }
    main section:hover {
        border-color: var(--g-500);
        box-shadow: 0 6px 18px rgba(22, 101, 52, .12);
    }
    main section h2 {
        margin: 0 0 .5rem;
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--g-700);
    }
    main section p {
        margin: 0 0 .25rem;
        font-size: .9rem;
        color: var(--muted);
    }

    /* Approve / Reject */
    main section form {
        display: flex;
        flex-wrap: wrap;
        gap: .6rem;
        margin-top: 1rem;
    }
    button[type="submit"] {
        padding: .6rem 1.4rem;
        font: inherit;
        font-size: .875rem;
        font-weight: 600;
        border-radius: 10px;
        cursor: pointer;
        transition: background .15s, color .15s, transform .05s, box-shadow .15s;
    }
    button[type="submit"]:active { transform: translateY(1px); }

    button[value="enrolled"] {
        color: #fff;
        background: var(--g-600);
        border: 1px solid var(--g-600);
        box-shadow: 0 4px 12px rgba(22, 163, 74, .3);
    }
    button[value="enrolled"]:hover { background: var(--g-700); border-color: var(--g-700); }

    button[value="rejected"] {
        color: var(--red-700);
        background: #fff;
        border: 1px solid var(--red-200);
    }
    button[value="rejected"]:hover {
        color: #fff;
        background: var(--red-600);
        border-color: var(--red-600);
    }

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

    @media (max-width: 480px) {
        body { padding: 1rem; }
        main { padding: 1.25rem; }
        main section form button { flex: 1; }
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
        main h1, main > p:not(:has(> a)) { color: #bbf7d0; }
        main > p:has(> a) ~ p { color: var(--muted); }
        main > p:has(> a) a, main section h2, nav[role="navigation"] a { color: #4ade80; }
        main > p:has(> a) a:hover { color: #fff; }
        button[value="rejected"] { background: #1a0d0f; color: #fca5a5; border-color: #5b2024; }
        button[value="rejected"]:hover { color: #fff; background: var(--red-600); }
    }
</style>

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

        <p><a href="{{ route('dashboard') }}">Back to Dashboard</a></p>
        <p><a href="{{ route('subjects.index') }}">Back to Subjects</a></p>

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
