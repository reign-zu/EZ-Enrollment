
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Register</title>

    <style>
        :root {
            --g-50: #f0fdf4;
            --g-100: #dcfce7;
            --g-200: #bbf7d0;
            --g-500: #22c55e;
            --g-600: #16a34a;
            --g-700: #15803d;
            --g-900: #14532d;
            --ink: #17321f;
            --muted: #5b7a66;
            --line: #d7eadc;
            --card: #ffffff;
            --bg: #f4faf6;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
            font-family: "Instrument Sans", system-ui, sans-serif;
            color: var(--ink);
            background:
                radial-gradient(circle at 15% 10%, var(--g-200), transparent 40%),
                radial-gradient(circle at 90% 90%, var(--g-100), transparent 45%),
                var(--bg);
        }

        main {
            width: 100%;
            max-width: 34rem;
            background: var(--card);
            border: 1px solid var(--line);
            border-top: 5px solid var(--g-600);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: 0 12px 36px rgba(22, 101, 52, .14);
        }

        .logo {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .logo h2 {
            color: var(--g-700);
            font-size: 1.5rem;
            margin: 0 0 .3rem;
        }

        .logo p {
            color: var(--muted);
            font-size: .85rem;
            margin: 0;
        }

        h1 {
            color: var(--g-900);
            font-size: 1.8rem;
            margin: 0 0 1.5rem;
        }

        form {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: .4rem;
        }

        label {
            font-size: .88rem;
            font-weight: 600;
            color: var(--g-900);
        }

        input, select {
            width: 100%;
            padding: .85rem .9rem;
            font: inherit;
            font-size: .95rem;
            color: var(--ink);
            background: var(--g-50);
            border: 1px solid var(--line);
            border-radius: 10px;
            outline: none;
            transition: .2s;
        }

        input:focus, select:focus {
            background: white;
            border-color: var(--g-500);
            box-shadow: 0 0 0 4px rgba(34, 197, 94, .18);
        }

        input::placeholder {
            color: #9aafa0;
        }

        .password-wrapper {
            position: relative;
        }

        .password-wrapper input {
            padding-right: 4.5rem;
        }

        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: var(--g-700);
            font-size: .8rem;
            font-weight: 600;
            cursor: pointer;
            padding: 5px;
        }

        .password-rules {
            font-size: .78rem;
            color: var(--muted);
            line-height: 1.7;
        }

        .password-rules span {
            display: block;
        }

        .password-rules .valid {
            color: var(--g-700);
        }

        .password-rules .invalid {
            color: #b91c1c;
        }

        .terms {
            display: flex;
            flex-direction: row;
            align-items: flex-start;
            gap: .65rem;
            font-size: .85rem;
            line-height: 1.5;
            color: var(--muted);
        }

        .terms input {
            width: auto;
            margin-top: .2rem;
            accent-color: var(--g-600);
        }

        .terms label {
            font-weight: 400;
            color: var(--muted);
        }

        .terms a, main a {
            color: var(--g-700);
            font-weight: 600;
            text-decoration: none;
        }

        .terms a:hover, main a:hover {
            text-decoration: underline;
        }

        .error-list {
            padding: .8rem 1rem .8rem 2rem;
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-left: 4px solid #ef4444;
            border-radius: 10px;
            color: #991b1b;
            font-size: .85rem;
            margin: 0 0 1.2rem;
        }

        .field-error {
            color: #b91c1c;
            font-size: .8rem;
        }

        button[type="submit"] {
            margin-top: .4rem;
            padding: .9rem 1rem;
            font: inherit;
            font-size: 1rem;
            font-weight: 600;
            color: white;
            background: var(--g-600);
            border: none;
            border-radius: 10px;
            cursor: pointer;
            box-shadow: 0 4px 12px rgba(22, 163, 74, .3);
            transition: .2s;
        }

        button[type="submit"]:hover {
            background: var(--g-700);
            transform: translateY(-2px);
        }

        .footer-links {
            text-align: center;
            margin-top: 1.2rem;
            font-size: .9rem;
            color: var(--muted);
        }

        .footer-links p {
            margin: .7rem 0;
        }

        [hidden] {
            display: none !important;
        }

        @media (max-width: 480px) {
            main {
                padding: 1.5rem 1.2rem;
            }
        }
    </style>
</head>

