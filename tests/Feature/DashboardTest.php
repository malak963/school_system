<?php

use App\Models\Classroom;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;

it('requires authentication to view the dashboard', function () {
    $this->get(route('dashboard'))
        ->assertRedirect(route('login'));
});

it('renders dashboard metrics and recent records', function () {
    $user = User::factory()->create();

    $classroom = Classroom::create([
        'name' => 'Grade 1',
        'description' => 'Primary classroom',
        'capacity' => 30,
    ]);

    Student::create([
        'name' => 'Sara Ahmed',
        'email' => 'sara@example.com',
        'birth_date' => '2015-03-12',
        'phone' => '555-1000',
        'classroom_id' => $classroom->id,
    ]);

    Teacher::create([
        'name' => 'Omar Nasser',
        'email' => 'omar@example.com',
        'phone' => '555-2000',
        'specialization' => 'Math',
        'classroom_id' => $classroom->id,
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSeeText('Students')
        ->assertSeeText('Teachers')
        ->assertSeeText('Classrooms')
        ->assertSeeText('Sara Ahmed')
        ->assertSeeText('Grade 1');
});
