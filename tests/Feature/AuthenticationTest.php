<?php

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('homepage shows the title above horizontal login and registration links', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('<h1>EZ Enroll</h1>', false)
        ->assertSee('<title>EZ Enroll</title>', false)
        ->assertSee('href="'.asset('favicon.svg').'"', false)
        ->assertSee('class="flex flex-wrap items-center justify-start gap-4"', false)
        ->assertSee('href="'.route('login').'"', false)
        ->assertSee('Log in')
        ->assertSee('href="'.route('register').'"', false)
        ->assertSee('Register');

    $this->get(route('login'))->assertOk()->assertSee('Log in');
    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Create account')
        ->assertSee('name="role"', false)
        ->assertSee('value="student"', false)
        ->assertSee('value="teacher"', false);
});

test('guests are redirected from the dashboard to login', function () {
    $this->get(route('dashboard'))
        ->assertRedirect(route('login'));
});

test('an active user can log in and log out', function () {
    $user = User::factory()->create([
        'email' => 'student@example.test',
        'password' => Hash::make('password123'),
        'is_active' => true,
    ]);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password123',
    ])->assertRedirect(route('dashboard'));

    $this->assertAuthenticatedAs($user);
    $this->get(route('dashboard'))
        ->assertOk()
        ->assertSee(route('logout'))
        ->assertSee('Log out')
        ->assertSee('name="_token"', false);

    $this->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
});

test('inactive users cannot log in', function () {
    $user = User::factory()->create([
        'email' => 'inactive@example.test',
        'password' => Hash::make('password123'),
        'is_active' => false,
    ]);

    $this->from(route('login'))
        ->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'password123',
        ])
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('login throttles repeated failed attempts', function () {
    for ($attempt = 0; $attempt < 5; $attempt++) {
        $this->post(route('login.store'), [
            'email' => 'unknown@example.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');
    }

    Event::fake([Lockout::class]);

    $this->post(route('login.store'), [
        'email' => 'unknown@example.test',
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    Event::assertDispatched(Lockout::class);
});

test('registration creates and authenticates a student account', function () {
    $this->post(route('register.store'), [
        'name' => 'New Student',
        'email' => 'new.student@example.test',
        'role' => 'student',
        'course' => 'Computer Science',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect(route('dashboard'));

    $user = User::where('email', 'new.student@example.test')->firstOrFail();

    expect($user->role)->toBe('student')
        ->and($user->course)->toBe('Computer Science')
        ->and(Hash::check('password123', $user->password))->toBeTrue();

    $this->assertAuthenticatedAs($user);
});

test('student registration requires a course', function () {
    $this->from(route('register'))
        ->post(route('register.store'), [
            'name' => 'Student Without Course',
            'email' => 'student.no.course@example.test',
            'role' => 'student',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect(route('register'))
        ->assertSessionHasErrors('course');

    $this->assertDatabaseMissing('users', [
        'email' => 'student.no.course@example.test',
    ]);
});

test('registration creates a teacher account when teacher is selected', function () {
    $this->post(route('register.store'), [
        'name' => 'New Teacher',
        'email' => 'new.teacher@example.test',
        'role' => 'teacher',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertRedirect(route('dashboard'));

    $user = User::where('email', 'new.teacher@example.test')->firstOrFail();

    expect($user->role)->toBe('teacher');

    $this->assertAuthenticatedAs($user);
});

test('teacher registration does not accept a course', function () {
    $this->from(route('register'))
        ->post(route('register.store'), [
            'name' => 'Teacher With Course',
            'email' => 'teacher.with.course@example.test',
            'role' => 'teacher',
            'course' => 'Computer Science',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])
        ->assertRedirect(route('register'))
        ->assertSessionHasErrors('course');

    $this->assertDatabaseMissing('users', [
        'email' => 'teacher.with.course@example.test',
    ]);
});

test('registration rejects duplicate emails and mismatched passwords', function () {
    User::factory()->create(['email' => 'existing@example.test']);

    $this->post(route('register.store'), [
        'name' => 'New Student',
        'email' => 'existing@example.test',
        'role' => 'student',
        'password' => 'password123',
        'password_confirmation' => 'different123',
    ])->assertSessionHasErrors(['email', 'password']);

    $this->assertGuest();
});

test('registration rejects roles other than student or teacher', function () {
    $this->post(route('register.store'), [
        'name' => 'Unexpected Role',
        'email' => 'unexpected@example.test',
        'role' => 'admin',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ])->assertSessionHasErrors('role');

    $this->assertDatabaseMissing('users', [
        'email' => 'unexpected@example.test',
    ]);

    $this->assertGuest();
});
