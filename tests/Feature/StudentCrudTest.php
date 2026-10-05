<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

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
