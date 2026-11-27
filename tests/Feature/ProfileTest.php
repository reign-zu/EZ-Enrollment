<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('students can update their profile and see the profile link on the dashboard', function () {
    $student = User::factory()->create([
        'role' => 'student',
        'course' => 'Computer Science',
    ]);

    $this->actingAs($student)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertSee('Edit Profile')
        ->assertSee('Computer Science')
        ->assertSee('name="course"', false)
        ->assertSee('name="current_password"', false)
        ->assertSee('name="password"', false)
        ->assertSee('name="password_confirmation"', false)
        ->assertSee('Deactivate Account')
        ->assertSee('action="'.route('profile.deactivate').'"', false);

    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee('href="'.route('profile.edit').'">Profile</a>', false);

    $this->put(route('profile.update'), [
        'name' => 'Updated Student',
        'email' => 'updated.student@example.test',
        'course' => 'BSCS',
    ])
        ->assertRedirect(route('profile.edit'))
        ->assertSessionHas('success', 'Profile updated successfully.');

    expect($student->fresh()->only(['name', 'email', 'course']))->toBe([
        'name' => 'Updated Student',
        'email' => 'updated.student@example.test',
        'course' => 'BSCS',
    ]);
});

test('teachers can update their profile without changing their role or activation status', function () {
    $teacher = User::factory()->create([
        'role' => 'teacher',
        'is_active' => true,
        'course' => null,
    ]);

    $this->actingAs($teacher)
        ->get(route('profile.edit'))
        ->assertOk()
        ->assertDontSee('name="course"', false)
        ->assertSee('name="current_password"', false)
        ->assertSee('name="password"', false)
        ->assertSee('name="password_confirmation"', false)
        ->assertSee('Deactivate Account');

    $this->put(route('profile.update'), [
        'name' => 'Updated Teacher',
        'email' => 'updated.teacher@example.test',
        'role' => 'student',
        'is_active' => false,
    ])
        ->assertRedirect(route('profile.edit'))
        ->assertSessionHas('success');

    expect($teacher->fresh()->only(['name', 'email', 'role', 'is_active']))->toBe([
        'name' => 'Updated Teacher',
        'email' => 'updated.teacher@example.test',
        'role' => 'teacher',
        'is_active' => true,
    ]);
});

test('profile updates require a course for students and prohibit it for teachers', function () {
    $student = User::factory()->create(['role' => 'student']);
    $teacher = User::factory()->create(['role' => 'teacher']);

    $this->actingAs($student)
        ->put(route('profile.update'), [
            'name' => $student->name,
            'email' => $student->email,
        ])
        ->assertSessionHasErrors('course');

    $this->actingAs($teacher)
        ->put(route('profile.update'), [
            'name' => $teacher->name,
            'email' => $teacher->email,
            'course' => 'Computer Science',
        ])
        ->assertSessionHasErrors('course');
});

test('guests cannot access profile editing', function () {
    $this->get(route('profile.edit'))
        ->assertRedirect(route('login'));
});

test('students and teachers can change passwords after confirming their current password', function () {
    $student = User::factory()->create([
        'role' => 'student',
        'course' => 'BSCS',
        'password' => 'student-current-password',
    ]);
    $teacher = User::factory()->create([
        'role' => 'teacher',
        'password' => 'teacher-current-password',
    ]);

    $this->actingAs($student)
        ->put(route('profile.update'), [
            'name' => $student->name,
            'email' => $student->email,
            'course' => $student->course,
            'current_password' => 'student-current-password',
            'password' => 'student-new-password',
            'password_confirmation' => 'student-new-password',
        ])
        ->assertRedirect(route('profile.edit'))
        ->assertSessionHas('success', 'Profile and password updated successfully.');

    $this->assertTrue(Hash::check('student-new-password', $student->fresh()->password));

    $this->actingAs($teacher)
        ->put(route('profile.update'), [
            'name' => $teacher->name,
            'email' => $teacher->email,
            'current_password' => 'teacher-current-password',
            'password' => 'teacher-new-password',
            'password_confirmation' => 'teacher-new-password',
        ])
        ->assertRedirect(route('profile.edit'))
        ->assertSessionHas('success', 'Profile and password updated successfully.');

    $this->assertTrue(Hash::check('teacher-new-password', $teacher->fresh()->password));
});

test('password changes require the current password and matching confirmation', function () {
    $student = User::factory()->create([
        'role' => 'student',
        'course' => 'BSCS',
        'password' => 'student-current-password',
    ]);

    $this->actingAs($student)
        ->put(route('profile.update'), [
            'name' => $student->name,
            'email' => $student->email,
            'course' => $student->course,
            'current_password' => 'incorrect-current-password',
            'password' => 'student-new-password',
            'password_confirmation' => 'mismatched-password',
        ])
        ->assertSessionHasErrors(['current_password', 'password']);

    $this->assertTrue(Hash::check('student-current-password', $student->fresh()->password));
});

test('students and teachers can deactivate their accounts and are signed out', function () {
    foreach (['student', 'teacher'] as $role) {
        $user = User::factory()->create([
            'role' => $role,
            'course' => $role === 'student' ? 'BSCS' : null,
            'password' => 'current-password',
            'is_active' => true,
        ]);

        $this->actingAs($user)
            ->post(route('profile.deactivate'), [
                'current_password' => 'current-password',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHas(
                'status',
                'Your account has been deactivated. Your history has been preserved.',
            );

        $this->assertGuest();
        expect($user->fresh()->is_active)->toBeFalse();
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $user->id,
            'action' => 'user.deactivated',
            'entity_type' => 'user',
            'entity_id' => $user->id,
        ]);

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Your account has been deactivated. Your history has been preserved.');

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'current-password',
        ])->assertSessionHasErrors('email');
    }
});

test('deactivation requires the correct current password', function () {
    $student = User::factory()->create([
        'role' => 'student',
        'course' => 'BSCS',
        'password' => 'current-password',
        'is_active' => true,
    ]);

    $this->actingAs($student)
        ->post(route('profile.deactivate'), [
            'current_password' => 'incorrect-password',
        ])
        ->assertSessionHasErrors('current_password');

    $this->assertAuthenticatedAs($student);
    expect($student->fresh()->is_active)->toBeTrue();
    $this->assertDatabaseMissing('audit_logs', [
        'user_id' => $student->id,
        'action' => 'user.deactivated',
    ]);
});
