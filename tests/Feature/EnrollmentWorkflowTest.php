<?php

use App\Domain\Enrollment\EnrollmentException;
use App\Domain\Enrollment\Rules\CapacityRule;
use App\Enums\EnrollmentStatus;
use App\Models\AcademicTerm;
use App\Models\AuditLog;
use App\Models\Enrollment;
use App\Models\Subject;
use App\Models\User;
use App\Services\DropService;
use App\Services\EnrollmentService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->academicTerm = AcademicTerm::create([
        'academic_year' => '2026-2027',
        'semester' => 'Active Test Term',
        'start_date' => today()->subDay(),
        'end_date' => today()->addDay(),
        'is_active' => true,
    ]);
    $this->teacher = User::factory()->create(['role' => 'teacher']);
    $this->student = User::factory()->create([
        'role' => 'student',
        'course' => 'Computer Science',
    ]);
    $this->subject = Subject::create([
        'subject_code' => 'CS101',
        'subject_name' => 'Programming',
        'capacity' => 10,
        'schedule_day' => 'Monday',
        'start_time' => '08:00:00',
        'end_time' => '10:00:00',
        'teacher_id' => $this->teacher->id,
        'academic_term_id' => $this->academicTerm->id,
        'is_active' => true,
    ]);
});

test('enrollment rule inheritance enforces a shared student-role precondition', function () {
    expect(fn () => (new CapacityRule)->check($this->teacher, $this->subject))
        ->toThrow(EnrollmentException::class, 'Only students can be checked for enrollment eligibility.');
});

test('student dashboard lists enrolled subjects and excludes pending requests', function () {
    Enrollment::create([
        'student_id' => $this->student->id,
        'subject_id' => $this->subject->id,
        'status' => EnrollmentStatus::Enrolled,
        'requested_at' => now(),
        'enrolled_at' => now(),
    ]);
    $pendingSubject = Subject::create([
        'subject_code' => 'CS102',
        'subject_name' => 'Pending Programming',
        'teacher_id' => $this->teacher->id,
        'is_active' => true,
    ]);
    Enrollment::create([
        'student_id' => $this->student->id,
        'subject_id' => $pendingSubject->id,
        'status' => EnrollmentStatus::Pending,
        'requested_at' => now(),
    ]);

    $this->actingAs($this->student)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('>EZ Enroll</a>', false)
        ->assertDontSee('>Dashboard</a>', false)
        ->assertSee('Enrolled Subjects')
        ->assertSee('CS101')
        ->assertSee('Programming')
        ->assertDontSee('Pending Programming')
        ->assertDontSee('My enrollments')
        ->assertSee('href="'.route('drop-logs.index').'">Log</a>', false)
        ->assertSee('Browse or drop subjects')
        ->assertSee('href="'.route('subjects.index').'"', false)
        ->assertDontSee('/enrollments');
});

test('teacher dashboard lists enrolled students in owned subjects with drop actions', function () {
    $enrollment = Enrollment::create([
        'student_id' => $this->student->id,
        'subject_id' => $this->subject->id,
        'status' => EnrollmentStatus::Enrolled,
        'requested_at' => now(),
        'enrolled_at' => now(),
    ]);

    $otherTeacher = User::factory()->create(['role' => 'teacher']);
    $otherStudent = User::factory()->create(['role' => 'student', 'name' => 'Other Student']);
    $otherSubject = Subject::create([
        'subject_code' => 'CS102',
        'subject_name' => 'Other Programming',
        'teacher_id' => $otherTeacher->id,
        'is_active' => true,
    ]);
    Enrollment::create([
        'student_id' => $otherStudent->id,
        'subject_id' => $otherSubject->id,
        'status' => EnrollmentStatus::Enrolled,
        'requested_at' => now(),
        'enrolled_at' => now(),
    ]);

    $this->actingAs($this->teacher)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('>EZ Enroll</a>', false)
        ->assertDontSee('>Dashboard</a>', false)
        ->assertSee('Students Enrolled in Your Subjects')
        ->assertSee($this->student->name)
        ->assertSee($this->subject->subject_name)
        ->assertSee('Drop Student')
        ->assertSee(route('teacher.enrollments.drop', $enrollment))
        ->assertDontSee('Other Student');
});

