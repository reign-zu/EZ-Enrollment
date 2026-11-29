
<!DOCTYPE html>
<html>
<head>
    <title>Edit Academic Term</title>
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

    /* Spacing comes from CSS margins instead of the <br> tags */
    body br { display: none; }

    body > h1 {
        margin: 0 0 .75rem;
        font-size: 1.75rem;
        font-weight: 700;
        letter-spacing: -.02em;
        color: var(--g-900);
    }

    /* Back to Academic Terms pill */
    body > a {
        display: inline-block;
        margin-bottom: 1.25rem;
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
    body > a:hover {
        background: var(--g-600);
        border-color: var(--g-600);
        color: #fff;
    }

    /* Error box (inline red color, so !important is needed) */
    body > div[style] {
        margin-bottom: 1.25rem;
        padding: .85rem 1rem;
        font-size: .875rem;
        color: #991b1b !important;
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-left: 4px solid #ef4444;
        border-radius: 10px;
    }
    body > div[style] ul {
        margin: 0;
        padding-left: 1.2rem;
        list-style: disc;
    }

    /* Form fields (labels and inputs are siblings, with no wrapper divs) */
    form > label {
        display: block;
        margin: 1.25rem 0 .35rem;
        font-size: .85rem;
        font-weight: 600;
        color: var(--g-900);
    }
    form > label:first-of-type { margin-top: 0; }

    input[type="text"],
    input[type="date"],
    select {
        display: block;
        width: 100%;
        padding: .7rem .9rem;
        font: inherit;
        font-size: .95rem;
        color: var(--ink);
        background-color: var(--g-50);
        border: 1px solid var(--line);
        border-radius: 10px;
        transition: border-color .15s, box-shadow .15s, background-color .15s;
    }
    select {
        appearance: none;
        cursor: pointer;
        padding-right: 2.5rem;
        background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%2316a34a' stroke-width='2.5' stroke-linecap='round' stroke-linejoin='round'><polyline points='6 9 12 15 18 9'/></svg>");
        background-repeat: no-repeat;
        background-position: right .85rem center;
    }
    input[type="text"]:focus,
    input[type="date"]:focus,
    select:focus {
        outline: none;
        background-color: #fff;
        border-color: var(--g-500);
        box-shadow: 0 0 0 4px rgba(34, 197, 94, .22);
    }
    input::placeholder { color: var(--muted); opacity: .7; }

    /* "Set as Active Academic Term" checkbox, shown as a tappable row */
    form > label:has(input[type="checkbox"]) {
        display: flex;
        align-items: center;
        gap: .6rem;
        padding: .75rem .9rem;
        font-weight: 500;
        color: var(--g-900);
        background: var(--g-50);
        border: 1px solid var(--line);
        border-radius: 10px;
        cursor: pointer;
        transition: border-color .15s, background .15s;
    }
    form > label:has(input[type="checkbox"]):hover { border-color: var(--g-500); }
    form > label:has(input[type="checkbox"]:checked) {
        background: var(--g-100);
        border-color: var(--g-500);
    }
    input[type="checkbox"] {
        width: 1.1rem;
        height: 1.1rem;
        accent-color: var(--g-600);
        cursor: pointer;
    }

    button[type="submit"] {
        display: block;
        width: 100%;
        margin-top: 1.75rem;
        padding: .8rem 1rem;
        font: inherit;
        font-weight: 600;
        font-size: .95rem;
        color: #fff;
        background: var(--g-600);
        border: 0;
        border-radius: 10px;
        cursor: pointer;
        box-shadow: 0 4px 12px rgba(22, 163, 74, .3);
        transition: background .15s, transform .05s, box-shadow .15s;
    }
    button[type="submit"]:hover  { background: var(--g-700); box-shadow: 0 6px 16px rgba(21, 128, 61, .35); }
    button[type="submit"]:active { transform: translateY(1px); }

    @media (max-width: 560px) {
        body { margin: 1rem; padding: 1.25rem; }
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
        body > h1, form > label { color: #bbf7d0; }
        body > a { color: #4ade80; }
        body > a:hover { color: #fff; }
        body > div[style] { background: #2a1214; border-color: #5b2024; color: #fecaca !important; }
        input[type="text"]:focus, input[type="date"]:focus, select:focus { background-color: #0b1a12; }
        input[type="date"] { color-scheme: dark; }
    }
</style>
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
