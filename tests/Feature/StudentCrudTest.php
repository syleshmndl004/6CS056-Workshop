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
        ->assertSee('id="student-table-body"', false)
        ->assertSee('id="student-search"', false)
        ->assertDontSee($student->name);
});

it('loads the first page of students as json data', function () {
    Student::factory()->count(12)->create();

    $this->getJson(route('students.data'))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 2)
        ->assertJsonCount(10, 'students');
});

it('loads the next student page and returns an empty search result', function () {
    Student::factory()->count(12)->create();

    $this->getJson(route('students.data', ['page' => 2]))
        ->assertOk()
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 2)
        ->assertJsonCount(2, 'students');

    $this->getJson(route('students.data', ['search' => 'no matching student']))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonCount(0, 'students');
});

it('searches students and paginates the matching results', function () {
    Student::factory()->count(12)->create();
    Student::factory()->create([
        'name' => 'Search Match One',
        'email' => 'match-one@example.com',
    ]);
    Student::factory()->create([
        'name' => 'Search Match Two',
        'email' => 'match-two@example.com',
    ]);

    $this->getJson(route('students.data', ['search' => 'Search Match', 'page' => 1]))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonCount(2, 'students');
});

it('clamps a requested student page to the last available page', function () {
    Student::factory()->count(3)->create();

    $this->getJson(route('students.data', ['page' => 99]))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonCount(3, 'students');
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
