
<!DOCTYPE html>
<html>
<head>
<<<<<<< Updated upstream
    <title>Edit Subject</title>
=======
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Edit Subject</title>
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
        margin: 0 0 1.5rem;
        font-size: 1.75rem;
        font-weight: 700;
        letter-spacing: -.02em;
        color: var(--g-900);
    }

    /* Form fields (labels, inputs and errors are siblings, with no wrapper divs) */
    label {
        display: block;
        margin: 1.25rem 0 .35rem;
        font-size: .85rem;
        font-weight: 600;
        color: var(--g-900);
    }
    form > label:first-of-type { margin-top: 0; }

    input[type="text"],
    textarea {
        display: block;
        width: 100%;
        padding: .7rem .9rem;
        font: inherit;
        font-size: .95rem;
        color: var(--ink);
        background: var(--g-50);
        border: 1px solid var(--line);
        border-radius: 10px;
        transition: border-color .15s, box-shadow .15s, background .15s;
    }
    textarea { resize: vertical; min-height: 8rem; line-height: 1.5; }
    input[type="text"]:focus,
    textarea:focus {
        outline: none;
        background: #fff;
        border-color: var(--g-500);
        box-shadow: 0 0 0 4px rgba(34, 197, 94, .22);
    }

    /* Field errors (inline style color:red, so !important is needed) */
    form p[style] {
        margin: .4rem 0 0;
        font-size: .8rem;
        font-weight: 500;
        color: #b91c1c !important;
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

    /* Back to Subjects pill */
    body > a {
        display: inline-block;
        margin-top: 1.25rem;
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
        body > h1, label { color: #bbf7d0; }
        body > a { color: #4ade80; }
        body > a:hover { color: #fff; }
        form p[style] { color: #fca5a5 !important; }
        input[type="text"]:focus, textarea:focus { background: #0b1a12; }
    }
</style>

>>>>>>> Stashed changes
</head>
<body>

    <h1>Edit Subject</h1>

    <form action="{{ route('subjects.update', $subject->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Subject Code:</label><br>
        <input type="text" name="subject_code"
            value="{{ old('subject_code', $subject->subject_code) }}">
        @error('subject_code')
            <p style="color:red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Subject Name:</label><br>
        <input type="text" name="subject_name"
            value="{{ old('subject_name', $subject->subject_name) }}">
        @error('subject_name')
            <p style="color:red;">{{ $message }}</p>
        @enderror

        <br><br>

        <label>Description:</label><br>
        <textarea name="description">{{ old('description', $subject->description) }}</textarea>
        @error('description')
            <p style="color:red;">{{ $message }}</p>
        @enderror

        <br><br>

        <button type="submit">Update Subject</button>
    </form>

    <br>
    <a href="{{ route('subjects.index') }}">Back to Subjects</a>

</body>
</html>
