
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<<<<<<< Updated upstream
    <title>Add New Subject</title>
=======
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Add New Subject</title>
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
        margin: 0 0 .75rem;
        font-size: 1.75rem;
        font-weight: 700;
        letter-spacing: -.02em;
        color: var(--g-900);
    }

    /* Back to Subjects pill */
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

    /* Error box (has an inline red color, so !important is needed to override it) */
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
    body > div[style] strong { font-weight: 700; }
    body > div[style] ul {
        margin: .4rem 0 0;
        padding-left: 1.2rem;
        list-style: disc;
    }

    /* Form */
    form { display: flex; flex-direction: column; gap: 1.1rem; }
    form > br { display: none; }              /* spacing comes from gap instead */
    form > div { display: flex; flex-direction: column; gap: .35rem; }

    label {
        font-size: .85rem;
        font-weight: 600;
        color: var(--g-900);
    }

    input[type="text"],
    textarea {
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
    textarea { resize: vertical; min-height: 7rem; line-height: 1.5; }
    input[type="text"]:focus,
    textarea:focus {
        outline: none;
        background: #fff;
        border-color: var(--g-500);
        box-shadow: 0 0 0 4px rgba(34, 197, 94, .22);
    }

    button[type="submit"] {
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
        body > h1, label { color: #bbf7d0; }
        body > a { color: #4ade80; }
        body > a:hover { color: #fff; }
        body > div[style] { background: #2a1214; border-color: #5b2024; color: #fecaca !important; }
        input[type="text"]:focus, textarea:focus { background: #0b1a12; }
    }
</style>

>>>>>>> Stashed changes
</head>
<body>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: #f4f8f5;
            color: #263b2d;
            min-height: 100vh;
            padding: 45px 20px;
        }

        .container {
            max-width: 750px;
            margin: 0 auto;
        }

        .page-header {
            background: linear-gradient(135deg, #166534, #22a06b);
            padding: 35px 40px;
            border-radius: 16px;
            color: white;
            margin-bottom: 25px;
            box-shadow: 0 8px 25px rgba(22, 101, 52, 0.15);
        }

        .page-header h1 {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .page-header p {
            color: #dcfce7;
            font-size: 14px;
        }

        .form-card {
            background: #ffffff;
            padding: 35px;
            border-radius: 16px;
            border: 1px solid #e5eee7;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
        }

        .back-link {
            display: inline-block;
            color: #16834b;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 25px;
            transition: 0.2s;
        }

        .back-link:hover {
            color: #116b3c;
            transform: translateX(-3px);
        }

        .form-group {
            margin-bottom: 22px;
        }

        label {
            display: block;
            margin-bottom: 9px;
            font-size: 14px;
            font-weight: 600;
            color: #31563c;
        }

        input,
        textarea {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #dce8df;
            border-radius: 9px;
            outline: none;
            font-size: 14px;
            color: #263b2d;
            background: #fbfdfb;
            transition: 0.3s ease;
        }

        input:focus,
        textarea:focus {
            border-color: #22a06b;
            background: #ffffff;
            box-shadow: 0 0 0 3px rgba(34, 160, 107, 0.10);
        }

        input::placeholder,
        textarea::placeholder {
            color: #a3b1a7;
        }

        textarea {
            resize: vertical;
            min-height: 120px;
        }

        .error-box {
            background: #fff1f1;
            color: #b42318;
            border: 1px solid #fecaca;
            padding: 16px 20px;
            border-radius: 9px;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .error-box strong {
            display: block;
            margin-bottom: 8px;
        }

        .error-box ul {
            padding-left: 20px;
        }

        .error-box li {
            margin-bottom: 5px;
        }

        .form-footer {
            display: flex;
            justify-content: flex-end;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid #edf2ee;
        }

        button {
            background: #16834b;
            color: white;
            border: none;
            padding: 13px 28px;
            border-radius: 9px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s ease;
            box-shadow: 0 3px 8px rgba(22, 131, 75, 0.15);
        }

        button:hover {
            background: #116b3c;
            transform: translateY(-2px);
            box-shadow: 0 5px 12px rgba(22, 131, 75, 0.2);
        }

        @media (max-width: 600px) {
            body {
                padding: 20px 12px;
            }

            .page-header {
                padding: 25px 22px;
            }

            .page-header h1 {
                font-size: 24px;
            }

            .form-card {
                padding: 22px 18px;
            }

            .form-footer button {
                width: 100%;
            }
        }
    </style>


    <h1>Add New Subject</h1>

    <a href="{{ route('subjects.index') }}">Back to Subjects</a>

    @if ($errors->any())
        <div style="color: red;">
            <strong>Please fix the following errors:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('subjects.store') }}" method="POST">
        @csrf

        <div>
            <label for="subject_code">Subject Code:</label>
            <input
                type="text"
                id="subject_code"
                name="subject_code"
                value="{{ old('subject_code') }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="subject_name">Subject Name:</label>
            <input
                type="text"
                id="subject_name"
                name="subject_name"
                value="{{ old('subject_name') }}"
                required
            >
        </div>

        <br>

        <div>
            <label for="description">Description:</label>
            <textarea
                id="description"
                name="description"
                rows="4"
            >{{ old('description') }}</textarea>
        </div>

        <br>

        <button type="submit">Save Subject</button>

    </form>

</body>
</html>
