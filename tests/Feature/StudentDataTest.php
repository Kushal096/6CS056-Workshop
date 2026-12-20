<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('requires authentication to fetch student data', function () {
    $this->getJson(route('students.data'))
        ->assertUnauthorized();
});

it('renders the student list page without student rows from blade', function () {
    $user = User::factory()->create();
    $student = Student::factory()->create(['name' => 'Blade Should Not Show']);

    $this->actingAs($user)
        ->get(route('students.index'))
        ->assertOk()
        ->assertSee('id="student-search"', false)
        ->assertSee('id="student-table-body"', false)
        ->assertSee('id="student-previous"', false)
        ->assertSee('id="student-next"', false)
        ->assertDontSee('Blade Should Not Show');
});

it('returns the first page of students with pagination metadata', function () {
    $user = User::factory()->create();
    Student::factory()->count(12)->create();

    $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 1]))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 2)
        ->assertJsonCount(10, 'students')
        ->assertJsonStructure([
            'students' => [
                '*' => ['id', 'name', 'email', 'phone'],
            ],
            'current_page',
            'last_page',
        ]);
});

it('returns non-overlapping students across pages and clamps page below one', function () {
    $user = User::factory()->create();
    Student::factory()->count(12)->create();

    $pageOne = $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 0, 'search' => '']))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 2)
        ->assertJsonCount(10, 'students')
        ->json('students');

    $pageTwo = $this->actingAs($user)
        ->getJson(route('students.data', ['page' => 2]))
        ->assertOk()
        ->assertJsonPath('current_page', 2)
        ->assertJsonPath('last_page', 2)
        ->assertJsonCount(2, 'students')
        ->json('students');

    $ids = array_merge(array_column($pageOne, 'id'), array_column($pageTwo, 'id'));
    expect(array_unique($ids))->toHaveCount(12);
});

it('filters students by name email or phone and restarts from page one', function () {
    $user = User::factory()->create();

    Student::factory()->create([
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'phone' => '9800000001',
    ]);

    Student::factory()->create([
        'name' => 'Grace Hopper',
        'email' => 'grace@example.com',
        'phone' => '9800000002',
    ]);

    Student::factory()->create([
        'name' => 'Alan Turing',
        'email' => 'alan@example.com',
        'phone' => '9811111111',
    ]);

    $this->actingAs($user)
        ->getJson(route('students.data', ['search' => 'ada', 'page' => 1]))
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonFragment(['name' => 'Ada Lovelace']);

    $this->actingAs($user)
        ->getJson(route('students.data', ['search' => 'grace@example.com']))
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonFragment(['email' => 'grace@example.com']);

    $this->actingAs($user)
        ->getJson(route('students.data', ['search' => '9811111111']))
        ->assertOk()
        ->assertJsonCount(1, 'students')
        ->assertJsonFragment(['name' => 'Alan Turing']);
});

it('returns an empty students list when nothing matches', function () {
    $user = User::factory()->create();
    Student::factory()->create(['name' => 'Someone']);

    $this->actingAs($user)
        ->getJson(route('students.data', ['search' => 'zzzz-no-match']))
        ->assertOk()
        ->assertJsonPath('current_page', 1)
        ->assertJsonPath('last_page', 1)
        ->assertJsonCount(0, 'students');
});