test('students can request enrollment during an open term and duplicate requests are rejected', function () {
    $this->actingAs($this->student)
        ->from(route('subjects.index'))
        ->post(route('enrollments.store', $this->subject))
        ->assertRedirect(route('subjects.index'))
        ->assertSessionHas('success', 'Enrollment request submitted.');

    $this->assertDatabaseHas('enrollments', [
        'student_id' => $this->student->id,
        'subject_id' => $this->subject->id,
        'status' => EnrollmentStatus::Pending->value,
    ]);

    $this->actingAs($this->student)
        ->get('/enrollments')
        ->assertNotFound();

    $this->actingAs($this->student)
        ->from(route('subjects.index'))
        ->post(route('enrollments.store', $this->subject))
        ->assertRedirect(route('subjects.index'))
        ->assertSessionHas('error');

    $this->assertDatabaseCount('enrollments', 1);
});

test('students cannot request a subject assigned to a future or inactive term', function () {
    $futureTerm = AcademicTerm::create([
        'academic_year' => '2026-2027',
        'semester' => 'Future Test Term',
        'start_date' => today()->addDay(),
        'end_date' => today()->addMonths(3),
        'is_active' => true,
    ]);
    $this->subject->update(['academic_term_id' => $futureTerm->id]);

    $this->actingAs($this->student)
        ->from(route('subjects.index'))
        ->post(route('enrollments.store', $this->subject))
        ->assertRedirect(route('subjects.index'))
        ->assertSessionHas('error', 'Enrollment for this subject is not currently open.');

    $this->assertDatabaseCount('enrollments', 0);

    $futureTerm->update([
        'start_date' => today()->subDay(),
        'end_date' => today()->addDay(),
        'is_active' => false,
    ]);

    $this->actingAs($this->student)
        ->from(route('subjects.index'))
        ->post(route('enrollments.store', $this->subject))
        ->assertRedirect(route('subjects.index'))
        ->assertSessionHas('error', 'Enrollment for this subject is not currently open.');
});

test('full and inactive subjects cannot be requested', function () {
    $this->subject->update(['capacity' => 1]);
    Enrollment::create([
        'student_id' => User::factory()->create(['role' => 'student'])->id,
        'subject_id' => $this->subject->id,
        'status' => EnrollmentStatus::Enrolled,
        'requested_at' => now(),
        'enrolled_at' => now(),
    ]);

    $this->actingAs($this->student)
        ->from(route('subjects.index'))
        ->post(route('enrollments.store', $this->subject))
        ->assertRedirect(route('subjects.index'))
        ->assertSessionHas('error', 'This subject has reached its enrollment capacity.');

    $this->subject->update(['capacity' => 10, 'is_active' => false]);

    $this->actingAs($this->student)
        ->from(route('subjects.index'))
        ->post(route('enrollments.store', $this->subject))
        ->assertRedirect(route('subjects.index'))
        ->assertSessionHas('error', 'This subject is not available for enrollment.');
});

test('students cannot request an active subject without a teacher owner', function () {
    $unassignedSubject = Subject::create([
        'subject_code' => 'CS102',
        'subject_name' => 'Unassigned Programming',
        'academic_term_id' => $this->academicTerm->id,
        'is_active' => true,
    ]);

    $this->actingAs($this->student)
        ->from(route('subjects.index'))
        ->post(route('enrollments.store', $unassignedSubject))
        ->assertRedirect(route('subjects.index'))
        ->assertSessionHas('error', 'This subject is not available for enrollment.');

    $this->assertDatabaseCount('enrollments', 0);
});

test('students cannot request subjects before completing prerequisites', function () {
    $prerequisite = Subject::create([
        'subject_code' => 'CS100',
        'subject_name' => 'Fundamentals',
        'teacher_id' => $this->teacher->id,
        'academic_term_id' => $this->academicTerm->id,
        'is_active' => true,
    ]);
    $this->subject->prerequisites()->attach($prerequisite->id);

    $this->actingAs($this->student)
        ->from(route('subjects.index'))
        ->post(route('enrollments.store', $this->subject))
        ->assertRedirect(route('subjects.index'))
        ->assertSessionHas('error', 'You must complete the subject prerequisites first.');

    $this->assertDatabaseCount('enrollments', 0);
});

