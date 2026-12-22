<?php

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->actingAs($this->user);
});

it('lists students', function () {
    Student::factory()->create();

    $this->get(route('students.index'))
        ->assertOk()
        ->assertSee('id="student-table-body"', false)
        ->assertSee('Search students...');
});

it('stores a student with valid data', function () {
    $payload = [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'phone' => '9800000000',
        'address' => 'London',
        'date_of_birth' => '1815-12-10',
    ];

    $this->post(route('students.store'), $payload)
        ->assertRedirect(route('students.index'));

    $this->assertDatabaseHas('students', [
        'email' => 'ada@example.com',
        'name' => 'Ada Lovelace',
    ]);
});

it('rejects invalid student data', function () {
    $this->from(route('students.create'))
        ->post(route('students.store'), [])
        ->assertRedirect(route('students.create'))
        ->assertSessionHasErrors(['name', 'email', 'phone']);
});

it('shows a student with age', function () {
    $student = Student::factory()->create([
        'date_of_birth' => now()->subYears(20)->format('Y-m-d'),
    ]);

    $this->get(route('students.show', $student))
        ->assertOk()
        ->assertSee($student->name)
        ->assertSee('20');
});

it('allows updating a student while keeping the same email', function () {
    $student = Student::factory()->create([
        'email' => 'keep@example.com',
    ]);

    $this->put(route('students.update', $student), [
        'name' => 'Updated Name',
        'email' => 'keep@example.com',
        'phone' => '9811111111',
        'address' => 'Kathmandu',
        'date_of_birth' => '2000-01-01',
    ])->assertRedirect(route('students.index'));

    $this->assertDatabaseHas('students', [
        'id' => $student->id,
        'name' => 'Updated Name',
        'email' => 'keep@example.com',
    ]);
});

it('rejects a duplicate email on update', function () {
    $existing = Student::factory()->create(['email' => 'taken@example.com']);
    $student = Student::factory()->create(['email' => 'mine@example.com']);

    $this->from(route('students.edit', $student))
        ->put(route('students.update', $student), [
            'name' => $student->name,
            'email' => $existing->email,
            'phone' => $student->phone,
            'address' => $student->address,
            'date_of_birth' => $student->date_of_birth?->format('Y-m-d'),
        ])
        ->assertRedirect(route('students.edit', $student))
        ->assertSessionHasErrors(['email']);
});

it('deletes a student', function () {
    $student = Student::factory()->create();

    $this->delete(route('students.destroy', $student))
        ->assertRedirect(route('students.index'));

    $this->assertDatabaseMissing('students', [
        'id' => $student->id,
    ]);
});
