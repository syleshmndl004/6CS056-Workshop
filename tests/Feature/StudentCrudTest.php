<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

it('lists students', function () {
    $student = Student::factory()->create([
        'name' => 'Asha Rai',
        'email' => 'asha@example.com',
    ]);

    $response = $this->get(route('students.index'));

    $response
        ->assertOk()
        ->assertSee($student->name)
        ->assertSee($student->email);
});

it('creates a student', function () {
    $payload = [
        'name' => 'Nabin Shrestha',
        'email' => 'nabin@example.com',
        'phone' => '07123456789',
        'address' => '12 Campus Road',
        'date_of_birth' => '2001-04-10',
    ];

    $response = $this->post(route('students.store'), $payload);

    $student = Student::first();

    $response->assertRedirect(route('students.show', $student));
    $this->assertDatabaseHas('students', [
        'name' => 'Nabin Shrestha',
        'email' => 'nabin@example.com',
    ]);
});

it('validates student input', function () {
    $response = $this->post(route('students.store'), []);

    $response->assertSessionHasErrors(['name', 'email', 'phone']);
    $this->assertDatabaseCount('students', 0);
});

it('rejects duplicate student emails', function () {
    Student::factory()->create([
        'email' => 'duplicate@example.com',
    ]);

    $response = $this->post(route('students.store'), [
        'name' => 'Duplicate Student',
        'email' => 'duplicate@example.com',
        'phone' => '07123456789',
        'address' => '12 Campus Road',
        'date_of_birth' => '2001-04-10',
    ]);

    $response->assertSessionHasErrors('email');
    $this->assertDatabaseCount('students', 1);
});

it('updates a student', function () {
    $student = Student::factory()->create();

    $response = $this->put(route('students.update', $student), [
        'name' => 'Updated Student',
        'email' => 'updated@example.com',
        'phone' => '07999999999',
        'address' => 'Updated address',
        'date_of_birth' => '2000-01-01',
    ]);

    $response->assertRedirect(route('students.show', $student));
    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Updated Student',
        'email' => 'updated@example.com',
    ]);
});

it('deletes a student', function () {
    $student = Student::factory()->create();

    $response = $this->delete(route('students.destroy', $student));

    $response->assertRedirect(route('students.index'));
    $this->assertModelMissing($student);
});

it('returns not found for a missing student', function () {
    $response = $this->get(route('students.show', 9999));

    $response->assertNotFound();
});

it('shows the student age on the detail page', function () {
    $this->travelTo('2026-10-05');

    $student = Student::factory()->create([
        'name' => 'Age Example',
        'date_of_birth' => '2000-10-05',
    ]);

    $response = $this->get(route('students.show', $student));

    $response
        ->assertOk()
        ->assertSee('Age')
        ->assertSee('26');
});

it('keeps students shared between authenticated users', function () {
    $student = Student::factory()->create();
    $anotherUser = User::factory()->create();

    $this->actingAs($anotherUser)
        ->get(route('students.show', $student))
        ->assertOk()
        ->assertSee($student->name);

    $this->put(route('students.update', $student), [
        'name' => 'Updated Shared Student',
        'email' => 'shared@example.com',
        'phone' => '07123456789',
        'address' => 'Updated address',
        'date_of_birth' => '2000-01-01',
    ])->assertRedirect(route('students.show', $student));

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Updated Shared Student',
    ]);
});
