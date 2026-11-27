
<!DOCTYPE html>
<html>
<head>
<<<<<<< HEAD
    <title>Edit Subject</title>
=======
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>EZ Enroll | Edit Subject</title>
>>>>>>> main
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
