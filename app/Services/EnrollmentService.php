<?php

namespace App\Services;

use App\Domain\Enrollment\EnrollmentException;
use App\Domain\Enrollment\EnrollmentRuleInterface;
use App\Domain\Enrollment\Rules\AcademicTermRule;
use App\Domain\Enrollment\Rules\ActiveSubjectRule;
use App\Domain\Enrollment\Rules\CapacityRule;
use App\Domain\Enrollment\Rules\DuplicateEnrollmentRule;
use App\Domain\Enrollment\Rules\PrerequisiteRule;
use App\Domain\Enrollment\Rules\ScheduleConflictRule;
use App\Enums\EnrollmentStatus;
use App\Models\AuditLog;
use App\Models\Enrollment;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    public function request(User $student, Subject $subject): Enrollment
    {
        if ($student->role !== 'student') {
            throw new EnrollmentException('Only students can request enrollment.');
        }

        return DB::transaction(function () use ($student, $subject): Enrollment {
            $subject = Subject::query()->lockForUpdate()->findOrFail($subject->id);

            foreach ($this->requestRules() as $rule) {
                $rule->check($student, $subject);
            }

            $enrollment = Enrollment::create([
                'student_id' => $student->id,
                'subject_id' => $subject->id,
                'status' => EnrollmentStatus::Pending,
                'requested_at' => now(),
            ]);

            AuditLog::create([
                'user_id' => $student->id,
                'action' => 'enrollment.requested',
                'entity_type' => 'enrollment',
                'entity_id' => $enrollment->id,
                'details' => ['subject_id' => $subject->id],
            ]);

            return $enrollment;
        });
    }

    public function decide(User $teacher, Enrollment $enrollment, EnrollmentStatus $decision): Enrollment
    {
        if ($teacher->role !== 'teacher') {
            throw new EnrollmentException('Only teachers can decide enrollment requests.');
        }

        if (! in_array($decision, [EnrollmentStatus::Enrolled, EnrollmentStatus::Rejected], true)) {
            throw new EnrollmentException('The requested enrollment decision is not valid.');
        }

        return DB::transaction(function () use ($teacher, $enrollment, $decision): Enrollment {
            $enrollment = Enrollment::query()->lockForUpdate()->findOrFail($enrollment->id);

            if ($enrollment->status !== EnrollmentStatus::Pending) {
                throw new EnrollmentException('Only pending enrollment requests can be decided.');
            }

            $subject = Subject::query()->lockForUpdate()->findOrFail($enrollment->subject_id);

            if ($subject->teacher_id !== $teacher->id) {
                throw new EnrollmentException('You can only manage enrollment requests for your own subjects.');
            }

            if ($decision === EnrollmentStatus::Enrolled) {
                $student = $enrollment->student;

                foreach ($this->approvalRules() as $rule) {
                    $rule->check($student, $subject);
                }
            }

            $enrollment->forceFill([
                'status' => $decision,
                'decided_by' => $teacher->id,
                'decided_at' => now(),
                'enrolled_at' => $decision === EnrollmentStatus::Enrolled ? now() : null,
            ])->save();

            AuditLog::create([
                'user_id' => $teacher->id,
                'action' => 'enrollment.'.$decision->value,
                'entity_type' => 'enrollment',
                'entity_id' => $enrollment->id,
                'details' => [
                    'student_id' => $enrollment->student_id,
                    'subject_id' => $subject->id,
                ],
            ]);

            return $enrollment;
        });
    }

    /**
     * @return list<EnrollmentRuleInterface>
     */
    private function requestRules(): array
    {
        return [
            new ActiveSubjectRule,
            new AcademicTermRule,
            new CapacityRule,
            new PrerequisiteRule,
            new ScheduleConflictRule,
            new DuplicateEnrollmentRule,
        ];
    }

    /**
     * @return list<EnrollmentRuleInterface>
     */
    private function approvalRules(): array
    {
        return [
            new ActiveSubjectRule,
            new AcademicTermRule,
            new CapacityRule,
            new PrerequisiteRule,
            new ScheduleConflictRule,
        ];
    }
}
