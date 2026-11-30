<?php

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists courses', function () {
    $course = Course::factory()->create();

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
    $course = Course::factory()->create();

    $this->getJson("/api/courses/{$course->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $course->id)
        ->assertJsonPath('data.name', $course->name);
});

it('updates a course', function () {
    $course = Course::factory()->create();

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
    $course = Course::factory()->create();

    $this->deleteJson("/api/courses/{$course->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('courses', ['id' => $course->id]);
});