test('all prerequisites must be completed before enrollment is allowed', function () {
    $firstPrerequisite = Subject::create([
        'subject_code' => 'CS100',
        'subject_name' => 'Fundamentals',
        'teacher_id' => $this->teacher->id,
        'academic_term_id' => $this->academicTerm->id,
        'is_active' => true,
    ]);
    $secondPrerequisite = Subject::create([
        'subject_code' => 'MATH100',
        'subject_name' => 'Mathematics',
        'teacher_id' => $this->teacher->id,
        'academic_term_id' => $this->academicTerm->id,
        'is_active' => true,
    ]);
    $this->subject->prerequisites()->attach([$firstPrerequisite->id, $secondPrerequisite->id]);
    Enrollment::create([
        'student_id' => $this->student->id,
        'subject_id' => $firstPrerequisite->id,
        'status' => EnrollmentStatus::Enrolled,
        'requested_at' => now(),
        'enrolled_at' => now(),
    ]);

    $this->actingAs($this->student)
        ->from(route('subjects.index'))
        ->post(route('enrollments.store', $this->subject))
        ->assertRedirect(route('subjects.index'))
        ->assertSessionHas('error', 'You must complete the subject prerequisites first.');
});

test('schedule conflicts block enrollment requests', function () {
    $conflictingSubject = Subject::create([
        'subject_code' => 'CS100',
        'subject_name' => 'Fundamentals',
        'schedule_day' => 'Monday',
        'start_time' => '09:00:00',
        'end_time' => '11:00:00',
        'teacher_id' => $this->teacher->id,
        'academic_term_id' => $this->academicTerm->id,
        'is_active' => true,
    ]);
    Enrollment::create([
        'student_id' => $this->student->id,
        'subject_id' => $conflictingSubject->id,
        'status' => EnrollmentStatus::Enrolled,
        'requested_at' => now(),
        'enrolled_at' => now(),
    ]);

    $this->actingAs($this->student)
        ->from(route('subjects.index'))
        ->post(route('enrollments.store', $this->subject))
        ->assertRedirect(route('subjects.index'))
        ->assertSessionHas('error', 'This subject overlaps with another subject in your schedule.');
});

test('teachers can approve their own pending requests and cannot decide another teacher requests', function () {
    $this->student->update([
        'name' => 'Jordan Student',
        'course' => 'BSCS',
    ]);
    $this->teacher->update(['name' => 'Taylor Teacher']);
    $enrollment = Enrollment::create([
        'student_id' => $this->student->id,
        'subject_id' => $this->subject->id,
        'status' => EnrollmentStatus::Pending,
        'requested_at' => now(),
    ]);

    $otherTeacher = User::factory()->create(['role' => 'teacher']);

    $this->actingAs($this->teacher)
        ->get(route('teacher.enrollments.pending'))
        ->assertOk()
        ->assertSee('href="'.route('dashboard').'"', false)
        ->assertSee('href="'.route('subjects.index').'"', false);

    $this->actingAs($otherTeacher)
        ->patch(route('teacher.enrollments.decide', $enrollment), ['decision' => 'enrolled'])
        ->assertForbidden();

    $this->actingAs($this->teacher)
        ->patch(route('teacher.enrollments.decide', $enrollment), ['decision' => 'enrolled'])
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($enrollment->fresh()->status)->toBe(EnrollmentStatus::Enrolled);
    $this->assertDatabaseHas('enrollments', [
        'id' => $enrollment->id,
        'decided_by' => $this->teacher->id,
    ]);

    $otherStudent = User::factory()->create([
        'role' => 'student',
        'name' => 'Other Student',
    ]);
    $otherEnrollment = Enrollment::create([
        'student_id' => $otherStudent->id,
        'subject_id' => $this->subject->id,
        'status' => EnrollmentStatus::Pending,
        'requested_at' => now(),
    ]);

    $this->actingAs($this->teacher)
        ->patch(route('teacher.enrollments.decide', $otherEnrollment), ['decision' => 'enrolled'])
        ->assertRedirect()
        ->assertSessionHas('success');

    $this->actingAs($this->student)
        ->get(route('drop-logs.index'))
        ->assertOk()
        ->assertSee('Enrollment Approvals')
        ->assertSee('Jordan Student')
        ->assertSee('BSCS')
        ->assertSee('Taylor Teacher')
        ->assertDontSee('Other Student');

    $this->actingAs($this->teacher)
        ->get(route('drop-logs.index'))
        ->assertOk()
        ->assertSee('Jordan Student')
        ->assertSee('BSCS')
        ->assertSee('Other Student');
});

