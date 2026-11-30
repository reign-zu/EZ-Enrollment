@if ($subjects->count() > 0)
    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>Subject Code</th>
                <th>Subject Name</th>
                @if ($group !== 'teacher')
                    <th>Offered By</th>
                @endif
                <th>Academic Term</th>
                <th>Description</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($subjects as $subject)
                <tr>
                    <td>{{ $subject->subject_code }}</td>
                    <td>{{ $subject->subject_name }}</td>
                    @if ($group !== 'teacher')
                        <td>{{ $subject->teacher?->name ?? 'Unknown teacher' }}</td>
                    @endif
                    <td>
                        @if ($subject->academicTerm)
                            {{ $subject->academicTerm->academic_year }} — {{ $subject->academicTerm->semester }}
                            ({{ $subject->academicTerm->start_date->format('M d, Y') }} to {{ $subject->academicTerm->end_date->format('M d, Y') }})
                        @else
                            Term not assigned
                        @endif
                    </td>
                    <td>{{ $subject->description }}</td>
                    <td>
                        <a class="btn btn-secondary btn-sm" href="{{ route('subjects.show', $subject) }}">View</a>
                        @if ($group === 'teacher')
                            <a class="btn btn-secondary btn-sm" href="{{ route('subjects.edit', $subject) }}">Edit</a>
                            <form action="{{ route('subjects.destroy', $subject) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Are you sure you want to delete this subject?')">Delete</button>
                            </form>
                        @elseif ($group === 'enrolled')
                            @php($enrollment = $subject->enrollments->first())
                            <form action="{{ route('enrollments.destroy', $enrollment) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to drop this subject?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Drop Subject</button>
                            </form>
                        @else
                            @php($enrollment = $subject->enrollments->first())
                            @if ($enrollment?->status === \App\Enums\EnrollmentStatus::Pending)
                                <span>Pending teacher approval</span>
                                <form action="{{ route('enrollments.destroy', $enrollment) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to cancel this request?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Cancel Request</button>
                                </form>
                            @elseif (! $subject->academicTerm?->isEnrollmentOpen())
                                <strong>{{ $subject->academicTerm?->enrollmentAvailabilityMessage() ?? 'Not available yet' }}</strong>
                            @else
                                <form action="{{ route('enrollments.store', $subject) }}" method="POST" style="display: inline;">
                                    @csrf
                                    <button type="submit">Request Enrollment</button>
                                </form>
                            @endif
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $subjects->links() }}
@else
    <p>{{ $emptyMessage }}</p>
@endif
