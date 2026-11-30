<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/ez-enroll-ui.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Edit Profile</title>
</head>
<body>
    <main>
        <h1>Edit Profile</h1>
        <p>Role: {{ ucfirst($user->role) }}</p>
        <p><a class="btn btn-secondary btn-back" href="{{ route('dashboard') }}">Back to Dashboard</a></p>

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
