
<!DOCTYPE html>
<html>
<head>
<<<<<<< Updated upstream
    <title>Subject Details</title>
=======
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Subject Details</title>
    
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
        margin: 0 0 1.25rem;
        padding-bottom: .75rem;
        font-size: 1.75rem;
        font-weight: 700;
        letter-spacing: -.02em;
        color: var(--g-900);
        border-bottom: 3px solid var(--g-500);
    }
 
    /* Detail rows: label on the left, value on the right */
    body > p {
        display: grid;
        grid-template-columns: 9.5rem 1fr;
        gap: .75rem;
        margin: 0;
        padding: .9rem 0;
        font-size: .95rem;
        line-height: 1.55;
        border-bottom: 1px solid var(--line);
        overflow-wrap: anywhere;
    }
    body > p strong {
        font-size: .75rem;
        font-weight: 600;
        letter-spacing: .04em;
        text-transform: uppercase;
        color: var(--g-700);
        padding-top: .15rem;
    }
 
    /* Back to Subjects */
    body > a {
        display: inline-block;
        margin-top: 1.5rem;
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
        body > p strong { color: #4ade80; }
    }
</style>
 

>>>>>>> Stashed changes
</head>
<body>

    <h1>Subject Details</h1>

    <p><strong>Subject Code:</strong> {{ $subject->subject_code }}</p>

    <p><strong>Subject Name:</strong> {{ $subject->subject_name }}</p>

    <p><strong>Description:</strong> {{ $subject->description }}</p>

    <a href="{{ route('subjects.index') }}">Back to Subjects</a>

</body>
</html>
