<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

it('sends guests from the home page to login', function () {
    $this->followingRedirects()
        ->get(route('home'))
        ->assertOk()
        ->assertSee('Log in');
});

it('sends authenticated users from the home page to courses', function () {
    $this->actingAs(User::factory()->create())
        ->followingRedirects()
        ->get(route('home'))
        ->assertOk()
        ->assertSee('Courses');
});

it('renders the login and registration forms for guests', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Email')
        ->assertSee('Password');

    $this->get(route('register'))
        ->assertOk()
        ->assertSee('Name')
        ->assertSee('Confirm password');
});

it('registers a user with a hashed password and the default user role', function () {
    $response = $this->post(route('register'), [
        'name' => 'New Staff Member',
        'email' => 'staff@example.com',
        'password' => 'SecurePassword123',
        'password_confirmation' => 'SecurePassword123',
        'role' => 'admin',
    ]);

    $user = User::query()->where('email', 'staff@example.com')->firstOrFail();

    $response->assertRedirect(route('courses.index'));
    $this->assertAuthenticatedAs($user);
    expect($user->role)->toBe('user')
        ->and(Hash::check('SecurePassword123', $user->password))->toBeTrue()
        ->and($user->password)->not->toBe('SecurePassword123');
});

it('rejects invalid registration data', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    $this->from(route('register'))->post(route('register'), [
        'name' => '',
        'email' => 'not-an-email',
        'password' => 'short',
        'password_confirmation' => 'different',
    ])->assertSessionHasErrors(['name', 'email', 'password']);

    $this->from(route('register'))->post(route('register'), [
        'name' => 'Missing Domain Suffix',
        'email' => 'saileshkumar2061@gmail',
        'password' => 'SecurePassword123',
        'password_confirmation' => 'SecurePassword123',
    ])->assertSessionHasErrors('email');

    $this->from(route('register'))->post(route('register'), [
        'name' => 'Duplicate User',
        'email' => 'taken@example.com',
        'password' => 'SecurePassword123',
        'password_confirmation' => 'SecurePassword123',
    ])->assertSessionHasErrors('email');
});

it('logs in with valid credentials', function () {
    $user = User::factory()->create([
        'email' => 'login@example.com',
        'password' => 'SecurePassword123',
    ]);

    $response = $this->post(route('login'), [
        'email' => 'login@example.com',
        'password' => 'SecurePassword123',
    ]);

    $response->assertRedirect(route('courses.index'));
    $this->assertAuthenticatedAs($user);
});

it('regenerates the session after login', function () {
    $user = User::factory()->create([
        'email' => 'session@example.com',
        'password' => 'SecurePassword123',
    ]);
    $session = $this->app['session']->driver();
    $session->start();
    $previousSessionId = $session->getId();

    $this->post(route('login'), [
        'email' => 'session@example.com',
        'password' => 'SecurePassword123',
    ])->assertRedirect(route('courses.index'));

    expect($this->app['session']->driver()->getId())->not->toBe($previousSessionId);
    $this->assertAuthenticatedAs($user);
});

it('rejects invalid login credentials with a generic error', function () {
    User::factory()->create(['email' => 'login@example.com']);

    $this->from(route('login'))->post(route('login'), [
        'email' => 'login@example.com',
        'password' => 'incorrect',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

it('redirects guests away from protected pages and actions', function () {
    $this->get(route('courses.index'))->assertRedirect(route('login'));
    $this->get(route('courses.create'))->assertRedirect(route('login'));
    $this->get(route('courses.search'))->assertRedirect(route('login'));
    $this->get(route('students.index'))->assertRedirect(route('login'));
    $this->get(route('students.create'))->assertRedirect(route('login'));
    $this->get(route('students.data'))->assertRedirect(route('login'));
    $this->post(route('courses.store'), [])->assertRedirect(route('login'));
    $this->post(route('students.store'), [])->assertRedirect(route('login'));
});

it('logs out and invalidates access to protected pages', function () {
    $this->actingAs(User::factory()->create());

    $this->post(route('logout'))
        ->assertRedirect(route('login'));

    $this->assertGuest();
    $this->get(route('students.index'))->assertRedirect(route('login'));
});
