<?php

use App\Models\Course;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows users only their own courses', function () {
    $user = User::factory()->create();
    $ownCourse = Course::factory()->for($user)->create(['name' => 'Owned Course']);
    Course::factory()->create(['name' => 'Another Staff Course']);

    $this->actingAs($user)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee($ownCourse->name)
        ->assertDontSee('Another Staff Course');
});

it('searches only the authenticated users courses', function () {
    $user = User::factory()->create();
    Course::factory()->for($user)->create(['name' => 'Laravel Search Course']);
    Course::factory()->create(['name' => 'Laravel Private Course']);
    Course::factory()->for($user)->create(['name' => 'Different Course']);

    $this->actingAs($user)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.name', 'Laravel Search Course');

    $this->getJson(route('courses.search', ['search' => 'not found']))
        ->assertOk()
        ->assertExactJson([]);
});

it('allows administrators to search all courses', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    Course::factory()->create(['name' => 'Laravel User Course']);
    Course::factory()->for($admin)->create(['name' => 'Laravel Admin Course']);

    $this->actingAs($admin)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(2);
});

it('denies a user access to another users course operations', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();
    $course = Course::factory()->for($owner)->create();

    $this->actingAs($otherUser)
        ->get(route('courses.show', $course))
        ->assertForbidden();

    $this->get(route('courses.edit', $course))
        ->assertForbidden();

    $this->put(route('courses.update', $course), [
        'name' => 'Changed course',
        'duration' => 12,
        'fee' => 100,
        'difficulty' => 'Hard',
        'is_active' => true,
    ])->assertForbidden();

    $this->delete(route('courses.destroy', $course))
        ->assertForbidden();

    $this->assertModelExists($course);
});

it('allows administrators to manage every users courses', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $owner = User::factory()->create();
    $course = Course::factory()->for($owner)->create();

    $this->actingAs($admin)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee($course->name);

    $this->get(route('courses.show', $course))->assertOk();
    $this->get(route('courses.edit', $course))->assertOk();

    $this->put(route('courses.update', $course), [
        'name' => 'Admin Updated Course',
        'duration' => 12,
        'fee' => 100,
        'difficulty' => 'Hard',
        'is_active' => true,
    ])->assertRedirect(route('courses.show', $course));

    $this->delete(route('courses.destroy', $course))
        ->assertRedirect(route('courses.index'));

    $this->assertModelMissing($course);
});

it('seeds an administrator with a hashed password', function () {
    $legacyCourse = Course::factory()->create(['user_id' => null]);

    $this->seed(AdminSeeder::class);

    $admin = User::query()->where('email', 'admin@example.com')->firstOrFail();
    $legacyCourse->refresh();

    expect($admin->role)->toBe('admin')
        ->and(password_verify('Admin@123', $admin->password))->toBeTrue()
        ->and($legacyCourse->user_id)->toBe($admin->id);
});
