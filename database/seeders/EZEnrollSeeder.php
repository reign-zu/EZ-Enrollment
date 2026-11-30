<?php

namespace Database\Seeders;

use App\Models\AcademicTerm;
use App\Models\AuditLog;
use App\Models\DropLog;
use App\Models\Enrollment;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EZEnrollSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $currentTerm = AcademicTerm::firstOrCreate(
            [
                'academic_year' => '2026-2027',
                'semester' => 'First Semester',
            ],
            [
                'start_date' => today()->subMonth()->toDateString(),
                'end_date' => today()->addMonth()->toDateString(),
                'is_active' => true,
            ],
        );
        $futureTerm = AcademicTerm::firstOrCreate(
            [
                'academic_year' => '2026-2027',
                'semester' => 'Second Semester',
            ],
            [
                'start_date' => today()->addMonths(2)->toDateString(),
                'end_date' => today()->addMonths(5)->toDateString(),
                'is_active' => false,
            ],
        );

        $teacher = User::firstOrCreate(
            ['email' => 'teacher.one@example.test'],
            [
                'name' => 'Taylor Teacher',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'course' => null,
                'is_active' => true,
            ],
        );

        $secondTeacher = User::firstOrCreate(
            ['email' => 'teacher.two@example.test'],
            [
                'name' => 'Jordan Teacher',
                'password' => Hash::make('password'),
                'role' => 'teacher',
                'course' => null,
                'is_active' => true,
            ],
        );

        $students = collect([
            ['name' => 'Alex Student', 'email' => 'student.one@example.test', 'course' => 'Computer Science'],
            ['name' => 'Sam Student', 'email' => 'student.two@example.test', 'course' => 'Computer Science'],
            ['name' => 'Casey Student', 'email' => 'student.three@example.test', 'course' => 'Information Technology'],
        ])->mapWithKeys(function (array $student): array {
            $user = User::firstOrCreate(
                ['email' => $student['email']],
                [
                    'name' => $student['name'],
                    'password' => Hash::make('password'),
                    'role' => 'student',
                    'course' => $student['course'],
                    'is_active' => true,
                ],
            );

            return [$student['email'] => $user];
        });

        $subjectRows = [
            ['subject_code' => 'CS101', 'subject_name' => 'Object-Oriented Programming', 'units' => 3, 'capacity' => 30, 'schedule_day' => 'Monday', 'start_time' => '08:00:00', 'end_time' => '10:00:00'],
            ['subject_code' => 'CS102', 'subject_name' => 'Data Structures', 'units' => 3, 'capacity' => 30, 'schedule_day' => 'Tuesday', 'start_time' => '08:00:00', 'end_time' => '10:00:00'],
            ['subject_code' => 'CS103', 'subject_name' => 'Database Fundamentals', 'units' => 3, 'capacity' => 25, 'schedule_day' => 'Monday', 'start_time' => '10:00:00', 'end_time' => '12:00:00'],
            ['subject_code' => 'ENG101', 'subject_name' => 'Academic Communication', 'units' => 3, 'capacity' => 35, 'schedule_day' => 'Wednesday', 'start_time' => '08:00:00', 'end_time' => '10:00:00'],
            ['subject_code' => 'MATH101', 'subject_name' => 'College Algebra', 'units' => 3, 'capacity' => 35, 'schedule_day' => 'Tuesday', 'start_time' => '10:00:00', 'end_time' => '12:00:00'],
            ['subject_code' => 'MATH201', 'subject_name' => 'Discrete Mathematics', 'units' => 3, 'capacity' => 25, 'schedule_day' => 'Wednesday', 'start_time' => '10:00:00', 'end_time' => '12:00:00'],
            ['subject_code' => 'CS201', 'subject_name' => 'Web Programming', 'units' => 3, 'capacity' => 25, 'schedule_day' => 'Thursday', 'start_time' => '08:00:00', 'end_time' => '10:00:00'],
            ['subject_code' => 'CS202', 'subject_name' => 'Computer Networks', 'units' => 3, 'capacity' => 25, 'schedule_day' => 'Thursday', 'start_time' => '10:00:00', 'end_time' => '12:00:00'],
            ['subject_code' => 'HIST101', 'subject_name' => 'Modern History', 'units' => 3, 'capacity' => 35, 'schedule_day' => 'Friday', 'start_time' => '08:00:00', 'end_time' => '10:00:00'],
            ['subject_code' => 'CS301', 'subject_name' => 'Software Engineering', 'units' => 3, 'capacity' => 20, 'schedule_day' => 'Friday', 'start_time' => '10:00:00', 'end_time' => '12:00:00'],
        ];

        $subjects = collect($subjectRows)->mapWithKeys(function (array $attributes, int $index) use ($teacher, $secondTeacher, $currentTerm, $futureTerm): array {
            $attributes['teacher_id'] = $index < 5 ? $teacher->id : $secondTeacher->id;
            $attributes['academic_term_id'] = $index < 9 ? $currentTerm->id : $futureTerm->id;
            $attributes['is_active'] = true;

            $subject = Subject::firstOrCreate(
                ['subject_code' => $attributes['subject_code']],
                $attributes,
            );

            if ($subject->academic_term_id === null) {
                $subject->update(['academic_term_id' => $attributes['academic_term_id']]);
            }

            return [$subject->subject_code => $subject];
        });

        foreach ([
            'CS102' => ['CS101'],
            'MATH201' => ['MATH101'],
            'CS201' => ['CS101'],
            'CS301' => ['CS201'],
        ] as $subjectCode => $prerequisiteCodes) {
            $subjects[$subjectCode]->prerequisites()->syncWithoutDetaching(
                $subjects->only($prerequisiteCodes)->pluck('id'),
            );
        }

        $enrollmentRows = [
            [
                'student' => 'student.one@example.test',
                'subject' => 'CS101',
                'status' => 'enrolled',
                'decided_by' => $teacher->id,
                'days_ago' => 20,
            ],
            [
                'student' => 'student.two@example.test',
                'subject' => 'CS101',
                'status' => 'enrolled',
                'decided_by' => $teacher->id,
                'days_ago' => 18,
            ],
            [
                'student' => 'student.two@example.test',
                'subject' => 'CS102',
                'status' => 'pending',
                'decided_by' => null,
                'days_ago' => 2,
            ],
            [
                'student' => 'student.three@example.test',
                'subject' => 'ENG101',
                'status' => 'rejected',
                'decided_by' => $secondTeacher->id,
                'days_ago' => 8,
            ],
            [
                'student' => 'student.one@example.test',
                'subject' => 'CS202',
                'status' => 'dropped',
                'decided_by' => $teacher->id,
                'days_ago' => 12,
                'dropped_by' => $students['student.one@example.test'],
            ],
            [
                'student' => 'student.three@example.test',
                'subject' => 'HIST101',
                'status' => 'dropped',
                'decided_by' => $secondTeacher->id,
                'days_ago' => 5,
                'dropped_by' => $secondTeacher,
            ],
        ];

        foreach ($enrollmentRows as $row) {
            $student = $students[$row['student']];
            $subject = $subjects[$row['subject']];
            $requestedAt = now()->subDays($row['days_ago']);

            $enrollment = Enrollment::firstOrCreate(
                [
                    'student_id' => $student->id,
                    'subject_id' => $subject->id,
                ],
                [
                    'status' => $row['status'],
                    'requested_at' => $requestedAt,
                    'decided_at' => $row['decided_by'] ? $requestedAt->copy()->addDay() : null,
                    'decided_by' => $row['decided_by'],
                    'enrolled_at' => in_array($row['status'], ['enrolled', 'dropped'], true)
                        ? $requestedAt->copy()->addDay()
                        : null,
                ],
            );

            if ($enrollment->status !== 'dropped') {
                continue;
            }

            $actor = $row['dropped_by'];

            DropLog::firstOrCreate(
                ['enrollment_id' => $enrollment->id],
                [
                    'student_id' => $student->id,
                    'subject_id' => $subject->id,
                    'dropped_by' => $actor->id,
                    'dropped_by_role' => $actor->role,
                    'reason' => 'Sample drop entry for demonstration.',
                    'dropped_at' => $requestedAt->copy()->addDays(2),
                ],
            );

            AuditLog::firstOrCreate(
                [
                    'action' => 'enrollment.dropped',
                    'entity_type' => 'enrollment',
                    'entity_id' => $enrollment->id,
                ],
                [
                    'user_id' => $actor->id,
                    'details' => [
                        'student_id' => $student->id,
                        'subject_id' => $subject->id,
                        'dropped_by_role' => $actor->role,
                    ],
                    'description' => 'Sample enrollment drop.',
                ],
            );
        }
    }
}
