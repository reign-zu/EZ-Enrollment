<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Edit Profile</title>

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
        --red-500: #ef4444;
        --red-600: #dc2626;
        --red-700: #b91c1c;
        --red-900: #7f1d1d;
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
            radial-gradient(circle at 12% 0%, var(--g-200) 0, transparent 38%),
            radial-gradient(circle at 95% 100%, var(--g-100) 0, transparent 42%),
            var(--bg);
        background-attachment: fixed;
        -webkit-font-smoothing: antialiased;
    }

    main {
        width: 100%;
        max-width: 34rem;
        background: var(--card);
        border: 1px solid var(--line);
        border-top: 5px solid var(--g-600);
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 12px 36px rgba(22, 101, 52, .12);
    }

    main h1 {
        margin: 0 0 .75rem;
        font-size: 1.75rem;
        font-weight: 700;
        letter-spacing: -.02em;
        color: var(--g-900);
    }

    main h2 {
        margin: .75rem 0 0;
        padding-left: .7rem;
        border-left: 4px solid var(--g-500);
        font-size: 1.05rem;
        font-weight: 600;
        color: var(--g-700);
    }

    /* "Role: ..." badge (first paragraph in main) */
    main > p:first-of-type {
        display: inline-block;
        margin: 0 .5rem .75rem 0;
        padding: .3rem .85rem;
        font-size: .8rem;
        font-weight: 600;
        letter-spacing: .02em;
        color: var(--g-700);
        background: var(--g-100);
        border: 1px solid var(--g-200);
        border-radius: 999px;
    }

    /* "Back to Dashboard" pill */
    main > p:has(> a) {
        display: inline-block;
        margin: 0 0 .75rem;
    }
    main > p:has(> a) a {
        display: inline-block;
        padding: .3rem .85rem;
        font-size: .8rem;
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

    /* Success message */
    main > p:not(:first-of-type):not(:has(> a)) {
        margin: .5rem 0 1rem;
        padding: .75rem 1rem;
        font-size: .9rem;
        font-weight: 500;
        color: var(--g-900);
        background: var(--g-100);
        border: 1px solid var(--g-200);
        border-left: 4px solid var(--g-600);
        border-radius: 10px;
    }

    /* Validation errors */
    main > ul {
        margin: .5rem 0 1rem;
        padding: .75rem 1rem .75rem 1.75rem;
        list-style: disc;
        background: var(--red-50);
        border: 1px solid var(--red-200);
        border-left: 4px solid var(--red-500);
        border-radius: 10px;
        color: var(--red-700);
        font-size: .875rem;
    }

    /* Forms */
    form { display: flex; flex-direction: column; gap: 1rem; margin-top: 1rem; }
    form > div { display: flex; flex-direction: column; gap: .35rem; }
    form p {
        margin: -.5rem 0 0;
        font-size: .85rem;
        color: var(--muted);
    }

    label {
        font-size: .85rem;
        font-weight: 600;
        color: var(--g-900);
    }

    input[type="text"],
    input[type="email"],
    input[type="password"] {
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
    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="password"]:focus {
        outline: none;
        background: #fff;
        border-color: var(--g-500);
        box-shadow: 0 0 0 4px rgba(34, 197, 94, .22);
    }

    button[type="submit"] {
        margin-top: .25rem;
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

    /* Deactivate account: danger zone */
    main section {
        margin-top: 2rem;
        padding: 1.25rem 1.25rem 1.5rem;
        background: var(--red-50);
        border: 1px solid var(--red-200);
        border-radius: 12px;
    }
    main section h2 {
        margin-top: 0;
        border-left-color: var(--red-500);
        color: var(--red-700);
    }
    main section > p {
        margin: .5rem 0 0;
        font-size: .85rem;
        color: var(--red-900);
    }
    main section form { margin-top: .75rem; }
    main section label { color: var(--red-900); }
    main section input[type="password"] { background: #fff; }
    main section input[type="password"]:focus {
        border-color: var(--red-500);
        box-shadow: 0 0 0 4px rgba(239, 68, 68, .2);
    }
    main section button[type="submit"] {
        background: var(--red-600);
        box-shadow: 0 4px 12px rgba(220, 38, 38, .25);
    }
    main section button[type="submit"]:hover {
        background: var(--red-700);
        box-shadow: 0 6px 16px rgba(185, 28, 28, .3);
    }

    @media (max-width: 480px) {
        body { padding: 1rem; }
        main { padding: 1.5rem 1.25rem; }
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
            --red-50:  #2a1214;
            --red-200: #5b2024;
            --red-700: #fca5a5;
            --red-900: #fecaca;
        }
        main h1, label, main > p:not(:first-of-type):not(:has(> a)) { color: #bbf7d0; }
        main h2, main > p:first-of-type, main > p:has(> a) a { color: #4ade80; }
        main > p:has(> a) a:hover { color: #fff; }
        main section label { color: var(--red-900); }
        input:focus { background: #0b1a12; }
        main section input[type="password"] { background: #1a0d0f; color: var(--ink); }
    }
</style>

</head>
<body>
    <main>
        <h1>Edit Profile</h1>
        <p>Role: {{ ucfirst($user->role) }}</p>
        <p><a href="{{ route('dashboard') }}">Back to Dashboard</a></p>

        @if (session('success'))
            <p>{{ session('success') }}</p>
        @endif

        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div>
                <label for="name">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255">
            </div>

            <div>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required maxlength="255">
            </div>

            @if ($user->role === 'student')
                <div>
                    <label for="course">Course</label>
                    <input id="course" name="course" type="text" value="{{ old('course', $user->course) }}" required maxlength="255">
                </div>
            @endif

            <h2>Change Password</h2>
            <p>Leave these fields blank to keep your current password.</p>

            <div>
                <label for="current_password">Current password</label>
                <input id="current_password" name="current_password" type="password" autocomplete="current-password">
            </div>

            <div>
                <label for="password">New password</label>
                <input id="password" name="password" type="password" autocomplete="new-password">
            </div>

            <div>
                <label for="password_confirmation">Confirm new password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password">
            </div>

            <button type="submit">Save Profile</button>
        </form>

        <section>
            <h2>Deactivate Account</h2>
            <p>Your account will be signed out and enrollment and log history will be preserved.</p>
            <form action="{{ route('profile.deactivate') }}" method="POST" onsubmit="return confirm('Deactivate your account? You will be signed out.')">
                @csrf
                <div>
                    <label for="deactivate_current_password">Current password</label>
                    <input id="deactivate_current_password" name="current_password" type="password" required autocomplete="current-password">
                </div>
                <button type="submit">Deactivate Account</button>
            </form>
        </section>
    </main>
</body>
</html>
