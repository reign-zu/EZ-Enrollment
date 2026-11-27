<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasColumn('users', 'course')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('course')->nullable();
            });
        }

        if (! Schema::hasColumn('users', 'is_active')) {
            Schema::table('users', function (Blueprint $table) {
                $table->boolean('is_active')->default(true);
            });
        }

        if (! Schema::hasColumn('subjects', 'units')) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->unsignedTinyInteger('units')->default(3);
            });
        }

        if (! Schema::hasColumn('subjects', 'capacity')) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->unsignedSmallInteger('capacity')->default(30);
            });
        }

        if (! Schema::hasColumn('subjects', 'schedule_day')) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->string('schedule_day')->nullable();
            });
        }

        if (! Schema::hasColumn('subjects', 'start_time')) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->time('start_time')->nullable();
            });
        }

        if (! Schema::hasColumn('subjects', 'end_time')) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->time('end_time')->nullable();
            });
        }

        if (! Schema::hasColumn('subjects', 'teacher_id')) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->foreignId('teacher_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }

        if (! Schema::hasColumn('subjects', 'is_active')) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->boolean('is_active')->default(true);
            });
        }

        if (! Schema::hasColumn('enrollments', 'student_id')) {
            Schema::table('enrollments', function (Blueprint $table) {
                $table->foreignId('student_id')
                    ->constrained('users')
                    ->cascadeOnDelete();
            });
        }

        if (! Schema::hasColumn('enrollments', 'subject_id')) {
            Schema::table('enrollments', function (Blueprint $table) {
                $table->foreignId('subject_id')
                    ->constrained('subjects')
                    ->cascadeOnDelete();
            });
        }

        if (! Schema::hasColumn('enrollments', 'decided_by')) {
            Schema::table('enrollments', function (Blueprint $table) {
                $table->foreignId('decided_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }

        if (! Schema::hasColumn('enrollments', 'status')) {
            Schema::table('enrollments', function (Blueprint $table) {
                $table->string('status')->default('pending');
            });
        }

        if (! Schema::hasColumn('enrollments', 'requested_at')) {
            Schema::table('enrollments', function (Blueprint $table) {
                $table->timestamp('requested_at')->useCurrent();
            });
        }

        if (! Schema::hasColumn('enrollments', 'decided_at')) {
            Schema::table('enrollments', function (Blueprint $table) {
                $table->timestamp('decided_at')->nullable();
            });
        }

        if (! Schema::hasColumn('enrollments', 'enrolled_at')) {
            Schema::table('enrollments', function (Blueprint $table) {
                $table->timestamp('enrolled_at')->nullable();
            });
        }

        if (! Schema::hasColumn('enrollments', 'academic_term_id')) {
            Schema::table('enrollments', function (Blueprint $table) {
                $table->foreignId('academic_term_id')
                    ->nullable()
                    ->constrained('academic_terms')
                    ->restrictOnDelete();
            });
        }

        foreach (Schema::getIndexes('enrollments') as $index) {
            if (
                $index['unique']
                && $index['columns'] === ['student_id', 'subject_id', 'academic_term_id']
            ) {
                Schema::table('enrollments', function (Blueprint $table) use ($index) {
                    $table->dropUnique($index['name']);
                });
            }
        }

        if (! Schema::hasColumn('audit_logs', 'user_id')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->foreignId('user_id')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }

        if (! Schema::hasColumn('audit_logs', 'action')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->string('action')->default('legacy');
            });
        }

        if (! Schema::hasColumn('audit_logs', 'entity_type')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->string('entity_type')->nullable();
            });
        }

        if (! Schema::hasColumn('audit_logs', 'entity_id')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->unsignedBigInteger('entity_id')->nullable();
            });
        }

        if (! Schema::hasColumn('audit_logs', 'details')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->json('details')->nullable();
            });
        }

        if (! Schema::hasColumn('audit_logs', 'description')) {
            Schema::table('audit_logs', function (Blueprint $table) {
                $table->text('description')->nullable();
            });
        }

        if (! Schema::hasColumn('drop_requests', 'enrollment_id')) {
            Schema::table('drop_requests', function (Blueprint $table) {
                $table->unsignedBigInteger('enrollment_id');
            });
        }

        if (! Schema::hasColumn('drop_requests', 'student_id')) {
            Schema::table('drop_requests', function (Blueprint $table) {
                $table->foreignId('student_id')
                    ->constrained('users')
                    ->cascadeOnDelete();
            });
        }

        if (! Schema::hasColumn('drop_requests', 'reviewed_by')) {
            Schema::table('drop_requests', function (Blueprint $table) {
                $table->foreignId('reviewed_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
            });
        }

        if (! Schema::hasColumn('drop_requests', 'reason')) {
            Schema::table('drop_requests', function (Blueprint $table) {
                $table->text('reason');
            });
        }

        if (! Schema::hasColumn('drop_requests', 'status')) {
            Schema::table('drop_requests', function (Blueprint $table) {
                $table->string('status')->default('pending');
            });
        }

        if (! Schema::hasColumn('drop_requests', 'teacher_remarks')) {
            Schema::table('drop_requests', function (Blueprint $table) {
                $table->text('teacher_remarks')->nullable();
            });
        }

        if (! Schema::hasColumn('drop_requests', 'reviewed_at')) {
            Schema::table('drop_requests', function (Blueprint $table) {
                $table->timestamp('reviewed_at')->nullable();
            });
        }

        $hasDropRequestEnrollmentForeignKey = collect(Schema::getForeignKeys('drop_requests'))
            ->contains(fn (array $foreignKey): bool => $foreignKey['columns'] === ['enrollment_id']);

        if (! $hasDropRequestEnrollmentForeignKey) {
            Schema::table('drop_requests', function (Blueprint $table) {
                $table->foreign('enrollment_id')
                    ->references('id')
                    ->on('enrollments')
                    ->cascadeOnDelete();
            });
        }

        if (! Schema::hasTable('subject_prerequisites')) {
            Schema::create('subject_prerequisites', function (Blueprint $table) {
                $table->foreignId('subject_id')
                    ->constrained('subjects')
                    ->cascadeOnDelete();
                $table->foreignId('prerequisite_id')
                    ->constrained('subjects')
                    ->cascadeOnDelete();
                $table->primary(['subject_id', 'prerequisite_id']);
            });
        }

        if (! Schema::hasTable('drop_logs')) {
            Schema::create('drop_logs', function (Blueprint $table) {
                $table->id();
                $table->foreignId('enrollment_id')
                    ->unique()
                    ->constrained('enrollments')
                    ->restrictOnDelete();
                $table->foreignId('student_id')
                    ->constrained('users')
                    ->restrictOnDelete();
                $table->foreignId('subject_id')
                    ->constrained('subjects')
                    ->restrictOnDelete();
                $table->foreignId('dropped_by')
                    ->nullable()
                    ->constrained('users')
                    ->nullOnDelete();
                $table->string('dropped_by_role');
                $table->text('reason')->nullable();
                $table->timestamp('dropped_at')->useCurrent();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drop_logs');
        Schema::dropIfExists('subject_prerequisites');

        if (Schema::hasColumn('enrollments', 'academic_term_id')) {
            Schema::table('enrollments', function (Blueprint $table) {
                $table->dropForeign(['academic_term_id']);
                $table->dropColumn('academic_term_id');
            });
        }

        if (Schema::hasColumn('subjects', 'teacher_id')) {
            Schema::table('subjects', function (Blueprint $table) {
                $table->dropForeign(['teacher_id']);
                $table->dropColumn([
                    'units',
                    'capacity',
                    'schedule_day',
                    'start_time',
                    'end_time',
                    'teacher_id',
                    'is_active',
                ]);
            });
        }

        Schema::table('drop_requests', function (Blueprint $table) {
            $table->dropForeign(['enrollment_id']);
        });
    }
};
