<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns students as API resources', function () {
    $this->travelTo('2026-10-05');

    $student = Student::factory()->create([
        'name' => 'Asha Rai',
        'email' => 'asha@example.com',
        'date_of_birth' => '2000-10-05',
    ]);

    $this->getJson(route('api.students.index'))
        ->assertOk()
        ->assertJsonPath('data.0.id', $student->id)
        ->assertJsonPath('data.0.name', 'Asha Rai')
        ->assertJsonPath('data.0.date_of_birth', '2000-10-05')
        ->assertJsonPath('data.0.age', 26);
});

it('creates a student and returns a created resource', function () {
    $response = $this->postJson(route('api.students.store'), [
        'name' => 'Nabin Shrestha',
        'email' => 'nabin@example.com',
        'phone' => '07123456789',
        'address' => '12 Campus Road',
        'date_of_birth' => '2001-04-10',
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.name', 'Nabin Shrestha')
        ->assertJsonPath('data.date_of_birth', '2001-04-10');

    $this->assertDatabaseHas('students', [
        'email' => 'nabin@example.com',
        'name' => 'Nabin Shrestha',
    ]);
});

it('returns validation errors when student input is invalid', function () {
    $this->postJson(route('api.students.store'), [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'phone']);

    $this->assertDatabaseCount('students', 0);
});

it('rejects duplicate student email addresses', function () {
    Student::factory()->create([
        'email' => 'duplicate@example.com',
    ]);

    $this->postJson(route('api.students.store'), [
        'name' => 'Another Student',
        'email' => 'duplicate@example.com',
        'phone' => '07123456789',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('email');

    $this->assertDatabaseCount('students', 1);
});

it('returns a student resource for a single student', function () {
    $student = Student::factory()->create([
        'name' => 'Mina Karki',
        'email' => 'mina@example.com',
        'date_of_birth' => '1999-02-14',
    ]);

    $this->getJson(route('api.students.show', $student))
        ->assertOk()
        ->assertJsonPath('data.id', $student->id)
        ->assertJsonPath('data.name', 'Mina Karki')
        ->assertJsonPath('data.date_of_birth', '1999-02-14');
});

it('updates a student while keeping their existing email', function () {
    $student = Student::factory()->create([
        'email' => 'existing@example.com',
    ]);

    $this->putJson(route('api.students.update', $student), [
        'name' => 'Updated Student',
        'email' => 'existing@example.com',
        'phone' => '07999999999',
        'address' => 'Updated address',
        'date_of_birth' => '2000-01-01',
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Updated Student')
        ->assertJsonPath('data.email', 'existing@example.com');

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Updated Student',
        'email' => 'existing@example.com',
    ]);
});

it('rejects an email already used by another student during update', function () {
    $student = Student::factory()->create([
        'email' => 'current@example.com',
    ]);
    Student::factory()->create([
        'email' => 'taken@example.com',
    ]);

    $this->putJson(route('api.students.update', $student), [
        'name' => $student->name,
        'email' => 'taken@example.com',
        'phone' => $student->phone,
        'address' => $student->address,
        'date_of_birth' => $student->date_of_birth->format('Y-m-d'),
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('email');
});

it('deletes a student and returns no content', function () {
    $student = Student::factory()->create();

    $this->deleteJson(route('api.students.destroy', $student))
        ->assertNoContent();

    $this->assertModelMissing($student);
});

it('returns not found for a missing student', function () {
    $this->getJson(route('api.students.show', 9999))
        ->assertNotFound();
});
