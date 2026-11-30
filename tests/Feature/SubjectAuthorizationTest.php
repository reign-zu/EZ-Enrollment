<?php

use App\Enums\EnrollmentStatus;
use App\Models\AcademicTerm;
use App\Models\Enrollment;
use App\Models\Subject;
use App\Models\User;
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
});

test('students can search and filter subjects while pagination keeps filters', function () {
    $student = User::factory()->create(['role' => 'student']);
    $teacher = User::factory()->create(['role' => 'teacher']);
    Subject::create([
        'subject_code' => 'CS101',
        'subject_name' => 'Programming Fundamentals',
        'teacher_id' => $teacher->id,
        'academic_term_id' => $this->academicTerm->id,
        'is_active' => true,
    ]);
    Subject::create([
        'subject_code' => 'MATH101',
        'subject_name' => 'College Algebra',
        'teacher_id' => $teacher->id,
        'academic_term_id' => $this->academicTerm->id,
        'is_active' => true,
    ]);

    $this->actingAs($student)
        ->get(route('subjects.index', [
            'search' => 'Programming',
            'academic_term_id' => $this->academicTerm->id,
            'availability' => 'available',
        ]))
        ->assertOk()
        ->assertSee('Programming Fundamentals')
        ->assertDontSee('College Algebra')
        ->assertSee('value="Programming"', false)
        ->assertSee('name="academic_term_id"', false);
});

test('students see future-term subjects as not available yet without a request action', function () {
    $student = User::factory()->create(['role' => 'student']);
    $teacher = User::factory()->create(['role' => 'teacher']);
    $futureTerm = AcademicTerm::create([
        'academic_year' => '2026-2027',
        'semester' => 'Future Test Term',
        'start_date' => today()->addDay(),
        'end_date' => today()->addMonths(3),
        'is_active' => true,
    ]);
    $subject = Subject::create([
        'subject_code' => 'CS202',
        'subject_name' => 'Future Web Programming',
        'teacher_id' => $teacher->id,
        'academic_term_id' => $futureTerm->id,
        'is_active' => true,
    ]);

    $this->actingAs($student)
        ->get(route('subjects.index'))
        ->assertOk()
        ->assertSee('2026-2027 — Future Test Term')
        ->assertSee('Not available yet')
        ->assertDontSee('action="'.route('enrollments.store', $subject).'"', false);
});

test('students can browse active subjects but do not see management controls', function () {
    $student = User::factory()->create(['role' => 'student']);
    $teacher = User::factory()->create([
        'role' => 'teacher',
        'name' => 'Taylor Teacher',
    ]);
    $subject = Subject::create([
        'subject_code' => 'CS101',
        'subject_name' => 'Programming',
        'teacher_id' => $teacher->id,
        'academic_term_id' => $this->academicTerm->id,
        'is_active' => true,
    ]);

    $this->actingAs($student)
        ->get(route('subjects.index'))
        ->assertOk()
        ->assertSee('href="'.route('dashboard').'"', false)
        ->assertSee('Request Enrollment')
        ->assertSee('Offered By')
        ->assertSee('Taylor Teacher')
        ->assertDontSee('Add New Subject')
        ->assertDontSee('>Edit</a>', false);

    $this->actingAs($student)
        ->get(route('subjects.show', $subject))
        ->assertOk();
});

test('enrolled students can drop subjects directly from the subject list', function () {
    $student = User::factory()->create(['role' => 'student']);
    $teacher = User::factory()->create([
        'role' => 'teacher',
        'name' => 'Taylor Teacher',
    ]);
    $subject = Subject::create([
        'subject_code' => 'CS101',
        'subject_name' => 'Programming',
        'teacher_id' => $teacher->id,
        'academic_term_id' => $this->academicTerm->id,
        'is_active' => true,
    ]);
    Subject::create([
        'subject_code' => 'CS102',
        'subject_name' => 'Data Structures',
        'teacher_id' => $teacher->id,
        'academic_term_id' => $this->academicTerm->id,
        'is_active' => true,
    ]);
    $enrollment = Enrollment::create([
        'student_id' => $student->id,
        'subject_id' => $subject->id,
        'status' => EnrollmentStatus::Enrolled,
        'requested_at' => now(),
        'enrolled_at' => now(),
    ]);

    $this->actingAs($student)
        ->get(route('subjects.index'))
        ->assertOk()
        ->assertSeeInOrder([
            'Enrolled Subjects',
            'Programming',
            'Drop Subject',
            'Request Enrollment',
            'Data Structures',
        ])
        ->assertSee('Taylor Teacher')
        ->assertSee('action="'.route('enrollments.destroy', $enrollment).'"', false)
        ->assertSee("onsubmit=\"return confirm('Are you sure you want to drop this subject?')\"", false)
        ->assertDontSee('name="reason"', false)
        ->assertDontSee('action="'.route('enrollments.store', $subject).'"', false);

    $this->actingAs($student)
        ->get('/enrollments')
        ->assertNotFound();
});

test('pending students can cancel requests directly from the subject list', function () {
    $student = User::factory()->create(['role' => 'student']);
    $teacher = User::factory()->create(['role' => 'teacher']);
    $subject = Subject::create([
        'subject_code' => 'CS101',
        'subject_name' => 'Programming',
        'teacher_id' => $teacher->id,
        'academic_term_id' => $this->academicTerm->id,
        'is_active' => true,
    ]);
    $enrollment = Enrollment::create([
        'student_id' => $student->id,
        'subject_id' => $subject->id,
        'status' => EnrollmentStatus::Pending,
        'requested_at' => now(),
    ]);

    $this->actingAs($student)
        ->get(route('subjects.index'))
        ->assertOk()
        ->assertSee('Pending teacher approval')
        ->assertSee('Cancel Request')
        ->assertSee('Request Enrollment')
        ->assertSee('action="'.route('enrollments.destroy', $enrollment).'"', false)
        ->assertDontSee('action="'.route('enrollments.store', $subject).'"', false)
        ->assertDontSee('Drop Subject');
});

