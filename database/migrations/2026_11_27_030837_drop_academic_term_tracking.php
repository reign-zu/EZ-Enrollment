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
        if (Schema::hasColumn('enrollments', 'academic_term_id')) {
            $hasAcademicTermForeignKey = collect(Schema::getForeignKeys('enrollments'))
                ->contains(fn (array $foreignKey): bool => $foreignKey['columns'] === ['academic_term_id']);

            Schema::table('enrollments', function (Blueprint $table) use ($hasAcademicTermForeignKey): void {
                if ($hasAcademicTermForeignKey) {
                    $table->dropForeign(['academic_term_id']);
                }

                $table->dropColumn('academic_term_id');
            });
        }

        Schema::dropIfExists('academic_terms');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::create('academic_terms', function (Blueprint $table): void {
            $table->id();
            $table->string('academic_year');
            $table->string('semester');
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });

        if (! Schema::hasColumn('enrollments', 'academic_term_id')) {
            Schema::table('enrollments', function (Blueprint $table): void {
                $table->foreignId('academic_term_id')
                    ->nullable()
                    ->constrained('academic_terms')
                    ->nullOnDelete();
            });
        }
    }
};
