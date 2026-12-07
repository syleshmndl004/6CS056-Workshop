<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

it('lists courses', function () {
    $course = Course::factory()->for($this->user)->create([
        'name' => 'Full Stack Laravel',
        'difficulty' => 'Medium',
    ]);

    $response = $this->get(route('courses.index'));

    $response
        ->assertOk()
        ->assertSee($course->name)
        ->assertSee($course->difficulty);
});

it('creates a course', function () {
    $payload = [
        'name' => 'Web Development Basics',
        'description' => 'Introductory web development course.',
        'duration' => 8,
        'fee' => 499.50,
        'difficulty' => 'Easy',
        'is_active' => '1',
    ];

    $response = $this->post(route('courses.store'), $payload + [
        'user_id' => User::factory()->create()->id,
    ]);

    $course = Course::first();

    $response->assertRedirect(route('courses.show', $course));
    $this->assertDatabaseHas('courses', [
        'name' => 'Web Development Basics',
        'duration' => 8,
        'difficulty' => 'Easy',
        'is_active' => true,
        'user_id' => $this->user->id,
    ]);
});

it('validates course input', function () {
    $response = $this->post(route('courses.store'), [
        'difficulty' => 'Expert',
    ]);

    $response->assertSessionHasErrors(['name', 'duration', 'fee', 'difficulty']);
    $this->assertDatabaseCount('courses', 0);
});

it('updates a course', function () {
    $course = Course::factory()->for($this->user)->create();

    $response = $this->put(route('courses.update', $course), [
        'name' => 'Advanced Laravel',
        'description' => 'Advanced framework concepts.',
        'duration' => 12,
        'fee' => 899.99,
        'difficulty' => 'Hard',
    ]);

    $response->assertRedirect(route('courses.show', $course));
    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Advanced Laravel',
        'duration' => 12,
        'difficulty' => 'Hard',
        'is_active' => false,
    ]);
});

it('deletes a course', function () {
    $course = Course::factory()->for($this->user)->create();

    $response = $this->delete(route('courses.destroy', $course));

    $response->assertRedirect(route('courses.index'));
    $this->assertModelMissing($course);
});

it('returns not found for a missing course', function () {
    $response = $this->get(route('courses.show', 9999));

    $response->assertNotFound();
});
