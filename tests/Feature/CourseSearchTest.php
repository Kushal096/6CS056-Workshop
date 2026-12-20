<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('returns matching courses for an admin across all owners', function () {
    $admin = User::factory()->create(['role' => 'admin']);
    $owner = User::factory()->create(['role' => 'user']);
    $otherOwner = User::factory()->create(['role' => 'user']);

    $owner->courses()->create([
        'name' => 'Laravel Advanced',
        'description' => 'Advanced Laravel',
        'duration' => 10,
        'fee' => 300,
        'difficulty' => 'Hard',
        'is_active' => true,
    ]);

    $otherOwner->courses()->create([
        'name' => 'Laravel Basics',
        'description' => 'Intro Laravel',
        'duration' => 6,
        'fee' => 150,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $otherOwner->courses()->create([
        'name' => 'Python Intro',
        'description' => 'Intro Python',
        'duration' => 4,
        'fee' => 100,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($admin)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(2)
        ->assertJsonFragment(['name' => 'Laravel Advanced'])
        ->assertJsonFragment(['name' => 'Laravel Basics'])
        ->assertJsonMissing(['name' => 'Python Intro']);
});

it('limits course search results to the authenticated users own courses', function () {
    $user = User::factory()->create(['role' => 'user']);
    $other = User::factory()->create(['role' => 'user']);

    $user->courses()->create([
        'name' => 'My Laravel Course',
        'description' => 'Mine',
        'duration' => 8,
        'fee' => 200,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $other->courses()->create([
        'name' => 'Other Laravel Course',
        'description' => 'Theirs',
        'duration' => 8,
        'fee' => 200,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->getJson(route('courses.search', ['search' => 'Laravel']))
        ->assertOk()
        ->assertJsonCount(1)
        ->assertJsonFragment(['name' => 'My Laravel Course'])
        ->assertJsonMissing(['name' => 'Other Laravel Course']);
});

it('requires authentication to search courses', function () {
    $this->getJson(route('courses.search'))
        ->assertUnauthorized();
});

it('returns all courses in scope when the search term is empty', function () {
    $user = User::factory()->create(['role' => 'user']);

    $user->courses()->create([
        'name' => 'Course One',
        'description' => 'One',
        'duration' => 5,
        'fee' => 100,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $user->courses()->create([
        'name' => 'Course Two',
        'description' => 'Two',
        'duration' => 6,
        'fee' => 120,
        'difficulty' => 'Medium',
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->getJson(route('courses.search', ['search' => '']))
        ->assertOk()
        ->assertJsonCount(2)
        ->assertJsonStructure([
            '*' => ['id', 'name', 'duration', 'fee', 'difficulty', 'is_active'],
        ]);
});

it('returns an empty list when no courses match the search term', function () {
    $user = User::factory()->create(['role' => 'user']);

    $user->courses()->create([
        'name' => 'Course One',
        'description' => 'One',
        'duration' => 5,
        'fee' => 100,
        'difficulty' => 'Easy',
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->getJson(route('courses.search', ['search' => 'NonExistentCourse']))
        ->assertOk()
        ->assertExactJson([]);
});

it('renders the course list page with the search box', function () {
    $user = User::factory()->create(['role' => 'user']);

    $this->actingAs($user)
        ->get(route('courses.index'))
        ->assertOk()
        ->assertSee('<meta name="csrf-token"', false)
        ->assertSee('id="course-search"', false)
        ->assertSee('id="course-results"', false);
});
