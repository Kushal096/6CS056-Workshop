<?php

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists students', function () {
    $student = Student::factory()->create();

    $this->getJson('/api/students')
        ->assertOk()
        ->assertJsonFragment([
            'id' => $student->id,
            'name' => $student->name,
            'email' => $student->email,
        ]);
});

it('stores a student and returns 201', function () {
    $payload = [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.com',
        'phone' => '9800000000',
        'address' => 'London',
        'date_of_birth' => '1815-12-10',
    ];

    $this->postJson('/api/students', $payload)
        ->assertCreated()
        ->assertJsonPath('data.name', 'Ada Lovelace')
        ->assertJsonPath('data.email', 'ada@example.com')
        ->assertJsonPath('data.date_of_birth', '1815-12-10')
        ->assertJsonStructure(['data' => ['id', 'name', 'email', 'phone', 'address', 'date_of_birth', 'age']]);

    $this->assertDatabaseHas('students', ['email' => 'ada@example.com']);
});

it('rejects invalid student data with 422', function () {
    $this->postJson('/api/students', [])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['name', 'email', 'phone']);
});

it('shows a student', function () {
    $student = Student::factory()->create([
        'date_of_birth' => now()->subYears(21)->format('Y-m-d'),
    ]);

    $this->getJson("/api/students/{$student->id}")
        ->assertOk()
        ->assertJsonPath('data.id', $student->id)
        ->assertJsonPath('data.age', 21);
});

it('updates a student', function () {
    $student = Student::factory()->create(['email' => 'keep@example.com']);

    $this->putJson("/api/students/{$student->id}", [
        'name' => 'Updated Name',
        'email' => 'keep@example.com',
        'phone' => '9811111111',
        'address' => 'Kathmandu',
        'date_of_birth' => '2000-01-01',
    ])
        ->assertOk()
        ->assertJsonPath('data.name', 'Updated Name')
        ->assertJsonPath('data.email', 'keep@example.com');
});

it('deletes a student and returns 204', function () {
    $student = Student::factory()->create();

    $this->deleteJson("/api/students/{$student->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('students', ['id' => $student->id]);
});
