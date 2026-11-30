<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/ez-enroll-ui.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Register</title>
</head>
<body>
    <main>
        <h1>Register</h1>

        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div>
                <label for="name">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name">
            </div>

            <div>
                <label for="email">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email">
            </div>

            <div>
                <label for="role">Register as</label>
                <select id="role" name="role" required>
                    <option value="student" @selected(old('role', 'student') === 'student')>Student</option>
                    <option value="teacher" @selected(old('role') === 'teacher')>Teacher</option>
                </select>
            </div>

            <div id="course-field">
                <label for="course">Course</label>
                <input id="course" name="course" type="text" value="{{ old('course') }}" required>
            </div>

            <div>
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required autocomplete="new-password">
            </div>

            <div>
                <label for="password_confirmation">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password">
            </div>

            <button type="submit">Create account</button>
        </form>

        <p>Already have an account? <a href="{{ route('login') }}">Log in</a></p>
        <p><a class="btn btn-secondary btn-back" href="{{ route('home') }}">Back to home</a></p>
    </main>
    <script>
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
    </script>
</body>
</html>
