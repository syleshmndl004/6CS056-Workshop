<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns courses as API resources', function () {
    $course = Course::factory()->create([
        'name' => 'Full Stack Laravel',
        'fee' => 499.50,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $this->getJson(route('api.courses.index'))
        ->assertOk()
        ->assertJsonPath('data.0.id', $course->id)
        ->assertJsonPath('data.0.name', 'Full Stack Laravel')
        ->assertJsonPath('data.0.fee', '499.50')
        ->assertJsonPath('data.0.is_active', true);
});

it('creates a course and returns a created resource', function () {
    $response = $this->postJson(route('api.courses.store'), [
        'name' => 'Web Development Basics',
        'description' => 'Introductory web development course.',
        'duration' => 8,
        'fee' => 499.50,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $response
        ->assertCreated()
        ->assertJsonPath('data.name', 'Web Development Basics')
        ->assertJsonPath('data.fee', '499.50')
        ->assertJsonPath('data.is_active', true);

    $this->assertDatabaseHas('courses', [
        'name' => 'Web Development Basics',
        'duration' => 8,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);
});

it('returns validation errors when course input is invalid', function () {
    $this->postJson(route('api.courses.store'), [
        'name' => 'Invalid Course',
        'duration' => 0,
        'fee' => -5,
        'difficulty' => 'Expert',
        'is_active' => 'not-a-boolean',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['duration', 'fee', 'difficulty', 'is_active']);

    $this->assertDatabaseCount('courses', 0);
});

it('returns a course resource for a single course', function () {
    $course = Course::factory()->create([
        'name' => 'Laravel APIs',
        'description' => 'Build APIs using Laravel.',
        'difficulty' => 'Hard',
    ]);

    $this->getJson(route('api.courses.show', $course))
        ->assertOk()
        ->assertJsonPath('data.id', $course->id)
        ->assertJsonPath('data.name', 'Laravel APIs')
        ->assertJsonPath('data.difficulty', 'Hard');
});

it('updates a course', function () {
    $course = Course::factory()->create();

    $this->putJson(route('api.courses.update', $course), [
        'name' => 'Advanced Laravel',
        'description' => 'Advanced framework concepts.',
        'duration' => 12,
        'fee' => 899.99,
        'difficulty' => 'Hard',
        'is_active' => false,
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Advanced Laravel')
        ->assertJsonPath('data.fee', '899.99')
        ->assertJsonPath('data.is_active', false);

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Advanced Laravel',
        'difficulty' => 'Hard',
        'is_active' => false,
    ]);
});

it('deletes a course and returns no content', function () {
    $course = Course::factory()->create();

    $this->deleteJson(route('api.courses.destroy', $course))
        ->assertNoContent();

    $this->assertModelMissing($course);
});

it('returns not found for a missing course', function () {
    $this->getJson(route('api.courses.show', 9999))
        ->assertNotFound();
});