test('students cannot view active subjects without a teacher owner', function () {
    $student = User::factory()->create(['role' => 'student']);
    $subject = Subject::create([
        'subject_code' => 'CS101',
        'subject_name' => 'Unassigned Programming',
        'academic_term_id' => $this->academicTerm->id,
        'is_active' => true,
    ]);

    $this->actingAs($student)
        ->get(route('subjects.index'))
        ->assertOk()
        ->assertDontSee('Unassigned Programming');

    $this->actingAs($student)
        ->get(route('subjects.show', $subject))
        ->assertForbidden();
});

test('students cannot access subject create edit update or delete actions', function () {
    $student = User::factory()->create(['role' => 'student']);
    $teacher = User::factory()->create(['role' => 'teacher']);
    $subject = Subject::create([
        'subject_code' => 'CS101',
        'subject_name' => 'Programming',
        'teacher_id' => $teacher->id,
        'academic_term_id' => $this->academicTerm->id,
    ]);

    $this->actingAs($student)->get(route('subjects.create'))->assertForbidden();
    $this->actingAs($student)->post(route('subjects.store'), [
        'subject_code' => 'CS102',
        'subject_name' => 'Networks',
    ])->assertForbidden();
    $this->actingAs($student)->get(route('subjects.edit', $subject))->assertForbidden();
    $this->actingAs($student)->put(route('subjects.update', $subject), [
        'subject_code' => 'CS101',
        'subject_name' => 'Changed',
    ])->assertForbidden();
    $this->actingAs($student)->delete(route('subjects.destroy', $subject))->assertForbidden();
});

test('teachers create subjects assigned to themselves', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $anotherTerm = AcademicTerm::create([
        'academic_year' => '2026-2027',
        'semester' => 'Future Test Term',
        'start_date' => today()->addMonth(),
        'end_date' => today()->addMonths(4),
        'is_active' => false,
    ]);

    $this->actingAs($teacher)
        ->post(route('subjects.store'), [
            'subject_code' => 'CS101',
            'subject_name' => 'Programming',
            'description' => 'Intro programming',
            'units' => 3,
            'capacity' => 30,
            'schedule_day' => 'Monday',
            'start_time' => '08:00',
            'end_time' => '10:00',
            'academic_term_id' => $anotherTerm->id,
            'is_active' => '1',
        ])
        ->assertRedirect(route('subjects.index'));

    $this->assertDatabaseHas('subjects', [
        'subject_code' => 'CS101',
        'teacher_id' => $teacher->id,
        'academic_term_id' => $anotherTerm->id,
    ]);
});

test('teachers cannot edit or delete subjects owned by another teacher', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $anotherTeacher = User::factory()->create(['role' => 'teacher']);
    $subject = Subject::create([
        'subject_code' => 'CS101',
        'subject_name' => 'Programming',
        'teacher_id' => $anotherTeacher->id,
        'academic_term_id' => $this->academicTerm->id,
    ]);

    $this->actingAs($teacher)->get(route('subjects.edit', $subject))->assertForbidden();
    $this->actingAs($teacher)->put(route('subjects.update', $subject), [
        'subject_code' => 'CS101',
        'subject_name' => 'Changed',
    ])->assertForbidden();
    $this->actingAs($teacher)->delete(route('subjects.destroy', $subject))->assertForbidden();

    $this->assertDatabaseHas('subjects', [
        'id' => $subject->id,
        'subject_name' => 'Programming',
    ]);
});

test('teachers can edit and delete subjects they own', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $subject = Subject::create([
        'subject_code' => 'CS101',
        'subject_name' => 'Programming',
        'teacher_id' => $teacher->id,
        'academic_term_id' => $this->academicTerm->id,
        'units' => 3,
        'capacity' => 30,
        'schedule_day' => 'Monday',
        'start_time' => '08:00:00',
        'end_time' => '10:00:00',
        'is_active' => true,
    ]);

    $this->actingAs($teacher)
        ->put(route('subjects.update', $subject), [
            'subject_code' => 'CS101',
            'subject_name' => 'Updated Programming',
            'description' => null,
            'units' => 3,
            'capacity' => 30,
            'schedule_day' => 'Monday',
            'start_time' => '08:00',
            'end_time' => '10:00',
            'academic_term_id' => $this->academicTerm->id,
            'is_active' => '1',
        ])
        ->assertRedirect(route('subjects.index'));

    $this->assertDatabaseHas('subjects', [
        'id' => $subject->id,
        'subject_name' => 'Updated Programming',
    ]);

    $this->actingAs($teacher)
        ->delete(route('subjects.destroy', $subject))
        ->assertRedirect(route('subjects.index'));

    $this->assertDatabaseMissing('subjects', ['id' => $subject->id]);
});

test('teachers only see and view subjects they own', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $anotherTeacher = User::factory()->create(['role' => 'teacher']);
    $subject = Subject::create([
        'subject_code' => 'CS101',
        'subject_name' => 'Programming',
        'teacher_id' => $anotherTeacher->id,
        'academic_term_id' => $this->academicTerm->id,
    ]);

    $this->actingAs($teacher)
        ->get(route('subjects.index'))
        ->assertOk()
        ->assertDontSee('CS101');

    $this->actingAs($teacher)
        ->get(route('subjects.show', $subject))
        ->assertForbidden();
});
