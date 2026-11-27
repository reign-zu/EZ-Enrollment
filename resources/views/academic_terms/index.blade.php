
<!DOCTYPE html>
<html>
<head>
    <title>Academic Terms</title>
</head>
<body>

    <h1>Academic Terms</h1>

    <a href="{{ route('academic-terms.create') }}">Add Academic Term</a>

    @if (session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if ($academicTerms->count() > 0)
        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>Academic Year</th>
                    <th>Semester</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Active</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($academicTerms as $academicTerm)
                    <tr>
                        <td>{{ $academicTerm->academic_year }}</td>
                        <td>{{ $academicTerm->semester }}</td>
                        <td>{{ $academicTerm->start_date->format('Y-m-d') }}</td>
                        <td>{{ $academicTerm->end_date->format('Y-m-d') }}</td>
                        <td>{{ $academicTerm->is_active ? 'Yes' : 'No' }}</td>
                        <td>
                            <a href="{{ route('academic-terms.show', $academicTerm->id) }}">View</a>
                            |
                            <a href="{{ route('academic-terms.edit', $academicTerm->id) }}">Edit</a>
                            |
                            <form action="{{ route('academic-terms.destroy', $academicTerm->id) }}"
                                  method="POST"
                                  style="display: inline;">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        onclick="return confirm('Are you sure you want to delete this academic term?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $academicTerms->links() }}
    @else
        <p>No academic terms found.</p>
    @endif

</body>
</html>