<body>
<main>

    <div class="logo">
        <h2>EZ Enroll</h2>
        <p>Your easier way to student enrollment</p>
    </div>

    <h1>Register</h1>

    @if ($errors->any())
        <ul class="error-list">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('register.store') }}">
        @csrf

        <!-- Full Name -->
        <div class="form-group">
            <label for="name">Full Name</label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name') }}"
                placeholder="Enter your full name"
                required
                autocomplete="name">
            @error('name')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Email -->
        <div class="form-group">
            <label for="email">Email Address</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                placeholder="example@email.com"
                required
                autocomplete="email">
            @error('email')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Contact Number -->
        <div class="form-group">
            <label for="contact_number">Contact Number</label>
            <input
                id="contact_number"
                name="contact_number"
                type="tel"
                value="{{ old('contact_number') }}"
                placeholder="e.g. 09XXXXXXXXX"
                autocomplete="tel">
            @error('contact_number')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Date of Birth -->
        <div class="form-group">
            <label for="date_of_birth">Date of Birth</label>
            <input
                id="date_of_birth"
                name="date_of_birth"
                type="date"
                value="{{ old('date_of_birth') }}"
                autocomplete="bday">
            @error('date_of_birth')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Role -->
        <div class="form-group">
            <label for="role">Register As</label>
            <select id="role" name="role" required>
        <option value="" disabled @selected(old('role') === null)></option>
        <option value="student" @selected(old('role') === 'student')>Student</option>
        <option value="teacher" @selected(old('role') === 'teacher')>Teacher</option>
    </select>
            @error('role')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>
            @error('role')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Course -->
        <div class="form-group" id="course-field">
            <label for="course">Course</label>
            <input
                id="course"
                name="course"
                type="text"
                value="{{ old('course') }}"
                placeholder="Enter your course"
                autocomplete="off">
            @error('course')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password">Password</label>

            <div class="password-wrapper">
                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Create a password"
                    required
                    autocomplete="new-password">

                <button type="button"
                    class="toggle-password"
                    onclick="togglePassword('password', this)">
                    Show
                </button>
            </div>

            <div class="password-rules" id="password-rules">
                <span id="rule-length">✗ At least 8 characters</span>
                <span id="rule-letter">✗ Contains a letter</span>
                <span id="rule-number">✗ Contains a number</span>
            </div>

            @error('password')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>

            <div class="password-wrapper">
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    placeholder="Confirm your password"
                    required
                    autocomplete="new-password">

                <button type="button"
                    class="toggle-password"
                    onclick="togglePassword('password_confirmation', this)">
                    Show
                </button>
            </div>

            <span id="password-match" class="field-error" aria-live="polite"></span>
        </div>

        <!-- Terms and Conditions -->
        <div class="form-group">
            <div class="terms">
                <input
                    id="terms"
                    name="terms"
                    type="checkbox"
                    value="1"
                    required
                    @checked(old('terms'))>

                <label for="terms">
                    I agree to the
                    <a href="#terms-information">Terms and Conditions</a>
                    and
                    <a href="#privacy-information">Privacy Policy</a>.
                </label>
            </div>
            @error('terms')
                <span class="field-error">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit">Create Account</button>
    </form>

    <div class="footer-links">
        <p>
            Already have an account?
            <a href="{{ route('login') }}">Log in</a>
        </p>

        <p>
            <a href="{{ route('home') }}">← Back to Home</a>
        </p>
    </div>

</main>

<script>
    // Show or hide passwords
    function togglePassword(id, button) {
        const input = document.getElementById(id);

        if (input.type === 'password') {
            input.type = 'text';
            button.textContent = 'Hide';
        } else {
            input.type = 'password';
            button.textContent = 'Show';
        }
    }

    // Show Course only for Students
    const roleField = document.getElementById('role');
    const courseField = document.getElementById('course-field');
    const courseInput = document.getElementById('course');

    function updateCourseField() {
        const isStudent = roleField.value === 'student';

        courseField.hidden = !isStudent;
        courseInput.required = isStudent;
        courseInput.disabled = !isStudent;

        if (!isStudent) {
            courseInput.value = '';
        }
    }

    roleField.addEventListener('change', updateCourseField);
    updateCourseField();

    // Password requirements
    const password = document.getElementById('password');
    const confirmation = document.getElementById('password_confirmation');

    function updateRule(id, valid, text) {
        const element = document.getElementById(id);
        element.textContent = (valid ? '✓ ' : '✗ ') + text;
        element.className = valid ? 'valid' : 'invalid';
    }

    function checkPassword() {
        const value = password.value;

        updateRule('rule-length', value.length >= 8, 'At least 8 characters');
        updateRule('rule-letter', /[a-zA-Z]/.test(value), 'Contains a letter');
        updateRule('rule-number', /[0-9]/.test(value), 'Contains a number');

        checkConfirmation();
    }

    function checkConfirmation() {
        const message = document.getElementById('password-match');

        if (!confirmation.value) {
            message.textContent = '';
        } else if (password.value === confirmation.value) {
            message.textContent = 'Passwords match.';
            message.style.color = '#15803d';
        } else {
            message.textContent = 'Passwords do not match.';
            message.style.color = '#b91c1c';
        }
    }

    password.addEventListener('input', checkPassword);
    confirmation.addEventListener('input', checkConfirmation);
</script>

</body>
</html>