test('teachers cannot submit student enrollment requests', function () {
    $this->actingAs($this->teacher)
        ->post(route('enrollments.store', $this->subject))
        ->assertForbidden();

    $this->assertDatabaseCount('enrollments', 0);
});

test('only pending enrollment requests can be decided', function () {
    $enrollment = Enrollment::create([
        'student_id' => $this->student->id,
        'subject_id' => $this->subject->id,
        'status' => EnrollmentStatus::Rejected,
        'requested_at' => now(),
    ]);

    expect(fn () => app(EnrollmentService::class)->decide(
        $this->teacher,
        $enrollment,
        EnrollmentStatus::Enrolled,
    ))->toThrow(EnrollmentException::class);
});

test('students can drop their own enrollment and drop history is recorded', function () {
    $enrollment = Enrollment::create([
        'student_id' => $this->student->id,
        'subject_id' => $this->subject->id,
        'status' => EnrollmentStatus::Enrolled,
        'requested_at' => now(),
        'enrolled_at' => now(),
    ]);

    $this->actingAs($this->student)
        ->delete(route('enrollments.destroy', $enrollment))
        ->assertRedirect()
        ->assertSessionHas('success', 'Subject dropped successfully.');

    expect($enrollment->fresh()->status)->toBe(EnrollmentStatus::Dropped);
    $this->assertDatabaseHas('drop_logs', [
        'enrollment_id' => $enrollment->id,
        'student_id' => $this->student->id,
        'subject_id' => $this->subject->id,
        'dropped_by' => $this->student->id,
        'dropped_by_role' => 'student',
        'reason' => null,
    ]);
    $this->assertDatabaseHas('audit_logs', [
        'action' => 'enrollment.dropped',
        'entity_id' => $enrollment->id,
        'user_id' => $this->student->id,
    ]);

    $this->actingAs($this->student)
        ->get(route('drop-logs.index'))
        ->assertOk()
        ->assertSee($this->student->name)
        ->assertSee('Computer Science')
        ->assertSee($this->subject->subject_name)
        ->assertSee('Student')
        ->assertSee('<title>EZ Enroll | Log</title>', false)
        ->assertDontSee('My enrollments');
});

test('teachers can drop students from their own subjects and their names are logged', function () {
    $this->student->update(['name' => 'Jordan Student']);
    $this->teacher->update(['name' => 'Taylor Teacher']);
    $enrollment = Enrollment::create([
        'student_id' => $this->student->id,
        'subject_id' => $this->subject->id,
        'status' => EnrollmentStatus::Enrolled,
        'requested_at' => now(),
        'enrolled_at' => now(),
    ]);

    $this->actingAs($this->teacher)
        ->from(route('dashboard'))
        ->delete(route('teacher.enrollments.drop', $enrollment))
        ->assertRedirect(route('dashboard'))
        ->assertSessionHasErrors('reason');

    expect($enrollment->fresh()->status)->toBe(EnrollmentStatus::Enrolled);

    $this->actingAs($this->teacher)
        ->from(route('dashboard'))
        ->delete(route('teacher.enrollments.drop', $enrollment), [
            'reason' => 'Student no longer meets course requirements',
        ])
        ->assertRedirect(route('dashboard'))
        ->assertSessionHas('success', 'Student dropped from the subject.');

    expect($enrollment->fresh()->status)->toBe(EnrollmentStatus::Dropped);
    $this->assertDatabaseHas('drop_logs', [
        'enrollment_id' => $enrollment->id,
        'student_id' => $this->student->id,
        'subject_id' => $this->subject->id,
        'dropped_by' => $this->teacher->id,
        'dropped_by_role' => 'teacher',
        'reason' => 'Student no longer meets course requirements',
    ]);
    $this->assertDatabaseHas('audit_logs', [
        'action' => 'enrollment.dropped',
        'entity_id' => $enrollment->id,
        'user_id' => $this->teacher->id,
    ]);

    $this->actingAs($this->teacher)
        ->get(route('drop-logs.index'))
        ->assertOk()
        ->assertSee('Jordan Student')
        ->assertSee('Computer Science')
        ->assertSee('Taylor Teacher')
        ->assertSee('Teacher');
});

