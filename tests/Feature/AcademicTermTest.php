<?php

use App\Models\AcademicTerm;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('teachers can create academic terms and prevent duplicate year-semester pairs', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $attributes = [
        'academic_year' => '2026-2027',
        'semester' => 'First Semester',
        'start_date' => today()->toDateString(),
        'end_date' => today()->addMonths(4)->toDateString(),
        'is_active' => '1',
    ];

    $this->actingAs($teacher)
        ->post(route('academic-terms.store'), $attributes)
        ->assertRedirect(route('academic-terms.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseHas('academic_terms', [
        'academic_year' => '2026-2027',
        'semester' => 'First Semester',
        'is_active' => true,
    ]);

    $this->actingAs($teacher)
        ->from(route('academic-terms.create'))
        ->post(route('academic-terms.store'), $attributes)
        ->assertRedirect(route('academic-terms.create'))
        ->assertSessionHasErrors('academic_year');
});

test('academic term dates must be valid and ordered', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);

    $this->actingAs($teacher)
        ->from(route('academic-terms.create'))
        ->post(route('academic-terms.store'), [
            'academic_year' => '2026-2027',
            'semester' => 'First Semester',
            'start_date' => today()->addMonth()->toDateString(),
            'end_date' => today()->toDateString(),
        ])
        ->assertRedirect(route('academic-terms.create'))
        ->assertSessionHasErrors('end_date');
});

test('students cannot manage academic terms', function () {
    $student = User::factory()->create(['role' => 'student']);

    $this->actingAs($student)
        ->get(route('academic-terms.index'))
        ->assertForbidden();

    $this->actingAs($student)
        ->post(route('academic-terms.store'), [])
        ->assertForbidden();
});

test('a term assigned to a subject cannot be deleted', function () {
    $teacher = User::factory()->create(['role' => 'teacher']);
    $term = AcademicTerm::create([
        'academic_year' => '2026-2027',
        'semester' => 'First Semester',
        'start_date' => today(),
        'end_date' => today()->addMonths(4),
        'is_active' => true,
    ]);
    $subject = Subject::create([
        'subject_code' => 'CS101',
        'subject_name' => 'Programming',
        'teacher_id' => $teacher->id,
        'academic_term_id' => $term->id,
        'is_active' => true,
    ]);

    $this->actingAs($teacher)
        ->delete(route('academic-terms.destroy', $term))
        ->assertRedirect(route('academic-terms.index'))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('academic_terms', ['id' => $term->id]);
    $this->assertDatabaseHas('subjects', ['id' => $subject->id]);
});
