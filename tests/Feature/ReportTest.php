<?php

use App\Enums\EnrollmentStatus;
use App\Models\DropLog;
use App\Models\Enrollment;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('teachers can view their enrollment report and print controls', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $student = User::factory()->create(['role' => 'student']);
    $subject = Subject::create([
        'subject_code' => 'CS101',
        'subject_name' => 'Programming',
        'capacity' => 3,
        'teacher_id' => $teacher->id,
        'is_active' => true,
    ]);
    $otherTeacher = User::factory()->create(['role' => 'teacher']);
    Subject::create([
        'subject_code' => 'CS999',
        'subject_name' => 'Other Teacher Subject',
        'capacity' => 5,
        'teacher_id' => $otherTeacher->id,
        'is_active' => true,
    ]);

    Enrollment::create([
        'student_id' => $student->id,
        'subject_id' => $subject->id,
        'status' => EnrollmentStatus::Enrolled,
        'requested_at' => now(),
        'enrolled_at' => now(),
    ]);
    Enrollment::create([
        'student_id' => User::factory()->create(['role' => 'student'])->id,
        'subject_id' => $subject->id,
        'status' => EnrollmentStatus::Pending,
        'requested_at' => now(),
    ]);

    $this->actingAs($teacher)
        ->get(route('reports.index'))
        ->assertOk()
        ->assertSee('Enrollment Per Subject')
        ->assertSee('CS101')
        ->assertSee('Currently Enrolled')
        ->assertSee('Print Reports')
        ->assertDontSee('CS999');
});

test('drop report applies inclusive date filters and only includes the teacher own subjects', function () {
    $teacher = User::factory()->create([
        'role' => 'teacher',
        'name' => 'Taylor Teacher',
    ]);
    $subject = Subject::create([
        'subject_code' => 'CS101',
        'subject_name' => 'Programming',
        'teacher_id' => $teacher->id,
        'is_active' => true,
    ]);
    $otherTeacher = User::factory()->create(['role' => 'teacher']);
    $otherSubject = Subject::create([
        'subject_code' => 'CS999',
        'subject_name' => 'Other Teacher Subject',
        'teacher_id' => $otherTeacher->id,
        'is_active' => true,
    ]);

    $includedStudent = User::factory()->create([
        'role' => 'student',
        'name' => 'Included Student',
        'course' => 'BSCS',
    ]);
    $includedEnrollment = Enrollment::create([
        'student_id' => $includedStudent->id,
        'subject_id' => $subject->id,
        'status' => EnrollmentStatus::Dropped,
        'requested_at' => now(),
    ]);
    DropLog::create([
        'enrollment_id' => $includedEnrollment->id,
        'student_id' => $includedStudent->id,
        'subject_id' => $subject->id,
        'dropped_by' => $teacher->id,
        'dropped_by_role' => 'teacher',
        'reason' => 'Schedule conflict',
        'dropped_at' => '2026-11-20 23:59:59',
    ]);

    $outsideDateStudent = User::factory()->create([
        'role' => 'student',
        'name' => 'Outside Date Student',
    ]);
    $outsideDateEnrollment = Enrollment::create([
        'student_id' => $outsideDateStudent->id,
        'subject_id' => $subject->id,
        'status' => EnrollmentStatus::Dropped,
        'requested_at' => now(),
    ]);
    DropLog::create([
        'enrollment_id' => $outsideDateEnrollment->id,
        'student_id' => $outsideDateStudent->id,
        'subject_id' => $subject->id,
        'dropped_by' => $teacher->id,
        'dropped_by_role' => 'teacher',
        'reason' => 'Outside date range',
        'dropped_at' => '2026-11-21 09:00:00',
    ]);

    $otherTeacherStudent = User::factory()->create([
        'role' => 'student',
        'name' => 'Other Teacher Student',
    ]);
    $otherTeacherEnrollment = Enrollment::create([
        'student_id' => $otherTeacherStudent->id,
        'subject_id' => $otherSubject->id,
        'status' => EnrollmentStatus::Dropped,
        'requested_at' => now(),
    ]);
    DropLog::create([
        'enrollment_id' => $otherTeacherEnrollment->id,
        'student_id' => $otherTeacherStudent->id,
        'subject_id' => $otherSubject->id,
        'dropped_by' => $otherTeacher->id,
        'dropped_by_role' => 'teacher',
        'reason' => 'Other teacher subject',
        'dropped_at' => '2026-11-15 09:00:00',
    ]);

    $this->actingAs($teacher)
        ->get(route('reports.index', ['from' => '2026-11-10', 'to' => '2026-11-20']))
        ->assertOk()
        ->assertSee('Included Student')
        ->assertSee('BSCS')
        ->assertSee('Taylor Teacher')
        ->assertSee('Schedule conflict')
        ->assertDontSee('Outside Date Student')
        ->assertDontSee('Other Teacher Student')
        ->assertDontSee('CS999');
});

test('enrollment report applies the selected dates to current enrollment counts', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $subject = Subject::create([
        'subject_code' => 'CS101',
        'subject_name' => 'Programming',
        'capacity' => 10,
        'teacher_id' => $teacher->id,
        'is_active' => true,
    ]);

    foreach ([
        ['name' => 'Inside Date Range', 'enrolled_at' => '2026-11-15 09:00:00'],
        ['name' => 'Outside Date Range', 'enrolled_at' => '2026-11-21 09:00:00'],
    ] as $row) {
        Enrollment::create([
            'student_id' => User::factory()->create([
                'role' => 'student',
                'name' => $row['name'],
            ])->id,
            'subject_id' => $subject->id,
            'status' => EnrollmentStatus::Enrolled,
            'requested_at' => $row['enrolled_at'],
            'enrolled_at' => $row['enrolled_at'],
        ]);
    }

    $this->actingAs($teacher)
        ->get(route('reports.index', ['from' => '2026-11-10', 'to' => '2026-11-20']))
        ->assertOk()
        ->assertSeeInOrder(['CS101', 'Programming', '1', '10', '9'])
        ->assertSee('name="from" type="date" value="2026-11-10"', false)
        ->assertSee('name="to" type="date" value="2026-11-20"', false);
});

test('students cannot access teacher reports', function () {
    $student = User::factory()->create(['role' => 'student']);

    $this->actingAs($student)
        ->get(route('reports.index'))
        ->assertForbidden();
});

test('drop report rejects a date range whose start is after its end', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);

    $this->actingAs($teacher)
        ->get(route('reports.index', ['from' => '2026-11-20', 'to' => '2026-11-10']))
        ->assertSessionHasErrors('to');
});
