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
    $course = Course::factory()->for($this->user)->create();

    $this->get('/courses')
        ->assertOk()
        ->assertSee($course->name);
});

it('shows the create form', function () {
    $this->get('/courses/create')->assertOk();
});

it('stores a course with valid data', function () {
    $payload = [
        'name' => 'Laravel Basics',
        'description' => 'Intro to Laravel',
        'duration' => 8,
        'fee' => 199.99,
        'difficulty' => 'Easy',
        'is_active' => '1',
    ];

    $this->post('/courses', $payload)
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseHas('courses', [
        'name' => 'Laravel Basics',
        'difficulty' => 'Easy',
        'is_active' => 1,
    ]);
});

it('rejects invalid course data', function () {
    $this->from('/courses/create')
        ->post('/courses', [])
        ->assertRedirect('/courses/create')
        ->assertSessionHasErrors(['name', 'description', 'duration', 'fee', 'difficulty', 'is_active']);
});

it('shows a course', function () {
    $course = Course::factory()->for($this->user)->create();

    $this->get("/courses/{$course->id}")
        ->assertOk()
        ->assertSee($course->name);
});

it('shows the edit form', function () {
    $course = Course::factory()->for($this->user)->create();

    $this->get("/courses/{$course->id}/edit")
        ->assertOk()
        ->assertSee($course->name);
});

it('updates a course', function () {
    $course = Course::factory()->for($this->user)->create();

    $this->put("/courses/{$course->id}", [
        'name' => 'Updated Course',
        'description' => 'Updated description',
        'duration' => 12,
        'fee' => 250.50,
        'difficulty' => 'Hard',
        'is_active' => '0',
    ])->assertRedirect(route('courses.index'));

    $this->assertDatabaseHas('courses', [
        'id' => $course->id,
        'name' => 'Updated Course',
        'difficulty' => 'Hard',
        'is_active' => 0,
    ]);
});

it('deletes a course', function () {
    $course = Course::factory()->for($this->user)->create();

    $this->delete("/courses/{$course->id}")
        ->assertRedirect(route('courses.index'));

    $this->assertDatabaseMissing('courses', [
        'id' => $course->id,
    ]);
});
