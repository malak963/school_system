<?php

use App\Models\Classroom;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;

it('seeds school data and can be safely re-run', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(User::query()->where('email', 'test@example.com')->count())->toBe(1)
        ->and(Classroom::query()->count())->toBe(24)
        ->and(Teacher::query()->count())->toBe(36)
        ->and(Student::query()->count())->toBe(432);

    expect(Student::query()->whereDoesntHave('classroom')->exists())->toBeFalse()
        ->and(Teacher::query()->whereDoesntHave('classroom')->exists())->toBeFalse();
});
