<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Log in</title>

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
            --muted: #4a6a56;          /* darker for better contrast */
            --line:  #d7eadc;
            --field-line: #a7d9b5;     /* visible input border */
            --card:  #ffffff;
            --bg:    #f4faf6;
        }

        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            font-family: "Instrument Sans", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 15% 10%, var(--g-200) 0, transparent 40%),
                radial-gradient(circle at 90% 90%, var(--g-100) 0, transparent 45%),
                var(--bg);
            -webkit-font-smoothing: antialiased;
        }

        main {
            width: 100%;
            max-width: 26rem;
            background: var(--card);
            border: 1px solid var(--line);
            border-top: 5px solid var(--g-600);
            border-radius: 16px;
            padding: 1.5rem 2rem 1.5rem;
            box-shadow: 0 12px 36px rgba(22, 101, 52, .14);
        }

        /* Back link (top of card) */
        .back {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            font-size: .8rem;
            margin-bottom: 1.25rem;
        }

        /* Brand + heading */
        .brand {
            font-size: .8rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--g-600);
            margin: 0 0 .35rem;
            text-align: left;
        }
        main h1 {
            margin: 0 0 .25rem;
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -.02em;
            color: var(--g-900);
        }
        .subtitle {
            margin: 0 0 1.5rem;
            font-size: .92rem;
            color: var(--muted);
            text-align: left;
        }

        /* Status + error messages */
        .status {
            margin: 0 0 1.25rem;
            padding: .75rem 1rem;
            font-size: .875rem;
            color: var(--g-900);
            background: var(--g-100);
            border: 1px solid var(--g-200);
            border-radius: 10px;
            text-align: left;
        }
        main > ul {
            margin: 0 0 1.25rem;
            padding: .75rem 1rem .75rem 1.75rem;
            list-style: disc;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 4px solid #ef4444;
            border-radius: 10px;
            color: #991b1b;
            font-size: .875rem;
        }

        /* Form */
        form { display: flex; flex-direction: column; gap: 1rem; }
        .field { display: flex; flex-direction: column; gap: .35rem; }

        label {
            font-size: .85rem;
            font-weight: 600;
            color: var(--g-900);
        }

        /* Label row with "Forgot password?" */
        .field-head {
            display: flex;
            align-items: baseline;
            justify-content: space-between;
            gap: 1rem;
        }
        .field-head a { font-size: .8rem; }

        input[type="email"],
        input[type="password"],
        input[type="text"].pw-input {
            width: 100%;
            padding: .7rem .9rem;
            font: inherit;
            font-size: .95rem;
            color: var(--ink);
            background: var(--g-50);
            border: 1px solid var(--field-line);
            border-radius: 10px;
            transition: border-color .15s, box-shadow .15s, background .15s;
        }
        input[type="email"]:focus,
        input[type="password"]:focus,
        input[type="text"].pw-input:focus {
            outline: none;
            background: #fff;
            border-color: var(--g-500);
            box-shadow: 0 0 0 4px rgba(34, 197, 94, .22);
        }

        /* Password field with show/hide toggle */
        .pw-wrap { position: relative; }
        .pw-wrap input { padding-right: 3.5rem; }
        .pw-toggle {
            position: absolute;
            top: 50%;
            right: .5rem;
            transform: translateY(-50%);
            padding: .35rem .55rem;
            font: inherit;
            font-size: .78rem;
            font-weight: 600;
            color: var(--g-700);
            background: transparent;
            border: 0;
            border-radius: 6px;
            cursor: pointer;
        }
        .pw-toggle:hover { background: var(--g-100); }
        .pw-toggle:focus-visible { outline: 2px solid var(--g-500); outline-offset: 1px; }

        /* Remember me (whole row is clickable) */
        .remember {
            display: flex;
            align-items: center;
            gap: .5rem;
            font-weight: 500;
            color: var(--muted);
            cursor: pointer;
            width: fit-content;
        }
        .remember input {
            width: 1.05rem;
            height: 1.05rem;
            margin: 0;
            accent-color: var(--g-600);
            cursor: pointer;
        }
        .remember input:focus-visible { outline: 2px solid var(--g-500); outline-offset: 2px; }

        /* Submit button + loading state */
        button[type="submit"] {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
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
            transition: background .15s, transform .05s, box-shadow .15s, opacity .15s;
        }
        button[type="submit"]:hover  { background: var(--g-700); box-shadow: 0 6px 16px rgba(21, 128, 61, .35); }
        button[type="submit"]:active { transform: translateY(1px); }
        button[type="submit"]:focus-visible { outline: 3px solid var(--g-200); outline-offset: 2px; }
        button[type="submit"]:disabled { opacity: .75; cursor: not-allowed; }

        .spinner {
            display: none;
            width: 1rem;
            height: 1rem;
            border: 2px solid rgba(255, 255, 255, .45);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .7s linear infinite;
        }
        button[type="submit"].loading .spinner { display: inline-block; }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* Footer */
        .register {
            margin: 1.25rem 0 0;
            font-size: .9rem;
            color: var(--muted);
            text-align: center;
        }

        /* Links */
        main a {
            color: var(--g-700);
            font-weight: 600;
            text-decoration: none;
            border-bottom: 1px solid transparent;
            transition: border-color .15s, color .15s;
        }
        main a:hover { color: var(--g-600); border-bottom-color: currentColor; }
        main a:focus-visible { outline: 2px solid var(--g-500); outline-offset: 2px; border-radius: 2px; }
        .back { color: var(--muted); font-weight: 500; }

        @media (max-width: 480px) {
            main { padding: 1.25rem 1.25rem 1.25rem; }
        }

        @media (prefers-reduced-motion: reduce) {
            .spinner { animation-duration: 1.5s; }
        }

        @media (prefers-color-scheme: dark) {
            :root {
                --card: #11231a;
                --bg:   #08130d;
                --ink:  #e3f3e8;
                --muted:#9dbda9;
                --line: #1f3a2a;
                --field-line: #2f5a41;
                --g-50: #0d1c14;
                --g-100:#183222;
                --g-200:#1f4630;
            }
            main h1, label { color: #bbf7d0; }
            main a { color: #4ade80; }
            .back { color: var(--muted); }
            .status { color: #bbf7d0; }
            main > ul { background: #2a1214; border-color: #5b2024; color: #fecaca; }
            input[type="email"]:focus,
            input[type="password"]:focus,
            input[type="text"].pw-input:focus { background: #0b1a12; }
            .pw-toggle { color: #4ade80; }
        }
    </style>
</head>
<body>
    <main>
        
        <p class="brand">EZ Enroll</p>
        <h1>Log in</h1>
        <p class="subtitle">Welcome back. Sign in to continue your enrollment.</p>

        @if (session('status'))
            <p class="status" role="status">{{ session('status') }}</p>
        @endif

        @if ($errors->any())
            <ul role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form id="login-form" method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="field">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="email">
            </div>

            <div class="field">
                <div class="field-head">
                    <label for="password">Password</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Forgot password?</a>
                    @endif
                </div>
                <div class="pw-wrap">
                    <input id="password" class="pw-input" name="password" type="password" required autocomplete="current-password">
                    <button type="button" class="pw-toggle" id="pw-toggle" aria-controls="password" aria-pressed="false">Show</button>
                </div>
            </div>

            <label class="remember" for="remember">
                <input id="remember" name="remember" type="checkbox" value="1">
                Remember me
            </label>

            <button type="submit" id="submit-btn">
                <span class="spinner" aria-hidden="true"></span>
                <span class="btn-text">Log in</span>
            </button>
        </form>
            <div class="footer-links">
        <p>
            Don't have an account?
            <a href="{{ route('register') }}">Register</a>
        </p>

        <p>
            <a href="{{ route('home') }}">← Back to Home</a>
        </p>
    </div>
        
    </main>
    

    <script>
        (function () {
            var form   = document.getElementById('login-form');
            var btn    = document.getElementById('submit-btn');
            var text   = btn.querySelector('.btn-text');
            var pw     = document.getElementById('password');
            var toggle = document.getElementById('pw-toggle');

            // Show / hide password
            toggle.addEventListener('click', function () {
                var show = pw.type === 'password';
                pw.type = show ? 'text' : 'password';
                toggle.textContent = show ? 'Hide' : 'Show';
                toggle.setAttribute('aria-pressed', show ? 'true' : 'false');
                pw.focus();
            });

            // Loading state (prevents double submits)
            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.classList.add('loading');
                text.textContent = 'Logging in…';
            });

            // Reset if the user comes back with the browser's back button
            window.addEventListener('pageshow', function (e) {
                if (e.persisted) {
                    btn.disabled = false;
                    btn.classList.remove('loading');
                    text.textContent = 'Log in';
                }
            });
        })();
    </script>
</body>
</html>