test('dropping an enrollment frees a seat for another student', function () {
    $this->subject->update(['capacity' => 1]);
    $enrollment = Enrollment::create([
        'student_id' => $this->student->id,
        'subject_id' => $this->subject->id,
        'status' => EnrollmentStatus::Enrolled,
        'requested_at' => now(),
        'enrolled_at' => now(),
    ]);
    $anotherStudent = User::factory()->create(['role' => 'student']);

    app(DropService::class)->drop($this->student, $enrollment);

    $this->actingAs($anotherStudent)
        ->from(route('subjects.index'))
        ->post(route('enrollments.store', $this->subject))
        ->assertRedirect(route('subjects.index'))
        ->assertSessionHas('success', 'Enrollment request submitted.');
});

test('students cannot drop another students enrollment', function () {
    $anotherStudent = User::factory()->create(['role' => 'student']);
    $enrollment = Enrollment::create([
        'student_id' => $anotherStudent->id,
        'subject_id' => $this->subject->id,
        'status' => EnrollmentStatus::Enrolled,
        'requested_at' => now(),
        'enrolled_at' => now(),
    ]);

    $this->actingAs($this->student)
        ->delete(route('enrollments.destroy', $enrollment))
        ->assertForbidden();

    expect($enrollment->fresh()->status)->toBe(EnrollmentStatus::Enrolled);
});

test('teachers cannot drop an enrollment from another teachers subject', function () {
    $anotherTeacher = User::factory()->create(['role' => 'teacher']);
    $anotherSubject = Subject::create([
        'subject_code' => 'CS102',
        'subject_name' => 'Other Programming',
        'teacher_id' => $anotherTeacher->id,
        'academic_term_id' => $this->academicTerm->id,
        'is_active' => true,
    ]);
    $enrollment = Enrollment::create([
        'student_id' => $this->student->id,
        'subject_id' => $anotherSubject->id,
        'status' => EnrollmentStatus::Enrolled,
        'requested_at' => now(),
        'enrolled_at' => now(),
    ]);

    $this->actingAs($this->teacher)
        ->delete(route('teacher.enrollments.drop', $enrollment), ['reason' => 'Not authorized'])
        ->assertForbidden();

    expect($enrollment->fresh()->status)->toBe(EnrollmentStatus::Enrolled);
    $this->assertDatabaseMissing('drop_logs', ['enrollment_id' => $enrollment->id]);
});

test('pending requests can be cancelled without creating drop logs', function () {
    $enrollment = Enrollment::create([
        'student_id' => $this->student->id,
        'subject_id' => $this->subject->id,
        'status' => EnrollmentStatus::Pending,
        'requested_at' => now(),
    ]);

    $this->actingAs($this->student)
        ->delete(route('enrollments.destroy', $enrollment))
        ->assertRedirect()
        ->assertSessionHas('success', 'Enrollment request cancelled.');

    $this->assertDatabaseMissing('enrollments', ['id' => $enrollment->id]);
    $this->assertDatabaseMissing('drop_logs', ['enrollment_id' => $enrollment->id]);
    $this->assertDatabaseHas('audit_logs', [
        'action' => 'enrollment.cancelled',
        'entity_id' => $enrollment->id,
    ]);
});

test('drop logging failure rolls back the enrollment drop and drop log', function () {
    $enrollment = Enrollment::create([
        'student_id' => $this->student->id,
        'subject_id' => $this->subject->id,
        'status' => EnrollmentStatus::Enrolled,
        'requested_at' => now(),
        'enrolled_at' => now(),
    ]);

    AuditLog::creating(function (): void {
        throw new RuntimeException('Audit storage unavailable.');
    });

    expect(fn () => app(DropService::class)->drop($this->student, $enrollment))
        ->toThrow(RuntimeException::class, 'Audit storage unavailable.');

    expect($enrollment->fresh()->status)->toBe(EnrollmentStatus::Enrolled);
    $this->assertDatabaseMissing('drop_logs', ['enrollment_id' => $enrollment->id]);
});
