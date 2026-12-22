<?php

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    Sanctum::actingAs($this->user);
});

it('requires authentication', function () {
    $this->app['auth']->forgetGuards();

    $this->getJson('/api/courses')->assertUnauthorized();
});

it('lists courses', function () {
    $course = Course::factory()->for($this->user)->create();

    $this->getJson('/api/courses')
        ->assertOk()
        ->assertJsonFragment([
            'id' => $course->id,
            'name' => $course->name,
            'difficulty' => $course->difficulty,
        ]);
});

it('stores a course and returns 201', function () {
    $payload = [
        'name' => 'Laravel API',
        'description' => 'Build REST APIs',
        'duration' => 6,
        'fee' => 299.99,
        'difficulty' => 'Medium',
        'is_active' => true,
    ];

    $this->postJson('/api/courses', $payload)
        ->assertCreated()
        ->assertJsonPath('data.name', 'Laravel API')
        ->assertJsonPath('data.difficulty', 'Medium')
        ->assertJsonStructure(['data' => ['id', 'name', 'description', 'duration', 'fee', 'difficulty', 'is_active']]);

    $this->assertDatabaseHas('courses', ['name' => 'Laravel API']);
});

it('rejects invalid course data with 422', function () {
    $this->postJson('/api/courses', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'description', 'duration', 'fee', 'difficulty', 'is_active']);
});

it('shows a course', function () {
    $course = Course::factory()->for($this->user)->create();

    $this->getJson("/api/courses/{$course->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $course->id)
        ->assertJsonPath('data.name', $course->name);
});

it('updates a course', function () {
    $course = Course::factory()->for($this->user)->create();

    $this->putJson("/api/courses/{$course->id}", [
        'name' => 'Updated Course',
        'description' => 'Updated description',
        'duration' => 10,
        'fee' => 150.00,
        'difficulty' => 'Hard',
        'is_active' => false,
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Updated Course')
        ->assertJsonPath('data.difficulty', 'Hard')
        ->assertJsonPath('data.is_active', false);
});

it('deletes a course and returns 204', function () {
    $course = Course::factory()->for($this->user)->create();

    $this->deleteJson("/api/courses/{$course->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});

it('forbids managing a course owned by another user', function () {
    $course = Course::factory()->create();

    $this->getJson("/api/courses/{$course->id}")->assertForbidden();
    $this->deleteJson("/api/courses/{$course->id}")->assertForbidden();
});

it('assigns the authenticated user as the course owner', function () {
    $this->postJson('/api/courses', [
        'name' => 'Owned',
        'description' => 'Owned course',
        'duration' => 3,
        'fee' => 10,
        'difficulty' => 'Easy',
        'is_active' => true,
    ])->assertCreated();

    $this->assertDatabaseHas('courses', ['name' => 'Owned', 'user_id' => $this->user->id]);
});
